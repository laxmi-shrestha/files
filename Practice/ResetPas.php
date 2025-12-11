<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['reset_btn'])) {
        echo "Reset Pass Button Clicked<br>";

       
        $Password = $_POST['Password'];
        $Confirm_Password = $_POST['Confirm_Password'];

    
        if ($Password === $Confirm_Password) {
            echo "Passwords match. Reset successful.<br>";
        } else {
            echo "Passwords do not match. Try again.<br>";
        }
    }
}
?>

<body>
    <h1>Reset Password</h1>
    <form method="POST">
       

        <label for="Password">Password:</label><br>
        <input type="Password" name="Password" id="Password"><br>

        <label for="Confirm_Password">Confirm Password:</label><br>
        <input type="Password" name="Confirm_Password" id="Confirm_Password"><br>

        <input type="submit" name="reset_btn" value="Reset Pass">
          <a href="Reset.php"></a>
    </form>
</body>
