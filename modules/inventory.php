<?php
$items = getInventory();
?>

<h2>Inventory List</h2>
<?php if (empty($items)): ?>
    <p>No items in inventory.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php foreach ($items as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['qty']) ?></td>
                <td><a href="index.php?module=delete&id=<?= $i ?>">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
