<?php
/**
 * Image Management Panel
 * Upload and manage portfolio images
 * Uploaded images replace the originals without deleting them
 */

// Define image categories with their paths
$imageCategories = [
    'profile' => [
        'name' => 'Profile Images',
        'original' => 'assets/img/profile/',
        'upload' => 'assets/uploads/profile/',
        'images' => ['profile-1.webp', 'profile-square-2.webp']
    ],
    'portfolio' => [
        'name' => 'Portfolio Images',
        'original' => 'assets/img/portfolio/',
        'upload' => 'assets/uploads/portfolio/',
        'images' => ['portfolio-1.webp', 'portfolio-2.webp', 'portfolio-4.webp', 'portfolio-5.webp', 'portfolio-7.webp', 'portfolio-8.webp', 'portfolio-10.webp', 'portfolio-11.webp']
    ]
];

$uploadMessage = '';
$uploadError = '';

// Handle image deletion (revert to original)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $category = $_POST['category'] ?? '';
    $imageName = $_POST['imageName'] ?? '';
    
    if (!isset($imageCategories[$category])) {
        $uploadError = 'Invalid category selected.';
    } elseif (!in_array($imageName, $imageCategories[$category]['images'])) {
        $uploadError = 'Invalid image name selected.';
    } else {
        $uploadPath = $imageCategories[$category]['upload'] . basename($imageName);
        
        if (file_exists($uploadPath)) {
            if (unlink($uploadPath)) {
                $uploadMessage = "Image '$imageName' reverted to original. The uploaded version has been deleted.";
            } else {
                $uploadError = 'Failed to delete the uploaded image. Check file permissions.';
            }
        } else {
            $uploadError = 'No uploaded version found for this image.';
        }
    }
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $category = $_POST['category'] ?? '';
    $imageName = $_POST['imageName'] ?? '';
    
    if (!isset($imageCategories[$category])) {
        $uploadError = 'Invalid category selected.';
    } elseif (!in_array($imageName, $imageCategories[$category]['images'])) {
        $uploadError = 'Invalid image name selected.';
    } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'File upload failed. Error code: ' . $_FILES['image']['error'];
    } else {
        $file = $_FILES['image'];
        $uploadDir = $imageCategories[$category]['upload'];
        $uploadPath = $uploadDir . basename($imageName);
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file type
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        
        // Detect MIME type with fallback for systems without fileinfo
        $mimeType = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        } elseif (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($file['tmp_name']);
        } else {
            // Fallback: check file extension
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $extToMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
            $mimeType = $extToMime[$ext] ?? 'unknown';
        }
        
        if (!in_array($mimeType, $allowedMimes)) {
            $uploadError = 'Invalid file type. Only JPEG, PNG, WebP, and GIF are allowed.';
        } else {
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $uploadMessage = "Image '$imageName' uploaded successfully! It will now replace the original in your portfolio.";
            } else {
                $uploadError = 'Failed to move uploaded file. Check directory permissions.';
            }
        }
    }
}

// Get image status (check if uploaded version exists)
function getImageStatus($category, $imageName) {
    global $imageCategories;
    $uploadPath = $imageCategories[$category]['upload'] . $imageName;
    return file_exists($uploadPath) ? 'uploaded' : 'original';
}

// Get image URL (prefer uploaded, fallback to original)
function getImageUrl($category, $imageName) {
    global $imageCategories;
    $uploadPath = $imageCategories[$category]['upload'] . $imageName;
    $originalPath = $imageCategories[$category]['original'] . $imageName;
    
    return file_exists($uploadPath) ? $uploadPath : $originalPath;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Image Management Panel - EasyFolio</title>
    <link href="assets/css/theme-config.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .image-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--border-radius-lg);
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition-base);
        }
        .image-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        .image-preview {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: var(--border-radius-md);
            margin-bottom: 15px;
        }
        .image-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .status-original {
            background: #e8f4fd;
            color: #0066cc;
        }
        .status-uploaded {
            background: #e8f5e9;
            color: #16a34a;
        }
        .upload-form {
            background: var(--color-light-background);
            padding: 25px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            color: var(--color-heading);
            margin-bottom: 8px;
        }
        .form-control {
            border-color: var(--color-border);
            color: var(--color-text-primary);
            padding: 10px 15px;
        }
        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
        }
        .btn-upload {
            background: var(--color-primary);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 30px;
            border-radius: var(--border-radius-md);
            cursor: pointer;
            transition: var(--transition-base);
        }
        .btn-upload:hover {
            background: var(--color-primary-dark);
            transform: translateY(-1px);
        }
        .alert {
            border-radius: var(--border-radius-md);
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
        }
        .alert-success {
            background: rgba(22, 163, 74, 0.1);
            color: #16a34a;
            border-left: 4px solid #16a34a;
        }
        .alert-danger {
            background: rgba(220, 38, 38, 0.1);
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition-base);
        }
        .btn-back:hover {
            color: var(--color-primary-dark);
        }
        .category-section {
            margin-bottom: 50px;
        }
        .category-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--color-heading);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--color-primary);
        }
        .image-name {
            font-size: 14px;
            color: var(--color-text-secondary);
            margin-bottom: 10px;
            font-weight: 500;
        }
        .delete-btn {
            background: #dc2626;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition-base);
        }
        .delete-btn:hover {
            background: #991b1b;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="index.html" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Portfolio</a>
        
        <h1 style="color: var(--color-heading); margin-bottom: 30px;">
            <i class="bi bi-image"></i> Image Management Panel
        </h1>
        
        <?php if ($uploadMessage): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($uploadMessage); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($uploadError): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($uploadError); ?>
            </div>
        <?php endif; ?>
        
        <div class="upload-form">
            <h3 style="color: var(--color-heading); margin-bottom: 20px;">Upload New Image</h3>
            <p style="color: var(--color-text-secondary); margin-bottom: 20px;">
                Select a category and image to replace. Your original images will be preserved in case you need to revert.
            </p>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category" class="form-label">Select Category</label>
                            <select id="category" name="category" class="form-control" required onchange="updateImageNames()">
                                <option value="">-- Choose Category --</option>
                                <?php foreach ($imageCategories as $key => $cat): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="imageName" class="form-label">Select Image to Replace</label>
                            <select id="imageName" name="imageName" class="form-control" required>
                                <option value="">-- First Select Category --</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image" class="form-label">Choose Image File (JPEG, PNG, WebP, GIF)</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                    <small style="color: var(--color-text-secondary);">Max file size: 5MB. Recommended size varies by image type.</small>
                </div>
                
                <button type="submit" class="btn-upload">
                    <i class="bi bi-cloud-upload"></i> Upload Image
                </button>
            </form>
        </div>
        
        <?php foreach ($imageCategories as $categoryKey => $category): ?>
            <div class="category-section">
                <h2 class="category-title"><?php echo $category['name']; ?></h2>
                
                <div class="image-grid">
                    <?php foreach ($category['images'] as $imageName): ?>
                        <?php 
                            $status = getImageStatus($categoryKey, $imageName);
                            $imageUrl = getImageUrl($categoryKey, $imageName);
                        ?>
                        <div class="image-card">
                            <img src="<?php echo $imageUrl; ?>" alt="<?php echo $imageName; ?>" class="image-preview">
                            
                            <div class="image-name"><?php echo $imageName; ?></div>
                            
                            <div class="image-status status-<?php echo $status; ?>">
                                <?php if ($status === 'uploaded'): ?>
                                    <i class="bi bi-check-circle"></i> Uploaded
                                <?php else: ?>
                                    <i class="bi bi-file-image"></i> Original
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($status === 'uploaded'): ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Delete uploaded version and revert to original?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="category" value="<?php echo $categoryKey; ?>">
                                    <input type="hidden" name="imageName" value="<?php echo $imageName; ?>">
                                    <button type="submit" class="delete-btn">
                                        <i class="bi bi-trash"></i> Revert to Original
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        
    </div>
    
    <script>
        function updateImageNames() {
            const categorySelect = document.getElementById('category');
            const imageNameSelect = document.getElementById('imageName');
            const category = categorySelect.value;
            
            const categories = <?php echo json_encode($imageCategories); ?>;
            
            imageNameSelect.innerHTML = '<option value="">-- Choose Image --</option>';
            
            if (category && categories[category]) {
                categories[category].images.forEach(imageName => {
                    const option = document.createElement('option');
                    option.value = imageName;
                    option.textContent = imageName;
                    imageNameSelect.appendChild(option);
                });
            }
        }
    </script>
</body>
</html>
