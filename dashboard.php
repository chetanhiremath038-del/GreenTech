<?php
session_start();

include 'config/db.php';

/* =========================
   CHECK ADMIN LOGIN
========================= */

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* =========================
   GET ADMIN DATA
========================= */

$admin_id = $_SESSION['admin_id'];

$admin_query = mysqli_query(
$conn,
"SELECT * FROM admins WHERE id='$admin_id'"
);

if(mysqli_num_rows($admin_query) > 0){

    $admin = mysqli_fetch_assoc($admin_query);

} else {

    $admin = [
        'name' => 'Admin',
        'profile_image' => ''
    ];
}

/* =========================
   TOTAL USERS
========================= */

$user_query = mysqli_query(
$conn,
"SELECT * FROM users"
);

$total_users = mysqli_num_rows($user_query);

/* =========================
   TOTAL SUBMISSIONS
========================= */

$submission_query = mysqli_query(
$conn,
"SELECT * FROM ewaste_submissions"
);

$total_submissions = mysqli_num_rows($submission_query);

/* =========================
   TOTAL REWARD POINTS
========================= */

$points_query = mysqli_query(
$conn,
"SELECT SUM(points) AS total_points
FROM ewaste_submissions"
);

$points_data = mysqli_fetch_assoc($points_query);

$total_points = $points_data['total_points'];

if($total_points == NULL){
    $total_points = 0;
}

/* =========================
   TOTAL MOBILE CATEGORY
========================= */

$mobile_query = mysqli_query(
$conn,
"SELECT * FROM ewaste_submissions
WHERE category='mobile'"
);

$total_mobile = mysqli_num_rows($mobile_query);

/* =========================
   TOTAL EARBUDS CATEGORY
========================= */

$earbuds_query = mysqli_query(
$conn,
"SELECT * FROM ewaste_submissions
WHERE category='earbuds'"
);

$total_earbuds = mysqli_num_rows($earbuds_query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <style>

        body{
            margin:0;
            padding:0;
            font-family:Arial;
            background:#e9e9e9;
        }

        .main-container{
            width:100%;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            gap:40px;
            padding:40px;
            flex-wrap:wrap;
        }

        /* LEFT PANEL */

        .container{
            width:350px;
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0px 0px 10px #ccc;
        }

        /* PROFILE IMAGE */

        .profile-image{
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            display:block;
            margin:auto;
            border:5px solid green;
        }

        /* PROFILE PLACEHOLDER */

        .profile-placeholder{
            width:120px;
            height:120px;
            border-radius:50%;
            background:green;
            color:white;
            font-size:40px;
            font-weight:bold;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            border:5px solid darkgreen;
        }

        /* WELCOME */

        .welcome{
            text-align:center;
            margin-top:20px;
            color:#222;
        }

        hr{
            margin-top:20px;
            margin-bottom:20px;
        }

        h3{
            margin-top:25px;
            color:#222;
        }

        /* BUTTONS */

        button{
            width:100%;
            padding:14px;
            border:none;
            background:green;
            color:white;
            font-size:16px;
            border-radius:8px;
            cursor:pointer;
            margin-top:15px;
        }

        button:hover{
            background:darkgreen;
        }

        /* RIGHT DASHBOARD */

        .dashboard{
            display:grid;
            grid-template-columns:repeat(2,250px);
            gap:30px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:20px;
            text-align:center;
            box-shadow:0px 0px 10px #ccc;
        }

        .card h2{
            color:green;
            margin-bottom:20px;
        }

        .card p{
            font-size:40px;
            font-weight:bold;
            color:#222;
        }

        /* MOBILE */

        @media(max-width:900px){

            .dashboard{
                grid-template-columns:1fr;
            }

            .container{
                width:90%;
            }

        }

    </style>

</head>

<body>

<div class="main-container">

    <!-- LEFT SIDE -->

    <div class="container">

        <!-- PROFILE -->

        <?php if(!empty($admin['profile_image'])){ ?>

            <img
            src="profile_uploads/<?php echo $admin['profile_image']; ?>"
            class="profile-image">

        <?php } else { ?>

            <div class="profile-placeholder">

                <?php

                echo strtoupper(
                    substr(
                        isset($admin['name'])
                        ? $admin['name']
                        : 'AD',
                        0,
                        2
                    )
                );

                ?>

            </div>

        <?php } ?>

        <!-- ADMIN NAME -->

        <h1 class="welcome">

            Welcome,
            <?php echo isset($admin['name']) ? $admin['name'] : 'Admin'; ?>

        </h1>

        <hr>

        <!-- STATS -->

        <h3>
            Total Users:
            <?php echo $total_users; ?>
        </h3>

        <h3>
            Total E-Waste Submissions:
            <?php echo $total_submissions; ?>
        </h3>

        <h3>
            Total Reward Points:
            <?php echo $total_points; ?>
        </h3>

        <!-- BUTTONS -->

        <a href="view_submissions.php">
            <button>
                View Submissions
            </button>
        </a>

        <a href="submit_waste.php">
            <button>
                Submit New Waste
            </button>
        </a>

        <a href="logout.php">
            <button>
                Logout
            </button>
        </a>

    </div>

    <!-- RIGHT SIDE -->

    <div class="dashboard">

        <div class="card">
            <h2>Total Users</h2>
            <p><?php echo $total_users; ?></p>
        </div>

        <div class="card">
            <h2>Total Submissions</h2>
            <p><?php echo $total_submissions; ?></p>
        </div>

        <div class="card">
            <h2>Total Reward Points</h2>
            <p><?php echo $total_points; ?></p>
        </div>

        <div class="card">
            <h2>Total Mobiles</h2>
            <p><?php echo $total_mobile; ?></p>
        </div>

        <div class="card">
            <h2>Total Earbuds</h2>
            <p><?php echo $total_earbuds; ?></p>
        </div>

    </div>

</div>

</body>
</html>