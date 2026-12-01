<?php
require_once 'config.php';
$palettes = get_palettes($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Library - PaletteCraft</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold" href="index.php"><span class="logo-dot"></span> PaletteCraft</a>
    <div class="d-flex align-items-center gap-3">
      <a href="index.php" class="nav-link text-white">Studio</a>
      <div class="user-chip"><span class="avatar">HK</span> Hammad Khan</div>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h4 class="mb-1">My Library</h4>
  <p class="text-muted"><?php echo count($palettes); ?> saved palettes. Click any color to copy its HEX code.</p>
  <div class="row g-3">
    <?php foreach ($palettes as $p): ?>
    <div class="col-md-4">
      <div class="card palette-card">
        <div class="mini-strip">
          <?php foreach ($p['colors'] as $hex): ?>
          <div class="mini-swatch copyable" style="background: <?php echo $hex; ?>" data-hex="<?php echo $hex; ?>" title="<?php echo $hex; ?>"></div>
          <?php endforeach; ?>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <strong><?php echo htmlspecialchars($p['name']); ?></strong>
            <a href="delete_palette.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this palette?')">Delete</a>
          </div>
          <div class="text-muted small mt-1"><?php echo implode(' ', $p['colors']); ?></div>
          <div class="mt-2">
            <span class="badge bg-danger-subtle text-danger">&#10084; <?php echo $p['likes']; ?> likes</span>
            <span class="badge bg-secondary-subtle text-secondary">&#128203; <?php echo $p['copies']; ?> copies</span>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="text-center text-muted py-3 small">PaletteCraft &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP, MySQL</footer>
<div class="toast-copy" id="copyToast">Copied to clipboard</div>
<script src="assets/js/script.js"></script>
</body>
</html>
