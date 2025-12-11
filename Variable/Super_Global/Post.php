<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
//collect value of input field
$username = $_POST['username'];
if(empty($username)){
    echo"username is empty";
    }
    else{
        echo $username;
    } 
}
?>