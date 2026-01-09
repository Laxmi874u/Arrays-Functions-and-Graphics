<?php
function numword($string)
{
$str = trim($string);
while (substr_count($str, " ") > 0)
{
$str = str_replace(" ", " ", $str);
}
return substr_count($str, " ")+1;
}
$str = "Guess the Number of Words";
echo "The String is : ";
echo ($str)."<br>"."<br>";
echo "And the Number of Words present in the String are : ";
$len =numword($str);
echo $len;
?>