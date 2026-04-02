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
    <title>Update Participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .edit-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .edit-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .edit-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .edit-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .edit-icon i {
            font-size: 2rem;
            color: white;
        }

        .edit-header h2 {
            color: #667eea;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control:disabled {
            background: #f8f9fa;
            cursor: not-allowed;
        }

        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-update::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-update:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-back {
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 50px;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }

        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .info-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-section h5 {
            color: #667eea;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <a href="view_participants_edit_delete.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Back to Participants
        </a>

        <div class="edit-card">
            <?php
            include 'dbconnect.php';

            try {
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    // UPDATE section
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Get and sanitize inputs
                    $id = intval($_POST['id']);
                    $kills = floatval($_POST['kills']);
                    $deaths = floatval($_POST['deaths']);
                    
                    // Validate inputs
                    if ($kills < 0 || $deaths < 0) {
                        throw new Exception("Kills and deaths must be non-negative numbers.");
                    }
                    
                    if ($kills > 999999 || $deaths > 999999) {
                        throw new Exception("Kills and deaths cannot exceed 999,999.");
                    }
                    
                    // Update query
                    $sql = "UPDATE participant SET kills = :kills, deaths = :deaths WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':kills', $kills);
                    $stmt->bindParam(':deaths', $deaths);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    
                    echo '<div class="success-message">
                            <i class="fas fa-check-circle me-2"></i>
                            Participant scores updated successfully!
                          </div>';
                    
                    // Fetch updated data to display
                    $sql = "SELECT * FROM participant WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                } else {
                    // SELECT section - display form
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Get participant ID from URL
                    if (!isset($_GET['id'])) {
                        throw new Exception("No participant ID provided.");
                    }
                    
                    $id = intval($_GET['id']);
                    
                    // Fetch participant data
                    $sql = "SELECT * FROM participant WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$participant) {
                        throw new Exception("Participant not found.");
                    }
                }
                
                // Display the form
                $firstname = $participant['firstname'];
                $surname = $participant['surname'];
                $kills = $participant['kills'];
                $deaths = $participant['deaths'];
                $id = $participant['id'];
                
                ?>
                
                <div class="edit-header">
                    <div class="edit-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h2>Update Participant Scores</h2>
                    <p class="text-muted">Edit kills and deaths for participant</p>
                </div>

                <div class="info-section">
                    <h5><i class="fas fa-info-circle me-2"></i>Participant Information</h5>
                    <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($firstname . ' ' . $surname); ?></p>
                    <p class="mb-0"><strong>ID:</strong> #<?php echo $id; ?></p>
                </div>

                <form action="edit_participant.php" method="POST">
                    <div class="mb-3">
                        <label for="firstname" class="form-label">
                            <i class="fas fa-user me-2"></i>First Name
                        </label>
                        <input type="text" class="form-control" id="firstname" name="firstname" disabled value="<?php echo htmlspecialchars($firstname); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="surname" class="form-label">
                            <i class="fas fa-user me-2"></i>Surname
                        </label>
                        <input type="text" class="form-control" id="surname" name="surname" disabled value="<?php echo htmlspecialchars($surname); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="kills" class="form-label">
                            <i class="fas fa-crosshairs me-2"></i>Kills
                        </label>
                        <input type="number" class="form-control" id="kills" name="kills" value="<?php echo $kills; ?>" step="0.01" min="0" max="999999" required>
                        <small class="text-muted">Maximum value: 999,999</small>
                    </div>

                    <div class="mb-4">
                        <label for="deaths" class="form-label">
                            <i class="fas fa-skull me-2"></i>Deaths
                        </label>
                        <input type="number" class="form-control" id="deaths" name="deaths" value="<?php echo $deaths; ?>" step="0.01" min="0" max="999999" required>
                        <small class="text-muted">Maximum value: 999,999</small>
                    </div>

                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <button type="submit" class="btn btn-update">
                        <span style="position: relative; z-index: 1;">
                            <i class="fas fa-save me-2"></i>Update Player Scores
                        </span>
                    </button>
                </form>

                <?php
            }
            catch(PDOException $e) {
                echo '<div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Database Error: ' . $e->getMessage() . '
                      </div>';
            }
            catch(Exception $e) {
                echo '<div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error: ' . $e->getMessage() . '
                      </div>';
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>