login.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: #FFFFFF;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background: white;
        width: 600px;
        padding: 50px;
        border-radius: 14px;
        box-shadow: 0 0 15px rgba(0,0,0,0.15);
        text-align: center;
    }

    h2 {
        margin-bottom: 30px;
        font-size: 28px;
    }

    input[type="text"], input[type="password"] {
        width: 90%;
        padding: 16px;
        margin: 14px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 18px;
    }

    button {
        width: 90%;
        padding: 16px;
        background: #87CEEB;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
        margin-top: 15px;
    }

    button:hover {
        background: #5fb8e3;
    }

    .register-link {
        margin-top: 20px;
        font-size: 16px;
    }

    .message {
        color: red;
        font-size: 16px;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>
    <?php 
    session_start();
    require "user.php";
    $user = new User();
    $message = "";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $username = $_POST["username"];
        $password = $_POST["password"];

        $message = $user->login($username, $password);

        if($message == "Login Successful"){
            $_SESSION["username"] = $username;
            header("Location: dashboard.php");
        }
    }
    ?>

    <div class="container">
        <h2>Login</h2>

        <?php if($message != "" && $message != "Login Successful"): ?>
        <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" placeholder="Enter Username" name="username" required>
            <input type="password" placeholder="Enter Password" name="password" required>
            <button type="submit">Login</button>
        </form>

        <div class="register-link">
            Don’t have an account? <a href="register.php">Register</a>
        </div>
    </div>

</body>
</html>