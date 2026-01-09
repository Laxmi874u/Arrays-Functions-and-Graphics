<?php
$string = "String has Pre-Defined Functions ";
$str="string HAS Pre-defined fUnctions";
echo 'The String is : '.($string)."<br>".'<br>';
echo "<b><h2>1.strlen()</h2></b>";
echo "Length of the string is : ". strlen($string)."<br>"."<br>";
echo "<hr>";

echo "<b><h2>2.str_word_count()</h2></b>";
echo "The Number of Words in the String are : ". str_word_count($string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>3.strrev()</h2></b>";
echo "The Result after Revresing the string is : ". strrev($string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>4.str_replace()</h2></b>";
echo "The Result after Replacing Word \"Pre-Defined\" from the string by \"Built-in\" is : ". Str_replace("Pre-Defined","Built-in",$string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>5.ucwords()</h2></b>";
echo "The Result after Converting the First Alphabet of Every Word into Uppercase of the string is : ". Ucwords($string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>6.Strtoupper()</h2></b>";
echo "The Result after Converting All Alphabets to Uppercase of the string is : ". Strtoupper($string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>7.Strtolower()</h2></b>";
echo "The Result after Converting All Alphabet to Lowercase of the string is : ". Strtolower($string)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>8.str_repeat()</h2></b>";
echo "The Result after Repeating the String is : ".str_repeat($string,3)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>9.strcmp()</h2></b>";
echo "The Result after Comparing the String to\"string HAS Pre-defined fUnctions\" is : ".strcmp($string,$str)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>10.ucfirst()</h2></b>";
echo "Convert first letter of a string to uppercase:".ucfirst($str)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>11.strpos()</h2></b>";
echo "The Result after positioning the string is:".strpos("hii",$str)."<br>".'<br>';
echo "<hr>";

echo "<b><h2>12.ltrim() & rtrim</h2></b>";
echo "Below are the Example of ltrim() and rtrim() :"."<br>";
echo "<pre>";
echo ltrim(" Left White Space is Deleted ");
echo "<br>"."<br>";
echo rtrim("      Right White Space is Deleted ");
echo "</pre>";
?>
