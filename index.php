<?php
$conn = new mysqli("localhost", "dev_admin", "password123", "shadowcorp");

if(isset($_POST['username'])){
    $user = $_POST['username'];

    $query = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($query);

    if($result){
        while($row = $result->fetch_assoc()){
            echo "User: " . $row['username'] . "<br>";
            echo "Hash: " . $row['password'] . "<br>";
        }
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ShadowCorp Employee Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            text-align: center;
            margin-top: 100px;
        }
        .login-box {
            background: white;
            width: 350px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }
        button {
            background: #1f6feb;
            color: white;
            border: none;
            cursor: pointer;
        }
        h2 {
            margin-bottom: 20px;
        }
        p {
            color: gray;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>ShadowCorp Employee Portal</h2>
        <p>Authorized employees only</p>
        <form method="POST">
            <input name="username" placeholder="Enter username">
            <button>Search</button>
        </form>
    </div>
</body>
</html>
