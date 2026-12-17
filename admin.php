<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

// Delete donor
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Donor WHERE donor_id='$id'");
    header('Location: admin.php');
    exit;
}

$donors = mysqli_query($conn, "SELECT * FROM Donor");
$users = mysqli_query($conn, "SELECT * FROM Users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header {
            background: #70100d;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { font-size: 24px; }
        .logout {
            background: white;
            color: #70100d;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .container { padding: 30px 40px; }
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            flex: 1;
        }
        .stat-box h2 { color: #cc0000; font-size: 40px; }
        .stat-box p { color: #888; margin-top: 5px; }
        h3 { color: #70100d; margin-bottom: 15px; font-size: 20px; }
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background: #70100d;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }
        .delete-btn {
            background: #cc0000;
            color: white;
            padding: 6px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }
        .delete-btn:hover { background: #aa0000; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🩸 Admin Dashboard</h1>
        <a href="logout.php" class="logout">Logout</a>
    </div>
    <div class="container">
        <div class="stats">
            <div class="stat-box">
                <h2><?php echo mysqli_num_rows($donors); ?></h2>
                <p>Total Donors</p>
            </div>
            <div class="stat-box">
                <h2><?php echo mysqli_num_rows($users); ?></h2>
                <p>Registered Users</p>
            </div>
        </div>

        <h3>All Donors</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Weight</th>
                <th>Blood Group</th>
                <th>City</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
            <?php
            mysqli_data_seek($donors, 0);
            while ($row = mysqli_fetch_assoc($donors)) {
                echo "<tr>
                    <td>{$row['donor_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['weight']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['city']}</td>
                    <td>{$row['contact']}</td>
                    <td><a href='admin.php?delete={$row['donor_id']}' class='delete-btn' onclick='return confirm(\"Delete this donor?\")'>Delete</a></td>
                </tr>";
            }
            ?>
        </table>

        <h3>Registered Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($users)) {
                echo "<tr>
                    <td>{$row['user_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['role']}</td>
                </tr>";
            }
            ?>
        </table>
        <h3>Matches</h3>
        <table>
        <tr>
        <th>Donor</th>
        <th>Patient</th>
        <th>City</th>
        <th>Blood</th>
        </tr>

        <?php
        $matches = mysqli_query($conn,"
        SELECT d.name, r.patient_name, r.city, r.blood_group
        FROM `match` m
        JOIN donor d ON m.donor_id=d.donor_id
        JOIN request r ON m.request_id=r.request_id
        ");

        while($row = mysqli_fetch_assoc($matches)){
        echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['patient_name']}</td>
        <td>{$row['city']}</td>
        <td>{$row['blood_group']}</td>
        </tr>";
        }
        ?>
    </table>
    </div>
</body>
</html>