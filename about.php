<?php
require __DIR__ . '/inc/config.php';
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>About - <?=htmlspecialchars($profile['full_name'])?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header container">
  <h1>About</h1>
  <nav class="nav">
  <a href="index.php"><span>Home</span></a>
  <a href="projects.php"><span>Projecten</span></a>
  <a href="about.php"><span>Over mij</span></a>
  <a href="contact.php"><span>Contact</span></a>
  <a href="exchange.php"><span>Contact</span></a>
  <a href="news.php"><span>Contact</span></a>
</nav>
</header>

<main class="container">
  <section>
    <h2>Opleiding</h2>
    <p>School: Teraa — laatste jaar (mbo niveau ICT Software Development)</p>
  </section>

  <section>
    <h2>Werkervaring / Stage</h2>
    <p>Stage gedaan: veel ervaring met Python en testapplicaties (o.a. coffeemachine-tester). Op school gewerkt aan webprojecten en admin panels.</p>
  </section>
</main>

<footer class="site-footer container">
  <p>© <?=date('Y')?></p>
</footer>
</body>
</html>
