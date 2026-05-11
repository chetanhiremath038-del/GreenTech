<?php
session_start();

include 'config/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $admin = mysqli_fetch_assoc($result);

        // STORE ADMIN SESSION
        $_SESSION['admin_id'] = $admin['id'];

        header("Location: admin.php");
        exit();

    } else {

        echo "<script>alert('Invalid Admin Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Admin Login</h1>

    <form method="POST">

        <input
        type="email"
        name="email"
        placeholder="Admin Email"
        required>

        <br><br>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <br><br>

        <button
        type="submit"
        name="login">

        Login

        </button>

    </form>

</div>

</body>
</html>