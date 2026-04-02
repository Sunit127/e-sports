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
    <title>Search Participants & Teams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            margin-bottom: 30px;
            border-radius: 15px;
        }

        .search-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .search-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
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

        .search-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .search-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }
        }

        .search-icon i {
            font-size: 2rem;
            color: white;
        }

        .search-header h2 {
            color: #667eea;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-search {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-search::before {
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

        .btn-search:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-search:hover {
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
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-5px);
        }

        .divider {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #e0e0e0, transparent);
        }

        .divider span {
            background: white;
            padding: 0 20px;
            position: relative;
            color: #999;
            font-weight: 600;
        }

        .search-type-badge {
            display: inline-block;
            padding: 5px 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="search-container">
        <a href="admin_menu.php" class="btn-back mb-4">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>

        <div class="search-card">
            <div class="search-header">
                <div class="search-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h2>Search Portal</h2>
                <p class="text-muted">Search for participants or teams in the tournament</p>
            </div>

            <!-- Search for Participant -->
            <div class="mb-4">
                <span class="search-type-badge">
                    <i class="fas fa-user me-2"></i>Participant Search
                </span>
                <form action="search_result.php" method="POST">
                    <div class="mb-3">
                        <label for="firstname_surname" class="form-label">
                            <i class="fas fa-user-circle me-2"></i>Participant First Name or Surname
                        </label>
                        <input type="text" class="form-control" id="firstname_surname" name="firstname_surname" placeholder="Enter first name or surname..." required>
                    </div>
                    <input type="hidden" name="participant" value="1">
                    <button type="submit" class="btn btn-search w-100">
                        <span style="position: relative; z-index: 1;">
                            <i class="fas fa-search me-2"></i>Search Participant
                        </span>
                    </button>
                </form>
            </div>

            <div class="divider">
                <span>OR</span>
            </div>

            <!-- Search for Team -->
            <div>
                <span class="search-type-badge">
                    <i class="fas fa-users me-2"></i>Team Search
                </span>
                <form action="search_result.php" method="POST">
                    <div class="mb-3">
                        <label for="team" class="form-label">
                            <i class="fas fa-shield-alt me-2"></i>Team Name
                        </label>
                        <input type="text" class="form-control" id="team" name="team" placeholder="Enter team name..." required>
                    </div>
                    <button type="submit" class="btn btn-search w-100">
                        <span style="position: relative; z-index: 1;">
                            <i class="fas fa-search me-2"></i>Search Team
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>