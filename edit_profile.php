<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include 'config/db.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $bio = $_POST['bio'];

    $sql = "UPDATE users SET
            name='$name',
            phone='$phone',
            bio='$bio'
            WHERE id='$user_id'";

    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Profile</title>

    <link rel="stylesheet" href="style.css">

    <style>
        textarea{
            width:100%;
            padding:10px;
            margin-top:10px;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Edit Profile</h2>

    <form method="POST">

        <input type="text"
               name="name"
               placeholder="Enter Name"
               required>

        <input type="text"
               name="phone"
               placeholder="Phone Number">

        <textarea name="bio"
                  placeholder="Write Bio"></textarea>

        <button type="submit" name="update">
            Update Profile
        </button>

    </form>

</div>

</body>
</html>