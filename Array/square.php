<?php
echo"without using function <br>";
$numbers=[1,2,3,4,5,6,7,8,9,10];
$table_2=[];
foreach($numbers as $number){
    $table_2[]=2*$number;
}
print_r($table_2);
echo"<pre>";
$square=[];
foreach($numbers as $number){
    $squares[]=$number * $number;
}
print_r($squares);
echo"<pre>";
?>
<?php
echo" using function <br>";
function square($number)
{
    return $number * $number;
}
$numbers=[1,2,3,4,5,6,7,8,9,10];
$squares=[];
foreach($numbers as $number){
    $squares[]=square($number);
}
print_r($squares);
echo"<pre>";
?>
<?php
echo"using Array_map <br>";
$numbers=[1,2,3,4,5,6,7,8,9,10];
$squares=array_map(function($numbers){
    return $numbers * $numbers;
},$numbers);
print_r($squares);
?>
<?php
echo" using arrow_function <br>";
$numbers=[1,2,3,4,5,6,7,8,9,10];
$squares=array_map(fn($number)=>
    $number * $number, $numbers);
    print_r($squares);
?>