<?php
session_start();

$stages = ['New', 'Design', 'Cutting', 'Assembly', 'Finishing', 'Ready for delivery'];
$_SESSION['orders'] ??= [];
$_SESSION['order_csrf'] ??= bin2hex(random_bytes(32));

function e($value): string
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$token = $_POST['csrf_token'] ?? '';

	if (!hash_equals($_SESSION['order_csrf'], $token)) {
		http_response_code(400);
		exit('Invalid request token. Please reload the page and try again.');
	}

	if (isset($_POST['add_order'])) {
		$customer = trim($_POST['customer'] ?? '');
		$item = trim($_POST['item'] ?? '');
		$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
		$dueDate = $_POST['due_date'] ?? '';
		$date = DateTime::createFromFormat('Y-m-d', $dueDate);

		if ($customer !== '' && $item !== '' && $quantity !== false && $quantity > 0
			&& $date && $date->format('Y-m-d') === $dueDate) {
			$_SESSION['orders'][] = [
				'id' => bin2hex(random_bytes(5)),
				'customer' => $customer,
				'item' => $item,
				'quantity' => $quantity,
				'due_date' => $dueDate,
				'stage' => $stages[0],
			];
			$_SESSION['order_notice'] = 'Order added successfully.';
		} else {
			$_SESSION['order_notice'] = 'Enter a customer, item, valid quantity, and due date.';
		}
	} elseif (isset($_POST['update_stage'])) {
		$id = $_POST['order_id'] ?? '';
		$stage = $_POST['stage'] ?? '';
		if (in_array($stage, $stages, true)) {
			foreach ($_SESSION['orders'] as &$order) {
				if ($order['id'] === $id) {
					$order['stage'] = $stage;
					break;
				}
			}
			unset($order);
			$_SESSION['order_notice'] = 'Production stage updated.';
		}
	}

	header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
	exit;
}

$notice = $_SESSION['order_notice'] ?? '';
unset($_SESSION['order_notice']);
$orders = $_SESSION['orders'];
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Order Tracker | Custom Furniture</title>
	
	
</head>
<body>
<main>
	<header>
		<h1>Production order tracker</h1>
		<p class="subtitle">Manage custom furniture orders and follow each job through production.</p>
	</header>

	<?php if ($notice !== ''): ?>
		<p class="notice" role="status"><?= e($notice) ?></p>
	<?php endif; ?>

	<section class="panel" aria-labelledby="new-order-title">
		<h2 id="new-order-title">Add an order</h2>
		<form method="post">
			<input type="hidden" name="csrf_token" value="<?= e($_SESSION['order_csrf']) ?>">
			<div class="form-grid">
				<div>
					<label for="customer">Customer</label>
					<input id="customer" name="customer" maxlength="120" required>
				</div>
				<div>
					<label for="item">Furniture item</label>
					<input id="item" name="item" maxlength="160" placeholder="e.g. Oak dining table" required>
				</div>
				<div>
					<label for="quantity">Quantity</label>
					<input id="quantity" name="quantity" type="number" min="1" max="9999" value="1" required>
				</div>
				<div>
					<label for="due-date">Due date</label>
					<input id="due-date" name="due_date" type="date" required>
				</div>
				<div><button type="submit" name="add_order" value="1">Add order</button></div>
			</div>
		</form>
	</section>

	<section class="panel" aria-labelledby="orders-title">
		<h2 id="orders-title">Current orders <span class="muted">(<?= count($orders) ?>)</span></h2>
		<?php if (!$orders): ?>
			<p class="empty">No orders yet. Add an order above to get started.</p>
		<?php else: ?>
			<div class="table-wrap">
				<table>
					<thead>
					<tr><th>Customer</th><th>Item</th><th>Qty</th><th>Due date</th><th>Production stage</th></tr>
					</thead>
					<tbody>
					<?php foreach ($orders as $order): ?>
						<tr>
							<td><?= e($order['customer']) ?></td>
							<td><?= e($order['item']) ?></td>
							<td><?= e($order['quantity']) ?></td>
							<td><?= e(date('M j, Y', strtotime($order['due_date']))) ?></td>
							<td>
								<form method="post">
									<input type="hidden" name="csrf_token" value="<?= e($_SESSION['order_csrf']) ?>">
									<input type="hidden" name="order_id" value="<?= e($order['id']) ?>">
									<select name="stage" aria-label="Production stage for <?= e($order['item']) ?>">
										<?php foreach ($stages as $stage): ?>
											<option value="<?= e($stage) ?>" <?= $order['stage'] === $stage ? 'selected' : '' ?>><?= e($stage) ?></option>
										<?php endforeach; ?>
									</select>
									<button type="submit" name="update_stage" value="1">Save</button>
								</form>
							</td>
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
