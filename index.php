<?php
session_start();

// File path for storing users
$usersFile = 'users/users.json';

// Create users directory if it doesn't exist
if (!file_exists('users')) {
    mkdir('users', 0777, true);
}

// Initialize users file if empty
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, '[]');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        // Registration logic
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $user_type = $_POST['user_type'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else {
            $users = json_decode(file_get_contents($usersFile), true);
            
            // Check if user already exists
            foreach ($users as $user) {
                if ($user['id'] === $id) {
                    $error = "User ID already exists!";
                    break;
                }
            }
            
            if (!isset($error)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $newUser = [
                    'id' => $id,
                    'name' => $name,
                    'email' => $email,
                    'user_type' => $user_type,
                    'password' => $hashed_password
                ];
                
                $users[] = $newUser;
                file_put_contents($usersFile, json_encode($users));
                $success = "Registration successful! Please login.";
            }
        }
    } elseif (isset($_POST['login'])) {
        // Login logic
        $id = $_POST['id'];
        $password = $_POST['password'];
        
        $users = json_decode(file_get_contents($usersFile), true);
        $userFound = false;
        
        foreach ($users as $user) {
            if ($user['id'] === $id && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['name'] = $user['name'];
                
                // Remember me functionality
                if (isset($_POST['remember'])) {
                    setcookie('user_id', $user['id'], time() + (86400 * 30), "/");
                }
                
                header("Location: dashboard.php");
                exit();
                $userFound = true;
                break;
            }
        }
        
        if (!$userFound) {
            $error = "Invalid ID or password!";
        }
    }
}

// Redirect if already logged in
if (isset($_SESSION['user_id']) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-container { display: flex; justify-content: space-between; margin-top: 20px; }
        .form-box { width: 48%; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        h2 { margin-top: 0; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Authentication</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <!-- Registration Form -->
            <div class="form-box">
                <h2>Registration</h2>
                <form method="POST">
                    <label for="id">ID:</label>
                    <input type="text" id="id" name="id" required>
                    
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                    
                    <label for="user_type">User Type:</label>
                    <select id="user_type" name="user_type" required>
                        <option value="User">User</option>
                        <option value="Admin">Admin</option>
                    </select>
                    
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    
                    <button type="submit" name="register">Register</button>
                </form>
            </div>
            
            <!-- Login Form -->
            <div class="form-box">
                <h2>Login</h2>
                <form method="POST">
                    <label for="login_id">User ID:</label>
                    <input type="text" id="login_id" name="id" required>
                    
                    <label for="login_password">Password:</label>
                    <input type="password" id="login_password" name="password" required>
                    
                    <label>
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <br><br>
                    
                    <button type="submit" name="login">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>