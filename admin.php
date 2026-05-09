<?php
include 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Handle delete student
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
    header('Location: admin.php');
    exit();
}

// Get all students
$students_query = "SELECT * FROM students ORDER BY created_at DESC";
$students_result = mysqli_query($conn, $students_query);

// Get statistics
$total_students = mysqli_num_rows($students_result);
$active_students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students WHERE status = 'active'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - School Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100%;
            padding: 2rem 0;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 2rem;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            padding: 1rem 2rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .sidebar li:hover {
            background: #34495e;
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        .header {
            background: white;
            padding: 1rem 2rem;
            border-radius: 5px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }

        .students-table {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .badge {
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
        }

        .badge-active {
            background: #27ae60;
            color: white;
        }

        .badge-inactive {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>📚 SchoolMS Admin</h3>
        <ul>
            <li>🏠 Dashboard</li>
            <li>👥 Students</li>
            <li>📊 Reports</li>
            <li>⚙️ Settings</li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card">
                <h3>Active Students</h3>
                <div class="number"><?php echo $active_students; ?></div>
            </div>
            <div class="stat-card">
                <h3>Courses</h3>
                <div class="number">4</div>
            </div>
        </div>

        <div class="students-table">
            <h3 style="padding: 1rem;">Student Records</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($student = mysqli_fetch_assoc($students_result)): ?>
                    <tr>
                        <td><?php echo $student['id']; ?></td>
                        <td><?php echo $student['student_id']; ?></td>
                        <td><?php echo $student['full_name']; ?></td>
                        <td><?php echo $student['email']; ?></td>
                        <td><?php echo $student['course']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $student['status']; ?>">
                                <?php echo $student['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?php echo $student['id']; ?>" 
                               onclick="return confirm('Are you sure?')" 
                               class="delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>