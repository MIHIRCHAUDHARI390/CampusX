<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $item_type = $_POST['item_type'];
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
            $photo_name = 'lendborrow_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $photo_name;
            
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $error = 'Failed to upload photo';
                $photo_name = '';
            }
        } else {
            $error = 'Invalid photo file. Please upload JPG, PNG, or GIF files under 5MB.';
        }
    }
    
    if (empty($error) && !empty($item_name) && !empty($description) && !empty($item_type)) {
        $stmt = $pdo->prepare("INSERT INTO LendBorrowItems (ItemName, Description, ItemType, UserId, Photo) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$item_name, $description, $item_type, $user_id, $photo_name])) {
            $success = 'Item posted successfully!';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Failed to post item. Please try again.';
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
    <title>Add Lend/Borrow Item - IIITDMJ Campus Portal</title>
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
        <h1>Post Lend/Borrow Item</h1>
        <p>Share or request items within the campus community</p>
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
                    <label for="item_type">Type *</label>
                    <select id="item_type" name="item_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="lend" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'lend') ? 'selected' : ''; ?>>Available to Lend</option>
                        <option value="borrow" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'borrow') ? 'selected' : ''; ?>>Looking to Borrow</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="item_name">Item Name *</label>
                    <input type="text" id="item_name" name="item_name" class="form-input" required 
                           placeholder="e.g., Scientific Calculator, Textbook, Laptop Charger..."
                           value="<?php echo isset($_POST['item_name']) ? htmlspecialchars($_POST['item_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-textarea" required 
                              placeholder="Provide details about the item, condition, duration, etc..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="photo">Upload Photo (Optional)</label>
                    <div class="photo-upload" id="photo-upload">
                        <p>Click to upload a photo of the item</p>
                        <p style="font-size: 12px; color: #666;">JPG, PNG, GIF - Max 5MB</p>
                        <input type="file" id="photo" name="photo" accept="image/*">
                    </div>
                    <div class="photo-preview" id="photo-preview">
                        <img id="preview-image" src="#" alt="Preview">
                    </div>
                </div>
                
                <div class="form-group">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn">Post Item</button>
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