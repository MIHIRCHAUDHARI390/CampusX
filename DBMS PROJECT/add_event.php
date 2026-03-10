<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

requireRole(['admin', 'club']);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_name = trim($_POST['event_name']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $venue = trim($_POST['venue']);
    $max_participants = (int)$_POST['max_participants'];
    $user_id = $_SESSION['user_id'];
    
    if (!empty($event_name) && !empty($description) && !empty($event_date) && !empty($event_time) && !empty($venue) && $max_participants > 0) {
        $stmt = $pdo->prepare("INSERT INTO Events (EventName, Description, EventDate, EventTime, Venue, OrganizedBy, MaxParticipants) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$event_name, $description, $event_date, $event_time, $venue, $user_id, $max_participants])) {
            $success = 'Event created successfully!';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Failed to create event. Please try again.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event - IIITDMJ Campus Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
        
        header { background: #0a5f2e; color: white; text-align: center; padding: 20px; }
        header h1 { font-size: 1.8rem; margin-bottom: 5px; }
        
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        
        .form-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        
        .form-group { margin-bottom: 20px; }
        
        .form-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: 500; 
            color: #0a5f2e; 
        }
        
        .form-input, .form-textarea, .form-select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            font-size: 14px; 
        }
        
        .form-textarea { 
            min-height: 100px; 
            resize: vertical; 
        }
        
        .form-input:focus, .form-textarea:focus, .form-select:focus { 
            outline: none; 
            border-color: #0a5f2e; 
        }
        
        .btn { 
            background: #0a5f2e; 
            color: white; 
            border: none; 
            padding: 12px 24px; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px; 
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
        
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
    </style>
</head>
<body>
    <header>
        <h1>Create New Event</h1>
        <p>Organize events for the campus community</p>
    </header>
    
    <div class="container">
        <div class="form-container">
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="event_name">Event Name *</label>
                    <input type="text" id="event_name" name="event_name" class="form-input" required 
                           value="<?php echo isset($_POST['event_name']) ? htmlspecialchars($_POST['event_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-textarea" required 
                              placeholder="Provide details about the event..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="event_date">Event Date *</label>
                    <input type="date" id="event_date" name="event_date" class="form-input" required 
                           min="<?php echo date('Y-m-d'); ?>"
                           value="<?php echo isset($_POST['event_date']) ? htmlspecialchars($_POST['event_date']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="event_time">Event Time *</label>
                    <input type="time" id="event_time" name="event_time" class="form-input" required 
                           value="<?php echo isset($_POST['event_time']) ? htmlspecialchars($_POST['event_time']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="venue">Venue *</label>
                    <input type="text" id="venue" name="venue" class="form-input" required 
                           placeholder="e.g., Auditorium, Ground, Seminar Hall..."
                           value="<?php echo isset($_POST['venue']) ? htmlspecialchars($_POST['venue']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="max_participants">Maximum Participants *</label>
                    <input type="number" id="max_participants" name="max_participants" class="form-input" required 
                           min="1" max="1000" 
                           value="<?php echo isset($_POST['max_participants']) ? htmlspecialchars($_POST['max_participants']) : '100'; ?>">
                </div>
                
                <div class="form-group">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Create Event</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>