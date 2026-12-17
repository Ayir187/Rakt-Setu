<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'donor') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #70100d; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 15px; width: 550px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .logo { font-size: 40px; text-align: center; margin-bottom: 5px; }
        h1 { color: #cc0000; text-align: center; margin-bottom: 5px; }
        .tagline { color: #888; text-align: center; margin-bottom: 20px; font-size: 14px; }
        .eligibility { background: #fff3f3; border: 1px solid #ffcccc; border-radius: 8px; padding: 10px 15px; margin-bottom: 20px; font-size: 13px; color: #cc0000; }
        label { font-size: 14px; color: #555; margin-bottom: 4px; display: block; }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #ddd; border-radius: 8px; font-size: 15px; }
        input:focus, select:focus { border-color: #cc0000; outline: none; }
        .btn { width: 100%; padding: 12px; background: #cc0000; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 5px; }
        .btn:hover { background: #aa0000; }
        .error { color: red; font-size: 13px; margin-top: -10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🩸</div>
        <h1>Donor Registration</h1>
        <p class="tagline">Fill in your details to register as a blood donor</p>
        <div class="eligibility">⚠️ Eligibility Criteria: Age must be 18 years or above and Weight must be 45kg or above.</div>
        <label>Full Name</label>
        <input type="text" id="name" placeholder="Enter your full name" required />
        <label>Age</label>
        <input type="number" id="age" placeholder="Enter your age (18+)" oninput="checkAge()" required />
        <div class="error" id="age_error"></div>
        <label>Weight (kg)</label>
        <input type="number" id="weight" placeholder="Enter your weight (45kg+)" oninput="checkWeight()" required />
        <div class="error" id="weight_error"></div>
        <label>Blood Group</label>
        <select id="blood_group">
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
        <input type="text" id="city" placeholder="Enter your city" required />
        <label>Contact Number</label>
        <input type="tel" id="contact" placeholder="Enter your contact number" required />
        <button class="btn" onclick="submitForm()">Register as Donor</button>
    </div>
    <script>
        function checkAge() {
            const age = document.getElementById('age').value;
            document.getElementById('age_error').innerText = (age && age < 18) ? 'Age must be 18 or above!' : '';
        }
        function checkWeight() {
            const weight = document.getElementById('weight').value;
            document.getElementById('weight_error').innerText = (weight && weight < 45) ? 'Weight must be 45kg or above!' : '';
        }
        function submitForm() {
            const name = document.getElementById('name').value;
            const age = document.getElementById('age').value;
            const weight = document.getElementById('weight').value;
            const blood_group = document.getElementById('blood_group').value;
            const city = document.getElementById('city').value;
            const contact = document.getElementById('contact').value;
            if (age < 18 || weight < 45) { alert('You do not meet the eligibility criteria!'); return; }
            if (!name || !blood_group || !city || !contact) { alert('Please fill all fields!'); return; }
            const donor_id = Math.floor(Math.random() * 10000);
            fetch('add_donor.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ donor_id, name, age, weight, blood_group, city, contact })
            })
            .then(res => res.json())
            .then(data => {
                window.location.href = `certificate.php?name=${name}&blood_group=${blood_group}&city=${city}`;
            })
            .catch(err => alert('Error submitting form!'));
        }
    </script>
</body>
</html>