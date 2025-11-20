<?php
// Eenvoudige index.php voor de PHP-site
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PHP Site</title>
  <link rel="stylesheet" href="w3/w3.css">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="w3-container">
  <header class="w3-bar w3-blue">
    <h1 class="w3-bar-item">PHP Site</h1>
  </header>
  <main>
    <p>Welkom! Dit is een basis PHP-site.</p>
    <?php echo "<p>Vandaag is " . date('d-m-Y') . "</p>"; ?>
  </main>
  <script src="js/script.js"></script>
</body>
</html>
