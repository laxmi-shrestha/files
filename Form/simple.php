<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    echo"POST method used<br>";

$search=$_POST['search'];
$password=$_POST['password'];


}
echo "Script is running";
?>
<h1>Search form</h1>
<form method='POST'>
    search:<input type="text" name="search" id="search"><br>
     password: <input type="password" name="password" id="password"><br>
    <input type="reset" value="clear">
    <input type="submit" value="search">
</form> 
