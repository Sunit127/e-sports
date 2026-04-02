<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Status</title>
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

        .success-icon {
            color: #28a745;
            font-size: 4rem;
            margin-bottom: 20px;
            animation: bounceIn 1s ease-out;
        }

        .error-icon {
            color: #dc3545;
            font-size: 4rem;
            margin-bottom: 20px;
            animation: shake 0.5s ease-out;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .btn-home {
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

        .btn-home:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <?php
    include 'dbconnect.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Sanitize and validate inputs
            $firstname = htmlspecialchars(trim($_POST['firstname']));
            $surname = htmlspecialchars(trim($_POST['surname']));
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $terms = isset($_POST['terms']) ? 1 : 0;

            // Validation
            if (empty($firstname) || empty($surname) || !$email || $terms == 0) {
                throw new Exception("All fields are required and must be valid.");
            }

            // Prepare and execute insert query
            $sql = "INSERT INTO merchandise (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':firstname', $firstname);
            $stmt->bindParam(':surname', $surname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':terms', $terms);
            $stmt->execute();

            echo '<div class="message-card">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h2>Registration Successful!</h2>
                    <p>Thank you for registering, ' . htmlspecialchars($firstname) . '!</p>
                    <p>We\'ll send merchandise details to: <strong>' . htmlspecialchars($email) . '</strong></p>
                    <a href="index.html" class="btn-home">
                        <i class="fas fa-home me-2"></i>Back to Home
                    </a>
                  </div>';
        }
        catch(PDOException $e) {
            echo '<div class="message-card">
                    <i class="fas fa-times-circle error-icon"></i>
                    <h2>Registration Failed</h2>
                    <p>Error: ' . $e->getMessage() . '</p>
                    <a href="register_form.html" class="btn-home">
                        <i class="fas fa-arrow-left me-2"></i>Try Again
                    </a>
                  </div>';
        }
        catch(Exception $e) {
            echo '<div class="message-card">
                    <i class="fas fa-exclamation-triangle error-icon"></i>
                    <h2>Validation Error</h2>
                    <p>' . $e->getMessage() . '</p>
                    <a href="register_form.html" class="btn-home">
                        <i class="fas fa-arrow-left me-2"></i>Go Back
                    </a>
                  </div>';
        }
    } else {
        echo '<div class="message-card">
                <i class="fas fa-exclamation-triangle error-icon"></i>
                <h2>Invalid Access</h2>
                <p>Please use the registration form.</p>
                <a href="register_form.html" class="btn-home">
                    <i class="fas fa-arrow-left me-2"></i>Go to Form
                </a>
              </div>';
    }
    ?>
</body>
</html>