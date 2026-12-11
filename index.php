<?php
require_once 'config.php';
$records = $pdo->query("SELECT * FROM equipment ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Equipment Information System</title></head><body>
<h1>Equipment Information System</h1><p><a href="create.php">Add New</a></p>
<?php if (!$records): ?><p>No records found.</p><?php else: ?>
<table border="1" cellpadding="8"><thead><tr><th>ID</th><th>Equipment Name</th><th>Brand</th><th>Storage Location</th><th>Quantity</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $record): ?><tr><td><?= (int)$record['id'] ?></td><td><?= htmlspecialchars((string)$record['equipment_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['brand'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['storage_location'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
<td><a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
<a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></body></html>
