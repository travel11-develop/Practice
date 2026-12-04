<?php
require_once 'Drink.php';
require_once 'Stock.php';

// ドリンクの在庫管理・購入処理・売上管理を行うクラス
class VendingMachine
{
    private int $insert_money = 0;
    private int $sales = 0;

    // ドリンクをセットする
    private array $drinks = [];
    private array $stocks = [];

    /**
     * 商品を追加する
     *
     * @param Drink
     * @param int
     */
    public function addDrink(Drink $drink, int $quantity): void
    {
        foreach ($this->drinks as $existingDrink) {
            if ($existingDrink->getProductId() === $drink->getProductId()) {
                throw new Exception('商品IDが重複しています。');
            }
        }
        $this->drinks[] = $drink;
        $stock = new Stock($drink->getProductId(), $quantity);
        $this->stocks[] = $stock;
    }

    /**
     * 投入金額を集計する
     *
     * @param int $money
     * @return void
     */
    public function sumInsertMoney(int $money): void
    {
        if ($money <= 0) {
            throw new Exception('投入金額は1円以上を入れてください');
        }

        // 投入金額を加算する
        $this->insert_money += $money;
    }

    /**
     * 商品オブジェクトを取得
     *
     * @param int $productId 商品ID
     * @return int
     */
    private function getDrinkIndex(int $productId): int
    {
        foreach($this->drinks as $index => $drink) {
            // 商品IDが一致するか
            if ($drink->getProductId() === $productId) {
                return $index;
            }
        }
        throw new Exception('商品が存在しません');
    }

    /**
     * 在庫があるかチェック
     *
     * @param Drink
     * @return bool
     */
    private function findAvailable(Drink $drink): bool
    {
        foreach($this->stocks as $index => $stock) {
            if ($stock->findAvailable($drink)) {
                return true;
            }
        }
        return false;
    }

    /**
     * おつり計算
     *
     * @param int $price 商品の金額
     * @return int
     */
    private function calculateChange(int $price): int
    {
        if($price > $this->insert_money) {
            throw new Exception('投入金額が足りません');
        }

        return $this->insert_money - $price;
    }

    /**
     * 在庫を減らす
     *
     * @param int
     * @return void
     */
    private function decrease(int $productId): void
    {
        foreach($this->stocks as $index => $stock) {
            if ($productId === $stock->getProductId()) {
                $stock->decrease();
            }
        }
    }

    /**
     * 売上を集計する
     *
     * @param int
     * @return void
     */
    private function sumSales(int $price): void
    {
        $this->sales += $price;
    }

    /**
     * 商品を購入する処理
     *
     * @param int $productId 商品ID
     * @return Drink
     */
    public function buy(int $productId): Drink
    {
        // 商品が存在するかチェック
        $index = $this->getDrinkIndex($productId);
        $drink = $this->drinks[$index];
        if (!$this->findAvailable($drink)) {
             throw new Exception('購入できません');
        }

        // おつりを計算する
        $price = $drink->getPrice();
        $this->insert_money = $this->calculateChange($drink->getPrice());

        // 在庫を減らす
        $this->decrease($productId);

        // 売上を集計する
        $this->sumSales($price);

        // 購入した商品を返す
        return $drink;
    }

    /**
     * おつりを返却する
     *
     * @return int
     */
    public function refund(): int
    {
        $change = $this->insert_money;
        $this->insert_money = 0;

        return $change;
    }
}
