# PaletteCraft - Color Palette Studio

A simple color palette generator and library built with HTML, CSS, JavaScript, Bootstrap, MySQL and PHP.

## Features

- Generate harmonious color palettes: Random, Analogous, Complementary, Triadic and Monochrome
- Lock individual colors and regenerate the rest
- Click any color to copy its HEX code
- Save palettes to MySQL and browse them in My Library
- Export any palette as CSS variables
- Live gradient preview from the current palette
- Dashboard stats: palettes generated, colors copied, palettes saved, total likes
- Press Space to generate a new palette

## Tech Stack

- HTML, CSS, JavaScript, Bootstrap 5
- PHP with PDO for safe database queries
- MySQL for saved palettes

## Setup

1. Import `database.sql` into MySQL to create the `palettecraft` database and the `palettes` table with sample data.
2. Update the database credentials in `config.php` if needed.
3. Serve the project with PHP (`php -S localhost:8000`) or place it in your web server root.
4. Open `index.php` in your browser.

## Files

- `index.php` - Palette Studio dashboard
- `palettes.php` - Saved palettes library
- `generate.php` - AJAX palette generator (harmony engine)
- `save_palette.php` - Save a palette to MySQL
- `delete_palette.php` - Delete a saved palette
- `config.php` - PDO database connection and sample data
- `database.sql` - Database schema and sample palettes
- `assets/css/style.css` - Studio styling
- `assets/js/script.js` - Generator, lock, copy, export and gradient logic

Built by Hammad Khan.
