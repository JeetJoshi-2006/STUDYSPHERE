<?php
session_start();

header('Content-Type: image/png');

// If CAPTCHA code is not set, generate a default one
if (!isset($_SESSION['captcha_code'])) {
    $_SESSION['captcha_code'] = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
}

$code = $_SESSION['captcha_code'];

$image = imagecreatetruecolor(120, 40);

// Colors
$bg = imagecolorallocate($image, 255, 248, 238);
$fg = imagecolorallocate($image, 106, 76, 45);
$noise_color = imagecolorallocate($image, 200, 200, 200);

imagefilledrectangle($image, 0, 0, 120, 40, $bg);

// Add random dots for noise
for ($i = 0; $i < 100; $i++) {
    imagesetpixel($image, rand(0, 120), rand(0, 40), $noise_color);
}

// Add text
$font_size = 20;
$font_file = __DIR__ . '/arial.ttf'; // ensure you have this font in your project
imagettftext($image, $font_size, rand(-5,5), 10, 30, $fg, $font_file, $code);

// Output image
imagepng($image);
imagedestroy($image);
