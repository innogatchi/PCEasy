<?php
// Database configuration
$host = "185.124.136.124";  // Database host
$username = "u415861906.infosec2237";   // Database username
$password = "gG*[Wrp&nj>kThx1";       // Database password
$database = "u415861906_infosec2237"; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Fetch products
$sql = "SELECT product_name, product_image FROM products"; // Replace 'products' with your table name
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode($products);
} else {
    echo json_encode(["error" => "No products found"]);
}

// Close connection
$conn->close();
?>
