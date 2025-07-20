<?php
ini_set('display_errors', 1);
ini_set('memory_limit', '4G');
// Set to a value that works for your script

error_reporting(E_ALL);
include '../db_connection.php';

// Function to get the user ID from the session
function getUserIdFromSession()
{
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    return null; // User ID not found in session
}

// Get the user ID from the session
// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Validate and sanitize the product ID
    $productId = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch product details from the database
    $productQuery = $conn->prepare("SELECT id, name, price, description, photos FROM products WHERE id = ?");
    $productQuery->bind_param("i", $productId);
    $productQuery->execute();
    $productQuery->bind_result($id, $name, $price, $description, $photos);


    if ($productQuery->fetch()) {
        // Product found, display details
        $product = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'images' => ($photos !== null) ? explode(',', $photos) : [], // Check for null before using explode
            'description' => $description,
        ];
        ?>

        <?php
        include '../header.php';
        ?>

        <title><?php echo $product['name']; ?> - Product Details</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/css/lightbox.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
        <style>
    .features-container {
        display: flex;
        justify-content: space-between;
        background-color: #6a6868;
        margin: 50px; /* Adjust the margin as needed */
    }
    body{
        color:white;
    }
    .text-part h2{
        font-family: 'Playfair Display', serif;
        color:white;
    }
    .swiper-slide{
        background-color: #6a6868;
    }
    .feature {
        text-align: center;
        margin-bottom: 10px; /* Add margin between features */
    }

    .feature-icon {
        font-size: 24px;
    }
</style>

        <main class="main-container">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php foreach ($product['images'] as $image) : ?>
                        <div class="swiper-slide">
                            <a data-lightbox="product-gallery" data-title="<?php echo $product['name']; ?>">
                                <img src="../uploads/<?php echo $image; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>

            <div class="text-part">
                <h2><?php echo $product['name']; ?></h2>

                <!-- Display the original price with a discount tag -->
                <p class="original-price">
                    ₹<?php echo number_format($product['price'], 2); ?>
                    <span class="discount-tag">20% OFF</span>
                </p>

                <!-- Display the discounted price -->
                <p class="discounted-price">
                    ₹<?php
                    // Calculate the discounted price (80% of the original price)
                    $discountedPrice = $product['price'] * 0.8;
                    echo number_format($discountedPrice, 2);
                    ?>
                </p>

                <div class="product-description">
                <div style="white-space: pre-line;"><?php echo $product['description']; ?></div>

                    <!-- Add to Cart Button -->
                    <input type="number" id="quantity" name="quantity" value="1" min="1">
                    <button id="add-to-cart-btn">Add to cart</button>
                    <button id="buy-now-btn">Buy Now</button>
                </div>

<div class="features-container">
        <div class="feature">
            <i class="feature-icon"><img src="../delivery-truck.png" alt="Site Logo" style="width: 60px; height: 60px; margin-right: 10px;"></i>
            <p>Free Delivery</p>
        </div>
        <div class="feature">
            <i class="feature-icon"><img src="../cash-on-delivery.png" alt="Site Logo" style="width: 60px; height: 60px; margin-right: 10px;"></i>
            <p>Cash on Delivery</p>
        </div>
        <div class="feature">
            <i class="feature-icon"><img src="../money-back.png" alt="Site Logo" style="width: 60px; height: 60px; margin-right: 10px;"></i>
            <p>7 Days Money Back Guarantee</p>
        </div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/js/lightbox.min.js"></script>
        <script>
        function addToCart(productId, userId, quantity) {
                console.log('Add to Cart function called for product ID:', productId, 'and user ID:', userId, 'with quantity:', quantity);

                // Use fetch to send a request to add_to_cart.php
                fetch('../add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'productId=' + encodeURIComponent(productId) + '&user_id=' + encodeURIComponent(userId) + '&quantity=' + encodeURIComponent(quantity),
                })
                    .then(response => {
                        if (response.ok) {
                            return response.text();
                        } else {
                            throw new Error('Failed to add product to cart. HTTP Status: ' + response.status);
                        }
                    })
                    .then(responseText => {
                        alert(responseText);
                    })
                    .catch(error => {
                        console.error(error);
               
                    });
        }
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize Swiper
                var swiper = new Swiper('.swiper-container', {
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    spaceBetween: 2000,
                    noSwiping: true,
                    noSwipingClass: 'swiper-no-swiping',
                });

                lightbox.option({
                    'resizeDuration': 200,
                    'wrapAround': true
                });
            });

                // Add event listener for the Add to Cart button
                document.getElementById('add-to-cart-btn').addEventListener('click', function () {
                    console.log('Add to Cart button clicked.');
                    const productId = <?php echo $product['id']; ?>;
                    const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
                    const quantity = document.getElementById('quantity').value;
                    addToCart(productId, userId, quantity);
                });
            
                // New event listener for Buy Now button
    document.getElementById('buy-now-btn').addEventListener('click', function () {
        console.log('Buy Now button clicked.');
        const productId = <?php echo $product['id']; ?>;
        window.location.href = '../buy_now/?id=' + productId;
    });
        </script>

        <?php
        include '../footer.php';
        ?>

    <?php
    } else {
        // Product not found
        echo "Product not found.";
    }

    // Close the product query
    $productQuery->close();
} else {
    // 'id' parameter not set in the URL
    echo "Invalid product ID.";
}

// Close the database connection
$conn->close();
?>
