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
    <title>View Merchandise Registrations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .merchandise-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .merchandise-card {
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

        .stats-row {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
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

        .badge-terms {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .search-box input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px 15px;
        }

        .search-box input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="merchandise-container">
        <a href="admin_menu.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>

        <div class="merchandise-card">
            <div class="page-header">
                <i class="fas fa-gift fa-3x text-primary mb-3"></i>
                <h1>Merchandise Registrations</h1>
                <p class="text-muted">View all users who registered for merchandise</p>
            </div>

            <?php
            include 'dbconnect.php';
        
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Get total count
                $sql = "SELECT COUNT(*) as total FROM merchandise";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $count = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Get all merchandise registrations
                $sql = "SELECT * FROM merchandise ORDER BY registered_at DESC";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Display stats
                echo '<div class="stats-row">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stat-box">
                                    <div class="stat-number">' . $count['total'] . '</div>
                                    <div class="stat-label">Total Registrations</div>
                                </div>
                            </div>
                            <div class="col-md-4">
<div class="stat-box">
<div class="stat-number">' . count($results) . '</div>
<div class="stat-label">Active Records</div>
</div>
</div>
<div class="col-md-4">
<div class="stat-box">
<div class="stat-number"><i class="fas fa-check-circle"></i></div>
<div class="stat-label">All Terms Accepted</div>
</div>
</div>
</div>
</div>';if (count($results) > 0) {
                // Add search box
                echo '<div class="search-box">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email...">
                      </div>';
                
                echo '<div class="table-responsive">
                        <table class="table table-custom table-hover" id="merchandiseTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Surname</th>
                                    <th>Email</th>
                                    <th>Terms Accepted</th>
                                    <th>Registration Date</th>
                                </tr>
                            </thead>
                            <tbody>';
                
                foreach ($results as $row) {
                    $registered_date = isset($row['registered_at']) ? date('M d, Y H:i', strtotime($row['registered_at'])) : 'N/A';
                    
                    echo '<tr>
                            <td><strong>#' . $row['id'] . '</strong></td>
                            <td>' . htmlspecialchars($row['firstname']) . '</td>
                            <td>' . htmlspecialchars($row['surname']) . '</td>
                            <td>' . htmlspecialchars($row['email']) . '</td>
                            <td><span class="badge badge-terms bg-success">Yes</span></td>
                            <td>' . $registered_date . '</td>
                          </tr>';
                }
                
                echo '</tbody></table></div>';
                echo '<div class="mt-3 text-center">
                        <p class="text-muted">Total Records: <strong>' . count($results) . '</strong></p>
                        <button onclick="exportToCSV()" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Export to CSV
                        </button>
                      </div>';
            } else {
                echo '<div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        No merchandise registrations found in the database.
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
<script>
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const table = document.getElementById('merchandiseTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();
            
            if (text.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });

    // Export to CSV functionality
    function exportToCSV() {
        const table = document.getElementById('merchandiseTable');
        let csv = [];
        const rows = table.querySelectorAll('tr');
        
        for (let i = 0; i < rows.length; i++) {
            const row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (let j = 0; j < cols.length; j++) {
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
                data = data.replace(/"/g, '""');
                row.push('"' + data + '"');
            }
            
            csv.push(row.join(','));
        }
        
        // Download CSV
        const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
        const downloadLink = document.createElement('a');
        downloadLink.download = 'merchandise_registrations_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = 'none';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
</script></body>
</html>
