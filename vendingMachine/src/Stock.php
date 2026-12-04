<?php
require_once 'Drink.php'; 

// 商品ごとの在庫数を管理する
class Stock
{
    private int $quantity;// 現在の在庫数
    private int $productId;// 商品ID

    // 在庫数を初期化
    public function __construct(int $productId, int $quantity)
    {
        $this->productId = $productId;
        $this->quantity = $quantity;
    }

    /**
     * 在庫数の取得
     *
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * 商品ID
     *
     * @return int
     */
    public function getProductId(): int
    {
        return $this->productId;
    }

    /**
     * 在庫を減らす
     *
     * @return void
     */
    public function decrease(): void
    {
        if ($this->quantity > 0) {
            $this->quantity = $this->quantity - 1;
        } else {
            throw new Exception('在庫が足りません');
        }
        
    }

    /**
     * 販売可能か
     *
     * @param Drink
     * @return bool
     */
    public function findAvailable(Drink $drink): bool
    {
        // 商品IDが一致しているか、在庫数が1以上か
        if ($drink->getProductId() === $this->productId && $this->quantity >= 1) {
            return true;
        }
        return false;
    }
}
