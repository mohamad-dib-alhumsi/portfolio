<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crypto News</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <nav class="navBar">
        <p class="logdinUser">welcome <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong></p>
        <a class="navButton" href="index.php">Home</a>
        <a class="navButton" href="wallet.php">Wallet</a>
        <a class="navButton" href="news.php">News</a>
        <a class="navButton" href="exchanges.php">Exchanges</a>
        <a class="navButton" href="logout.php">Logout</a>
    </nav>
 
    <h1 style="text-align:center;">Crypto Nieuws</h1>
    <div id="newsContainer" class="newsContainer">
        <p style="grid-column:1/-1;text-align:center;">Nieuws wordt geladen...</p>
    </div>
 
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>