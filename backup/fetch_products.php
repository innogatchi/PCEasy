<?php
$servername = "localhost";
$username = "u415861906_infosec2237";
$password = "gG*[Wrp&nj>kThx1";
$dbname = "u415861906_infosec2237";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category = $_GET['category'];

$table_check_query = "SHOW TABLES LIKE '$category'";
$table_check_result = $conn->query($table_check_query);

if ($table_check_result->num_rows == 0) {
    die("Table '$category' does not exist.");
}

$sql = "SELECT product_name, product_image, price FROM $category";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['product_image'] = base64_encode($row['product_image']);
        $products[] = $row;
    }
} else {
    echo "No products found in the '$category' table.";
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($products);
?>