<?php
include 'db.php';

$blood = $_GET['blood_group'] ?? '';
$city = $_GET['city'] ?? '';

echo "<h2>Matching Results</h2>";

if($blood && $city){
    $sql = "SELECT d.name, d.contact, r.patient_name
            FROM donor d
            JOIN request r 
            ON d.blood_group = r.blood_group 
            AND d.city = r.city
            WHERE d.blood_group = '$blood' AND d.city = '$city'";

    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)) {
        echo "Donor: ".$row['name']." | Contact: ".$row['contact']." | Patient: ".$row['patient_name']."<br><br>";
    }
} else {
    echo "Please provide blood group and city.";
}
?>