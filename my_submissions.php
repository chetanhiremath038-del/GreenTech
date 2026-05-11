<?php
session_start();
include 'config/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM ewaste_submissions WHERE user_id='$user_id' ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Submissions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>My E-Waste Submissions</h1>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="card">

            <h3><?php echo $row['item_name']; ?></h3>

            <p>
                <b>Category:</b>
                <?php echo $row['category']; ?>
            </p>

            <p>
                <b>Condition:</b>
                <?php echo $row['condition_item']; ?>
            </p>

            <p>
                <b>Address:</b>
                <?php echo $row['address']; ?>
            </p>

            <p>
                <b>Points:</b>
                <?php echo $row['points']; ?>
            </p>

            <p>
                <b>Date:</b>
                <?php echo $row['created_at']; ?>
            </p>

        </div>

        <br>

    <?php } ?>

</div>

</body>
</html>