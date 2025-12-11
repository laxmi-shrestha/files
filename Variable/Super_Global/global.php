<?php

$a= 75;
$b= 45;

function sum(){
    $GLOBALS['c'] = $GLOBALS['a'] + $GLOBALS['b'] ;
}
sum();
echo $c;
echo"hello";
// function hello(){
//     $c="Excuse";
//     $d="me";
//     echo "$c-$d!";
// }
//     hello();


    // function hello(){
    //     $GLOBALS['name']="Laxmi";
       
    //     echo  $GLOBALS['name'];
    // }
    function hello(){
    $GLOBALS['name'] = "Laxmi";
    echo $GLOBALS['name'];
}
hello();
?>