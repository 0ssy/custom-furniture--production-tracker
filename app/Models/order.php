<?php
session_start();

if (!isset($_SESSION['furniture_orders'])) {
	$_SESSION['furniture_orders'] = [];
}

$errors = [];
$form = [
	'customer' => '',
	'furniture' => '',
	'dimensions' => '',
	'quantity' => '1',
	'due_date' => '',
	'status' => 'Pending',
	'notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	foreach ($form as $field => $default) {
		$form[$field] = trim((string) ($_POST[$field] ?? $default));
	}

	if ($form['customer'] === '') {
		$errors[] = 'Customer name is required.';
	}
	if ($form['furniture'] === '') {
		$errors[] = 'Furniture item is required.';
	}
	if (filter_var($form['quantity'], FILTER_VALIDATE_INT) === false || (int) $form['quantity'] < 1) {
		$errors[] = 'Quantity must be a whole number greater than zero.';
	}
	if (!in_array($form['status'], ['Pending', 'In Production', 'Completed'], true)) {
		$errors[] = 'Select a valid order status.';
	}

	if (!$errors) {
		$_SESSION['furniture_orders'][] = [
			'id' => uniqid('ORD-'),
			'customer' => $form['customer'],
			'furniture' => $form['furniture'],
			'dimensions' => $form['dimensions'],
			'quantity' => (int) $form['quantity'],
			'due_date' => $form['due_date'],
			'status' => $form['status'],
			'notes' => $form['notes'],
			'created_at' => date('Y-m-d H:i'),
		];
		header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
		exit;
	}
}

function orderEscape($value): string
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Furniture Orders</title>
	
	
</head>
<body>
<main>
	<h1>Furniture Orders</h1>
	<p class="subtitle">Create and track custom furniture production orders.</p>

	<section class="panel" aria-labelledby="new-order-title">
		<h2 id="new-order-title">New order</h2>
		<?php if ($errors): ?>
			<div class="errors" role="alert">
				<ul><?php foreach ($errors as $error): ?><li><?= orderEscape($error) ?></li><?php endforeach; ?></ul>
			</div>
		<?php endif; ?>
		<form method="post">
			<div class="grid">
				<label>Customer name
					<input type="text" name="customer" value="<?= orderEscape($form['customer']) ?>" required maxlength="150">
				</label>
				<label>Furniture item
					<input type="text" name="furniture" value="<?= orderEscape($form['furniture']) ?>" placeholder="e.g. Oak dining table" required maxlength="150">
				</label>
				<label>Dimensions
					<input type="text" name="dimensions" value="<?= orderEscape($form['dimensions']) ?>" placeholder="e.g. 180 × 90 × 75 cm" maxlength="100">
				</label>
				<label>Quantity
					<input type="number" name="quantity" value="<?= orderEscape($form['quantity']) ?>" min="1" step="1" required>
				</label>
				<label>Due date
					<input type="date" name="due_date" value="<?= orderEscape($form['due_date']) ?>">
				</label>
				<label>Status
					<select name="status">
						<?php foreach (['Pending', 'In Production', 'Completed'] as $status): ?>
							<option value="<?= orderEscape($status) ?>" <?= $form['status'] === $status ? 'selected' : '' ?>><?= orderEscape($status) ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="wide">Notes
					<textarea name="notes" maxlength="1000" placeholder="Materials, finish, or other production details"><?= orderEscape($form['notes']) ?></textarea>
				</label>
				<div class="wide"><button type="submit">Save order</button></div>
			</div>
		</form>
	</section>

	<section class="panel" aria-labelledby="orders-title">
		<h2 id="orders-title">Order list</h2>
		<?php if (!$_SESSION['furniture_orders']): ?>
			<p class="empty">No orders yet. Add an order using the form above.</p>
		<?php else: ?>
			<div class="table-wrap">
				<table>
					<thead><tr><th>Order</th><th>Customer / item</th><th>Dimensions</th><th>Qty</th><th>Due date</th><th>Status</th><th>Notes</th></tr></thead>
					<tbody>
					<?php foreach (array_reverse($_SESSION['furniture_orders']) as $order): ?>
						<tr>
							<td><?= orderEscape($order['id']) ?><br><small><?= orderEscape($order['created_at']) ?></small></td>
							<td><?= orderEscape($order['customer']) ?><br><?= orderEscape($order['furniture']) ?></td>
							<td><?= orderEscape($order['dimensions'] ?: '—') ?></td>
							<td><?= orderEscape($order['quantity']) ?></td>
							<td><?= orderEscape($order['due_date'] ?: '—') ?></td>
							<td><?= orderEscape($order['status']) ?></td>
							<td><?= nl2br(orderEscape($order['notes'] ?: '—')) ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</section>
</main>
</body>
</html>

