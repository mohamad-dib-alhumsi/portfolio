<?php
// projects.php
require __DIR__ . '/inc/config.php';

$stmt = $pdo->query("SELECT * FROM projects ORDER BY project_date DESC");
$projects = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM skills ORDER BY sort_order ASC");
$skills = $stmt->fetchAll();
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Projects - Portfolio</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header container">
  <h1>Projects</h1>
  <nav class="nav">
  <a href="index.php"><span>Home</span></a>
  <a href="projects.php"><span>Projecten</span></a>
  <a href="about.php"><span>Over mij</span></a>
  <a href="contact.php"><span>Contact</span></a>
</nav>
</header>

<main class="container">
  <section>
    <h3>Skills</h3>
    <ul class="skills">
      <?php foreach($skills as $s): ?>
        <li><?=htmlspecialchars($s['name'])?> <span class="muted">(<?=htmlspecialchars($s['level'])?>)</span></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section>
    <h3>Alle projecten</h3>
    <div class="grid projects">
      <?php foreach($projects as $p): ?>
      <article class="card">
        <img src="<?=htmlspecialchars($p['image_path'])?>" alt="">
        <h4><?=htmlspecialchars($p['title'])?></h4>
        <p class="muted"><?=htmlspecialchars($p['project_date'])?></p>
        <p><?=htmlspecialchars($p['short_desc'])?></p>
        <p><a href="project.php?id=<?=urlencode($p['id'])?>">Lees meer</a></p>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<footer class="site-footer container">
  <p>© <?=date('Y')?></p>
</footer>

<script src="assets/main.js"></script>
</body>
</html>
