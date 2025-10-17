<?php
session_start();

$captcha_code = '';
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
for ($i = 0; $i < 6; $i++) {
    $captcha_code .= $chars[rand(0, strlen($chars) - 1)];
}

$_SESSION['captcha'] = $captcha_code;

// Generate image
$image = imagecreatetruecolor(120, 40);
$bg_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 0, 0, 0);
$line_color = imagecolorallocate($image, 64, 64, 64);

imagefilledrectangle($image, 0, 0, 120, 40, $bg_color);
imageline($image, 0, rand(0, 40), 120, rand(0, 40), $line_color);

// Write text
$font = __DIR__ . '/arial.ttf'; // Make sure you have a font file
if (file_exists($font)) {
    imagettftext($image, 20, 0, 15, 30, $text_color, $font, $captcha_code);
} else {
    imagestring($image, 5, 20, 10, $captcha_code, $text_color);
}

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>