<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch latest announcements
$announcements_query = "SELECT a.*, u.Name as author_name 
                       FROM Announcements a 
                       JOIN Users u ON a.UserId = u.UserId 
                       ORDER BY a.CreatedAt DESC LIMIT 10";
$announcements_result = $pdo->query($announcements_query);
$announcements = $announcements_result ? $announcements_result->fetchAll(PDO::FETCH_ASSOC) : [];

// Fetch lost & found items
$lostfound_query = "SELECT l.*, u.Name as reporter_name, u.Email as reporter_email
                   FROM LostFoundItems l 
                   JOIN Users u ON l.ReportedBy = u.UserId 
                   WHERE l.Status = 'active'
                   ORDER BY l.CreatedAt DESC LIMIT 10";
$lostfound_result = $pdo->query($lostfound_query);
$lostItems = $lostfound_result ? $lostfound_result->fetchAll(PDO::FETCH_ASSOC) : [];

// Fetch upcoming events
$events_query = "SELECT e.*, u.Name as organizer_name, u.Email as organizer_email,
                 (SELECT COUNT(*) FROM EventRSVPs r WHERE r.EventId = e.EventId) as rsvp_count
                 FROM Events e 
                 JOIN Users u ON e.OrganizedBy = u.UserId 
                 WHERE e.EventDate >= CURDATE()
                 ORDER BY e.EventDate ASC LIMIT 10";
$events_result = $pdo->query($events_query);
$events = $events_result ? $events_result->fetchAll(PDO::FETCH_ASSOC) : [];

// Fetch lend & borrow items
$lendborrow_query = "SELECT l.*, u.Name as owner_name, u.Email as owner_email
                     FROM LendBorrowItems l 
                     JOIN Users u ON l.UserId = u.UserId 
                     WHERE l.Status = 'available'
                     ORDER BY l.CreatedAt DESC LIMIT 10";
$lendborrow_result = $pdo->query($lendborrow_query);
$lendItems = $lendborrow_result ? $lendborrow_result->fetchAll(PDO::FETCH_ASSOC) : [];

// Get current user info
$user_query = "SELECT * FROM Users WHERE UserId = ?";
$user_stmt = $pdo->prepare($user_query);
$user_stmt->execute([$_SESSION['user_id']]);
$current_user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// If user not found, redirect to login
if (!$current_user) {
    session_destroy();
    header('Location: login.php');
    exit();
}

if (isset($current_user['Role'])) {
  $_SESSION['user_role'] = $current_user['Role'];
}

$canManageClubContent = in_array($current_user['Role'] ?? ($_SESSION['user_role'] ?? 'student'), ['admin', 'club'], true);
$isAdmin = ($current_user['Role'] ?? ($_SESSION['user_role'] ?? 'student')) === 'admin';

$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IIITDMJ Campus Portal</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
    
    .top-marquee { background: #0a5f2e; color: white; padding: 10px; text-align: center; }
    .top-marquee marquee { font-size: 14px; }
    
    header { background: #0a5f2e; color: white; text-align: center; padding: 25px 20px; }
    header h1 { font-size: 2.5rem; margin-bottom: 10px; }
    header p { font-size: 1.2rem; opacity: 0.9; }
    
    .user-info { background: #0d7a3d; padding: 10px; text-align: center; color: white; }
    .user-info span { font-weight: bold; }
    .logout-btn { 
      background: #dc3545; color: white; border: none; padding: 5px 10px; 
      border-radius: 3px; cursor: pointer; margin-left: 10px; 
    }
    
    nav { background: #0d7a3d; padding: 10px 0; }
    nav ul { display: flex; justify-content: center; list-style: none; flex-wrap: wrap; }
    nav li { margin: 0 10px; }
    nav a { color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; }
    nav a:hover { background: rgba(255,255,255,0.2); }
    
    main { max-width: 1200px; margin: 0 auto; padding: 20px; }
    section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    h2 { color: #0a5f2e; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #eaeaea; }
    
    .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; }
    .card { background: #f9f9f9; padding: 15px; border-radius: 8px; border-left: 4px solid #0a5f2e; }
    .card h3 { color: #0a5f2e; margin-bottom: 8px; font-size: 1.1rem; }
    .card p { margin-bottom: 6px; color: #555; font-size: 0.95rem; }
    .card .photo { width: 100%; height: 150px; object-fit: cover; border-radius: 6px; margin: 10px 0; background: #e0e0e0; }
    
    .btn { background: #0a5f2e; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; margin-top: 8px; }
    .btn:hover { background: #0d7a3d; }
    
    .status { 
      padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: bold; 
      display: inline-block; margin-top: 8px; 
    }
    .status.active { background: #d4edda; color: #155724; }
    .status.available { background: #d1ecf1; color: #0c5460; }

    .flash-success, .flash-error {
      max-width: 1200px; margin: 15px auto; padding: 12px 16px; border-radius: 6px; font-weight: 500;
    }
    .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    
    .email-link {
      color: #0a5f2e !important;
      text-decoration: none;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    
    .email-link:hover {
      text-decoration: underline;
      background: #f0f8f0;
      padding: 2px 5px;
      border-radius: 3px;
    }
    
    .add-new { text-align: center; margin: 15px 0; }
    .add-new a { background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; }
    .permission-hint { display: inline-block; padding: 8px 12px; border-radius: 5px; background: #f1f1f1; color: #555; font-size: 0.9rem; }
    
    footer { background: #333; color: white; text-align: center; padding: 15px; margin-top: 30px; }
    
    @media (max-width: 768px) {
      .card-grid { grid-template-columns: 1fr; }
      nav ul { flex-direction: column; align-items: center; }
    }
  </style>
</head>
<body>

<!-- Top Marquee -->
<div class="top-marquee">
  <marquee scrollamount="7">
    🔔 Welcome to IIITDMJ Campus Portal • Lost & Found • Club Announcements • Events • Lend & Borrow • Stay Updated 🔔
  </marquee>
</div>

<header>
  <h1>IIITDMJ Campus Portal</h1>
  <p>Your One-Stop Platform for Campus Activities</p>
</header>

<div class="user-info">
  Welcome, <span><?php echo htmlspecialchars($current_user['Name']); ?></span> 
  (<span><?php echo htmlspecialchars($current_user['Email']); ?></span>)
  <a href="logout.php" class="logout-btn">Logout</a>
</div>

  <nav>
    <ul>
      <li><a href="#announcements">📢 Announcements</a></li>
      <li><a href="#lost-found">🔍 Lost & Found</a></li>
      <li><a href="#events">🎭 Events</a></li>
      <li><a href="#lend-borrow">🔄 Lend & Borrow</a></li>
      <li><a href="manage_lostfound.php">📋 My Reports</a></li>
      <li><a href="profile.php">👤 Profile</a></li>
    </ul>
  </nav><main>
  <?php if ($flashSuccess): ?>
    <div class="flash-success"><?php echo htmlspecialchars($flashSuccess); ?></div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="flash-error"><?php echo htmlspecialchars($flashError); ?></div>
  <?php endif; ?>
  <!-- Club Announcements Section -->
  <section id="announcements">
    <h2>📢 Campus Announcements</h2>
    <div class="add-new">
      <?php if ($canManageClubContent): ?>
        <a href="add_announcement.php">+ Post New Announcement</a>
      <?php else: ?>
        <span class="permission-hint">Only club representatives or admins can post announcements.</span>
      <?php endif; ?>
    </div>
    <div class="card-grid">
      <?php if (empty($announcements)): ?>
        <p>No announcements yet. Be the first to post!</p>
      <?php else: ?>
        <?php foreach ($announcements as $announcement): ?>
          <div class="card">
            <?php if ($announcement['Photo']): ?>
              <img src="uploads/<?php echo htmlspecialchars($announcement['Photo']); ?>" class="photo" alt="Announcement">
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($announcement['Title']); ?></h3>
            <p><?php echo htmlspecialchars($announcement['Description']); ?></p>
            <?php if ($announcement['ClubName']): ?>
              <p><strong>Club:</strong> <?php echo htmlspecialchars($announcement['ClubName']); ?></p>
            <?php endif; ?>
            <p><strong>Posted by:</strong> <?php echo htmlspecialchars($announcement['author_name']); ?></p>
            <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($announcement['CreatedAt'])); ?></p>
            <?php if ($isAdmin): ?>
              <form method="POST" action="delete_announcement.php" style="margin-top: 10px;" onsubmit="return confirm('Delete this announcement? This cannot be undone.');">
                <input type="hidden" name="announcement_id" value="<?php echo (int)$announcement['AnnouncementId']; ?>">
                <button type="submit" class="btn" style="background: #dc3545;">Delete Announcement</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Lost & Found Section -->
  <section id="lost-found">
    <h2>🔍 Lost & Found Items</h2>
    <div class="add-new">
      <a href="add_lostfound.php">+ Report Lost/Found Item</a>
      <a href="manage_lostfound.php" style="background: #17a2b8; margin-left: 10px;">📋 Manage My Reports</a>
    </div>
    <div class="card-grid">
      <?php if (empty($lostItems)): ?>
        <p>No lost/found items reported yet.</p>
      <?php else: ?>
        <?php foreach ($lostItems as $item): ?>
          <div class="card">
            <?php if ($item['Photo']): ?>
              <img src="uploads/<?php echo htmlspecialchars($item['Photo']); ?>" class="photo" alt="Item">
            <?php endif; ?>
            <h3><?php echo ucfirst($item['ItemType']); ?>: <?php echo htmlspecialchars($item['ItemName']); ?></h3>
            <p><?php echo htmlspecialchars($item['Description']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($item['Location']); ?></p>
            <p><strong>Reported by:</strong> <?php echo htmlspecialchars($item['reporter_name']); ?></p>
            <p><strong>Contact:</strong> 
              <a href="mailto:<?php echo urlencode($item['reporter_email']); ?>?subject=<?php echo urlencode('Regarding ' . ucfirst($item['ItemType']) . ' Item: ' . $item['ItemName']); ?>&body=<?php echo urlencode('Hi ' . $item['reporter_name'] . ',

I saw your ' . $item['ItemType'] . ' item report on IIITDMJ Campus Portal.

Item: ' . $item['ItemName'] . '
Location: ' . $item['Location'] . '

Please let me know if this is still available.

Thanks!'); ?>" 
                 class="email-link" 
                 title="Click to send email">
                📧 <?php echo htmlspecialchars($item['reporter_email']); ?>
              </a>
              <button onclick="openGmail('<?php echo htmlspecialchars($item['reporter_email']); ?>', '<?php echo htmlspecialchars('Regarding ' . ucfirst($item['ItemType']) . ' Item: ' . $item['ItemName']); ?>', '<?php echo htmlspecialchars('Hi ' . $item['reporter_name'] . ',\n\nI saw your ' . $item['ItemType'] . ' item report on IIITDMJ Campus Portal.\n\nItem: ' . $item['ItemName'] . '\nLocation: ' . $item['Location'] . '\n\nPlease let me know if this is still available.\n\nThanks!'); ?>')" 
                     style="background: #dd4b39; color: white; border: none; padding: 4px 8px; border-radius: 3px; margin-left: 5px; cursor: pointer; font-size: 0.8rem;"
                     title="Open Gmail compose">
                📬 Gmail
              </button>
              <button onclick="copyEmail('<?php echo htmlspecialchars($item['reporter_email']); ?>')" 
                     style="background: #6c757d; color: white; border: none; padding: 4px 8px; border-radius: 3px; margin-left: 5px; cursor: pointer; font-size: 0.8rem;"
                     title="Copy email address">
                📋 Copy
              </button>
            </p>
            <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($item['CreatedAt'])); ?></p>
            <span class="status active"><?php echo strtoupper($item['Status']); ?></span>
            
            <?php if ($item['ReportedBy'] == $_SESSION['user_id']): ?>
              <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                <small style="color: #0a5f2e; font-weight: bold;">Your Report</small>
                <button onclick="quickResolve(<?php echo $item['ItemId']; ?>)" style="background: #28a745; color: white; border: none; padding: 4px 8px; border-radius: 3px; font-size: 0.8rem; margin-left: 10px; cursor: pointer;">✓ Found</button>
                <a href="manage_lostfound.php" style="background: #17a2b8; color: white; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 0.8rem; margin-left: 5px;">Manage</a>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Events Section -->
  <section id="events">
    <h2>🎭 Upcoming Events</h2>
    <div class="add-new">
      <?php if ($canManageClubContent): ?>
        <a href="add_event.php">+ Create New Event</a>
      <?php else: ?>
        <span class="permission-hint">Only club representatives or admins can create events.</span>
      <?php endif; ?>
    </div>
    <div class="card-grid">
      <?php if (empty($events)): ?>
        <p>No upcoming events scheduled.</p>
      <?php else: ?>
        <?php foreach ($events as $event): ?>
          <div class="card">
            <h3><?php echo htmlspecialchars($event['EventName']); ?></h3>
            <p><?php echo htmlspecialchars($event['Description']); ?></p>
            <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($event['EventDate'])); ?></p>
            <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($event['EventTime'])); ?></p>
            <p><strong>Venue:</strong> <?php echo htmlspecialchars($event['Venue']); ?></p>
            <p><strong>Organized by:</strong> 
              <a href="mailto:<?php echo urlencode($event['organizer_email']); ?>?subject=<?php echo urlencode('Inquiry about Event: ' . $event['EventName']); ?>&body=<?php echo urlencode('Hi ' . $event['organizer_name'] . ',

I have a question about your event on IIITDMJ Campus Portal.

Event: ' . $event['EventName'] . '
Date: ' . date('F j, Y', strtotime($event['EventDate'])) . ' at ' . date('g:i A', strtotime($event['EventTime'])) . '
Venue: ' . $event['Venue'] . '

Please let me know more details.

Thanks!'); ?>" 
                 class="email-link" 
                 title="Click to contact event organizer">
                📧 <?php echo htmlspecialchars($event['organizer_name']); ?>
              </a>
              <button onclick="openGmail('<?php echo htmlspecialchars($event['organizer_email']); ?>', '<?php echo htmlspecialchars('Inquiry about Event: ' . $event['EventName']); ?>', '<?php echo htmlspecialchars('Hi ' . $event['organizer_name'] . ',\n\nI have a question about your event on IIITDMJ Campus Portal.\n\nEvent: ' . $event['EventName'] . '\nDate: ' . date('F j, Y', strtotime($event['EventDate'])) . ' at ' . date('g:i A', strtotime($event['EventTime'])) . '\nVenue: ' . $event['Venue'] . '\n\nPlease let me know more details.\n\nThanks!'); ?>')" 
                     style="background: #dd4b39; color: white; border: none; padding: 4px 8px; border-radius: 3px; margin-left: 5px; cursor: pointer; font-size: 0.8rem;">
                📬 Gmail
              </button>
            </p>
            <p><strong>RSVPs:</strong> <?php echo $event['rsvp_count']; ?>/<?php echo $event['MaxParticipants']; ?></p>
            <a href="rsvp_event.php?id=<?php echo $event['EventId']; ?>" class="btn">RSVP Now</a>
            <?php if ($isAdmin): ?>
              <form method="POST" action="delete_event.php" style="margin-top: 10px;" onsubmit="return confirm('Delete this event? This cannot be undone.');">
                <input type="hidden" name="event_id" value="<?php echo (int)$event['EventId']; ?>">
                <button type="submit" class="btn" style="background: #dc3545;">Delete Event</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Lend & Borrow Section -->
  <section id="lend-borrow">
    <h2>🔄 Lend & Borrow</h2>
    <div class="add-new">
      <a href="add_lendborrow.php">+ Post Item</a>
    </div>
    <div class="card-grid">
      <?php if (empty($lendItems)): ?>
        <p>No items posted for lending/borrowing yet.</p>
      <?php else: ?>
        <?php foreach ($lendItems as $item): ?>
          <div class="card">
            <?php if ($item['Photo']): ?>
              <img src="uploads/<?php echo htmlspecialchars($item['Photo']); ?>" class="photo" alt="Item">
            <?php endif; ?>
            <h3><?php echo $item['ItemType'] === 'lend' ? 'Available: ' : 'Wanted: '; ?><?php echo htmlspecialchars($item['ItemName']); ?></h3>
            <p><?php echo htmlspecialchars($item['Description']); ?></p>
            <p><strong>Posted by:</strong> <?php echo htmlspecialchars($item['owner_name']); ?></p>
            <p><strong>Contact:</strong> 
              <a href="mailto:<?php echo urlencode($item['owner_email']); ?>?subject=<?php echo urlencode('Regarding ' . ($item['ItemType'] === 'lend' ? 'Borrowing' : 'Lending') . ': ' . $item['ItemName']); ?>&body=<?php echo urlencode('Hi ' . $item['owner_name'] . ',

I saw your ' . ($item['ItemType'] === 'lend' ? 'item available for lending' : 'borrow request') . ' on IIITDMJ Campus Portal.

Item: ' . $item['ItemName'] . '

' . ($item['ItemType'] === 'lend' ? 'I would like to borrow this item.' : 'I have this item available for you.') . '

Please let me know the details.

Thanks!'); ?>" 
                 class="email-link" 
                 title="Click to send email">
                📧 <?php echo htmlspecialchars($item['owner_email']); ?>
              </a>
              <button onclick="openGmail('<?php echo htmlspecialchars($item['owner_email']); ?>', '<?php echo htmlspecialchars('Regarding ' . ($item['ItemType'] === 'lend' ? 'Borrowing' : 'Lending') . ': ' . $item['ItemName']); ?>', '<?php echo htmlspecialchars('Hi ' . $item['owner_name'] . ',\n\nI saw your ' . ($item['ItemType'] === 'lend' ? 'item available for lending' : 'borrow request') . ' on IIITDMJ Campus Portal.\n\nItem: ' . $item['ItemName'] . '\n\n' . ($item['ItemType'] === 'lend' ? 'I would like to borrow this item.' : 'I have this item available for you.') . '\n\nPlease let me know the details.\n\nThanks!'); ?>')" 
                     style="background: #dd4b39; color: white; border: none; padding: 4px 8px; border-radius: 3px; margin-left: 5px; cursor: pointer; font-size: 0.8rem;">
                📬 Gmail
              </button>
            </p>
            <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($item['CreatedAt'])); ?></p>
            <span class="status available"><?php echo strtoupper($item['Status']); ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<footer>
  <p>IIITDM Jabalpur &copy; 2024 - Campus Portal</p>
</footer>

<script>
function quickResolve(itemId) {
    if (confirm('Mark this item as found/resolved? This will remove it from active listings.')) {
        fetch('ajax_lostfound.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=resolve&item_id=' + itemId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload(); // Refresh page to show updated status
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}

function openGmail(email, subject, body) {
    // Try Gmail web interface first
    const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(email)}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    
    // Open in new tab
    const newTab = window.open(gmailUrl, '_blank');
    
    // If popup was blocked, try direct mailto as fallback
    if (!newTab) {
        const mailtoUrl = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        window.location.href = mailtoUrl;
    }
}

function copyEmail(email) {
    // Create a temporary input to copy email
    const tempInput = document.createElement('input');
    tempInput.value = email;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    
    // Show feedback
    alert('Email address copied to clipboard: ' + email);
}
</script>

</body>
</html>

