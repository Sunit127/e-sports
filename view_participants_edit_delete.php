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
    <title>View All Participants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .participants-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .participants-card {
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

        .page-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #667eea;
            font-weight: bold;
        }

        .table-custom {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .table-custom thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: scale(1.005);
        }

        .btn-edit {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-delete:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
            color: white;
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

        .badge-custom {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="participants-container">
        <a href="admin_menu.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>

        <div class="participants-card">
            <div class="page-header">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h1>View All Participants</h1>
                <p class="text-muted">Manage participant information</p>
            </div>

            <?php
            include 'dbconnect.php';
        
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $sql = "SELECT p.*, t.name as team_name 
                        FROM participant p 
                        LEFT JOIN team t ON p.team_id = t.id 
                        ORDER BY p.id ASC";
                
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($results) > 0) {
                    echo '<div class="table-responsive">
                            <table class="table table-custom table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>First Name</th>
                                        <th>Surname</th>
                                        <th>Email</th>
                                        <th>Kills</th>
                                        <th>Deaths</th>
                                        <th>K/D Ratio</th>
                                        <th>Team</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    
                    foreach ($results as $row) {
                        $kd_ratio = $row['deaths'] > 0 ? round($row['kills'] / $row['deaths'], 2) : $row['kills'];
                        
                        echo '<tr>
                                <td><strong>#' . $row['id'] . '</strong></td>
                                <td>' . htmlspecialchars($row['firstname']) . '</td>
                                <td>' . htmlspecialchars($row['surname']) . '</td>
                                <td>' . htmlspecialchars($row['email']) . '</td>
                                <td><span class="badge bg-success">' . $row['kills'] . '</span></td>
                                <td><span class="badge bg-danger">' . $row['deaths'] . '</span></td>
                                <td><span class="badge-custom bg-info text-white">' . $kd_ratio . '</span></td>
                                <td>' . htmlspecialchars($row['team_name']) . '</td>
                                <td>
                                    <a href="edit_participant.php?id=' . $row['id'] . '" class="btn-edit me-2">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <a href="delete.php?id=' . $row['id'] . '" class="btn-delete" onclick="return confirm(\'Are you sure you want to delete this participant?\')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </a>
                                </td>
                              </tr>';
                    }
                    
                    echo '</tbody></table></div>';
                    echo '<div class="mt-3 text-center">
                            <p class="text-muted">Total Participants: <strong>' . count($results) . '</strong></p>
                          </div>';
                } else {
                    echo '<div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>
                            No participants found in the database.
                          </div>';
                }
            }
            catch(PDOException $e) {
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
