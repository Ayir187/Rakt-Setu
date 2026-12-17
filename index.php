<?php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM Users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] == 'admin') {
            header('Location: admin.php');
        } elseif ($user['role'] == 'user') {
            header('Location: user_form.php');
        } else {
            header('Location: donor_form.php');
        }
        exit;
    } else {
        $error = 'Invalid email or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #70100d; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 15px; width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); text-align: center; }
        .logo { font-size: 50px; margin-bottom: 10px; }
        h1 { color: #cc0000; margin-bottom: 5px; }
        .tagline { color: #888; margin-bottom: 30px; font-size: 14px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 2px solid #ddd; border-radius: 8px; font-size: 15px; }
        input:focus { border-color: #cc0000; outline: none; }
        .btn { width: 100%; padding: 12px; background: #cc0000; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn:hover { background: #aa0000; }
        .switch { margin-top: 15px; color: #888; font-size: 14px; }
        .switch a { color: #cc0000; text-decoration: none; font-weight: bold; }
        .error { color: red; font-size: 14px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🩸</div>
        <h1>Blood Donation System</h1>
        <p class="tagline">Save Lives, Donate Blood</p>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required />
            <input type="password" name="password" placeholder="Password" required />
            <button class="btn" type="submit">Login</button>
        </form>
        <div class="switch">Don't have an account? <a href="signup.php">Sign Up</a></div>
    </div>
</body>
</html>