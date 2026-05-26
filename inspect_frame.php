<?php
$file = 'public/uploads/frames/1779735874_2d497121c5b5d6f7edf1.png';
if (!file_exists($file)) {
    // try the other one
    $file = 'public/uploads/frames/1779716965_5ef82a0112976a5d780e.png';
}
if (!file_exists($file)) {
    die("Frame file not found.");
}

$im = imagecreatefrompng($file);
$w = imagesx($im);
$h = imagesy($im);

echo "Dimensions: {$w}x{$h}\n";

// Count alpha channels and print some color samples
$transparent = 0;
$colors = [];
for ($y = 0; $y < $h; $y += 10) {
    for ($x = 0; $x < $w; $x += 10) {
        $rgb = imagecolorat($im, $x, $y);
        $colors_info = imagecolorsforindex($im, $rgb);
        $a = $colors_info['alpha'];
        if ($a > 110) { // GD alpha is 0 (opaque) to 127 (transparent)
            $transparent++;
        }
        $r = $colors_info['red'];
        $g = $colors_info['green'];
        $b = $colors_info['blue'];
        $hex = sprintf("#%02x%02x%02x", $r, $g, $b);
        $colors[$hex] = ($colors[$hex] ?? 0) + 1;
    }
}

echo "Sample pixels count with high transparency (alpha > 110): {$transparent}\n";
echo "Top unique colors sampled:\n";
arsort($colors);
$i = 0;
foreach ($colors as $hex => $count) {
    echo "  {$hex}: {$count}\n";
    if (++$i >= 15) break;
}
