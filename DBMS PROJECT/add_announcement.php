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
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $club_name = trim($_POST['club_name']);
    $user_id = $_SESSION['user_id'];
    
    // Handle photo upload
    $photo_name = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (in_array($_FILES['photo']['type'], $allowed_types) && $_FILES['photo']['size'] <= $max_size) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo_name = 'announcement_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $photo_name;
            
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $error = 'Failed to upload photo';
                $photo_name = '';
            }
        } else {
            $error = 'Invalid photo file. Please upload JPG, PNG, or GIF files under 5MB.';
        }
    }
    
    if (empty($error) && !empty($title) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO Announcements (Title, Description, UserId, ClubName, Photo) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$title, $description, $user_id, $club_name, $photo_name])) {
            $success = 'Announcement posted successfully!';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Failed to post announcement. Please try again.';
        }
    } elseif (empty($error)) {
        $error = 'Please fill in all required fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Announcement - IIITDMJ Campus Portal</title>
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
        
        .photo-upload { 
            border: 2px dashed #ddd; 
            border-radius: 5px; 
            padding: 20px; 
            text-align: center; 
            cursor: pointer; 
            margin-top: 5px; 
        }
        
        .photo-upload:hover { 
            border-color: #0a5f2e; 
        }
        
        .photo-upload input { 
            display: none; 
        }
        
        .photo-preview { 
            margin-top: 10px; 
            display: none; 
        }
        
        .photo-preview img { 
            max-width: 100%; 
            max-height: 200px; 
            border-radius: 5px; 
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
        <h1>Add New Announcement</h1>
        <p>Share news and updates with the campus community</p>
    </header>
    
    <div class="container">
        <div class="form-container">
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Announcement Title *</label>
                    <input type="text" id="title" name="title" class="form-input" required 
                           value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-textarea" required 
                              placeholder="Provide detailed information about your announcement..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="club_name">Club/Organization (Optional)</label>
                    <select id="club_name" name="club_name" class="form-select">
                        <option value="">General Announcement</option>
                        <option value="Sports Club" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'Sports Club') ? 'selected' : ''; ?>>Sports Club</option>
                        <option value="SAAZ Music Club" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'SAAZ Music Club') ? 'selected' : ''; ?>>SAAZ Music Club</option>
                        <option value="Jagriti Social Initiative" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'Jagriti Social Initiative') ? 'selected' : ''; ?>>Jagriti Social Initiative</option>
                        <option value="Avartan Dance Club" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'Avartan Dance Club') ? 'selected' : ''; ?>>Avartan Dance Club</option>
                        <option value="Abhivyakti Drama Club" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'Abhivyakti Drama Club') ? 'selected' : ''; ?>>Abhivyakti Drama Club</option>
                        <option value="CodeChef IIITDMJ" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'CodeChef IIITDMJ') ? 'selected' : ''; ?>>CodeChef IIITDMJ</option>
                        <option value="Technical Society" <?php echo (isset($_POST['club_name']) && $_POST['club_name'] == 'Technical Society') ? 'selected' : ''; ?>>Technical Society</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="photo">Upload Photo (Optional)</label>
                    <div class="photo-upload" id="photo-upload">
                        <p>Click to upload a photo</p>
                        <p style="font-size: 12px; color: #666;">JPG, PNG, GIF - Max 5MB</p>
                        <input type="file" id="photo" name="photo" accept="image/*">
                    </div>
                    <div class="photo-preview" id="photo-preview">
                        <img id="preview-image" src="#" alt="Preview">
                    </div>
                </div>
                
                <div class="form-group">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Post Announcement</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Photo upload preview
        document.getElementById('photo-upload').addEventListener('click', function() {
            document.getElementById('photo').click();
        });
        
        document.getElementById('photo').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                    document.getElementById('photo-preview').style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
</body>
</html>