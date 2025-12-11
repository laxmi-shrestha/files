<?php
if($_SERVER["REQUEST_METHOD"]=="GET"){
//collect value of input field
$username = $_GET['username'];
if(empty($username)){
    echo "username is empty";
    }
    else{
        echo $username;
    } 
}
?>