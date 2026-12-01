<?php
// PaletteCraft - Color Palette Studio
// Database configuration (PDO, MySQL)

define('DB_HOST', 'localhost');
define('DB_NAME', 'palettecraft');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Demo mode: the studio still works with sample palettes when MySQL is not available.
    $pdo = null;
}

// Sample palettes shown when the database is not connected.
function sample_palettes() {
    return [
        ['id' => 1, 'name' => 'Sunset Glow', 'colors' => ['#FF6B6B', '#FFA94D', '#FFD43B', '#FF8787', '#E8590C'], 'likes' => 42, 'copies' => 128],
        ['id' => 2, 'name' => 'Ocean Depth', 'colors' => ['#0B7285', '#15AABF', '#3BC9DB', '#99E9F2', '#083344'], 'likes' => 38, 'copies' => 104],
        ['id' => 3, 'name' => 'Forest Calm', 'colors' => ['#2B8A3E', '#40C057', '#69DB7C', '#B2F2BB', '#14532D'], 'likes' => 31, 'copies' => 87],
        ['id' => 4, 'name' => 'Berry Pop', 'colors' => ['#862E9C', '#DA77F2', '#E599F7', '#F3D9FA', '#5F3DC4'], 'likes' => 29, 'copies' => 76],
        ['id' => 5, 'name' => 'Golden Hour', 'colors' => ['#F08C00', '#FAB005', '#FFD43B', '#FFF3BF', '#A16207'], 'likes' => 26, 'copies' => 69],
        ['id' => 6, 'name' => 'Midnight Neon', 'colors' => ['#1A1B4B', '#3B5BFD', '#748FFC', '#9775FA', '#DA77F2'], 'likes' => 24, 'copies' => 63],
    ];
}

// Fetch saved palettes from MySQL when connected, otherwise sample data.
function get_palettes($pdo) {
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM palettes ORDER BY created_at DESC');
            $rows = $stmt->fetchAll();
            if ($rows) {
                foreach ($rows as &$row) {
                    $row['colors'] = json_decode($row['colors'], true);
                }
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to sample data.
        }
    }
    return sample_palettes();
}
