<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user information
$user_stmt = $pdo->prepare("SELECT * FROM Users WHERE UserId = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Get user's stats
$stats_stmt = $pdo->prepare("SELECT * FROM AggregatedStats WHERE UserId = ?");
$stats_stmt->execute([$_SESSION['user_id']]);
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Get user's announcements count
$announcements_count = $pdo->prepare("SELECT COUNT(*) FROM Announcements WHERE UserId = ?");
$announcements_count->execute([$_SESSION['user_id']]);
$user_announcements = $announcements_count->fetchColumn();

// Get user's lost/found items count
$lostfound_count = $pdo->prepare("SELECT COUNT(*) FROM LostFoundItems WHERE ReportedBy = ?");
$lostfound_count->execute([$_SESSION['user_id']]);
$user_lostfound = $lostfound_count->fetchColumn();

// Get user's lend/borrow items count
$lendborrow_count = $pdo->prepare("SELECT COUNT(*) FROM LendBorrowItems WHERE UserId = ?");
$lendborrow_count->execute([$_SESSION['user_id']]);
$user_lendborrow = $lendborrow_count->fetchColumn();

// Get user's events count
$events_count = $pdo->prepare("SELECT COUNT(*) FROM Events WHERE OrganizedBy = ?");
$events_count->execute([$_SESSION['user_id']]);
$user_events = $events_count->fetchColumn();

// Get user's RSVPs count
$rsvps_count = $pdo->prepare("SELECT COUNT(*) FROM EventRSVPs WHERE UserId = ?");
$rsvps_count->execute([$_SESSION['user_id']]);
$user_rsvps = $rsvps_count->fetchColumn();

$userRole = $user['Role'] ?? ($_SESSION['user_role'] ?? 'student');
$roleDisplayNames = [
    'admin' => 'Administrator',
    'club' => 'Club Representative',
    'student' => 'Student',
];
$roleLabel = $roleDisplayNames[$userRole] ?? ucfirst($userRole);
$canManageClubContent = in_array($userRole, ['admin', 'club'], true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - IIITDMJ Campus Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
        
        header { background: #0a5f2e; color: white; text-align: center; padding: 20px; }
        header h1 { font-size: 1.8rem; margin-bottom: 5px; }
        
        .container { max-width: 1000px; margin: 20px auto; padding: 20px; }
        
        .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        
        .profile-card, .activity-card { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        
        .profile-info h2 { 
            color: #0a5f2e; 
            margin-bottom: 20px; 
        }
        
        .info-item { 
            margin-bottom: 15px; 
            padding: 10px 0; 
            border-bottom: 1px solid #eee; 
        }
        
        .info-label { 
            font-weight: bold; 
            color: #0a5f2e; 
            display: block; 
            margin-bottom: 5px; 
        }
        
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 15px; 
            margin-top: 20px; 
        }
        
        .stat-item { 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 5px; 
            text-align: center; 
        }
        
        .stat-number { 
            font-size: 2rem; 
            font-weight: bold; 
            color: #0a5f2e; 
        }
        
        .stat-label { 
            font-size: 0.9rem; 
            color: #666; 
        }
        
        .btn { 
            background: #0a5f2e; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            margin-top: 15px; 
        }
        
        .btn:hover { 
            background: #0d7a3d; 
        }
        
        .platform-badges { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 10px; 
            margin-top: 10px; 
        }
        
        .badge { 
            background: #0a5f2e; 
            color: white; 
            padding: 5px 10px; 
            border-radius: 15px; 
            font-size: 0.8rem; 
        }

        .permission-hint { 
            background: #f1f1f1; 
            color: #555; 
            padding: 8px 12px; 
            border-radius: 5px; 
            display: inline-block; 
            margin-top: 15px; 
            font-size: 0.9rem; 
        }
        
        @media (max-width: 768px) {
            .profile-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <h1>My Profile</h1>
        <p>View your campus portal activity</p>
    </header>
    
    <div class="container">
        <div class="profile-grid">
            <div class="profile-card">
                <div class="profile-info">
                    <h2>Profile Information</h2>
                    
                    <div class="info-item">
                        <span class="info-label">Name</span>
                        <?php echo htmlspecialchars($user['Name']); ?>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <?php echo htmlspecialchars($user['Email']); ?>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <?php echo htmlspecialchars($roleLabel); ?>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <?php echo date('F j, Y', strtotime($user['JoinDate'])); ?>
                    </div>
                    
                    <div class="platform-badges">
                        <span class="badge"><?php echo htmlspecialchars($roleLabel); ?></span>
                        <span class="badge">Campus Portal Member</span>
                    </div>
                    
                    <a href="index.php" class="btn">Back to Home</a>
                </div>
            </div>
            
            <div class="activity-card">
                <h2>Activity Overview</h2>
                
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $user_announcements; ?></div>
                        <div class="stat-label">Announcements Posted</div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $user_lostfound; ?></div>
                        <div class="stat-label">Lost/Found Items Reported</div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $user_lendborrow; ?></div>
                        <div class="stat-label">Items for Lend/Borrow</div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $user_events; ?></div>
                        <div class="stat-label">Events Organized</div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $user_rsvps; ?></div>
                        <div class="stat-label">Event RSVPs</div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $stats ? $stats['TotalContests'] : 0; ?></div>
                        <div class="stat-label">Platform Activities</div>
                    </div>
                </div>
                
                <div style="margin-top: 30px;">
                    <h3 style="color: #0a5f2e; margin-bottom: 15px;">Quick Actions</h3>
                    <a href="add_lostfound.php" class="btn" style="margin-right: 10px;">Report Item</a>
                    <?php if ($canManageClubContent): ?>
                        <a href="add_announcement.php" class="btn" style="margin-right: 10px;">Post Announcement</a>
                        <a href="add_event.php" class="btn">Create Event</a>
                    <?php else: ?>
                        <span class="permission-hint">Only club representatives or admins can post announcements or create events.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>