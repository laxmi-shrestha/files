<?php
echo"<pre>";
$number=[1,2,3,4,5,6,7,8,9,10];
 $even=array_map(function($number){
    if($number%2==0){
        return $number;
    }
 },$number);
 print_r($even);
?>