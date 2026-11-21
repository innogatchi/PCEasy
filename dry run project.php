<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCEasy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .section {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .section-1 {
            background-image: url('F:/HTML projects/PCEasy/images/homepage.png');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .section-2 {
            background: #121212 url('image2.jpg') no-repeat center center/cover;
            padding: 20px 0;
        }

        .section h1 {
            font-size: 3rem;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.2rem;
            color: #fff;
            cursor: pointer;
        }

        .scroll-indicator i {
            display: block;
            font-size: 2rem;
            animation: bounce 1s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .product-card {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px;
            border-radius: 10px;
            color: #fff;
            text-align: center;
        }

        .product-card img {
            width: 100%;
            border-radius: 10px;
        }

        .product-card h3 {
            margin: 10px 0;
        }

        .product-card button {
            margin-top: 10px;
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background: #ff6600;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Section 1 -->
    <div class="section section-1">
        <div class="scroll-indicator">
            <p>Scroll Down</p>
            <i>&#8595;</i>
        </div>
    </div>

    <!-- Section 2 -->
    <div class="section section-2">
        <div>
            <h1 id="category-title">Products and Categories</h1>
            <div id="product-grid" class="product-grid">
                <?php
                $servername = "u415861906_infosec2237";
                $username = "u415861906_infosec2237";
                $password = "gG*[Wrp&nj>kThx1";
                $dbname = "u415861906_infosec2237";

                $conn = new mysqli($servername, $username, $password, $dbname);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Fetch products
                $sql = "SELECT product_name, product_image FROM products";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "
                        <div class='product-card'>
                            <img src='" . htmlspecialchars($row['product_image']) . "' alt='" . htmlspecialchars($row['product_name']) . "'>
                            <h3>" . htmlspecialchars($row['product_name']) . "</h3>
                            <button>Add to Cart</button>
                        </div>";
                    }
                } else {
                    echo "<p>No products available.</p>";
                }

                $conn->close();
                ?>
            </div>
        </div>
    </div>
</body>
</html>
