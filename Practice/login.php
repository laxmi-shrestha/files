<?php
if($_SERVER['REQUEST_METHOD']='POST'){
    if(isset($_POST['Login_btn']))
    {
        echo"Login Button clicked";
        $username=$_POST['username'];
        $password=$_POST['password'];
       
    }
    }
    ?>
    <h1>Login Form</h1>
    <Form method="POST">
        username:<input type="text" name="username" id="username"><br>
        password:<input type="password" name="password" id="password"><br>

        <input type="reset" value="clear">
        <input type="submit" name="Login_btn" value="Login">
        <br>

        
        <a href="reset.php" class="forgot-link">Forgot Password? Reset </a>
</form>
