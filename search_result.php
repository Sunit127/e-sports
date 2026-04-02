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
    <title>Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .results-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .results-card {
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

        .results-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .results-header h2 {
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
            transform: scale(1.01);
        }

        .badge-kd {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-positive {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .badge-negative {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .badge-neutral {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
        }

        .team-stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-item {
            text-align: center;
            padding: 15px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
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

        .no-results {
            text-align: center;
            padding: 50px;
        }

        .no-results i {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="results-container">
        <a href="search_form.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Back to Search
        </a>

        <div class="results-card">
            <?php
            include 'dbconnect.php';
        
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Check which form has been posted
                if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                    // Search for a participant
                    $search_term = '%' . trim($_POST['firstname_surname']) . '%';
                    
                    $sql = "SELECT p.*, t.name as team_name, t.location 
                            FROM participant p 
                            LEFT JOIN team t ON p.team_id = t.id 
                            WHERE p.firstname LIKE :search OR p.surname LIKE :search";
                    
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':search', $search_term);
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    echo '<div class="results-header">
                            <i class="fas fa-user-circle fa-3x text-primary mb-3"></i>
                            <h2>Participant Search Results</h2>
                            <p class="text-muted">Found ' . count($results) . ' result(s)</p>
                          </div>';
                    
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
                                            <th>Location</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                        
                        foreach ($results as $row) {
                            $kd_ratio = $row['deaths'] > 0 ? round($row['kills'] / $row['deaths'], 2) : $row['kills'];
                            
                            // Determine badge color
                            if ($kd_ratio > 1) {
                                $badge_class = 'badge-positive';
                            } elseif ($kd_ratio == 1) {
                                $badge_class = 'badge-neutral';
                            } else {
                                $badge_class = 'badge-negative';
                            }
                            
                            echo '<tr>
                                    <td><strong>#' . $row['id'] . '</strong></td>
                                    <td>' . htmlspecialchars($row['firstname']) . '</td>
                                    <td>' . htmlspecialchars($row['surname']) . '</td>
                                    <td>' . htmlspecialchars($row['email']) . '</td>
                                    <td><span class="badge bg-success">' . $row['kills'] . '</span></td>
                                    <td><span class="badge bg-danger">' . $row['deaths'] . '</span></td>
                                    <td><span class="badge-kd ' . $badge_class . '">' . $kd_ratio . '</span></td>
                                    <td>' . htmlspecialchars($row['team_name']) . '</td>
                                    <td>' . htmlspecialchars($row['location']) . '</td>
                                  </tr>';
                        }
                        
                        echo '</tbody></table></div>';
                    } else {
                        echo '<div class="no-results">
                                <i class="fas fa-search"></i>
                                <h3>No Results Found</h3>
                                <p class="text-muted">No participants match your search criteria.</p>
                              </div>';
                    }
                    
                } else {
                    // Search for a team
                    $search_term = '%' . trim($_POST['team']) . '%';
                    
                    $sql = "SELECT * FROM team WHERE name LIKE :search";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':search', $search_term);
                    $stmt->execute();
                    $team_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($team_results) > 0) {
                        foreach ($team_results as $team) {
                            // Get team members
                            $sql = "SELECT * FROM participant WHERE team_id = :team_id";
                            $stmt = $conn->prepare($sql);
                            $stmt->bindParam(':team_id', $team['id']);
                            $stmt->execute();
                            $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            // Calculate team stats
                            $total_kills = 0;
                            $total_deaths = 0;
                            
                            foreach ($members as $member) {
                                $total_kills += $member['kills'];
                                $total_deaths += $member['deaths'];
                            }
                            
                            $team_kd = $total_deaths > 0 ? round($total_kills / $total_deaths, 2) : $total_kills;
                            
                            echo '<div class="results-header">
                                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                                    <h2>' . htmlspecialchars($team['name']) . '</h2>
                                    <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>' . htmlspecialchars($team['location']) . '</p>
                                  </div>';
                            
                            // Team stats
                            echo '<div class="team-stats-card">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <div class="stat-number">' . count($members) . '</div>
                                                <div class="stat-label">Players</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <div class="stat-number">' . $total_kills . '</div>
                                                <div class="stat-label">Total Kills</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <div class="stat-number">' . $total_deaths . '</div>
                                                <div class="stat-label">Total Deaths</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <div class="stat-number">' . $team_kd . '</div>
                                                <div class="stat-label">Team K/D Ratio</div>
                                            </div>
                                        </div>
                                    </div>
                                  </div>';
                            
                            // Team members table
                            echo '<h4 class="mb-3"><i class="fas fa-users me-2"></i>Team Members</h4>
                                  <div class="table-responsive">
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
                                            </tr>
                                        </thead>
                                        <tbody>';
                            
                            foreach ($members as $member) {
                                $kd_ratio = $member['deaths'] > 0 ? round($member['kills'] / $member['deaths'], 2) : $member['kills'];
                                
                                if ($kd_ratio > 1) {
                                    $badge_class = 'badge-positive';
                                } elseif ($kd_ratio == 1) {
                                    $badge_class = 'badge-neutral';
                                } else {
                                    $badge_class = 'badge-negative';
                                }
                                
                                echo '<tr>
                                        <td><strong>#' . $member['id'] . '</strong></td>
                                        <td>' . htmlspecialchars($member['firstname']) . '</td>
                                        <td>' . htmlspecialchars($member['surname']) . '</td>
                                        <td>' . htmlspecialchars($member['email']) . '</td>
                                        <td><span class="badge bg-success">' . $member['kills'] . '</span></td>
                                        <td><span class="badge bg-danger">' . $member['deaths'] . '</span></td>
                                        <td><span class="badge-kd ' . $badge_class . '">' . $kd_ratio . '</span></td>
                                      </tr>';
                            }
                            
                            echo '</tbody></table></div>';
                        }
                    } else {
                        echo '<div class="results-header">
                                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                                <h2>Team Search Results</h2>
                              </div>
                              <div class="no-results">
                                <i class="fas fa-search"></i>
                                <h3>No Results Found</h3>
                                <p class="text-muted">No teams match your search criteria.</p>
                              </div>';
                    }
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