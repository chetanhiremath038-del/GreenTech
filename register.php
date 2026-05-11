<?php

include 'config/db.php';

$message = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Password Hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Image Upload
    $imageName = $_FILES['profile_image']['name'];
    $tempName = $_FILES['profile_image']['tmp_name'];

    $folder = "profile_uploads/" . $imageName;

    move_uploaded_file($tempName, $folder);

    // Check Email
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($result) > 0) {

        $message = "Email already exists";

    } else {

        // Insert User
        $sql = "INSERT INTO users
        (name, email, password, profile_image)

        VALUES

        ('$name', '$email', '$hashedPassword', '$imageName')";

        if (mysqli_query($conn, $sql)) {

            $message = "Registration Successful";

        } else {

            $message = "Registration Failed";

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>User Registration</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Profile Image</label>

        <input type="file"
               name="profile_image"
               required>

        <input type="text"
               name="name"
               placeholder="Enter Name"
               required>

        <input type="email"
               name="email"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <p><?php echo $message; ?></p>

    <p>
        Already have account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>