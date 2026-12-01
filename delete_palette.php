<?php
// PaletteCraft - delete a saved palette
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0 && $pdo) {
    try {
        $stmt = $pdo->prepare('DELETE FROM palettes WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Demo mode: nothing to delete on disk.
    }
}

header('Location: palettes.php');
exit;
