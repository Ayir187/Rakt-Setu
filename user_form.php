<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'user') {
    header('Location: index.php');
    exit;
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Blood</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #70100d; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 15px; width: 550px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .logo { font-size: 40px; text-align: center; margin-bottom: 5px; }
        h1 { color: #cc0000; text-align: center; margin-bottom: 5px; }
        .tagline { color: #888; text-align: center; margin-bottom: 20px; font-size: 14px; }
        label { font-size: 14px; color: #555; margin-bottom: 4px; display: block; }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #ddd; border-radius: 8px; font-size: 15px; }
        input:focus, select:focus { border-color: #cc0000; outline: none; }
        .btn { width: 100%; padding: 12px; background: #cc0000; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 5px; }
        .btn:hover { background: #aa0000; }
        .results { margin-top: 20px; }
        .result-card { background: #fff3f3; border: 1px solid #ffcccc; border-radius: 8px; padding: 15px; margin-bottom: 10px; }
        .result-card h3 { color: #cc0000; margin-bottom: 5px; }
        .result-card p { color: #555; font-size: 14px; }
        .no-result { color: #888; text-align: center; margin-top: 15px; }
        .logout { display: block; text-align: center; margin-top: 15px; color: #cc0000; text-decoration: none; font-size: 14px; }
        .success-msg { background: #f0fff0; border: 1px solid #90EE90; border-radius: 8px; padding: 10px; margin-bottom: 15px; color: green; font-size: 13px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🩸</div>
        <h1>Find Blood Donor</h1>
        <p class="tagline">Search for available donors in your city</p>
        <form method="POST">
            <label>Blood Group Needed</label>
            <select name="blood_group" required>
                <option value="">-- Select Blood Group --</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>
            <label>City</label>
            <input type="text" name="city" placeholder="Enter your city" required />
            <label>Patient Name</label>
            <input type="text" name="patient_name" placeholder="Enter patient name" required />
            <label>Urgency Level</label>
            <select name="urgency_level" required>
                <option value="">-- Select Urgency --</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>
            <button class="btn" type="submit">Search Donors</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $blood_group = $_POST['blood_group'];
            $city = $_POST['city'];
            $patient_name = $_POST['patient_name'];
            $urgency_level = $_POST['urgency_level'];

            // Save request to database
            $request_id = rand(1000, 9999);
            $req_sql = "INSERT INTO Request (request_id, patient_name, blood_group, city, urgency_level) VALUES ('$request_id', '$patient_name', '$blood_group', '$city', '$urgency_level')";
            mysqli_query($conn, $req_sql);

            // Find matching donors
            $result = mysqli_query($conn, "SELECT * FROM Donor WHERE blood_group='$blood_group' AND city='$city'");

            echo '<div class="results">';

            if (mysqli_num_rows($result) > 0) {
                echo '<div class="success-msg">✅ Request saved! Matching donors found:</div>';
                echo '<h3 style="color:#cc0000; margin-bottom:10px;">Available Donors:</h3>';

                while ($row = mysqli_fetch_assoc($result)) {
                    // Save match to Match table
                    $donor_id = $row['donor_id'];
                    $match_sql = "INSERT INTO `Match` (donor_id, request_id, date) VALUES ('$donor_id', '$request_id', CURDATE())";
                    mysqli_query($conn, $match_sql);

                    echo "<div class='result-card'>
                        <h3>{$row['name']}</h3>
                        <p>Blood Group: {$row['blood_group']} | City: {$row['city']}</p>
                        <p>Contact: {$row['contact']}</p>
                    </div>";
                }
            } else {
                echo '<div class="success-msg">✅ Request saved! No donors found currently.</div>';
                echo '<p class="no-result">No donors found for this blood group in your city.</p>';
            }
            echo '</div>';
        }
        ?>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>