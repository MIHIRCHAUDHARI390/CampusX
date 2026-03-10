<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Check user credentials
        $stmt = $pdo->prepare("SELECT UserId, Name, Email, Password, Role FROM Users WHERE Email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['Password'])) {
            $storedRole = $user['Role'] ?? 'student';
            $specialRole = resolveRoleForEmail($user['Email']);
            if ($specialRole !== null && $specialRole !== $storedRole) {
                $updateRole = $pdo->prepare("UPDATE Users SET Role = ? WHERE UserId = ?");
                $updateRole->execute([$specialRole, $user['UserId']]);
                $storedRole = $specialRole;
            }

            // Login successful
            $_SESSION['user_id'] = $user['UserId'];
            $_SESSION['user_name'] = $user['Name'];
            $_SESSION['user_email'] = $user['Email'];
            $_SESSION['user_role'] = $storedRole;
            
            // Update user's aggregated stats
            $update_stats = $pdo->prepare("INSERT INTO AggregatedStats (UserId) VALUES (?) ON DUPLICATE KEY UPDATE LastUpdated = CURRENT_TIMESTAMP");
            $update_stats->execute([$user['UserId']]);
            
            header('Location: index.php');
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IIITDMJ Campus Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #0a5f2e, #0d7a3d); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        
        .auth-container { 
            background: white; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            width: 90%; 
            max-width: 400px; 
            text-align: center; 
        }
        
        .logo { 
            color: #0a5f2e; 
            margin-bottom: 30px; 
        }
        
        .logo h1 { 
            font-size: 1.8rem; 
            margin-bottom: 5px; 
        }
        
        .form-group { 
            margin-bottom: 20px; 
            text-align: left; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: 500; 
            color: #333; 
        }
        
        .form-input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            font-size: 14px; 
        }
        
        .form-input:focus { 
            outline: none; 
            border-color: #0a5f2e; 
        }
        
        .auth-btn { 
            background: #0a5f2e; 
            color: white; 
            border: none; 
            padding: 12px 30px; 
            border-radius: 5px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 16px;
            margin-top: 10px;
        }
        
        .auth-btn:hover { 
            background: #0d7a3d; 
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 15px; 
        }
        
        .switch-auth { 
            margin-top: 20px; 
            font-size: 14px; 
        }
        
        .switch-auth a { 
            color: #0a5f2e; 
            text-decoration: none; 
        }
        
        .switch-auth a:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo">
            <h1>IIITDMJ Campus Portal</h1>
            <p>Welcome Back!</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-input" required 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            
            <button type="submit" class="auth-btn">Login</button>
        </form>
        
        <div class="switch-auth">
            Don't have an account? <a href="register.php">Sign up here</a>
        </div>
    </div>
</body>
</html>