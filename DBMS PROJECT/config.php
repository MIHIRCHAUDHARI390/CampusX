<?php
// Database configuration
$host = 'localhost';
$dbname = 'campus_portal';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session for user authentication
session_start();

if (!function_exists('resolveRoleForEmail')) {
    /**
     * Return enforced role override for privileged email ids.
     */
    function resolveRoleForEmail(string $email): ?string
    {
        static $overrides = [
            'aavartan@iiitdmj.ac.in' => 'admin',
            'saaz@iiitdmj.ac.in' => 'admin',
        ];

        $lookup = strtolower(trim($email));
        return $overrides[$lookup] ?? null;
    }
}

if (!function_exists('requireRole')) {
    /**
     * Guard protected pages by allowed roles.
     */
    function requireRole(array $allowedRoles): void
    {
        $role = $_SESSION['user_role'] ?? null;

        if (isset($_SESSION['user_email'])) {
            $override = resolveRoleForEmail($_SESSION['user_email']);
            if ($override !== null && $override !== $role) {
                $_SESSION['user_role'] = $override;
                $role = $override;
                if (isset($_SESSION['user_id'])) {
                    global $pdo;
                    $sync = $pdo->prepare('UPDATE Users SET Role = ? WHERE UserId = ?');
                    $sync->execute([$override, $_SESSION['user_id']]);
                }
            }
        }

        if ($role === null && isset($_SESSION['user_id'])) {
            global $pdo;
            $lookup = $pdo->prepare('SELECT Role FROM Users WHERE UserId = ?');
            if ($lookup->execute([$_SESSION['user_id']])) {
                $dbRole = $lookup->fetchColumn();
                if ($dbRole) {
                    $_SESSION['user_role'] = $dbRole;
                    $role = $dbRole;
                }
            }
        }

        if (!in_array($role, $allowedRoles, true)) {
            if (!headers_sent()) {
                http_response_code(403);
                header('Location: unauthorized.php');
            }
            exit();
        }
    }
}
?>