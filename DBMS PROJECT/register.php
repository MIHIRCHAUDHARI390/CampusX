<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (!preg_match('/@iiitdmj\.ac\.in$/', $email)) {
        $error = 'Please use your college email ID (@iiitdmj.ac.in)';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if user already exists
        $check_user = $pdo->prepare("SELECT UserId FROM Users WHERE Email = ?");
        $check_user->execute([$email]);
        
        if ($check_user->fetchColumn()) {
            $error = 'An account with this email already exists';
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $assigned_role = resolveRoleForEmail($email) ?? 'student';
            $insert_user = $pdo->prepare("INSERT INTO Users (Name, Email, Password, Role) VALUES (?, ?, ?, ?)");

            if ($insert_user->execute([$name, $email, $hashed_password, $assigned_role])) {
                $success = 'Account created successfully! Please login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IIITDMJ Campus Portal</title>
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
        
        .success { 
            background: #d4edda; 
            color: #155724; 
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
            <p>Create Your Account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-input" required 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">College Email</label>
                <input type="email" id="email" name="email" class="form-input" required 
                       placeholder="yourname@iiitdmj.ac.in"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
            </div>
            
            <button type="submit" class="auth-btn">Create Account</button>
        </form>
        
        <div class="switch-auth">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>