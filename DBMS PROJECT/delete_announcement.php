<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcementId = isset($_POST['announcement_id']) ? (int)$_POST['announcement_id'] : 0;

    if ($announcementId > 0) {
        $stmt = $pdo->prepare('DELETE FROM Announcements WHERE AnnouncementId = ?');
        if ($stmt->execute([$announcementId])) {
            $_SESSION['flash_success'] = 'Announcement deleted successfully.';
        } else {
            $_SESSION['flash_error'] = 'Failed to delete announcement. Please try again.';
        }
    } else {
        $_SESSION['flash_error'] = 'Invalid announcement selected.';
    }
} else {
    $_SESSION['flash_error'] = 'Invalid request method.';
}

header('Location: index.php#announcements');
exit();
