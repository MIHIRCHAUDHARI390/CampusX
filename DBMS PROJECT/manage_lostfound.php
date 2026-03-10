<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle item resolution (marking as found/resolved)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $item_id = (int)$_POST['item_id'];
    $action = $_POST['action'];
    
    // Verify the item belongs to the current user
    $check_stmt = $pdo->prepare("SELECT * FROM LostFoundItems WHERE ItemId = ? AND ReportedBy = ?");
    $check_stmt->execute([$item_id, $_SESSION['user_id']]);
    $item = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($item) {
        if ($action == 'resolve') {
            // Mark as resolved
            $update_stmt = $pdo->prepare("UPDATE LostFoundItems SET Status = 'resolved' WHERE ItemId = ?");
            if ($update_stmt->execute([$item_id])) {
                $message = 'Item marked as resolved successfully!';
            } else {
                $error = 'Failed to update item status.';
            }
        } elseif ($action == 'delete') {
            // Delete the item
            $delete_stmt = $pdo->prepare("DELETE FROM LostFoundItems WHERE ItemId = ?");
            if ($delete_stmt->execute([$item_id])) {
                $message = 'Item report deleted successfully!';
            } else {
                $error = 'Failed to delete item report.';
            }
        }
    } else {
        $error = 'Item not found or you do not have permission to modify it.';
    }
}

// Fetch user's reported items
$user_items_query = "SELECT * FROM LostFoundItems WHERE ReportedBy = ? ORDER BY CreatedAt DESC";
$user_items_stmt = $pdo->prepare($user_items_query);
$user_items_stmt->execute([$_SESSION['user_id']]);
$user_items = $user_items_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current user info for header
$user_query = "SELECT * FROM Users WHERE UserId = ?";
$user_stmt = $pdo->prepare($user_query);
$user_stmt->execute([$_SESSION['user_id']]);
$current_user = $user_stmt->fetch(PDO::FETCH_ASSOC);

if (!$current_user) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lost & Found Reports - IIITDMJ Campus Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
        
        header { background: #0a5f2e; color: white; text-align: center; padding: 20px; }
        header h1 { font-size: 1.8rem; margin-bottom: 5px; }
        
        .container { max-width: 1000px; margin: 20px auto; padding: 20px; }
        
        .items-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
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
        
        .item-card { 
            background: #f9f9f9; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            border-left: 4px solid #0a5f2e; 
        }
        
        .item-card h3 { 
            color: #0a5f2e; 
            margin-bottom: 10px; 
        }
        
        .item-details { 
            margin-bottom: 15px; 
        }
        
        .item-details p { 
            margin-bottom: 5px; 
            color: #555; 
        }
        
        .contact-email {
            color: #0a5f2e !important;
            text-decoration: none;
            font-weight: bold;
        }
        
        .contact-email:hover {
            text-decoration: underline;
        }
        
        .item-photo { 
            width: 100%; 
            max-width: 200px; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 5px; 
            margin: 10px 0; 
        }
        
        .status-badge { 
            padding: 5px 10px; 
            border-radius: 15px; 
            font-size: 0.8rem; 
            font-weight: bold; 
            display: inline-block; 
            margin: 10px 0; 
        }
        
        .status-active { 
            background: #fff3cd; 
            color: #856404; 
        }
        
        .status-resolved { 
            background: #d4edda; 
            color: #155724; 
        }
        
        .action-buttons { 
            margin-top: 15px; 
        }
        
        .btn { 
            padding: 8px 16px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            margin-right: 10px; 
            font-size: 14px; 
        }
        
        .btn-resolve { 
            background: #28a745; 
            color: white; 
        }
        
        .btn-resolve:hover { 
            background: #218838; 
        }
        
        .btn-delete { 
            background: #dc3545; 
            color: white; 
        }
        
        .btn-delete:hover { 
            background: #c82333; 
        }
        
        .btn-back { 
            background: #6c757d; 
            color: white; 
        }
        
        .btn-back:hover { 
            background: #5a6268; 
        }
        
        .empty-state { 
            text-align: center; 
            padding: 40px; 
            color: #666; 
        }
        
        .confirm-dialog { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.5); 
            z-index: 1000; 
        }
        
        .confirm-content { 
            position: absolute; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%, -50%); 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            text-align: center; 
        }
        
        .confirm-buttons { 
            margin-top: 20px; 
        }
    </style>
</head>
<body>
    <header>
        <h1>My Lost & Found Reports</h1>
        <p>Manage your reported items</p>
    </header>
    
    <div class="container">
        <div class="items-container">
            <?php if ($message): ?>
                <div class="success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div style="margin-bottom: 20px;">
                <a href="index.php" class="btn btn-back">← Back to Home</a>
                <a href="add_lostfound.php" class="btn" style="background: #0a5f2e; color: white;">+ Report New Item</a>
            </div>
            
            <?php if (empty($user_items)): ?>
                <div class="empty-state">
                    <h3>No items reported yet</h3>
                    <p>You haven't reported any lost or found items yet.</p>
                    <a href="add_lostfound.php" class="btn" style="background: #0a5f2e; color: white; margin-top: 15px;">Report Your First Item</a>
                </div>
            <?php else: ?>
                <?php foreach ($user_items as $item): ?>
                    <div class="item-card">
                        <h3><?php echo ucfirst($item['ItemType']); ?>: <?php echo htmlspecialchars($item['ItemName']); ?></h3>
                        
                        <?php if ($item['Photo']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($item['Photo']); ?>" class="item-photo" alt="Item Photo">
                        <?php endif; ?>
                        
                        <div class="item-details">
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($item['Description']); ?></p>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($item['Location']); ?></p>
                            <p><strong>Reported on:</strong> <?php echo date('F j, Y g:i A', strtotime($item['CreatedAt'])); ?></p>
                        </div>
                        
                        <span class="status-badge <?php echo $item['Status'] == 'active' ? 'status-active' : 'status-resolved'; ?>">
                            <?php echo strtoupper($item['Status']); ?>
                        </span>
                        
                        <?php if ($item['Status'] == 'active'): ?>
                            <div class="action-buttons">
                                <button onclick="showConfirm(<?php echo $item['ItemId']; ?>, 'resolve', 'Mark as Found/Resolved')" class="btn btn-resolve">
                                    ✓ Mark as <?php echo $item['ItemType'] == 'lost' ? 'Found' : 'Returned'; ?>
                                </button>
                                <button onclick="showConfirm(<?php echo $item['ItemId']; ?>, 'delete', 'Delete Report')" class="btn btn-delete">
                                    🗑️ Delete Report
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="action-buttons">
                                <span style="color: #28a745; font-weight: bold;">✓ This item has been resolved</span>
                                <button onclick="showConfirm(<?php echo $item['ItemId']; ?>, 'delete', 'Delete Report')" class="btn btn-delete">
                                    🗑️ Delete Report
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Confirmation Dialog -->
    <div id="confirm-dialog" class="confirm-dialog">
        <div class="confirm-content">
            <h3 id="confirm-title">Confirm Action</h3>
            <p id="confirm-message">Are you sure you want to perform this action?</p>
            <div class="confirm-buttons">
                <button onclick="hideConfirm()" class="btn btn-back">Cancel</button>
                <button onclick="performAction()" class="btn btn-delete" id="confirm-btn">Confirm</button>
            </div>
        </div>
    </div>
    
    <!-- Hidden form for actions -->
    <form id="action-form" method="POST" style="display: none;">
        <input type="hidden" name="item_id" id="action-item-id">
        <input type="hidden" name="action" id="action-type">
    </form>
    
    <script>
        let currentItemId = null;
        let currentAction = null;
        
        function showConfirm(itemId, action, actionName) {
            currentItemId = itemId;
            currentAction = action;
            
            document.getElementById('confirm-title').textContent = actionName;
            
            if (action === 'resolve') {
                document.getElementById('confirm-message').textContent = 'Are you sure you want to mark this item as resolved? This means the item has been found/returned.';
                document.getElementById('confirm-btn').textContent = 'Mark as Resolved';
                document.getElementById('confirm-btn').className = 'btn btn-resolve';
            } else if (action === 'delete') {
                document.getElementById('confirm-message').textContent = 'Are you sure you want to delete this report? This action cannot be undone.';
                document.getElementById('confirm-btn').textContent = 'Delete';
                document.getElementById('confirm-btn').className = 'btn btn-delete';
            }
            
            document.getElementById('confirm-dialog').style.display = 'block';
        }
        
        function hideConfirm() {
            document.getElementById('confirm-dialog').style.display = 'none';
            currentItemId = null;
            currentAction = null;
        }
        
        function performAction() {
            if (currentItemId && currentAction) {
                document.getElementById('action-item-id').value = currentItemId;
                document.getElementById('action-type').value = currentAction;
                document.getElementById('action-form').submit();
            }
        }
        
        // Close dialog when clicking outside
        document.getElementById('confirm-dialog').addEventListener('click', function(e) {
            if (e.target === this) {
                hideConfirm();
            }
        });
    </script>
</body>
</html>