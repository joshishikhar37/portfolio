<?php
/**
 * Resume Management Panel
 * Manage education and work experience dynamically
 */

// Data file path
$dataFile = 'data/resume-data.json';

// Create data directory if it doesn't exist
if (!is_dir('data')) {
    mkdir('data', 0755, true);
}

// Load existing data or create defaults
$resumeData = [
    'workExperience' => [
        [
            'id' => 1,
            'company' => 'Senior Project Manager',
            'period' => 'Current',
            'position' => 'Full-Stack Project Delivery Lead',
            'description' => 'Leading end-to-end project delivery for complex digital products. Managing cross-functional teams of designers, developers, and stakeholders. Implementing Agile/Scrum methodologies for 50+ concurrent projects.',
            'highlights' => [
                'Managed 30+ successful product launches with 98% on-time delivery rate',
                'Led teams of 5-15 members across design, development, and QA disciplines',
                'Implemented Agile framework reducing project cycle time by 35%',
                'Integrated UI/UX design principles into project workflows improving user satisfaction by 40%'
            ]
        ],
        [
            'id' => 2,
            'company' => 'Project Manager - Digital Products',
            'period' => '2+ Years',
            'position' => 'Digital Transformation Lead',
            'description' => 'Owned product strategy and execution for digital transformation initiatives. Collaborated with C-level stakeholders to define roadmaps and deliver business outcomes.',
            'highlights' => [
                'Delivered 15+ enterprise-scale digital products generating $5M+ in revenue',
                'Reduced project delays by implementing advanced risk management strategies',
                'Conducted UX workshops improving stakeholder alignment by 50%',
                'Mentored 10+ junior project managers and designers'
            ]
        ],
        [
            'id' => 3,
            'company' => 'Associate Project Manager',
            'period' => '3+ Years',
            'position' => 'Project Coordinator & UX Specialist',
            'description' => 'Coordinated cross-functional teams and supported UI/UX design initiatives. Developed project documentation and process improvements.',
            'highlights' => [
                'Coordinated 20+ projects from initiation through closure',
                'Created Figma design systems and component libraries',
                'Conducted user research and usability testing for 5+ products',
                'Implemented project management tools improving team efficiency by 30%'
            ]
        ]
    ],
    'education' => [
        [
            'id' => 1,
            'school' => 'Professional Certifications',
            'period' => 'Recent',
            'degree' => 'Certified Scrum Master (CSM) & UI/UX Design',
            'description' => 'Professional certifications in Agile project management and modern UI/UX design principles.'
        ],
        [
            'id' => 2,
            'school' => 'Business & Technology',
            'period' => 'Completed',
            'degree' => 'Bachelor\'s Degree in Computer Science / Business Administration',
            'description' => 'Foundational knowledge in technology and business management principles.'
        ],
        [
            'id' => 3,
            'school' => 'Advanced Trainings',
            'period' => 'Ongoing',
            'degree' => 'Design Thinking, Figma Mastery & React Development',
            'description' => 'Advanced training in modern design and development frameworks to stay current with industry trends.'
        ]
    ]
];

// Load from file if exists
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $loaded = json_decode($json, true);
    if ($loaded) {
        $resumeData = $loaded;
    }
}

$message = '';
$error = '';

// Handle adding/editing work experience
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_work') {
    if (isset($_POST['work_id']) && $_POST['work_id']) {
        $id = (int)$_POST['work_id'];
    } else {
        $ids = array_column($resumeData['workExperience'], 'id');
        $id = (is_array($ids) && count($ids) > 0) ? (max($ids) + 1) : 1;
    }
    
    $highlights = [];
    if (!empty($_POST['highlights'])) {
        $highlights = array_filter(array_map('trim', explode("\n", $_POST['highlights'])));
    }
    
    $work = [
        'id' => $id,
        'company' => $_POST['company'] ?? '',
        'period' => $_POST['period'] ?? '',
        'position' => $_POST['position'] ?? '',
        'description' => $_POST['description'] ?? '',
        'highlights' => $highlights
    ];
    
    // Check if editing or adding
    $found = false;
    foreach ($resumeData['workExperience'] as &$item) {
        if ($item['id'] === $id) {
            $item = $work;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $resumeData['workExperience'][] = $work;
    }
    
    saveData();
    $message = 'Work experience saved successfully!';
}

// Handle deleting work experience
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_work') {
    $workId = (int)$_POST['work_id'];
    $resumeData['workExperience'] = array_filter($resumeData['workExperience'], fn($w) => $w['id'] !== $workId);
    saveData();
    $message = 'Work experience deleted successfully!';
}

// Handle adding/editing education
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_education') {
    if (isset($_POST['edu_id']) && $_POST['edu_id']) {
        $id = (int)$_POST['edu_id'];
    } else {
        $ids = array_column($resumeData['education'], 'id');
        $id = (is_array($ids) && count($ids) > 0) ? (max($ids) + 1) : 1;
    }
    
    $education = [
        'id' => $id,
        'school' => $_POST['school'] ?? '',
        'period' => $_POST['period'] ?? '',
        'degree' => $_POST['degree'] ?? '',
        'description' => $_POST['description'] ?? ''
    ];
    
    // Check if editing or adding
    $found = false;
    foreach ($resumeData['education'] as &$item) {
        if ($item['id'] === $id) {
            $item = $education;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $resumeData['education'][] = $education;
    }
    
    saveData();
    $message = 'Education saved successfully!';
}

// Handle deleting education
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_education') {
    $eduId = (int)$_POST['edu_id'];
    $resumeData['education'] = array_filter($resumeData['education'], fn($e) => $e['id'] !== $eduId);
    saveData();
    $message = 'Education deleted successfully!';
}

function saveData() {
    global $resumeData, $dataFile;
    file_put_contents($dataFile, json_encode($resumeData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Resume Management - EasyFolio</title>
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
        .item-card {
            background: white;
            border-left: 4px solid var(--color-primary);
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            transition: var(--transition-base);
        }
        .item-card:hover {
            box-shadow: var(--shadow-md);
        }
        .btn-edit, .btn-delete {
            padding: 5px 10px;
            font-size: 12px;
            margin-left: 5px;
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
        textarea {
            font-family: monospace;
            font-size: 13px;
        }
        .section-title {
            color: var(--color-heading);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--color-primary);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Portfolio</a>
        
        <h1 style="color: var(--color-heading); margin-bottom: 30px;">
            <i class="bi bi-briefcase"></i> Resume Management
        </h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- WORK EXPERIENCE SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-briefcase"></i> Work Experience</h2>
            
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Add/Edit Work Experience</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_work">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company/Title</label>
                            <input type="text" name="company" class="form-control" placeholder="e.g., Senior Project Manager" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Period</label>
                            <input type="text" name="period" class="form-control" placeholder="e.g., Current or 2+ Years" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Position/Role</label>
                        <input type="text" name="position" class="form-control" placeholder="e.g., Full-Stack Project Delivery Lead" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe your role and responsibilities" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Key Highlights (one per line)</label>
                        <textarea name="highlights" class="form-control" rows="4" placeholder="Managed 30+ successful product launches&#10;Led teams of 5-15 members&#10;Implemented Agile framework"></textarea>
                        <small class="text-muted">Each line will be a separate bullet point</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add/Update Work Experience
                    </button>
                </form>
            </div>
            
            <div>
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Current Experiences</h3>
                <?php foreach ($resumeData['workExperience'] as $work): ?>
                    <div class="item-card">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h5 style="margin: 0 0 5px 0; color: var(--color-primary);"><?php echo htmlspecialchars($work['company']); ?></h5>
                                <p style="margin: 0 0 5px 0; font-size: 13px; color: var(--color-text-secondary);">
                                    <strong><?php echo htmlspecialchars($work['position']); ?></strong> • <?php echo htmlspecialchars($work['period']); ?>
                                </p>
                                <p style="margin: 0; font-size: 13px; line-height: 1.5;">
                                    <?php echo htmlspecialchars($work['description']); ?>
                                </p>
                                <?php if (!empty($work['highlights'])): ?>
                                    <ul style="margin: 8px 0 0 0; padding-left: 20px; font-size: 12px;">
                                        <?php foreach ($work['highlights'] as $highlight): ?>
                                            <li><?php echo htmlspecialchars($highlight); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                            <div>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_work">
                                    <input type="hidden" name="work_id" value="<?php echo $work['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete" onclick="return confirm('Delete this experience?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- EDUCATION SECTION -->
        <div class="section-card">
            <h2 class="section-title"><i class="bi bi-mortarboard"></i> Education</h2>
            
            <div class="form-section">
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Add/Edit Education</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_education">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">School/Institution</label>
                            <input type="text" name="school" class="form-control" placeholder="e.g., Professional Certifications" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Period</label>
                            <input type="text" name="period" class="form-control" placeholder="e.g., Recent or Completed" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Degree/Certification</label>
                        <input type="text" name="degree" class="form-control" placeholder="e.g., Bachelor's Degree in Computer Science" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Brief description of your education" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add/Update Education
                    </button>
                </form>
            </div>
            
            <div>
                <h3 style="color: var(--color-heading); margin-bottom: 15px;">Current Education</h3>
                <?php foreach ($resumeData['education'] as $edu): ?>
                    <div class="item-card">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h5 style="margin: 0 0 5px 0; color: var(--color-primary);"><?php echo htmlspecialchars($edu['school']); ?></h5>
                                <p style="margin: 0 0 5px 0; font-size: 13px;">
                                    <strong><?php echo htmlspecialchars($edu['degree']); ?></strong> • <?php echo htmlspecialchars($edu['period']); ?>
                                </p>
                                <p style="margin: 0; font-size: 13px; line-height: 1.5;">
                                    <?php echo htmlspecialchars($edu['description']); ?>
                                </p>
                            </div>
                            <div>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_education">
                                    <input type="hidden" name="edu_id" value="<?php echo $edu['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete" onclick="return confirm('Delete this education?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
