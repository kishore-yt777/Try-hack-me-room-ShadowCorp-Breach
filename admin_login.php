
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "dev_admin", "password123", "shadowcorp");

$message = "";

if(isset($_POST['username']) && isset($_POST['password'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(md5($pass) == $row['password']){
            header("Location: admin.php");
            exit();
        } else {
            $message = "Invalid admin credentials";
        }
    } else {
        $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ShadowCorp Admin Access</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            text-align: center;
            margin-top: 100px;
        }
        .login-box {
            background: white;
            width: 380px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.12);
        }
        input, button {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            font-size: 15px;
        }
        button {
            background: #1f6feb;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }
        button:hover {
            background: #1557b0;
        }
        h2 {
            margin-bottom: 10px;
        }
        p {
            color: gray;
            font-size: 14px;
        }
        .msg {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }
        .flag-note {
            margin-top: 15px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>ShadowCorp Admin Access</h2>
        <p>Restricted access for administrators only</p>

        <form method="POST">
            <input name="username" placeholder="Admin username" required>
            <input name="password" type="password" placeholder="Admin password" required>
            <button>Login</button>
        </form>

        <?php if(!empty($message)) echo "<div class='msg'>$message</div>"; ?>

        <div class="flag-note">
            Authorized access only. Security monitoring enabled.
        </div>
    </div>
</body>
</html>
