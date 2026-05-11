<?php 
$orders = [
    ['order_id' => 10, 'customer' => 'ayush', 'amount' => 20000, 'status' => 'paid'],
    ['order_id' => 20, 'customer' => 'anurag', 'amount' => 10000, 'status' => 'unpaid'],
    ['order_id' => 30, 'customer' => 'bikash', 'amount' => 18000, 'status' => 'paid'],
];


$filterStatus = $_GET['status'] ?? 'all';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter Orders by Status</title>
</head>
<body>
    
    <form action="" method="get">
        <select name="status">
            <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?> >All</option>
            <option value="paid" <?= $filterStatus === 'paid' ? 'selected' : '' ?> >Paid</option>
            <option value="unpaid" <?= $filterStatus === 'unpaid' ? 'selected' : '' ?> >Unpaid</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <table border = "1" cellpadding = "5">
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
                <?php if ($filterStatus !== 'all' && $order['status'] !== $filterStatus) {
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