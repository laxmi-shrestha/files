<?php
$countries =[
    "np" => "Nepal",
    "in" => "India",
    "ch" => "China",
    "jp" => "Japan"
];
$country='';
if($_SERVER['REQUEST_METHOD']=='POST'){
     $country=$_POST['$country'];
if(key_exists($country,$countries)){
   
        echo " You selected" . $countries [$country] ."<br>";

}else{
    echo"please select a country";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<bod>
    <form action="" method="POST">
        Select your Country:
        <select name="$country">
        <option value="">Select A Country</option>
     <?php
     foreach($countries as $code=>$name){
        echo"<option value='$code'>$name</option>";
     }
       ?>
        </select>
        <input type="submit" value="Submit">
    </form>
    
</body>
</html>