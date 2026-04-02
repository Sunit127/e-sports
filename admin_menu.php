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
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background particles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: pulse 15s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 0.8; }
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 20px 0;
            position: relative;
            z-index: 100;
            border-bottom: 3px solid transparent;
            border-image: linear-gradient(90deg, #667eea, #764ba2);
            border-image-slice: 1;
        }

        .navbar-brand {
            font-weight: bold;
            color: #667eea !important;
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateX(5px);
        }

        .navbar-brand i {
            margin-right: 10px;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .user-welcome {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .user-welcome i {
            font-size: 1.2rem;
        }

        .container-main {
            padding: 50px 20px;
            position: relative;
            z-index: 1;
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            animation: fadeInDown 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            background-size: 200% 100%;
            animation: gradient-shift 3s ease infinite;
        }

        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-section h1 {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome-section h1 i {
            animation: pulse-icon 2s ease-in-out infinite;
        }

        @keyframes pulse-icon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .welcome-section p {
            font-size: 1.1rem;
        }

        /* Equal height cards */
        .cards-row {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
        }

        .menu-card-wrapper {
            flex: 0 0 calc(25% - 19px);
            min-width: 250px;
        }

        @media (max-width: 1200px) {
            .menu-card-wrapper {
                flex: 0 0 calc(50% - 13px);
            }
        }

        @media (max-width: 768px) {
            .menu-card-wrapper {
                flex: 0 0 100%;
            }
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px 25px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out backwards;
            border: 2px solid transparent;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card-wrapper:nth-child(1) .menu-card { 
            animation-delay: 0.1s;
        }
        .menu-card-wrapper:nth-child(2) .menu-card { 
            animation-delay: 0.2s;
        }
        .menu-card-wrapper:nth-child(3) .menu-card { 
            animation-delay: 0.3s;
        }
        .menu-card-wrapper:nth-child(4) .menu-card { 
            animation-delay: 0.4s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .menu-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .menu-icon-wrapper {
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
        }

        .menu-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            transition: all 0.4s ease;
            position: relative;
        }

        .menu-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .menu-card:hover .menu-icon {
            transform: rotateY(360deg) scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }

        .menu-card:hover .menu-icon::after {
            opacity: 0.3;
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.3;
            }
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        /* Special colors for different cards */
        .menu-card-wrapper:nth-child(3) .menu-icon {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
        }

        .menu-card-wrapper:nth-child(3):hover .menu-icon {
            box-shadow: 0 12px 35px rgba(255, 193, 7, 0.6);
        }

        .menu-card-wrapper:nth-child(4) .menu-icon {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .menu-card-wrapper:nth-child(4):hover .menu-icon {
            box-shadow: 0 12px 35px rgba(220, 53, 69, 0.6);
        }

        .menu-card h4 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
            font-weight: 700;
            font-size: 1.3rem;
        }

        .menu-card p {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            flex-grow: 1;
            line-height: 1.6;
        }

        .btn-menu-wrapper {
            text-align: center;
        }

        .btn-menu {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
            width: 100%;
            font-size: 1rem;
        }

        .btn-menu::before {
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

        .btn-menu:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-menu:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .btn-menu i {
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .btn-menu:hover i {
            transform: translateX(5px);
        }

        .btn-menu span {
            position: relative;
            z-index: 1;
        }

        .btn-merchandise {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .btn-merchandise:hover {
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.5);
        }

        .btn-logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-logout:hover {
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.5);
        }

        /* Stats badges */
        .stats-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(40, 167, 69, 0.3);
            animation: bounce-in 0.6s ease-out 0.8s backwards;
        }

        @keyframes bounce-in {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Loading animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeOut 0.5s ease-out 0.5s forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <nav class="navbar navbar-custom">
        <div class="container">
            <span class="navbar-brand">
                <i class="fas fa-gamepad"></i>
                E-Sports League Admin
            </span>
            <div class="user-welcome">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
        </div>
    </nav>

    <div class="container-main">
        <div class="container">
            <div class="welcome-section">
                <h1>
                    <i class="fas fa-tachometer-alt"></i>
                    Admin Dashboard
                </h1>
                <p class="text-muted mb-0">Manage participants, teams, merchandise registrations, and tournament data with ease</p>
            </div>

            <div class="cards-row">
                <div class="menu-card-wrapper">
                    <div class="menu-card">
                        <span class="stats-badge">Active</span>
                        <div class="menu-icon-wrapper">
                            <div class="menu-icon">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                        <h4>Search</h4>
                        <p class="text-muted">Search for teams or participants in the tournament database</p>
                        <div class="btn-menu-wrapper">
                            <a href="search_form.php" class="btn-menu">
                                <span>Go to Search</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="menu-card-wrapper">
                    <div class="menu-card">
                        <span class="stats-badge">Manage</span>
                        <div class="menu-icon-wrapper">
                            <div class="menu-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <h4>View Participants</h4>
                        <p class="text-muted">View all participants to edit or delete their records</p>
                        <div class="btn-menu-wrapper">
                            <a href="view_participants_edit_delete.php" class="btn-menu">
                                <span>View All</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="menu-card-wrapper">
                    <div class="menu-card">
                        <span class="stats-badge">New</span>
                        <div class="menu-icon-wrapper">
                            <div class="menu-icon">
                                <i class="fas fa-gift"></i>
                            </div>
                        </div>
                        <h4>Merchandise List</h4>
                        <p class="text-muted">View all merchandise registrations and export data</p>
                        <div class="btn-menu-wrapper">
                            <a href="view_merchandise.php" class="btn-menu btn-merchandise">
                                <span>View List</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="menu-card-wrapper">
                    <div class="menu-card">
                        <div class="menu-icon-wrapper">
                            <div class="menu-icon">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                        </div>
                        <h4>Logout</h4>
                        <p class="text-muted">Sign out of your admin account securely</p>
                        <div class="btn-menu-wrapper">
                            <a href="logout.php" class="btn-menu btn-logout">
                                <span>Logout</span>
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add click ripple effect
        document.querySelectorAll('.btn-menu').forEach(button => {
            button.addEventListener('click', function(e) {
                let ripple = document.createElement('span');
                this.appendChild(ripple);
                let x = e.clientX - e.target.offsetLeft;
                let y = e.clientY - e.target.offsetTop;
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>
</body>
</html>