<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: login.php');
    exit();
}

// Get student information
$username = $_SESSION['username'];
$query = "SELECT * FROM students WHERE email = (SELECT email FROM users WHERE username = '$username')";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: #667eea;
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .content {
            padding: 2rem;
        }

        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }

        .info-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
        }

        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            margin-bottom: 0.5rem;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        .logout-btn {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
            <p>Student Dashboard</p>
        </div>
        
        <div class="content">
            <div class="info-card">
                <h3>📋 Personal Information</h3>
                <?php if($student): ?>
                <div class="info-row">
                    <div class="info-label">Student ID:</div>
                    <div><?php echo $student['student_id']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Full Name:</div>
                    <div><?php echo $student['full_name']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div><?php echo $student['email']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div><?php echo $student['phone']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Course:</div>
                    <div><?php echo $student['course']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div><?php echo $student['status']; ?></div>
                </div>
                <?php else: ?>
                <p>No additional information found. Please contact admin.</p>
                <?php endif; ?>
            </div>
            
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>