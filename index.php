<?php include 'header.php'; ?>

<head>
    <title>Himankgupta.in</title>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8837703240067465"
     crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .featured-products-container {
            display: flex;
            overflow-x: auto;
            height: 400px;
            
        }

        .featured-product {
            width:50%;
            margin-right: 10px;
        }

        .product-card,
        .product-card2,
        .product-card3 {
            width: 190px;
            top:0;
            height: 0px;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.5s;
        }

        .product-card:hover,
        .product-card2:hover,
        .product-card3:hover {
            transform: rotateY(180deg);
        }

        .product-card .side,
        .product-card2 .side,
        .product-card3 .side {
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
        }

        .product-card .front,
        .product-card2 .front,
        .product-card3 .front {
            transform: rotateY(0deg);
        }

        .product-card .back,
        .product-card2 .back,
        .product-card3 .back {
            transform: rotateY(180deg);
            color: black;
            background-color: #6a6868;
        }

        .featured-product img {
            max-width: 70%;
            height: auto;
        }

        h2 {
            color:white;
            font-family: 'Playfair Display', serif;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="slider-container">
        <div class="slider" id="slider">
            <img src="image1.png" alt="Image 1">
            <img src="image2.png" alt="Image 2">
            <img src="image3.png" alt="Image 3">
            <!-- Add more images as needed -->
        </div>
    </div>

<h2>Featured Products</h2>

    <div class="featured-products-container">
        <!-- Product 1 -->
        <div class="featured-product">
            <div class="product-card">
                <div class="side front">
                    <div class="product-details">
                        <img src="sale.png" alt="Product 1">
                        <!-- Add more product details as needed -->
                    </div>
                </div>
                <div class="side back">
                    <!-- Add content for the back side of the card -->
                    <img src="product1.png" alt="Product 1">
                    <p>₹399</p>
                    <!-- Add more information as needed -->
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="featured-product">
            <div class="product-card2">
                <div class="side front">
                    <div class="product-details">
                        <img src="sale.png" alt="Product 2">
                        <!-- Add more product details as needed -->
                    </div>
                </div>
                <div class="side back">
                    <!-- Add content for the back side of the card -->
                    <img src="product2.png" alt="Product 2">
                    <p>₹399</p>
                    <!-- Add more information as needed -->
                </div>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="featured-product">
            <div class="product-card3">
                <div class="side front">
                    <div class="product-details">
                        <img src="sale.png" alt="Product 3">
                        <!-- Add more product details as needed -->
                    </div>
                </div>
                <div class="side back">
                    <!-- Add content for the back side of the card -->
                    <img src="product3.png" alt="Product 3">
                    <p>₹399</p>
                    <!-- Add more information as needed -->
                </div>
            </div>
        </div>
    </div>

    <script>
        const slider = document.getElementById('slider');
        let counter = 0;

        function slide() {
            counter++;
            if (counter === slider.children.length) {
                counter = 0;
            }

            slider.style.transform = `translateX(${-counter * 100}%)`;
        }

        // Change slide every 3 seconds (adjust the interval as needed)
        setInterval(slide, 3000);
    </script>
</body>
