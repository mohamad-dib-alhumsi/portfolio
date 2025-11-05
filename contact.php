<?php
require __DIR__ . '/inc/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Vul je naam in.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Ongeldig emailadres.';
    if ($message === '') $errors[] = 'Typ een bericht.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $success = true;
    }
}
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact - Portfolio</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header container">
  <h1>Contact</h1>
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
  <?php if ($success): ?>
    <div class="notice success">Bedankt — je bericht is ontvangen.</div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="notice error">
      <ul>
        <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="contact.php" class="contact-form">
    <label>Naam<input type="text" name="name" required></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Bericht<textarea name="message" rows="6" required></textarea></label>
    <button type="submit">Verstuur</button>
  </form>
</main>

<footer class="site-footer container">
  <p>© <?=date('Y')?></p>
</footer>
</body>
</html>
