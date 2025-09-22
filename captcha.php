<?php
session_start();
// Create a simple CAPTCHA image using PHP GD
$width = 160;
$height = 50;
$image = imagecreatetruecolor($width, $height);
// colors
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$gray = imagecolorallocate($image, 200, 200, 200);
imagefilledrectangle($image, 0, 0, $width, $height, $white);
// generate random code (avoid ambiguous chars)
$chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
$code = '';
for ($i = 0; $i < 6; $i++) $code .= $chars[rand(0, strlen($chars)-1)];
$_SESSION['captcha_text'] = $code;
// add noisy lines
for ($i = 0; $i < 6; $i++) {
    imageline($image, rand(0,$width), rand(0,$height), rand(0,$width), rand(0,$height), $gray);
}
// add random dots
for ($i = 0; $i < 200; $i++) {
    imagesetpixel($image, rand(0,$width), rand(0,$height), $gray);
}
// draw the characters (using built-in font)
$font_size = 5; // built-in font 1-5
$x = 10;
for ($i = 0; $i < strlen($code); $i++) {
    $y = rand(6, 18);
    imagestring($image, $font_size, $x, $y, $code[$i], $black);
    $x += 22;
}
// output
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
