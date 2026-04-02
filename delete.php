<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Participant</title>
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

        .delete-card {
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

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .btn-back {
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

        .btn-back:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <?php
    include 'dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get participant ID from URL
        if (!isset($_GET['id'])) {
            throw new Exception("No participant ID provided.");
        }
        
        $id = intval($_GET['id']);
        
        // First, fetch participant details for confirmation message
        $sql = "SELECT firstname, surname FROM participant WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $participant = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$participant) {
            throw new Exception("Participant not found.");
        }
        
        // Delete the participant
        $sql = "DELETE FROM participant WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo '<div class="delete-card">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h2>Participant Deleted</h2>
                    <p>Successfully deleted: <strong>' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '</strong></p>
                    <p class="text-muted">ID: #' . $id . '</p>
                    <a href="view_participants_edit_delete.php" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Participants
                    </a>
                  </div>';
        } else {
            throw new Exception("Failed to delete participant.");
        }
    }
    catch(PDOException $e) {
        echo '<div class="delete-card">
                <i class="fas fa-times-circle error-icon"></i>
                <h2>Database Error</h2>
                <p>Error: ' . $e->getMessage() . '</p>
                <a href="view_participants_edit_delete.php" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </a>
              </div>';
    }
    catch(Exception $e) {
        echo '<div class="delete-card">
                <i class="fas fa-exclamation-triangle error-icon"></i>
                <h2>Error</h2>
                <p>' . $e->getMessage() . '</p>
                <a href="view_participants_edit_delete.php" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </a>
              </div>';
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto redirect after 3 seconds
        setTimeout(function() {
            window.location.href = 'view_participants_edit_delete.php';
        }, 3000);
    </script>
</body>
</html>