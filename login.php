<?php
session_start();
include 'db_connect.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #000, #764ba2);
            overflow: hidden;
        }

        /* Glassmorphism container */
        .login-container {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            color: #fff;
            text-align: center;
            transition: all 0.3s ease;
        }

        .login-container:hover {
            box-shadow: 0 10px 40px 0 rgba(31, 38, 135, 0.6);
            border-color: rgba(255, 255, 255, 0.3);
        }

        h2 {
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 1.2px;
            color: #ffffff;
            text-shadow: 0 0 5px rgba(255,255,255,0.6);
        }

        /* Input wrapper */
        .input-wrapper {
            position: relative;
            margin-bottom: 20px;
            width: 100%;
            text-align: left;
        }

        /* Icon style */
        .input-wrapper svg {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            pointer-events: none;
        }

        /* Input styles */
        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px; /* left padding to fit icon */
            border-radius: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-size: 1rem;
            outline: none;
            box-shadow: inset 2px 2px 5px rgba(255,255,255,0.7),
                        inset -2px -2px 5px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .input-wrapper input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .input-wrapper input:focus {
            background: rgba(255, 255, 255, 0.4);
            box-shadow: inset 2px 2px 8px rgba(255,255,255,0.9),
                        inset -2px -2px 8px rgba(0,0,0,0.3);
        }

        .message {
            color: #ff6b6b;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1rem;
            text-shadow: 0 0 3px rgba(255,107,107,0.9);
        }

        .register-link {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #f0f0f0;
            user-select: none;
        }

        .register-link a {
            color: #a3bffa;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #e0e7ff;
            text-decoration: underline;
        }

        form button {
            width: 100%;
            padding: 14px 0;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(255,255,255,0.2);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            text-shadow: 0 0 5px rgba(255,255,255,0.8);
        }

        form button:hover {
            background: rgba(255, 255, 255, 0.45);
            box-shadow: 0 6px 20px rgba(255,255,255,0.4);
        }

        @media screen and (max-width: 500px) {
            .login-container {
                padding: 30px 20px;
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>User Login</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#000000">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <input type="text" id="username" name="username" placeholder="Enter username" required>
        </div>

        <div class="input-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#000000">
                <path d="M12 17a2 2 0 0 0 2-2v-3a2 2 0 0 0-4 0v3a2 2 0 0 0 2 2zm6-8v7h-12v-7h12zm-6-7c-2.76 0-5 2.24-5 5v3h10v-3c0-2.76-2.24-5-5-5z"/>
            </svg>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="register-link">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

</body>
</html>
