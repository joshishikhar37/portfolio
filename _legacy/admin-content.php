<?php
/**
 * Content Management Panel
 * Manage About, Skills, and Portfolio sections dynamically
 */

// Data file path
$dataFile = 'data/content-data.json';

// Create data directory if it doesn't exist
if (!is_dir('data')) {
    mkdir('data', 0755, true);
}

// Load existing data or create defaults
$contentData = [
    'about' => [
        'subtitle' => 'About Me',
        'title' => 'Project Manager & UI/UX Designer',
        'intro' => 'I transform complex ideas into intuitive digital experiences through strategic project management and user-centered design. With 8+ years of experience, I specialize in full-cycle project delivery using Agile methodologies, combining technical expertise with creative problem-solving to drive business results.',
        'description' => 'My approach integrates project management excellence with UI/UX design principles to ensure every deliverable exceeds expectations and delights users.',
        'personalInfo' => [
            'name' => 'Shikhar Joshi',
            'phone' => '+977 9845112233',
            'location' => 'Nepal',
            'email' => 'joshishikhar05@gmail.com',
            'specialization' => 'Project Management',
            'expertise' => 'Agile & UI/UX'
        ]
    ],
    'skills' => [
        ['name' => 'Project Management', 'description' => 'End-to-end project delivery with Agile and Scrum methodologies.', 'percentage' => 95],
        ['name' => 'UI/UX Design', 'description' => 'User-centered design with Figma and design thinking principles.', 'percentage' => 85],
        ['name' => 'React Development', 'description' => 'Frontend development expertise with modern React patterns.', 'percentage' => 80],
        ['name' => 'Team Leadership', 'description' => 'Cross-functional team management and stakeholder communication.', 'percentage' => 90]
    ],
    'portfolio' => [
        ['id' => 1, 'category' => 'filter-web', 'categoryLabel' => 'Web Application', 'title' => 'Enterprise Dashboard Platform', 'description' => 'Led full-cycle delivery of enterprise analytics dashboard using React and Figma design system.', 'image' => 'portfolio-1.webp'],
        ['id' => 2, 'category' => 'filter-design', 'categoryLabel' => 'Design System', 'title' => 'Comprehensive UI Component Library', 'description' => 'Built scalable Figma design system and React component library for multi-product ecosystem.', 'image' => 'portfolio-10.webp'],
        ['id' => 3, 'category' => 'filter-management', 'categoryLabel' => 'Project Management', 'title' => 'Agile Transformation Initiative', 'description' => 'Managed enterprise-wide Agile transformation for 50+ team members across multiple departments.', 'image' => 'portfolio-7.webp'],
        ['id' => 4, 'category' => 'filter-strategy', 'categoryLabel' => 'Strategy', 'title' => 'Digital Product Roadmap', 'description' => 'Developed 3-year digital transformation roadmap for Fortune 500 client generating $5M revenue.', 'image' => 'portfolio-4.webp'],
        ['id' => 5, 'category' => 'filter-web', 'categoryLabel' => 'Web Application', 'title' => 'SaaS Platform Redesign', 'description' => 'Orchestrated complete UX redesign and React migration improving user adoption by 45%.', 'image' => 'portfolio-2.webp'],
        ['id' => 6, 'category' => 'filter-design', 'categoryLabel' => 'Design System', 'title' => 'Mobile-First Design Framework', 'description' => 'Created responsive design framework used across 10+ mobile and web applications.', 'image' => 'portfolio-11.webp']
    ]
];

// Load from file if exists
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $loaded = json_decode($json, true);
    if ($loaded) {
        $contentData = $loaded;
    }
}

$message = '';
$error = '';

// Find latest export archive (zip or tar.gz) for quick download link in header
$latestArchive = null;
$archives = glob(__DIR__ . '/export-netlify-*');
if (!empty($archives)) {
    usort($archives, function($a, $b){ return filemtime($b) <=> filemtime($a); });
    $latestArchive = basename($archives[0]);
}

// THEME: read/write generated theme overrides
$themeGeneratedPath = __DIR__ . '/assets/css/theme-config.generated.css';
function read_generated_theme($path) {
    $vars = [];
    if (!file_exists($path)) return $vars;
    $css = file_get_contents($path);
    if (preg_match_all('/--([a-z0-9\-]+)\s*:\s*([^;]+)\s*;/', $css, $m)) {
        foreach ($m[1] as $i => $name) {
            $vars[$name] = trim($m[2][$i]);
        }
    }
    return $vars;
}

// Handle saving theme variables
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_theme') {
    $vars = [
        '--color-primary' => $_POST['color_primary'] ?? '',
        '--color-primary-dark' => $_POST['color_primary_dark'] ?? '',
        '--color-accent' => $_POST['color_accent'] ?? '',
        '--color-background' => $_POST['color_background'] ?? '',
        '--color-heading' => $_POST['color_heading'] ?? ''
    ];
    $css = ":root {\n";
    foreach ($vars as $k => $v) {
        if ($v) $css .= "    $k: $v;\n";
    }
    $css .= "}\n";
    if (!is_dir(dirname($themeGeneratedPath))) mkdir(dirname($themeGeneratedPath), 0755, true);
    file_put_contents($themeGeneratedPath, $css);
    $message = 'Theme updated and saved to assets/css/theme-config.generated.css';
}

// Handle revert theme request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'revert_theme') {
    if (file_exists($themeGeneratedPath)) {
        unlink($themeGeneratedPath);
        $message = 'Theme reverted to default (generated file removed).';
    } else {
        $message = 'No generated theme file to revert.';
    }
}

// Handle export request triggered from admin UI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'export_netlify') {
    // include exporter and run
    $exportScript = __DIR__ . '/tools/export-static.php';
    if (file_exists($exportScript)) {
        include_once $exportScript;
        if (function_exists('export_site')) {
            $excludes = [];
            if (!empty($_POST['exclude']) && is_array($_POST['exclude'])) {
                $excludes = array_map(function($v){ return trim($v); }, $_POST['exclude']);
            }
            $zip = export_site(['exclude' => $excludes]);
            if ($zip) {
                $message = 'Exported site. Zip: ' . basename($zip);
            } else {
                $error = 'Export failed. Check permissions.';
            }
        } else {
            $error = 'Exporter function not available.';
        }
    } else {
        $error = 'Export script not found.';
    }
}

// Handle About section updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_about') {
    $contentData['about'] = [
        'subtitle' => $_POST['subtitle'] ?? '',
        'title' => $_POST['title'] ?? '',
        'intro' => $_POST['intro'] ?? '',
        'description' => $_POST['description'] ?? '',
        'personalInfo' => [
            'name' => $_POST['name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'location' => $_POST['location'] ?? '',
            'email' => $_POST['email'] ?? '',
            'specialization' => $_POST['specialization'] ?? '',
            'expertise' => $_POST['expertise'] ?? ''
        ]
    ];
    saveData();
    $message = 'About section updated successfully!';
}

// Handle Stats updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_stats') {
    $stats = [];
    if (isset($_POST['stat_labels']) && is_array($_POST['stat_labels'])) {
        foreach ($_POST['stat_labels'] as $i => $label) {
            if (!empty($label) && !empty($_POST['stat_numbers'][$i])) {
                $stats[] = [
                    'number' => $_POST['stat_numbers'][$i],
                    'label' => $label
                ];
            }
        }
    }
    if (!empty($stats)) {
        $contentData['stats'] = $stats;
        saveData();
        $message = 'Stats updated successfully!';
    }
}

// Handle Skills updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_skill') {
    $skillIndex = (int)$_POST['skill_index'];
    if (isset($contentData['skills'][$skillIndex])) {
        $contentData['skills'][$skillIndex] = [
            'name' => $_POST['skill_name'] ?? '',
            'description' => $_POST['skill_description'] ?? '',
            'percentage' => (int)($_POST['skill_percentage'] ?? 0)
        ];
        saveData();
        $message = 'Skill updated successfully!';
    }
}

// Handle adding new skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_skill') {
    $contentData['skills'][] = [
        'name' => $_POST['skill_name'] ?? '',
        'description' => $_POST['skill_description'] ?? '',
        'percentage' => (int)($_POST['skill_percentage'] ?? 0)
    ];
    saveData();
    $message = 'New skill added successfully!';
}

// Handle deleting skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_skill') {
    $skillIndex = (int)$_POST['skill_index'];
    if (isset($contentData['skills'][$skillIndex])) {
        unset($contentData['skills'][$skillIndex]);
        $contentData['skills'] = array_values($contentData['skills']);
        saveData();
        $message = 'Skill deleted successfully!';
    }
}

// Handle Portfolio updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_portfolio') {
    $imageFile = handlePortfolioImageUpload();
    
    $portfolioId = (int)$_POST['portfolio_id'];
    foreach ($contentData['portfolio'] as &$item) {
        if ($item['id'] === $portfolioId) {
            $item = [
                'id' => $portfolioId,
                'category' => $_POST['category'] ?? '',
                'categoryLabel' => $_POST['categoryLabel'] ?? '',
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'image' => $imageFile ?: ($item['image'] ?? '')
            ];
            break;
        }
    }
    saveData();
    $message = 'Portfolio item updated successfully!';
}

// Handle deleting portfolio
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_portfolio') {
    $portfolioId = (int)$_POST['portfolio_id'];
    $contentData['portfolio'] = array_filter($contentData['portfolio'], fn($p) => $p['id'] !== $portfolioId);
    $contentData['portfolio'] = array_values($contentData['portfolio']);
    saveData();
    $message = 'Portfolio item deleted successfully!';
}

// Handle image upload for portfolio
function handlePortfolioImageUpload() {
    if (!isset($_FILES['portfolio_image']) || $_FILES['portfolio_image']['error'] === UPLOAD_ERR_NO_FILE) {
        return $_POST['image'] ?? '';
    }
    
    if ($_FILES['portfolio_image']['error'] !== UPLOAD_ERR_OK) {
        global $uploadError;
        $uploadError = 'File upload failed. Error code: ' . $_FILES['portfolio_image']['error'];
        return $_POST['image'] ?? '';
    }
    
    $uploadDir = 'assets/uploads/portfolio/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $file = $_FILES['portfolio_image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    
    if (!in_array($ext, $allowedExts)) {
        global $uploadError;
        $uploadError = 'Invalid file type. Only JPEG, PNG, WebP, and GIF are allowed.';
        return $_POST['image'] ?? '';
    }
    
    $filename = 'portfolio-' . time() . '.' . $ext;
    $uploadPath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    } else {
        global $uploadError;
        $uploadError = 'Failed to save uploaded image. Check directory permissions.';
        return $_POST['image'] ?? '';
    }
}

// Handle adding new portfolio item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_portfolio') {
    $imageFile = handlePortfolioImageUpload();
    
    $maxId = 0;
    if (!empty($contentData['portfolio'])) {
        $ids = array_column($contentData['portfolio'], 'id');
        $maxId = max($ids);
    }
    $newId = $maxId + 1;
    $contentData['portfolio'][] = [
        'id' => $newId,
        'category' => $_POST['category'] ?? 'filter-other',
        'categoryLabel' => $_POST['categoryLabel'] ?? 'Other',
        'title' => $_POST['title'] ?? 'New Project',
        'description' => $_POST['description'] ?? '',
        'image' => $imageFile
    ];
    saveData();
    $message = 'New portfolio item added successfully!';
}

// Handle Services add/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_service') {
    $maxId = 0;
    if (!empty($contentData['services'])) {
        $ids = array_column($contentData['services'], 'id');
        $maxId = max($ids);
    }
    $newId = $maxId + 1;
    $contentData['services'][] = [
        'id' => $newId,
        'title' => $_POST['title'] ?? 'New Service',
        'subtitle' => $_POST['subtitle'] ?? '',
        'description' => $_POST['description'] ?? ''
    ];
    saveData();
    $message = 'Service added successfully!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_service') {
    $serviceId = (int)$_POST['service_id'];
    foreach ($contentData['services'] as &$s) {
        if ($s['id'] === $serviceId) {
            $s['title'] = $_POST['title'] ?? $s['title'];
            $s['subtitle'] = $_POST['subtitle'] ?? $s['subtitle'];
            $s['description'] = $_POST['description'] ?? $s['description'];
            break;
        }
    }
    saveData();
    $message = 'Service updated successfully!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_service') {
    $serviceId = (int)$_POST['service_id'];
    $contentData['services'] = array_filter($contentData['services'], fn($s) => $s['id'] !== $serviceId);
    $contentData['services'] = array_values($contentData['services']);
    saveData();
    $message = 'Service deleted successfully!';
}

function saveData() {
    global $contentData, $dataFile;
    file_put_contents($dataFile, json_encode($contentData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// Helper: list available portfolio images from uploads and originals
function getAvailablePortfolioImages() {
    $list = [];
    $uploadDir = __DIR__ . '/assets/uploads/portfolio';
    $origDir = __DIR__ . '/assets/img/portfolio';
    if (is_dir($uploadDir)) {
        $files = scandir($uploadDir);
        foreach ($files as $f) {
            if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp','gif'])) {
                $list[] = $f;
            }
        }
    }
    if (is_dir($origDir)) {
        $files = scandir($origDir);
        foreach ($files as $f) {
            if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp','gif'])) {
                if (!in_array($f, $list)) $list[] = $f;
            }
        }
    }
    return $list;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Content Management - EasyFolio</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .section-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--border-radius-lg);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-sm);
        }
        .form-section {
            background: var(--color-light-background);
            padding: 20px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 30px;
        }
        .section-title {
            color: var(--color-heading);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--color-primary);
        }
        .skill-item, .portfolio-item {
            background: white;
            border-left: 4px solid var(--color-primary);
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            transition: var(--transition-base);
        }
        .skill-item:hover, .portfolio-item:hover {
            box-shadow: var(--shadow-md);
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
        }
        .alert {
            border-radius: var(--border-radius-md);
            border: none;
            margin-bottom: 20px;
        }
        .category-badge {
            display: inline-block;
            background: var(--color-primary);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Portfolio</a>
        <?php if (!empty($latestArchive)): ?>
            <a href="<?php echo htmlspecialchars($latestArchive); ?>" class="btn btn-sm btn-outline-success" style="float:right; margin-left:10px;" download>
                <i class="bi bi-download"></i> Download Latest Export
            </a>
        <?php endif; ?>
        
        <h1 style="color: var(--color-heading); margin-bottom: 30px;">
            <i class="bi bi-sliders"></i> Content Management
        </h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- ABOUT SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-person"></i> About Section</h2>
            
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Edit About Content</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_about">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['subtitle']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Main Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['title']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Introduction (Lead Text)</label>
                        <textarea name="intro" class="form-control" rows="3" required><?php echo htmlspecialchars($contentData['about']['intro']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" required><?php echo htmlspecialchars($contentData['about']['description']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['phone']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['location']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['email']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['specialization']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expertise</label>
                            <input type="text" name="expertise" class="form-control" value="<?php echo htmlspecialchars($contentData['about']['personalInfo']['expertise']); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save About Section
                    </button>
                </form>
            </div>
        </div>

        <!-- STATS SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-graph-up"></i> Statistics</h2>
            
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Edit Statistics</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_stats">
                    
                    <?php foreach ($contentData['stats'] as $index => $stat): ?>
                    <div class="row mb-3" style="padding-bottom: 15px; border-bottom: 1px solid var(--color-border);">
                        <div class="col-md-6">
                            <label class="form-label">Number <?php echo $index + 1; ?></label>
                            <input type="text" name="stat_numbers[]" class="form-control" value="<?php echo htmlspecialchars($stat['number']); ?>" placeholder="e.g., 8+" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Label <?php echo $index + 1; ?></label>
                            <input type="text" name="stat_labels[]" class="form-control" value="<?php echo htmlspecialchars($stat['label']); ?>" placeholder="e.g., Years Experience" required>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Statistics
                    </button>
                </form>
            </div>
        </div>

        <!-- SKILLS SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-lightning"></i> Skills</h2>
            
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Add New Skill</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_skill">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Skill Name</label>
                            <input type="text" name="skill_name" class="form-control" placeholder="e.g., Project Management" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Proficiency (0-100%)</label>
                            <input type="number" name="skill_percentage" class="form-control" min="0" max="100" placeholder="85" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="skill_description" class="form-control" rows="2" placeholder="Brief description of this skill" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add Skill
                    </button>
                </form>
            </div>
            
            <div>
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Current Skills</h3>
                <?php foreach ($contentData['skills'] as $index => $skill): ?>
                    <div class="skill-item">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div style="flex: 1;">
                                <h5 style="margin: 0 0 5px 0; color: var(--color-primary);"><?php echo htmlspecialchars($skill['name']); ?></h5>
                                <p style="margin: 0 0 8px 0; font-size: 13px;"><?php echo htmlspecialchars($skill['description']); ?></p>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width: <?php echo $skill['percentage']; ?>%"></div>
                                </div>
                                <small style="color: var(--color-text-secondary);">Proficiency: <?php echo $skill['percentage']; ?>%</small>
                            </div>
                            <form method="POST" style="display: inline; margin-left: 15px;">
                                <input type="hidden" name="action" value="delete_skill">
                                <input type="hidden" name="skill_index" value="<?php echo $index; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this skill?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- SERVICES SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-tools"></i> Services</h2>
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Add New Service</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_service">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus"></i> Add Service</button>
                </form>
            </div>
            <div>
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Current Services</h3>
                <?php if (!empty($contentData['services'])): ?>
                    <?php foreach ($contentData['services'] as $service): ?>
                        <div class="portfolio-item">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div style="flex:1;">
                                    <h5 style="margin:0 0 5px 0; color:var(--color-primary);"><?php echo htmlspecialchars($service['title']); ?></h5>
                                    <small style="color:var(--color-text-secondary);"><?php echo htmlspecialchars($service['subtitle']); ?></small>
                                    <p style="margin:8px 0 0 0; font-size:13px;"><?php echo htmlspecialchars($service['description']); ?></p>
                                </div>
                                <div style="display:flex; gap:8px; margin-left:15px;">
                                    <button class="btn btn-sm btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#editService<?php echo $service['id']; ?>">Edit</button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete_service">
                                        <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                            <div class="collapse mt-3" id="editService<?php echo $service['id']; ?>">
                                <div class="card card-body">
                                    <form method="POST">
                                        <input type="hidden" name="action" value="update_service">
                                        <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Subtitle</label>
                                                <input type="text" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($service['subtitle']); ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($service['description']); ?></textarea>
                                        </div>
                                        <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No services defined yet.</p>
                <?php endif; ?>
            </div>
        </div>

            <!-- THEME / COLOR PICKER -->
            <div class="section-card">
                <h2 class="section-title"><i class="bi bi-brush"></i> Theme / Color Picker</h2>
                <div class="form-section">
                    <?php $themeVals = read_generated_theme($themeGeneratedPath); ?>
                    <form method="POST" id="themeForm">
                        <input type="hidden" name="action" value="save_theme">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Primary Color</label>
                                <input type="color" id="color_primary" name="color_primary" class="form-control form-control-color" value="<?php echo htmlspecialchars($themeVals['color-primary'] ?? '#0066cc'); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Primary Dark</label>
                                <input type="color" id="color_primary_dark" name="color_primary_dark" class="form-control form-control-color" value="<?php echo htmlspecialchars($themeVals['color-primary-dark'] ?? '#004499'); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Accent Color</label>
                                <input type="color" id="color_accent" name="color_accent" class="form-control form-control-color" value="<?php echo htmlspecialchars($themeVals['color-accent'] ?? '#3399ff'); ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Background Color</label>
                                <input type="color" id="color_background" name="color_background" class="form-control form-control-color" value="<?php echo htmlspecialchars($themeVals['color-background'] ?? '#ffffff'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Heading Color</label>
                                <input type="color" id="color_heading" name="color_heading" class="form-control form-control-color" value="<?php echo htmlspecialchars($themeVals['color-heading'] ?? '#0b2545'); ?>">
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-palette"></i> Save Theme</button>
                            <button type="button" id="previewTheme" class="btn btn-outline-primary"><i class="bi bi-eye"></i> Preview</button>
                            <form method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Revert generated theme file? This cannot be undone.');">
                                <input type="hidden" name="action" value="revert_theme">
                                <button type="submit" class="btn btn-warning"><i class="bi bi-arrow-counterclockwise"></i> Revert to Default</button>
                            </form>
                        </div>
                    </form>
                </div>

                <div class="form-section">
                    <h3 style="color: var(--color-heading); margin-bottom: 15px;">Export Static Site for Netlify</h3>
                    <p class="text-muted">This will generate a static snapshot in the <code>dist/</code> folder and create a ZIP you can upload to Netlify. Admin pages are not included in the ZIP.</p>
                    <form method="POST">
                        <input type="hidden" name="action" value="export_netlify">
                        <div class="mb-3">
                            <label class="form-label">Exclude large folders from ZIP (optional)</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="assets/uploads" id="exUploads" name="exclude[]">
                                <label class="form-check-label" for="exUploads">Exclude `assets/uploads` (uploaded originals)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="vendor" id="exVendor" name="exclude[]">
                                <label class="form-check-label" for="exVendor">Exclude `vendor` (3rd-party libs)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="assets/img" id="exImg" name="exclude[]">
                                <label class="form-check-label" for="exImg">Exclude `assets/img` (original images)</label>
                            </div>
                            <small class="text-muted d-block">By default the exporter includes all assets to preserve site fidelity. Only exclude if ZIP should be smaller.</small>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="bi bi-cloud-download"></i> Convert for Netlify (Create ZIP)</button>
                    </form>
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-info mt-3"><?php echo htmlspecialchars($message); ?></div>
                        <?php if (!empty($exportDownload)): ?>
                            <div class="mt-2">
                                <?php if ($exportDownload === 'dist/'): ?>
                                    <a href="dist/" class="btn btn-sm btn-outline-secondary">Open `dist/` folder</a>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars($exportDownload); ?>" class="btn btn-sm btn-primary" download>Download Archive: <?php echo htmlspecialchars($exportDownload); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mt-3"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PORTFOLIO SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-briefcase"></i> Portfolio Items</h2>
            
                <div class="form-section">
                    <h3 style="color: var(--color-heading); margin-bottom: 15px;">Add New Portfolio Item</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_portfolio">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category (css filter class)</label>
                                <input type="text" name="category" class="form-control" placeholder="filter-web" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category Label</label>
                                <input type="text" name="categoryLabel" class="form-control" placeholder="Web Application" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Upload Image</label>
                                <input type="file" name="portfolio_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                <small class="text-muted">JPG, PNG, WebP, or GIF (max 5MB)</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Or Select Existing Image</label>
                                <select name="image" class="form-control">
                                    <option value="">-- no image selected --</option>
                                    <?php foreach (getAvailablePortfolioImages() as $img): ?>
                                        <option value="<?php echo htmlspecialchars($img); ?>"><?php echo htmlspecialchars($img); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Upload new image above or select existing. New upload takes priority.</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-plus"></i> Add Portfolio Item</button>
                    </form>
                </div>

                <div>
                    <h3 style="color: var(--color-heading); margin-bottom: 15px;">Current Portfolio</h3>
                <?php foreach ($contentData['portfolio'] as $index => $item): ?>
                    <div class="portfolio-item">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div style="flex: 1;">
                                <div style="margin-bottom: 8px;">
                                    <span class="category-badge"><?php echo htmlspecialchars($item['categoryLabel']); ?></span>
                                </div>
                                <h5 style="margin: 0 0 5px 0; color: var(--color-primary);"><?php echo htmlspecialchars($item['title']); ?></h5>
                                <p style="margin: 0 0 5px 0; font-size: 13px;"><?php echo htmlspecialchars($item['description']); ?></p>
                                <small style="color: var(--color-text-secondary);">Image: <?php echo htmlspecialchars($item['image']); ?></small>
                            </div>
                            <div style="margin-left: 15px; display:flex; gap:8px; align-items:center;">
                                <button class="btn btn-sm btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#editPortfolio<?php echo $item['id']; ?>" aria-expanded="false" aria-controls="editPortfolio<?php echo $item['id']; ?>">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_portfolio">
                                    <input type="hidden" name="portfolio_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this portfolio item?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="collapse mt-3" id="editPortfolio<?php echo $item['id']; ?>">
                            <div class="card card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update_portfolio">
                                    <input type="hidden" name="portfolio_id" value="<?php echo $item['id']; ?>">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Category (css filter class)</label>
                                            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($item['category']); ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Category Label</label>
                                            <input type="text" name="categoryLabel" class="form-control" value="<?php echo htmlspecialchars($item['categoryLabel']); ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Upload New Image</label>
                                            <input type="file" name="portfolio_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                            <small class="text-muted">JPG, PNG, WebP, or GIF (max 5MB)</small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Or Select Existing Image</label>
                                            <select name="image" class="form-control">
                                                <option value="">-- no image --</option>
                                                <?php foreach (getAvailablePortfolioImages() as $img): ?>
                                                    <option value="<?php echo htmlspecialchars($img); ?>" <?php if ($img === $item['image']) echo 'selected'; ?>><?php echo htmlspecialchars($img); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="text-muted">Current: <?php echo htmlspecialchars($item['image']); ?> | Upload new above to replace.</small>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($item['description']); ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save"></i> Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live preview: update CSS variables on the page without saving
        (function(){
            function setVar(name, value){
                document.documentElement.style.setProperty(name, value);
            }
            const mapping = {
                'color_primary': '--color-primary',
                'color_primary_dark': '--color-primary-dark',
                'color_accent': '--color-accent',
                'color_background': '--color-background',
                'color_heading': '--color-heading'
            };
            Object.keys(mapping).forEach(function(id){
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('input', function(){
                    setVar(mapping[id], el.value);
                });
            });
            // Preview button applies current inputs (they already apply on input), but provide focus
            const previewBtn = document.getElementById('previewTheme');
            if (previewBtn) previewBtn.addEventListener('click', function(){
                Object.keys(mapping).forEach(function(id){
                    const el = document.getElementById(id);
                    if (el) setVar(mapping[id], el.value);
                });
            });
        })();
    </script>
</body>
</html>
