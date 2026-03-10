<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;

    if ($eventId > 0) {
        $stmt = $pdo->prepare('DELETE FROM Events WHERE EventId = ?');
        if ($stmt->execute([$eventId])) {
            $_SESSION['flash_success'] = 'Event deleted successfully.';
        } else {
            $_SESSION['flash_error'] = 'Failed to delete event. Please try again.';
        }
    } else {
        $_SESSION['flash_error'] = 'Invalid event selected.';
    }
} else {
    $_SESSION['flash_error'] = 'Invalid request method.';
}

header('Location: index.php#events');
exit();
