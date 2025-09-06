<?php
session_start();


if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = [];
}


function addItem($name, $qty) {
    $_SESSION['inventory'][] = [
        'name' => $name,
        'qty' => $qty
    ];
}


function deleteItem($index) {
    if (isset($_SESSION['inventory'][$index])) {
        unset($_SESSION['inventory'][$index]);
        $_SESSION['inventory'] = array_values($_SESSION['inventory']); 
    }
}


function getInventory() {
    return $_SESSION['inventory'];
}
