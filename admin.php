<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("Location: admin-login.php");

}

include 'db.php';

$sql = "SELECT * FROM registrations ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$total = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Panel</title>

    <style>

        body{
            margin:0;
            padding:20px;
            font-family:Arial;
            background:#f4f4f4;
        }

        h1{
            text-align:center;
            color:#243b55;
        }

        .top-bar{

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:20px;
        }

        .logout-btn{

            background:red;

            color:white;

            padding:10px 15px;

            text-decoration:none;

            border-radius:5px;
        }

        .count{
            width:300px;
            margin:20px auto;
            background:#243b55;
            color:white;
            padding:15px;
            text-align:center;
            border-radius:10px;
            font-size:22px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#243b55;
            color:white;
            padding:12px;
        }

        td{
            padding:10px;
            border:1px solid #ccc;
            text-align:center;
        }

        tr:hover{
            background:#f1f1f1;
        }

        .delete-btn{
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

    </style>

</head>

<body>

<div class="top-bar">

    <h1>Career Guidance Admin Panel</h1>

    <a href="logout.php" class="logout-btn">

        Logout

    </a>

</div>

<div class="count">

    Total Registrations: <?php echo $total; ?>

</div>

<table>

<tr>

    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>School</th>
    <th>Group</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['student_name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['school_name']; ?></td>

    <td><?php echo $row['group_name']; ?></td>

    <td><?php echo $row['phone']; ?></td>

    <td><?php echo $row['interested_course']; ?></td>

    <td>

        <a class="delete-btn"
           href="delete.php?id=<?php echo $row['id']; ?>">

           Delete

        </a>

    </td>

</tr>

<?php

}

?>

</table>

</body>
</html>