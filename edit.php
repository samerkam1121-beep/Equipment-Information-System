<?php
require_once 'config.php';
$errors = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM equipment WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
$values = $record ?: array_fill_keys(['equipment_name', 'brand', 'storage_location', 'quantity'], '');
if (!$record) $errors[] = 'Record not found.';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $data = [];
    foreach (['equipment_name', 'brand', 'storage_location', 'quantity'] as $field) { $data[$field] = trim($_POST[$field] ?? ''); $values[$field] = $data[$field]; }
    
    foreach (['equipment_name', 'brand', 'storage_location', 'quantity'] as $field) {
        if ($data[$field] === '') $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
    }
    if (!$errors) {
        if (!preg_match('/^(0|[1-9][0-9]*)$/', $data['quantity'])) $errors[] = 'Quantity must be a whole number greater than or equal to zero.';
    }

    if (!$errors) {
        $data['id'] = $id;
        $update = $pdo->prepare("UPDATE equipment SET equipment_name = :equipment_name, brand = :brand, storage_location = :storage_location, quantity = :quantity WHERE id = :id");
        $update->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Record</title></head><body>
<h1>Edit Equipment Information System Record</h1>
<?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<?php if ($record): ?><form method="post"><input type="hidden" name="id" value="<?= (int)$id ?>">
<p><label>Equipment Name<br><input type="text" name="equipment_name" value="<?= htmlspecialchars((string)($values['equipment_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required></label></p>
<p><label>Brand<br><input type="text" name="brand" value="<?= htmlspecialchars((string)($values['brand'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Storage Location<br><input type="text" name="storage_location" value="<?= htmlspecialchars((string)($values['storage_location'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required></label></p>
<p><label>Quantity<br><input type="number" name="quantity" value="<?= htmlspecialchars((string)($values['quantity'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" min="0" step="1" required></label></p><button type="submit">Update</button></form><?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
