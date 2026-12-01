<?php
// PaletteCraft - generate a palette in a chosen harmony (AJAX endpoint)
header('Content-Type: application/json');

function hsl_to_hex($h, $s, $l) {
    $h = fmod($h, 360) / 360;
    $s = max(0, min(1, $s));
    $l = max(0, min(1, $l));
    $c = (1 - abs(2 * $l - 1)) * $s;
    $x = $c * (1 - abs(fmod($h * 6, 2) - 1));
    $m = $l - $c / 2;
    if ($h < 1/6) { [$r, $g, $b] = [$c, $x, 0]; }
    elseif ($h < 2/6) { [$r, $g, $b] = [$x, $c, 0]; }
    elseif ($h < 3/6) { [$r, $g, $b] = [0, $c, $x]; }
    elseif ($h < 4/6) { [$r, $g, $b] = [0, $x, $c]; }
    elseif ($h < 5/6) { [$r, $g, $b] = [$x, 0, $c]; }
    else { [$r, $g, $b] = [$c, 0, $x]; }
    return sprintf('#%02X%02X%02X',
        round(($r + $m) * 255), round(($g + $m) * 255), round(($b + $m) * 255));
}

$harmony = $_GET['harmony'] ?? 'random';
$locked = isset($_GET['locked']) ? json_decode($_GET['locked'], true) : [];
if (!is_array($locked)) $locked = [];

$baseHue = rand(0, 359);
$baseSat = rand(55, 85) / 100;
$baseLight = rand(45, 60) / 100;

$hues = [];
switch ($harmony) {
    case 'analogous':
        $hues = [$baseHue - 30, $baseHue - 15, $baseHue, $baseHue + 15, $baseHue + 30];
        break;
    case 'complementary':
        $hues = [$baseHue, $baseHue + 180, $baseHue + 20, $baseHue + 160, $baseHue + 200];
        break;
    case 'triadic':
        $hues = [$baseHue, $baseHue + 120, $baseHue + 240, $baseHue + 60, $baseHue + 180];
        break;
    case 'mono':
        $hues = [$baseHue, $baseHue, $baseHue, $baseHue, $baseHue];
        break;
    default:
        $hues = [rand(0, 359), rand(0, 359), rand(0, 359), rand(0, 359), rand(0, 359)];
}

$colors = [];
for ($i = 0; $i < 5; $i++) {
    if (isset($locked[$i]) && $locked[$i]) {
        $colors[] = $locked[$i];
        continue;
    }
    if ($harmony === 'mono') {
        $colors[] = hsl_to_hex($hues[$i], $baseSat, 0.25 + $i * 0.12);
    } elseif ($harmony === 'random') {
        $colors[] = hsl_to_hex($hues[$i], rand(55, 85) / 100, rand(40, 65) / 100);
    } else {
        $colors[] = hsl_to_hex($hues[$i], $baseSat, $baseLight + (($i % 2) ? 0.12 : -0.08));
    }
}

echo json_encode(['harmony' => $harmony, 'colors' => $colors]);
