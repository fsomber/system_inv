<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $qty = (int)$_POST['qty'];

    if ($name !== "" && $qty > 0) {
        addItem($name, $qty);
        header("Location: index.php?module=inventory");
        exit;
    } else {
        echo "<p style='color:red;'>Please enter valid item and quantity.</p>";
    }
}
?>

<h2>Add New Item</h2>
<form method="post">
    <label>Item Name: <input type="text" name="name" required></label><br><br>
    <label>Quantity: <input type="number" name="qty" min="1" required></label><br><br>
    <button type="submit">Add Item</button>
</form>
