<?php
echo"<h3><b> 1.Compact function</b></h3>";
$var1="JAVA";
$var2="ADVANCE JAVA";
$var3="compact"("var1","var2");
print_r($var3);
echo"<br>";
echo"<br>";
echo"<hr>";

echo"<h3><b>2.Implode Function</b></h3>";
$course[0]="<br>Electrical Enginnering";
$course[1]="<br>Information Technology";
$course[2]="<br>Computer Enginnering";
$text=implode(",",$course);
echo$text;
echo"<hr>";

echo"<h3><b>3.Explode Function</b></h3>";
$str="PHP:welcome to PHP Language";
print_r(explode(",",$str));
echo"<hr>";

echo"<h3><b> 4.Flip Function</b> </h3>";
$a=array("if"=>"Information Technology","Co"=>"Computer Enginnering");
$result=array_flip($a);
print_r($result);
echo"<hr>";

echo"<h3><b>5.Unique Function</b> </h3>";
$a=array("a"=>"red","b"=>"green","c"=>"red");
print_r(array_unique($a));
echo"<hr>";


echo"<h3><b>6.Intersect Function</b> </h3>";
$array1 = array("a" => "4", "7", "1");
$array2 = array("b" => "7", "3", "1");
$result = array_intersect($array1, $array2);
print_r($result);
echo"<hr>";


echo"<h3><b>7.Chunk Function</b> </h3>";
$input_array = array('a', 'b', 'c', 'd', 'e');
print_r(array_chunk($input_array, 2));
echo "<br>";
print_r(array_chunk($input_array, 2, true));
echo"<hr>";


echo"<h3><b>8.Combine Function</b> </h3>";
$array1 = array("a", "b", "c", "d");
$array2 = array("10", "39", "45", "49");
print_r(array_combine($array1, $array2));
echo"<hr>";


echo"<h3><b>9.merge Function</b> </h3>";
$array1 = array(4, 6, 12, 18);
$array2 = array("a"=>"Madhu", "b"=>"Appu", "c"=>"Tanu");
$result = array_merge($array1, $array2);
print_r($result);
echo"<hr>";


echo"<h3><b>10.Pop Function</b> </h3>";
$alphabets = array("a"=>"apple", "b"=>"ball", "c"=>"cat", "d"=>"dog");
echo array_pop($alphabets);
print_r($alphabets);
echo"<hr>";


echo"<h3><b>11.search Function</b> </h3>";
$season=array("summer","winter","spring","autumn");    
$reverseseason=array_reverse($season);  
foreach( $reverseseason as $s )    
{    
  echo "$s<br />";    
}    
echo"<hr>";


echo"<h3><b>12.reverse Function</b> </h3>";
$season=array("summer","winter","spring","autumn");    
$reverseseason=array_reverse($season);  
foreach( $reverseseason as $s )    
{    
  echo "$s<br />";    
}    
echo"<hr>";


echo"<h3><b>13.push function</b> </h3>";
$stack = array("orange", "banana");
array_push($stack, "apple", "raspberry");
print_r($stack);
echo"<hr>";


echo"<h3><b>14.shift function</b> </h3>";
$stack = array("orange", "banana", "apple", "raspberry");
$fruit = array_shift($stack);
print_r($stack);
echo"<hr>";


echo"<h3><b>15.unshift function</b> </h3>";
$queue = [
    "orange",
    "banana"
];

array_unshift($queue, "apple", "raspberry");
var_dump($queue);
echo"<hr>";

echo"<h3><b>16.Slice function</b> </h3>";
$array = array("ram", "krishna", "Sairaj", "Rutuja", "Raj");
print_r(array_slice($array, 1, 3, true));
echo"<hr>"; 

echo"<h3><b>17.Key_exists function</b> </h3>";
$search_array = array('first' => 1, 'second' => 4);
if (array_key_exists('first', $search_array))
{
echo "The 'first' element is in the array";
}
echo"<hr>";

echo"<h3><b>18.Calculate Minimum & Maximumfrom array function</b> </h3>";
$arr=Array(7,36,5,48,28,49,91,3,42,45);
echo "Minimum is:".min($arr);
echo "<br>";
echo "Maximum is:".max($arr);
echo"<hr>";

echo"<h3><b>19.shuffle function</b> </h3>";
$x=Array("A","S","R","M","K");
shuffle($x);
print_r($x);
echo"<hr>";

echo"<h3><b>20.Calculating the difference between 2 arrays function</b> </h3>";
$a1=array("a"=>"red","b"=>"green","c"=>"blue","d"=>"yellow");
$a2=array("e"=>"red","f"=>"green","g"=>"blue");
$result=array_diff($a1,$a2);
print_r($result);
echo"<hr>";

echo"<h3><b>21.Array_count_values function</b> </h3>";
$a=array("Siya","Rutu","1","Siya","Rutu","Rushi","1");
print_r(array_count_values($a));
echo"<hr>";

echo"<h3><b>22.Array_change _key_case function</b> </h3>";
$age=array("Rutuja"=>"19","Sairaj"=>"20","Siya"=>"45");
print_r(array_change_key_case($age,CASE_UPPER));
echo"<hr>";

echo"<h3><b>23.sort function</b> </h3>";
$colors=array("Pink","Red","Black");
sort($colors);
$clength=count($colors);
for($x=0;$x<$clength;$x++)
  {
  echo $colors[$x];
  echo "<br>";
  }
?>
</body>
</html>
