<?php 

$orders = [
    ['order_id' => 101, 'customer' => 'John', 'amount' => 200, 'status' => 'paid'],
    ['order_id' => 102, 'customer' => 'Jane', 'amount' => 150, 'status' => 'unpaid'],
    ['order_id' => 103, 'customer' => 'Mike', 'amount' => 300, 'status' => 'paid']
];

$filterStatus = $_GET['status'] ?? 'all';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Filter Orders</title>
</head>
<body>

<h2>Filter Orders by Status</h2>

<form method="get">
    <select name="status">
        <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?>>All</option>
        <option value="paid" <?= $filterStatus === 'paid' ? 'selected' : '' ?>>Paid</option>
        <option value="unpaid" <?= $filterStatus === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
    </select>
    <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($orders as $order): ?>

            <?php
            if ($filterStatus !== 'all' && $order['status'] !== $filterStatus) {
                continue;
            }
            ?>

            <tr>
                <td><?= $order['order_id'] ?></td>
                <td><?= $order['customer'] ?></td>
                <td><?= $order['amount'] ?></td>
                <td><?= ucfirst($order['status']) ?></td>
            </tr>

        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
