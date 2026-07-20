<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Extrême Nettoyage 19') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDesc ?? "Entreprise de nettoyage professionnel et nettoyage extrême à Agadir.") ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= htmlspecialchars(APP_URL . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'Extrême Nettoyage 19') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc ?? '') ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/assets/images/logo/logo.jpeg">

  <link rel="icon" href="/assets/images/logo1.png">
 <link rel="stylesheet" href="/assets/css/main.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/main.css') ?>">
<?php if (!empty($extraCss)): foreach ($extraCss as $css): ?>
<link rel="stylesheet" href="<?= htmlspecialchars($css) ?>?v=<?= filemtime(__DIR__ . '/../../../public' . $css) ?>">
  <?php endforeach; endif; ?>
</head>
<body>

  <?php require __DIR__ . '/../partials/header.php'; ?>

  <main>
    <?php if (!empty($_SESSION['flash']['success'])): ?>
      <div class="alert alert-success container">
        <?= htmlspecialchars($_SESSION['flash']['success']) ?>
        <?php unset($_SESSION['flash']['success']); ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash']['error'])): ?>
      <div class="alert alert-error container">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
        <?php unset($_SESSION['flash']['error']); ?>
      </div>
    <?php endif; ?>
    <?= $content ?>
  </main>

  <?php require __DIR__ . '/../partials/footer.php'; ?>
  <?php require __DIR__ . '/../partials/floating-buttons.php'; ?>

  <script src="/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../../../public/assets/js/main.js') ?>"></script>
  <?php if (!empty($extraJs)): foreach ($extraJs as $js): ?>
  <script src="<?= htmlspecialchars($js) ?>"></script>
  <?php endforeach; endif; ?>
</body>
</html>
