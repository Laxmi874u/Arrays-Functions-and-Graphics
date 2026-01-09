<?php
echo "<h3><b> 1. User Defined Function</b></h3>";
function printMessage()
{
echo "Hello, How are you?";
}
printMessage();
echo "<hr>";

echo "<h3><b> 2. Function with argument/parameter</b></h3>";
function addFunction($num1, $num2) 
{
$sum = $num1 + $num2;
echo "Sum of the two numbers is : $sum";
}
addFunction(10, 20);
echo "<hr>";

echo "<h3><b> 3.Anonymous Functio</b></h3>";
$var = function ($x) 
{
return pow($x,3);
}; 
echo "cube of 3 = " . $var(3);
echo "<hr>";

echo "<h3><b> 4.Anonymous function as callback</b></h3>";
$arr = [10,3,70,21,54];
usort ($arr, function ($x , $y) 
{
return $x > $y;
}
);
foreach ($arr as $x)
{
echo $x . "\n";
echo "<br>";
}
echo "<hr>";

echo "<h3><b> 5.Anonymous function as closure</b></h3>";
$message = 'Hi';
$say = function () use ($message) 
{
echo $message;
};
$say();
?>
<?php
$max=300;
$percent=function ($marks) use ($max)
{
return $marks*100/$max;
};
echo "marks=285 percentage=". $percent(285);
echo "<hr>";
?>
