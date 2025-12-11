<?php
function hello(){
    echo"HELLO BCA 4th";
}
hello();

echo"<pre>";

echo"Function with parameters";
function hello_user($name){
    echo"Hello $name";
}
hello_user("ram");
$user="Ram";
hello_user($user);
echo"<pre>";
echo"Add";
echo"\n";
function add($a,$b){
    echo $a+$b;
}
add(2,3);
echo"<pre>";
echo"Divide";
echo"\n";
function div($a,$b){
    echo $a/$b;
}
div(b:2,a:4);
echo"<pre>";
function hello_na($name,$age){
    echo"hello $name your age is $age";
}
hello_na(age:20,name:"Ram");
echo"<pre>";
echo"Function with return statement";
echo"<pre>";
function can_vote($age){
if($age>=18){
    return true;
}
else{
    return false;
}
}

if(can_vote(19)){
    echo"Welcome to booth\t";
}
if(can_vote(19)){
    echo"Give your nails to  print";
}
?>