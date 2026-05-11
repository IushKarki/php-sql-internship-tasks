<?php 

try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE DATABASE IF NOT EXISTS product_cart");

    $conn = new PDO("mysql:host=localhost;dbname=product_cart", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_name VARCHAR(100),
        price INT,
        quantity INT
    )");

    echo "Database and table created!";


} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}


if (isset($_POST["submit"])) {

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO cart (product_name, price, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$name, $price, $qty]);

    echo "Product Added Successfully!<br><br>";

}

?>


<form action="" method="post">
    Product Name: <input type="text" name="product_name" required><br><br>
    Price: <input type="number" name="price" required><br><br>
    Quantity: <input type="number" name="quantity" required><br><br>
    <button type="submit" name="submit">Add To Cart</button>
</form>

<hr>

<?php

$stmt = $conn->query("SELECT * FROM cart");

$grandTotal = 0;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $total = $row['price'] * $row['quantity'];
    $grandTotal += $total;
    
    echo $row['product_name'] . ": " . $total . "<br>";
}

echo "<br>GrandTotal: " . $grandTotal . "<br>";

if ($grandTotal > 50000) {
    $discount = $grandTotal * 0.10;
} else {
    $discount = 0;
}

$payable = $grandTotal - $discount;

echo "Discount: " . $discount . "<br>";
echo "Payable Amoutn: " . $payable . "<br>";

?>