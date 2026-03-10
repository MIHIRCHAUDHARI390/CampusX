<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Check if it's an AJAX request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $item_id = (int)$_POST['item_id'];
    $action = $_POST['action'];
    
    // Verify the item belongs to the current user
    $check_stmt = $pdo->prepare("SELECT * FROM LostFoundItems WHERE ItemId = ? AND ReportedBy = ?");
    $check_stmt->execute([$item_id, $_SESSION['user_id']]);
    $item = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Item not found or access denied']);
        exit();
    }
    
    try {
        if ($action == 'resolve') {
            // Mark as resolved
            $update_stmt = $pdo->prepare("UPDATE LostFoundItems SET Status = 'resolved' WHERE ItemId = ?");
            $result = $update_stmt->execute([$item_id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Item marked as resolved successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update item status']);
            }
        } elseif ($action == 'delete') {
            // Delete the item
            $delete_stmt = $pdo->prepare("DELETE FROM LostFoundItems WHERE ItemId = ?");
            $result = $delete_stmt->execute([$item_id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Item report deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete item report']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>