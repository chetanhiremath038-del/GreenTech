<?php

session_start();

include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['submit'])) {

    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $condition_item = $_POST['condition_item'];
    $address = $_POST['address'];

    // Image Upload
    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    $folder = "uploads/" . $imageName;

    move_uploaded_file($tempName, $folder);

    // Reward Points
    $points = 10;

    // Insert Query
    $sql = "INSERT INTO ewaste_submissions
    (user_id, item_name, category, condition_item, address, points, image)

    VALUES

    ('$user_id', '$item_name', '$category', '$condition_item', '$address', '$points', '$imageName')";

    // Execute Query
    mysqli_query($conn, $sql);

    echo "<script>alert('E-Waste Submitted Successfully');</script>";
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Submit E-Waste</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>Submit E-Waste</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Upload Image</label>

        <input type="file" name="image" required>

        <input type="text"
               name="item_name"
               placeholder="Item Name"
               required>

        <input type="text"
               name="category"
               placeholder="Category"
               required>

        <input type="text"
               name="condition_item"
               placeholder="Condition"
               required>

        <textarea
            name="address"
            placeholder="Pickup Address"
            required></textarea>

        <button type="submit" name="submit">
            Submit Waste
        </button>

    </form>

</div>

</body>
</html>