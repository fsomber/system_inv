<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    deleteItem($id);
}
header("Location: index.php?module=inventory");
exit;
