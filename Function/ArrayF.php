<?php
$arr=[1,2,3,4,5,6,7,8];
$new_array=array_slice($arr,1,3);

//var_dump($arr);
//var_dump($new_array);
echo"<pre>";
//removing items                                                                
 array_slice($arr,1,3);
 print_r($arr);

//Adding items
 array_splice($arr,1,0,["ram","shyam","Hari"]);
 print_r($arr);

//removing items and adding items at same time.
array_splice($arr,2,3,["ra","yam","ari"]);
 print_r($arr);

 $n_a=array_slice($arr,-5,3);
 print_r($n_a);
?>