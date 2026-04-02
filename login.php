<?php
session_start();
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Connect to database
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get and sanitize input
        $input_username = trim($_POST['username']);
        $input_password = $_POST['password'];

        // SECURE QUERY - Use prepared statement
        $sql = "SELECT * FROM user WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $input_username);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password using password_verify for hashed passwords
        if ($result && password_verify($input_password, $result['password'])) {
            // Login successful
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $input_username;
            $_SESSION['user_id'] = $result['id'];

            // IMMEDIATE REDIRECT - No HTML output before this
            header("Location: admin_menu.php");
            exit();
        } else {
            $error_message = "Username or password is incorrect";
        }
    }
    catch(Exception $e) {
        $error_message = "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Process</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .message-card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 500px;
            animation: zoomIn 0.5s ease-out;
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .error-icon {
            color: #dc3545;
            font-size: 4rem;
            margin-bottom: 20px;
            animation: shake 0.5s ease-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <?php if (isset($error_message)): ?>
        <div class="message-card">
            <i class="fas fa-times-circle error-icon"></i>
            <h2>Login Failed</h2>
            <p><?php echo htmlspecialchars($error_message); ?></p>
            <a href="admin_login.html" class="btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Try Again
            </a>
        </div>
    <?php else: ?>
        <div class="message-card">
            <i class="fas fa-exclamation-triangle error-icon"></i>
            <h2>Invalid Access</h2>
            <p>Please use the login form.</p>
            <a href="admin_login.html" class="btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Go to Login
            </a>
        </div>
    <?php endif; ?>
</body>
</html>