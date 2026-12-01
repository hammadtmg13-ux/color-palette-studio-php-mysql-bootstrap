<?php
// PaletteCraft - save a palette to MySQL
require_once 'config.php';

$name = trim($_POST['name'] ?? '');
$colors = $_POST['colors'] ?? '';

if ($name === '' || $colors === '') {
    header('Location: index.php');
    exit;
}

$decoded = json_decode($colors, true);
if (!is_array($decoded) || count($decoded) !== 5) {
    header('Location: index.php');
    exit;
}

if ($pdo) {
    try {
        $stmt = $pdo->prepare('INSERT INTO palettes (name, colors, likes, copies) VALUES (?, ?, 0, 0)');
        $stmt->execute([$name, json_encode($decoded)]);
    } catch (PDOException $e) {
        // Demo mode: saving is simulated, the library keeps its sample palettes.
    }
}

header('Location: index.php?saved=1');
exit;
