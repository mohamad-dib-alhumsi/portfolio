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
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Exchanges</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
  <nav class="nav">
  <a href="index.php"><span>Home</span></a>
  <a href="projects.php"><span>Projecten</span></a>
  <a href="about.php"><span>Over mij</span></a>
  <a href="contact.php"><span>Contact</span></a>
  <a href="exchange.php"><span>Contact</span></a>
  <a href="news.php"><span>Contact</span></a>
</nav>
 
  <h1 style="text-align:center; margin-top:18px;">Exchanges</h1>
 
  <div id="exchangesRoot" class="exchangesContainer">
    <div class="loader">Exchanges worden geladen…</div>
  </div>
 
  <!-- Mustache.js -->
  <script src="https://unpkg.com/mustache@4.2.0/mustache.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
 
  <!-- Mustache-template -->
  <script id="exchange-template" type="x-tmpl-mustache">
    {{#exchanges}}
      <div class="exchangeCard">
        <div class="exchangeHeader">
          <div class="exchangeName">{{name}}</div>
          <div class="exchangeRank">#{{trust_score_rank}}</div>
        </div>
        <div class="exchangeVolume">Volume (24h): ${{volume_24h_btc}} BTC</div>
        <div class="exchangeLink"><a href="{{url}}" target="_blank" rel="noopener noreferrer">{{url}}</a></div>
      </div>
    {{/exchanges}}
  </script>
 
  <script src="assets/main.js"></script>
</body>
</html>
 