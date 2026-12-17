<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM Donor");

while($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " - " . $row['blood_group'] . "<br>";
}
?>