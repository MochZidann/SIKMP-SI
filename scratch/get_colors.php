<?php
function checkImage($path) {
    if (!file_exists($path)) {
        return "File not found: $path";
    }
    $info = getimagesize($path);
    $mime = $info['mime'] ?? 'unknown';
    
    $im = null;
    if (str_contains($mime, 'png')) {
        $im = @imagecreatefrompng($path);
    } elseif (str_contains($mime, 'jpeg')) {
        $im = @imagecreatefromjpeg($path);
    } elseif (str_contains($mime, 'webp')) {
        $im = @imagecreatefromwebp($path);
    }
    
    if (!$im) {
        $im = @imagecreatefromwebp($path) ?: (@imagecreatefrompng($path) ?: @imagecreatefromjpeg($path));
    }
    
    if (!$im) {
        return "Mime: $mime, GD load failed";
    }
    
    $rgb = imagecolorat($im, 0, 0);
    $colors = imagecolorsforindex($im, $rgb);
    $hex = sprintf('#%02X%02X%02X', $colors['red'], $colors['green'], $colors['blue']);
    $alpha = $colors['alpha'] ?? 0;
    return "Mime: $mime, Color: $hex, Alpha: $alpha (0=opaque, 127=transparent)";
}

echo "sikmp.png: " . checkImage('public/assets/images/sikmp.png') . "\n";
echo "sikmp_red.png: " . checkImage('public/assets/images/sikmp_red.png') . "\n";
echo "sikmp_white.png: " . checkImage('public/assets/images/sikmp_white.png') . "\n";
echo "logo_struk.png: " . checkImage('public/assets/images/logo_struk.png') . "\n";
