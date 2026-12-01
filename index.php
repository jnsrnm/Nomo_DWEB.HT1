<?php include 'header.php'?>
<?php
$username = "Jenser";
$pagbati = "Hello, ". $username;

$offer = array('Bag of fruits', 1, 800, 700);
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Fruit Land</title>
</head>
<body>
    <h1><?php echo $pagbati ?>!</h1>
    <div class="savings">
        <p>Save P<?php echo $saving ?>!!</p>
</div>
    <p>HOLIDAYS OFFER!! Buy <?php echo $offer[1] ?> bag of fruits for P<?php echo $offer_price ?>!!</p>
</body>
</html>