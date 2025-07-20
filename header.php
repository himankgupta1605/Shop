<?php
session_start();

$_SESSION['return_url'] = $_SERVER['REQUEST_URI'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../style.css">
</head>

<body>
    <div>
        <header style="display: flex; align-items: center; justify-content: space-between;">
            <a href="#" style="text-decoration: none; display: flex; align-items: center;">
                <img src="favicon.ico" alt="Site Logo" style="width: 50px; height: 50px; margin-right: 10px;">
            </a>

            <nav>
                <ul>
                    <li id="login-li"><a href="login" id="login-btn"><img src="login.png" alt="Site Logo" style="width: 50px; height: 50px; margin-right: 10px;"></a></li>
                    <li id="register-li"><a href="register"><img src="signup.png" alt="Site Logo" style="width: 50px; height: 50px; margin-right: 10px; "></a></li>
                    <li id="options-li">
                        <ul>
                            <li><a href="#"><img src="store.png" alt="Site Logo" style="width: 30px; height: 30px; margin-right: 10px;"></a></li>
                            <li><a href="cart"><img src="cart.png" alt="Site Logo" style="width: 30px; height: 30px; margin-right: 10px;"></a></li>
                            <li><a href="orders"><img src="orders.png" alt="Site Logo" style="width: 30px; height: 30px; margin-right: 10px;"></a></li>
                            <li><a href="logout"><img src="logout.png" alt="Site Logo" style="width: 30px; height: 30px; margin-right: 10px;"></a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div id="search-box" style="display: flex; align-items: center;">
                <form id="search-form" action="search_results.php" method="get">
                    <input type="text" name="query" id="search-input" placeholder="Search..." style="padding: 8px;">
                    <button type="submit" id="search-btn" style="background: none; border: none; cursor: pointer;">
                        <img src="search.png" alt="Search" style="width: 20px; height: 20px;">
                    </button>
                </form>
            </div>
        </header>
    </div>

    <script>
        document.getElementById('search-form').addEventListener('submit', function (event) {
            event.preventDefault();
            var query = document.getElementById('search-input').value;
            this.action = 'search_results/?query=' + encodeURIComponent(query);
            this.submit();
        });
    </script>

    <div id="search-results"></div>

    <?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    $isLoggedIn = false;

    if (isset($_SESSION['user_id'])) {
        $isLoggedIn = true;
    }

    if ($isLoggedIn) {
        echo '<script>';
        echo 'document.getElementById("login-li").style.display = "none";';
        echo 'document.getElementById("register-li").style.display = "none";';
        echo 'document.getElementById("options-li").style.display = "block";';
        echo '</script>';
    }

    if (!$isLoggedIn) {
        echo '<script>';
        echo 'document.getElementById("options-li").style.display = "none";';
        echo '</script>';
    }
    ?>
</body>

</html>
