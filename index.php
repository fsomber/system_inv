<?php
require_once "functions.php";

$module = isset($_GET['module']) ? $_GET['module'] : 'inventory';


$allowed = ['inventory', 'add', 'delete'];
if (!in_array($module, $allowed)) {
    $module = 'inventory';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 10px; text-decoration: none; }
        table { border-collapse: collapse; margin-top: 20px; width: 60%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Inventory System</h1>
    <nav>
        <a href="index.php?module=inventory"> Inventory</a>
        <a href="index.php?module=add"> Add Item</a>
    </nav>
    <hr>
    <main>
        <?php include "modules/$module.php"; ?>
    </main>
</body>
</html>
