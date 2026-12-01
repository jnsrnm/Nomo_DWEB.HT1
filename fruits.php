<?php require 'header.php' ?>
<?php

$user = "Jenser";
$greet = "Hello";

if ($user) {
    $greet = "Hello " . $user . "!";
}

$product = "Bag of Fruits";
$cost = 800;
$total = [];
for ($i = 1; $i <= 1; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * $i;
    $totals[$i] = $subtotal - $discount;
}
?>

<body>
    <p><?php echo $greet ?></p>
    <h1><?php echo $product ?></h1>

    <table>
        <tr>
            <th>Fruit Bundles</th>
            <th>Prices</th>
            <?php foreach ($totals as $quantity => $price) { ?>
        </tr>

        <tr>
            <td><?=$quantity ?> fruit <?=($quantity == 1) ? "" : "s"?></td>
            <td>P<?= number_format($price, 2)?></td>
        </tr>
        <?php } ?>
    </table>
</body>
<?php require 'footer.php' ?>
