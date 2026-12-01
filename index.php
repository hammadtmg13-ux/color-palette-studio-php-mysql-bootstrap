<?php
require_once 'config.php';
$palettes = get_palettes($pdo);
$totalLikes = array_sum(array_column($palettes, 'likes'));
$totalCopies = array_sum(array_column($palettes, 'copies'));
$current = $palettes[0]['colors'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PaletteCraft - Color Palette Studio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold" href="index.php"><span class="logo-dot"></span> PaletteCraft</a>
    <div class="d-flex align-items-center gap-3">
      <a href="palettes.php" class="nav-link text-white">My Library</a>
      <div class="user-chip"><span class="avatar">HK</span> Hammad Khan</div>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statGenerated">48</div><div class="stat-label">Palettes generated</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statCopied"><?php echo $totalCopies; ?></div><div class="stat-label">Colors copied</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?php echo count($palettes); ?></div><div class="stat-label">Palettes saved</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $totalLikes; ?></div><div class="stat-label">Total likes</div></div></div>
  </div>

  <div class="card studio-card mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Palette Studio</h5>
        <div class="btn-group harmony-group" role="group">
          <button class="btn btn-sm harmony-btn active" data-harmony="random">Random</button>
          <button class="btn btn-sm harmony-btn" data-harmony="analogous">Analogous</button>
          <button class="btn btn-sm harmony-btn" data-harmony="complementary">Complementary</button>
          <button class="btn btn-sm harmony-btn" data-harmony="triadic">Triadic</button>
          <button class="btn btn-sm harmony-btn" data-harmony="mono">Monochrome</button>
        </div>
      </div>

      <div class="palette-strip" id="paletteStrip">
        <?php foreach ($current as $i => $hex): ?>
        <div class="color-swatch" style="background: <?php echo $hex; ?>" data-hex="<?php echo $hex; ?>">
          <button class="lock-btn" data-index="<?php echo $i; ?>" title="Lock this color">&#128275;</button>
          <span class="hex-label"><?php echo $hex; ?></span>
          <span class="copy-hint">Click to copy</span>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-3">
        <button class="btn btn-generate" id="generateBtn">&#127942; Generate Palette</button>
        <button class="btn btn-outline-light" id="exportBtn">Export CSS</button>
        <button class="btn btn-outline-light" id="gradientBtn">Gradient Preview</button>
        <span class="ms-auto align-self-center text-muted small">Press <kbd>Space</kbd> to generate &middot; Click a color to copy its HEX</span>
      </div>

      <div class="gradient-preview mt-3 d-none" id="gradientPreview"></div>
      <pre class="css-export mt-3 d-none" id="cssExport"></pre>

      <form class="row g-2 mt-3" id="saveForm" method="post" action="save_palette.php">
        <div class="col-md-6">
          <input type="text" class="form-control" name="name" id="paletteName" placeholder="Name this palette, e.g. Sunset Glow" required>
        </div>
        <input type="hidden" name="colors" id="paletteColors" value='<?php echo json_encode($current); ?>'>
        <div class="col-md-3">
          <button type="submit" class="btn btn-save w-100">Save to Library</button>
        </div>
        <div class="col-md-3">
          <span class="text-success small" id="saveMsg"></span>
        </div>
      </form>
    </div>
  </div>

  <h5 class="mb-3">Saved Palettes</h5>
  <div class="row g-3" id="savedGrid">
    <?php foreach ($palettes as $p): ?>
    <div class="col-md-4">
      <div class="card palette-card">
        <div class="mini-strip">
          <?php foreach ($p['colors'] as $hex): ?>
          <div class="mini-swatch" style="background: <?php echo $hex; ?>" title="<?php echo $hex; ?>"></div>
          <?php endforeach; ?>
        </div>
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <strong><?php echo htmlspecialchars($p['name']); ?></strong>
            <div class="text-muted small"><?php echo implode(' ', $p['colors']); ?></div>
          </div>
          <div class="text-end">
            <span class="badge bg-danger-subtle text-danger">&#10084; <?php echo $p['likes']; ?></span>
            <span class="badge bg-secondary-subtle text-secondary">&#128203; <?php echo $p['copies']; ?></span>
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
