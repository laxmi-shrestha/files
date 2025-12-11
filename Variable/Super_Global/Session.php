<?php
$a=566;
$b=200;
function sum(){
    $GLOBALS['c'] =     $GLOBALS['a']   +  $GLOBALS['b'] ;
}
sum();
echo"sum of 566 and 200 is: ".$c;
?>

<?php
print_r($_REQUEST);
?>

<?php
session_start();
$_SESSION['username']='admin';
print_r($_SESSION);
?>

<?php
setcookie('name','scripting language',time()+7*24*60*60);
print_r($_COOKIE);
?>

<?php
print_r($_SERVER);
