<?php
// index.php
require __DIR__ . '/inc/config.php';

// profiel
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

// nieuwste 3 projecten
$stmt = $pdo->query("SELECT * FROM projects ORDER BY project_date DESC LIMIT 3");
$projects = $stmt->fetchAll();
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($profile['full_name'] ?? 'Portfolio')?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><?=htmlspecialchars($profile['full_name'])?></h1>
    <p class="title"><?=htmlspecialchars($profile['title'])?></p>
    
    <nav class="nav">
  <a href="index.php"><span>Home</span></a>
  <a href="projects.php"><span>Projecten</span></a>
  <a href="about.php"><span>Over mij</span></a>
  <a href="contact.php"><span>Contact</span></a>
  <a href="exchange.php"><span>Contact</span></a>
  <a href="news.php"><span>Contact</span></a>
</nav>

  </div>
</header>

<main class="container">
  <section class="hero">
    <img class="profile-photo" src="<?=htmlspecialchars($profile['photo_path'])?>" alt="Profielfoto">
    <div class="hero-text">
      <h2>Hoi, ik ben <?=htmlspecialchars(explode(' ', $profile['full_name'])[0])?> </h2>
      <p><?=htmlspecialchars($profile['long_bio'])?></p>
      <p><strong>Email:</strong> <a href="mailto:<?=htmlspecialchars($profile['email'])?>"><?=htmlspecialchars($profile['email'])?></a></p>
      <p class="short-bio"><?=htmlspecialchars($profile['short_bio'])?></p>
<p><a class="btn" href="files/mohamad-cv.pdf" download>Download CV</a></p>
    </div>
  </section>

  <section>
    <h3>Recente projecten</h3>
    <div class="grid projects">
      <?php foreach($projects as $p): ?>
        <article class="card">
          <img src="<?=htmlspecialchars($p['image_path'])?>" alt="<?=htmlspecialchars($p['title'])?>">
          <h4><?=htmlspecialchars($p['title'])?></h4>
          <p class="muted"><?=htmlspecialchars($p['project_date'])?></p>
          <p><?=htmlspecialchars($p['short_desc'])?></p>
          <p><em><?=htmlspecialchars($p['tech'])?></em></p>
          <p><a href="project.php?id=<?=urlencode($p['id'])?>">Lees meer</a></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="container">
    <p>© <?=date('Y')?> <?=htmlspecialchars($profile['full_name'])?> — Webdeveloper</p>
  </div>
</footer>

<script src="assets/main.js"></script>
</body>
</html>
