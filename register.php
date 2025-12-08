register.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: #e8e8e8;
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
        background: #99FF99;
        color: black;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
        margin-top: 15px;
        font-weight: bold;
    }

    button:hover {
        background: #6ce96c;
    }

    .login-link {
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
    require "user.php";
    $user = new User();
    $message = "";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $username = $_POST["username"];
        $password = $_POST["password"];
        
        $message = $user->register($username, $password);
    }
    ?>

    <div class="container">
        <h2>Register</h2>

        <?php if($message != ""): ?>
        <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="text" placeholder="Enter Username" name="username" required>
            <input type="password" placeholder="Enter Password" name="password" required>
            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

</body>
</html>