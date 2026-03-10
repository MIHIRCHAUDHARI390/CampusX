<?php
require_once 'config.php';

http_response_code(403);

$userName = $_SESSION['user_name'] ?? 'Guest';
$userRole = $_SESSION['user_role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Restricted - IIITDMJ Campus Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 420px; text-align: center; }
        h1 { color: #dc3545; margin-bottom: 15px; }
        p { margin-bottom: 10px; line-height: 1.5; }
        .role-badge { display: inline-block; margin-top: 10px; padding: 6px 12px; background: #e9ecef; color: #495057; border-radius: 999px; font-size: 0.9rem; }
        a { display: inline-block; margin-top: 20px; padding: 10px 18px; background: #0a5f2e; color: #fff; border-radius: 6px; text-decoration: none; }
        a:hover { background: #0d7a3d; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Access Restricted</h1>
        <p>Hi <?php echo htmlspecialchars($userName); ?>, you do not have permission to view this page.</p>
        <p class="role-badge">Current role: <?php echo htmlspecialchars(ucfirst($userRole)); ?></p>
        <p>If you believe this is a mistake, please contact an administrator to request additional access.</p>
        <a href="index.php">Return to Dashboard</a>
    </div>
</body>
</html>
