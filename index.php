<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
            text-align: center;
        }

        .container {
            border: 2px solid #ddd;
            padding: 40px;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 10px;
            color: #000;
        }

        p {
            margin: 5px 0 15px 0;
            color: #444;
        }

        button {
            margin: 10px;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn {
            background: #87CEEB;
        }
        .login-btn:hover {
            background: #5fb8e3;
            transform: scale(1.05);
        }

        .register-btn {
            background: #99FF99;
        }
        .register-btn:hover {
            background: #6ce96c;
            transform: scale(1.05);
        }

        button a {
            color: black;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
    <div class="container">
        <h1>Welcome. Start your session.</h1>
        <p>Access your profile and keep things moving.</p>
        <p>Sign in or create an account to manage everything.</p>

        <button class="login-btn"><a href="login.php">Login</a></button>
        <button class="register-btn"><a href="register.php">Register</a></button>
    </div>

</body>
</html>
