<?php 
$img=imagecreate(500,500); 
$bgcolor=imagecolorallocate($img,32, 178, 170); 
$fontcolor=imagecolorallocate($img,255, 105, 180); 
imagestring($img,12,150, 120,"Advanced java",$fontcolor); 
imagestring($img, 3, 150, 140, "Mobile application development", $fontcolor);
imagestring($img, 9, 150, 100, "Operating system", $fontcolor);
imagestring($img, 12, 150, 80, "Data structure", $fontcolor);
imagestring($img, 16, 150, 60, "Javascript", $fontcolor);    
header("Content-Type:image/png"); 
imagepng($img); 
imagedestroy($img);
?>
