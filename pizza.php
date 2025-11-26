<?php

$size = $_POST['size'] ?? "";
$toppings = $_POST['toppings'] ?? [];
$crust = $_POST['crust'] ?? "";
$error = "";
$success = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

  
    if (empty($size)) {
        $error = "Please select a pizza size.";
    } elseif (empty($toppings)) {
        $error = "Please select at least one topping.";
    } else {
        $success = "Order placed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pizza Order Form</title>
</head>
<body>

<h2>🍕 Pizza Order Form</h2>

<form method="POST">

    <h3>Choose Size:</h3>
    <input type="radio" name="size" value="Small"  <?php if($size=="Small")  echo "checked"; ?>> Small <br>
    <input type="radio" name="size" value="Medium" <?php if($size=="Medium") echo "checked"; ?>> Medium <br>
    <input type="radio" name="size" value="Large"  <?php if($size=="Large")  echo "checked"; ?>> Large <br><br>


    <h3>Select Toppings:</h3>
    <input type="checkbox" name="toppings[]" value="Cheese"   <?php if(in_array("Cheese",$toppings)) echo "checked"; ?>> Cheese <br>
    <input type="checkbox" name="toppings[]" value="Mushroom" <?php if(in_array("Mushroom",$toppings)) echo "checked"; ?>> Mushroom <br>
    <input type="checkbox" name="toppings[]" value="Onion"    <?php if(in_array("Onion",$toppings)) echo "checked"; ?>> Onion <br>
    <input type="checkbox" name="toppings[]" value="Olive"    <?php if(in_array("Olive",$toppings)) echo "checked"; ?>> Olive <br><br>


    <h3>Crust Type:</h3>
    <select name="crust">
        <option value="">-- Select Crust --</option>
        <option value="Thin"    <?php if($crust=="Thin") echo "selected"; ?>>Thin</option>
        <option value="Regular" <?php if($crust=="Regular") echo "selected"; ?>>Regular</option>
        <option value="Thick"   <?php if($crust=="Thick") echo "selected"; ?>>Thick</option>
    </select>

    <br><br>

    <button type="submit">Place Order</button>

</form>

<br>


<?php if ($error): ?>
    <p style="color:red;"><b><?php echo $error; ?></b></p>
<?php endif; ?>


<?php if ($success): ?>
    <h3 style="color:green;">✔ <?php echo $success; ?></h3>

    <h4>Your Order Summary</h4>
    Size: <?php echo $size; ?><br>
    Crust: <?php echo $crust; ?><br>
    Toppings: <?php echo implode(", ", $toppings); ?>
<?php endif; ?>

</body>
</html>
