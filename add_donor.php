<?php
include 'db.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);
$donor_id = $data['donor_id'];
$name = $data['name'];
$age = $data['age'];
$weight = $data['weight'];
$blood_group = $data['blood_group'];
$city = $data['city'];
$contact = $data['contact'];
$sql = "INSERT INTO Donor (donor_id, name, age, weight, blood_group, city, contact) VALUES ('$donor_id', '$name', '$age', '$weight', '$blood_group', '$city', '$contact')";
if (mysqli_query($conn, $sql)) {
    $result = mysqli_query($conn, "SELECT request_id FROM Request WHERE blood_group='$blood_group' AND city='$city'");
    while ($row = mysqli_fetch_assoc($result)) {
        $request_id = $row['request_id'];
        mysqli_query($conn, "INSERT INTO `Match` (donor_id, request_id, date) VALUES ('$donor_id', '$request_id', CURDATE())");
    }
    echo json_encode(["message" => "Donor added!"]);
} else {
    echo json_encode(["error" => mysqli_error($conn)]);
}
?>