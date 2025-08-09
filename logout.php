<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get current user data
$users = json_decode(file_get_contents('users/users.json'), true);
$currentUser = null;

foreach ($users as $user) {
    if ($user['id'] === $_SESSION['user_id']) {
        $currentUser = $user;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .welcome { color: #4CAF50; }
        .info { margin-top: 20px; padding: 15px; background: #f4f4f4; border-radius: 5px; }
        .logout { margin-top: 20px; }
        a { color: #4CAF50; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1 class="welcome">Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!</h1>
    
    <div class="info">
        <p><strong>User ID:</strong> <?php echo htmlspecialchars($currentUser['id']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?></p>
        <p><strong>User Type:</strong> <?php echo htmlspecialchars($currentUser['user_type']); ?></p>
    </div>
    
    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>