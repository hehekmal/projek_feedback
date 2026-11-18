<html>
<?php
session_start();
include("connect.php");
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = mysqli_query($connect, "select * from user where username='$username' and password='$password'");
    $checkr = mysqli_num_rows($check);
    if ($checkr > 0) {
        header("location: daftar-feedback.php");
    }
}
?>

<head>
    <link rel="stylesheet" href="form-style.css" type="text/css">
    <style type="text/css">
        body {
            min-height: 100vh;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background: linear-gradient(to bottom, white, lime);
            background-attachment: fixed;
            padding: 48px 20px 64px;
        }
    </style>
</head>

<body>
    <h1>Login</h1>
    <p style="text-align: center; font-size: 10px; padding-bottom: 20px;">Hanya petugas yang dapat login</p>
    <form action="login.php" method="post">
        <div class="field">
            <label for="username" style="color: black;">Username</label>
            <input class="inp" type="text" name="username" placeholder="username">
        </div>
        <div class="field">
            <label for="password" style="color: black;">Password</label>
            <input class="inp" type="password" name="password" placeholder="password">
        </div>
        <input type="submit" class="submit">
    </form>
</body>

</html>