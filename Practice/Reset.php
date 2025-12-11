
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['reset_btn'])) {
        echo "Reset Button Clicked<br>";
        $Username = $_POST['Username'];
        echo "Username";

        header("Location: ResetPas.php?username=" . urlencode($username));
        exit();

        
    }
}
?>

<body>
    <h1>Reset Password</h1>
    <form method="POST">
        Username: <input type="text" name="Username" id="Username"><br>

        <input type="submit" name="reset_btn" value="Reset">
        <input type="reset" value="Clear">

        <br><br>
        <a href="login.php">Did you remember me? Login here</a>
    </form>
</body>