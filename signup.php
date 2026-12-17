<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #70100d; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 15px; width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); text-align: center; }
        .logo { font-size: 50px; margin-bottom: 10px; }
        h1 { color: #cc0000; margin-bottom: 5px; }
        .tagline { color: #888; margin-bottom: 20px; font-size: 14px; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; border: 2px solid #ddd; border-radius: 8px; font-size: 15px; }
        input:focus, select:focus { border-color: #cc0000; outline: none; }
        .btn { width: 100%; padding: 12px; background: #cc0000; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn:hover { background: #aa0000; }
        .switch { margin-top: 15px; color: #888; font-size: 14px; }
        .switch a { color: #cc0000; text-decoration: none; font-weight: bold; }
        .error { color: red; font-size: 14px; margin-top: 10px; }
        .success { color: green; font-size: 14px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🩸</div>
        <h1>Create Account</h1>
        <p class="tagline">Join us and save lives</p>
        <?php
        include 'db.php';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];
            $check = mysqli_query($conn, "SELECT * FROM Users WHERE email='$email'");
            if (mysqli_num_rows($check) > 0) {
                echo '<div class="error">Email already registered!</div>';
            } else {
                $sql = "INSERT INTO Users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
                if (mysqli_query($conn, $sql)) {
                    echo '<div class="success">Account created! <a href="index.php">Login here</a></div>';
                } else {
                    echo '<div class="error">Something went wrong!</div>';
                }
            }
        }
        ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required />
            <input type="email" name="email" placeholder="Email Address" required />
            <input type="password" name="password" placeholder="Password" required />
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="donor">Donor</option>
                <option value="user">User (Find Blood)</option>
            </select>
            <button class="btn" type="submit">Sign Up</button>
        </form>
        <div class="switch">Already have an account? <a href="index.php">Login</a></div>
    </div>
</body>
</html>