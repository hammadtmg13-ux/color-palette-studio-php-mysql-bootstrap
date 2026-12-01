-- PaletteCraft - Color Palette Studio
-- MySQL database schema

CREATE DATABASE IF NOT EXISTS palettecraft CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE palettecraft;

CREATE TABLE IF NOT EXISTS palettes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    colors JSON NOT NULL,
    likes INT NOT NULL DEFAULT 0,
    copies INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample palettes (demo data)
INSERT INTO palettes (name, colors, likes, copies) VALUES
('Sunset Glow', '["#FF6B6B", "#FFA94D", "#FFD43B", "#FF8787", "#E8590C"]', 42, 128),
('Ocean Depth', '["#0B7285", "#15AABF", "#3BC9DB", "#99E9F2", "#083344"]', 38, 104),
('Forest Calm', '["#2B8A3E", "#40C057", "#69DB7C", "#B2F2BB", "#14532D"]', 31, 87),
('Berry Pop', '["#862E9C", "#DA77F2", "#E599F7", "#F3D9FA", "#5F3DC4"]', 29, 76),
('Golden Hour', '["#F08C00", "#FAB005", "#FFD43B", "#FFF3BF", "#A16207"]', 26, 69),
('Midnight Neon', '["#1A1B4B", "#3B5BFD", "#748FFC", "#9775FA", "#DA77F2"]', 24, 63);
