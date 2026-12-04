<?php
require_once 'src/VendingMachine.php';
require_once 'src/Drink.php';
require_once 'src/Stock.php';

$vm = new VendingMachine();

// 商品を自販機にセット
try {
    $vm->addDrink(new Drink(1, 'コーラ', 150), 1);
    $vm->addDrink(new Drink(2, 'お茶', 110), 3);

    // お金を投入（100円 + 100円 = 200円）
    $vm->sumInsertMoney(100);
    $vm->sumInsertMoney(100);

    // 購入結果
    $drink = $vm->buy(3);
    echo "{$drink->getName()}を購入しました。";
} catch (Exception $e) {
    echo "エラー: " . $e->getMessage();
}

// お釣りを算出
$change = $vm->refund();
echo "お釣りは {$change} 円です。"; // 出力: お釣りは 50 円です。
