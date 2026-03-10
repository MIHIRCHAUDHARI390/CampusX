<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($event_id <= 0) {
    header('Location: index.php');
    exit();
}

// Check if event exists
$event_stmt = $pdo->prepare("SELECT * FROM Events WHERE EventId = ?");
$event_stmt->execute([$event_id]);
$event = $event_stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    header('Location: index.php');
    exit();
}

$message = '';
$error = '';

// Check if user already RSVPed
$rsvp_check = $pdo->prepare("SELECT RSVPId FROM EventRSVPs WHERE EventId = ? AND UserId = ?");
$rsvp_check->execute([$event_id, $_SESSION['user_id']]);
$existing_rsvp = $rsvp_check->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($existing_rsvp) {
        $error = 'You have already RSVPed for this event.';
    } else {
        // Count current RSVPs
        $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM EventRSVPs WHERE EventId = ?");
        $count_stmt->execute([$event_id]);
        $current_count = $count_stmt->fetchColumn();
        
        if ($current_count >= $event['MaxParticipants']) {
            $error = 'Sorry, this event is already full.';
        } else {
            // Add RSVP
            $rsvp_stmt = $pdo->prepare("INSERT INTO EventRSVPs (EventId, UserId) VALUES (?, ?)");
            if ($rsvp_stmt->execute([$event_id, $_SESSION['user_id']])) {
                $message = 'RSVP successful! We look forward to seeing you at the event.';
            } else {
                $error = 'Failed to RSVP. Please try again.';
            }
        }
    }
}

// Get current RSVP count
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM EventRSVPs WHERE EventId = ?");
$count_stmt->execute([$event_id]);
$current_rsvps = $count_stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP - <?php echo htmlspecialchars($event['EventName']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
        
        header { background: #0a5f2e; color: white; text-align: center; padding: 20px; }
        header h1 { font-size: 1.8rem; margin-bottom: 5px; }
        
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        
        .event-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        
        .event-details { 
            margin-bottom: 30px; 
        }
        
        .event-details h2 { 
            color: #0a5f2e; 
            margin-bottom: 15px; 
        }
        
        .detail-item { 
            margin-bottom: 10px; 
            padding: 8px 0; 
            border-bottom: 1px solid #eee; 
        }
        
        .detail-item:last-child { 
            border-bottom: none; 
        }
        
        .detail-label { 
            font-weight: bold; 
            color: #0a5f2e; 
            display: inline-block; 
            width: 120px; 
        }
        
        .rsvp-status { 
            background: #e9ecef; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
            text-align: center; 
        }
        
        .btn { 
            background: #0a5f2e; 
            color: white; 
            border: none; 
            padding: 12px 24px; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px; 
            text-decoration: none; 
            display: inline-block; 
        }
        
        .btn:hover { 
            background: #0d7a3d; 
        }
        
        .btn-secondary { 
            background: #6c757d; 
            margin-right: 10px; 
        }
        
        .btn-secondary:hover { 
            background: #5a6268; 
        }
        
        .btn:disabled { 
            background: #6c757d; 
            cursor: not-allowed; 
        }
        
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
        
        .already-rsvped { 
            background: #d1ecf1; 
            color: #0c5460; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
            text-align: center; 
        }
    </style>
</head>
<body>
    <header>
        <h1>Event RSVP</h1>
        <p>Confirm your attendance</p>
    </header>
    
    <div class="container">
        <div class="event-container">
            <?php if ($message): ?>
                <div class="success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($existing_rsvp): ?>
                <div class="already-rsvped">
                    ✓ You have already RSVPed for this event!
                </div>
            <?php endif; ?>
            
            <div class="event-details">
                <h2><?php echo htmlspecialchars($event['EventName']); ?></h2>
                
                <div class="detail-item">
                    <span class="detail-label">Description:</span>
                    <?php echo htmlspecialchars($event['Description']); ?>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Date:</span>
                    <?php echo date('l, F j, Y', strtotime($event['EventDate'])); ?>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Time:</span>
                    <?php echo date('g:i A', strtotime($event['EventTime'])); ?>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Venue:</span>
                    <?php echo htmlspecialchars($event['Venue']); ?>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Capacity:</span>
                    <?php echo $current_rsvps; ?> / <?php echo $event['MaxParticipants']; ?> participants
                </div>
            </div>
            
            <div class="rsvp-status">
                <?php if ($current_rsvps >= $event['MaxParticipants']): ?>
                    <strong>Event is Full</strong>
                <?php elseif ($existing_rsvp): ?>
                    <strong>You are registered for this event</strong>
                <?php else: ?>
                    <strong>Spots Available: <?php echo $event['MaxParticipants'] - $current_rsvps; ?></strong>
                <?php endif; ?>
            </div>
            
            <?php if (!$existing_rsvp && $current_rsvps < $event['MaxParticipants']): ?>
                <form method="POST">
                    <button type="submit" class="btn">Confirm RSVP</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            <?php else: ?>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>