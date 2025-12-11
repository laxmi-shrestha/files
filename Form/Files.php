<?php
echo"<pre>";
print_r($_FILES);
echo"</pre>";
?>
<form method="POST" enctype="multipart/form-data">
    file:<input type="file" name="profile_pic" id=""><br> 
    file:<input type="file" name="profile_pic1" id=""><br> 
    <input type="submit" value="upload">
