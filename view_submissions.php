<?php
$conn = new mysqli("localhost", "root", "", "ecorebuild");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM ewaste_submissions";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Submissions</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td{
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th{
            background: green;
            color: white;
        }

        h2{
            text-align: center;
        }
    </style>
</head>

<body>

<h2>E-Waste Submissions</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Item Name</th>
        <th>Category</th>
        <th>Condition</th>
        <th>Address</th>
        <th>Points</th>
        <th>Image</th>
    </tr>

<?php

if ($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {

        echo "<tr>

                <td>".$row['id']."</td>

                <td>".$row['item_name']."</td>

                <td>".$row['category']."</td>

                <td>".$row['condition_item']."</td>

                <td>".$row['address']."</td>

                <td>".$row['points']."</td>

                <td>
                    <img src='uploads/".$row['image']."' width='100'>
                </td>

              </tr>";
    }

} else {

    echo "<tr>
            <td colspan='7'>No submissions found</td>
          </tr>";
}

?>

</table>
</body>
</html>