<?php
// project.php
require __DIR__ . '/inc/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    http_response_code(404);
    echo "Project niet gevonden.";
    exit;
}
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($project['title'])?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header container">
  <h1><?=htmlspecialchars($project['title'])?></h1>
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
  <article class="project-detail">
    <img src="<?=htmlspecialchars($project['image_path'])?>" alt="">
    <h2><?=htmlspecialchars($project['title'])?></h2>
    <p class="muted"><?=htmlspecialchars($project['project_date'])?></p>
    <p><?=nl2br(htmlspecialchars($project['long_desc'] ?: $project['short_desc']))?></p>
    <p><strong>Technologieën:</strong> <?=htmlspecialchars($project['tech'])?></p>
  </article>
</main>

<footer class="site-footer container">
  <p>© <?=date('Y')?></p>
</footer>
</body>
</html>
