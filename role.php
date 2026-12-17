<!DOCTYPE html>
<html>
<head>
<title>Select Role</title>
<style>
body {
    font-family: Arial;
    background: #70100d;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    text-align: center;
}
button {
    padding: 15px 30px;
    margin: 10px;
    background: #cc0000;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="container">
    <h2>Who are you?</h2>
    <button onclick="selectRole('donor')">Donor</button>
    <button onclick="selectRole('user')">User</button>
</div>

<script>
function selectRole(role){
    localStorage.setItem('role', role);
    window.location.href = "index.php";
}
</script>

</body>
</html>