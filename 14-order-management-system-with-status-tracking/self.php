<?php 
$orders = [];
$totalAmount = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['orders'])) {
        $orders = json_decode($_POST['orders'], true);
    }    


    if (!empty($_POST['orders'])) {
        $orders[] = [
            'order_id' => $_POST['order_id'],
            'name' => $_POST['name'],
            'amount' => $_POST['amount'],
            'status' => $_POST['status']
        ];
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders List with Status</title>

    <style>
        table {
            border-collapse: collapse;
            width: 70;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
        }
        .paid {
            color: green;
            font-weight: bold;
        }
        .unpaid {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    

    <form  method= "post">
        <input type="hidden" name="orders" value='<?= htmlspecialchars(json_encode($orders))?>'>


        Order ID: 
        <input type="number" name="order_id" required><br><br>

        Customer Name:
        <input type="text" name="name" required><br><br>

        Amount:
        <input type="number" name="amount" required><br><br>

        Status:
        <select name="status">
            <option value="paid">Paid</option>
            <option value="unpaid">Unpaid</option>
        </select><br><br>

        <button type="submit">Submit</button>

    </form>

    <?php if(!empty($orders)): ?>
    <h2>Order List</h2>

    <table>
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
                <?php $totalAmount += $order['amount']; ?>
                <tr>
                    <td><?= $order['order_id'] ?></td>
                    <td><?= $order['name'] ?></td>
                    <td><?= $order['amount'] ?></td>
                    <td class="<?= $order['status'] ?>"><?=ucfirst($order['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2"><strong>Total</strong></td>
                <td colspan="2"><strong><?= $totalAmount ?></strong></td>
            </tr>
        </tfoot>
    </table>
    <?php endif; ?>


</body>
</html>