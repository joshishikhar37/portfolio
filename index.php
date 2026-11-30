<?php
/**
 * Portfolio Index - Dynamic image and content serving
 * Loads uploaded images and content from JSON files
 */
require_once 'includes/image-utils.php';

// Load resume data
$resumeDataFile = 'data/resume-data.json';
$resumeData = ['workExperience' => [], 'education' => []];

if (file_exists($resumeDataFile)) {
    $json = file_get_contents($resumeDataFile);
    $loaded = json_decode($json, true);
    if ($loaded) {
        $resumeData = $loaded;
    }
}

// Load content data (About, Skills, Portfolio)
$contentDataFile = 'data/content-data.json';
$contentData = ['about' => [], 'skills' => [], 'portfolio' => []];

if (file_exists($contentDataFile)) {
    $json = file_get_contents($contentDataFile);
    $loaded = json_decode($json, true);
    if ($loaded) {
        $contentData = $loaded;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Shikhar Joshi - Project Manager & UI/UX Designer</title>
  <meta name="description" content="Project Manager specializing in full-cycle project management and user-centered design. Expert in React, Figma, and Agile methodologies.">
  <meta name="keywords" content="Project Manager, UI/UX Designer, Agile, Figma, React, Digital Experience">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Questrial:wght@400&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Theme Configuration (customize colors, typography, spacing) -->
  <link href="assets/css/theme-config.css" rel="stylesheet">
  <?php if (file_exists(__DIR__ . '/assets/css/theme-config.generated.css')): ?>
  <link href="assets/css/theme-config.generated.css" rel="stylesheet">
  <?php endif; ?>

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Shikhar Joshi</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#resume">Resume</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <div class="header-social-links">
        <?php if (!isset($STATIC_EXPORT) || !$STATIC_EXPORT): ?>
        <a href="admin-content.php" class="admin-link" title="Content Management" style="color: var(--color-primary); font-weight: 600;"><i class="bi bi-sliders"></i> Content</a>
        <a href="admin-images.php" class="admin-link" title="Image Management" style="color: var(--color-primary); font-weight: 600;"><i class="bi bi-image"></i> Images</a>
        <a href="admin-resume.php" class="admin-link" title="Resume Management" style="color: var(--color-primary); font-weight: 600;"><i class="bi bi-briefcase"></i> Resume</a>
        <?php endif; ?>
        <a href="https://www.linkedin.com/in/joshishikhar" target="_blank" class="linkedin"><i class="bi bi-linkedin"></i></a>
        <a href="mailto:joshishikhar05@gmail.com" class="envelope"><i class="bi bi-envelope"></i></a>
      </div>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center content">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <h2>Transforming Ideas into Intuitive Digital Experiences</h2>
            <p class="lead">Full-cycle project management and user-centered design expertise. Specializing in Agile methodologies, React development, and Figma design for seamless product delivery.</p>
            <div class="cta-buttons" data-aos="fade-up" data-aos-delay="300">
              <a href="#portfolio" class="btn btn-primary">View My Projects</a>
              <a href="#contact" class="btn btn-outline">Get In Touch</a>
            </div>
            <div class="hero-stats" data-aos="fade-up" data-aos-delay="400">
              <?php foreach ($contentData['stats'] as $stat): ?>
              <div class="stat-item">
                <span class="stat-number counter" data-target="<?php echo htmlspecialchars($stat['number']); ?>">0</span>
                <span class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-image">
              <img src="<?php echo getImagePath('profile', 'profile-1.webp'); ?>" alt="Portfolio Hero Image" class="img-fluid" data-aos="zoom-out" data-aos-delay="300">
              <div class="shape-1"></div>
              <div class="shape-2"></div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <div class="title-shape">
          <svg viewBox="0 0 200 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,10 C 40,0 60,20 100,10 C 140,0 160,20 200,10" fill="none" stroke="currentColor" stroke-width="2"></path>
          </svg>
        </div>
        <p>Experienced Project Manager dedicated to delivering exceptional digital products through strategic planning, seamless execution, and user-focused design principles.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6 position-relative" data-aos="fade-right" data-aos-delay="200">
            <div class="about-image">
              <img src="<?php echo getImagePath('profile', 'profile-square-2.webp'); ?>" alt="Profile Image" class="img-fluid rounded-4">
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="about-content">
              <span class="subtitle"><?php echo htmlspecialchars($contentData['about']['subtitle']); ?></span>

              <h2><?php echo htmlspecialchars($contentData['about']['title']); ?></h2>

              <p class="lead mb-4"><?php echo htmlspecialchars($contentData['about']['intro']); ?></p>

              <p class="mb-4"><?php echo htmlspecialchars($contentData['about']['description']); ?></p>

              <div class="personal-info">
                <div class="row g-4">
                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Name</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['name']); ?></span>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Phone</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['phone']); ?></span>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Location</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['location']); ?></span>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Email</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['email']); ?></span>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Specialization</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['specialization']); ?></span>
                    </div>
                  </div>

                  <div class="col-6">
                    <div class="info-item">
                      <span class="label">Expertise</span>
                      <span class="value"><?php echo htmlspecialchars($contentData['about']['personalInfo']['expertise']); ?></span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="signature mt-4">
                <div class="signature-info">
                  <h4><?php echo htmlspecialchars($contentData['about']['personalInfo']['name']); ?></h4>
                  <p><?php echo htmlspecialchars($contentData['about']['title']); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 skills-animation">

          <?php 
          $delay = 100;
          foreach ($contentData['skills'] as $skill): 
          ?>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
            <div class="skill-box">
              <h3><?php echo htmlspecialchars($skill['name']); ?></h3>
              <p><?php echo htmlspecialchars($skill['description']); ?></p>
              <span class="text-end d-block"><?php echo $skill['percentage']; ?>%</span>
              <div class="progress">
                <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo $skill['percentage']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $skill['percentage']; ?>%"></div>
              </div>
            </div>
          </div>
          <?php 
          $delay += 100;
          endforeach;
          ?>

        </div>

      </div>

    </section><!-- /Skills Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Resume</h2>
        <div class="title-shape">
          <svg viewBox="0 0 200 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,10 C 40,0 60,20 100,10 C 140,0 160,20 200,10" fill="none" stroke="currentColor" stroke-width="2"></path>
          </svg>
        </div>
        <p>Track record of successfully delivering complex projects on time and within budget, with a focus on quality and user satisfaction.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-12">
            <div class="resume-wrapper">
              <div class="resume-block" data-aos="fade-up">
                <h2>Work Experience</h2>
                <p class="lead">Proven expertise in managing cross-functional teams, delivering products using Agile methodologies, and translating business requirements into successful digital solutions.</p>

                <div class="timeline">
                  <?php 
                  $delay = 200;
                  foreach ($resumeData['workExperience'] as $work): 
                  ?>
                  <div class="timeline-item" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="timeline-left">
                      <h4 class="company"><?php echo htmlspecialchars($work['company']); ?></h4>
                      <span class="period"><?php echo htmlspecialchars($work['period']); ?></span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-right">
                      <h3 class="position"><?php echo htmlspecialchars($work['position']); ?></h3>
                      <p class="description"><?php echo htmlspecialchars($work['description']); ?></p>
                      <?php if (!empty($work['highlights'])): ?>
                      <ul>
                        <?php foreach ($work['highlights'] as $highlight): ?>
                        <li><?php echo htmlspecialchars($highlight); ?></li>
                        <?php endforeach; ?>
                      </ul>
                      <?php endif; ?>
                    </div>
                  </div>
                  <?php 
                  $delay += 100;
                  endforeach;
                  ?>
                </div>
              </div>

              <div class="resume-block" data-aos="fade-up" data-aos-delay="100">
                <h2>Education</h2>
                <p class="lead">Continuous learning and professional development in project management and digital design.</p>

                <div class="timeline">
                  <?php 
                  $delay = 200;
                  foreach ($resumeData['education'] as $edu): 
                  ?>
                  <div class="timeline-item" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="timeline-left">
                      <h4 class="company"><?php echo htmlspecialchars($edu['school']); ?></h4>
                      <span class="period"><?php echo htmlspecialchars($edu['period']); ?></span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-right">
                      <h3 class="position"><?php echo htmlspecialchars($edu['degree']); ?></h3>
                      <p class="description"><?php echo htmlspecialchars($edu['description']); ?></p>
                    </div>
                  </div>
                  <?php 
                  $delay += 100;
                  endforeach;
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Resume Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <div class="title-shape">
          <svg viewBox="0 0 200 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,10 C 40,0 60,20 100,10 C 140,0 160,20 200,10" fill="none" stroke="currentColor" stroke-width="2"></path>
          </svg>
        </div>
        <p>Showcasing successfully delivered projects that demonstrate strategic planning, user-centered design, and exceptional execution across diverse industries.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="portfolio-filters-container" data-aos="fade-up" data-aos-delay="200">
            <?php
              // build unique filter list from portfolio items
              $filters = [];
              foreach ($contentData['portfolio'] as $p) {
                  $cat = $p['category'] ?? 'filter-other';
                  $label = $p['categoryLabel'] ?? preg_replace('/^filter-/', '', $cat);
                  if (!isset($filters[$cat])) {
                      $filters[$cat] = $label;
                  }
              }
              
              // Reorder filters: Project Management second, rest follow
              $orderedFilters = [];
              
              // Add Project Management first if it exists
              if (isset($filters['filter-management'])) {
                  $orderedFilters['filter-management'] = $filters['filter-management'];
                  unset($filters['filter-management']);
              }
              
              // Add remaining filters in order
              $orderedFilters = array_merge($orderedFilters, $filters);
            ?>
            <ul class="portfolio-filters isotope-filters">
              <li data-filter="*" class="filter-active">All Projects</li>
              <?php foreach ($orderedFilters as $cat => $label): ?>
                <li data-filter=".<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($label); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

            <?php foreach ($contentData['portfolio'] as $item): ?>
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item <?php echo htmlspecialchars($item['category']); ?>">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  <img src="<?php echo getImagePath('portfolio', htmlspecialchars($item['image'])); ?>" class="img-fluid" alt="" loading="lazy">
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <a href="<?php echo getImagePath('portfolio', htmlspecialchars($item['image'])); ?>" class="glightbox preview-link" data-gallery="portfolio-gallery"><i class="bi bi-eye"></i></a>
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category"><?php echo htmlspecialchars($item['categoryLabel']); ?></span>
                  <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                  <p><?php echo htmlspecialchars($item['description']); ?></p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->
            <?php endforeach; ?>

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <div class="title-shape">
          <svg viewBox="0 0 200 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,10 C 40,0 60,20 100,10 C 140,0 160,20 200,10" fill="none" stroke="currentColor" stroke-width="2"></path>
          </svg>
        </div>
        <p>Comprehensive services combining strategic project management with user-centered design to deliver exceptional digital products.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-4 mb-5 mb-lg-0">
            <h2 class="fw-bold mb-4 servies-title">Strategic Digital Solutions for Modern Businesses</h2>
            <p class="mb-4">I provide end-to-end project management and design services that transform your vision into user-focused digital products. From strategy to execution, every project is delivered with excellence.</p>
            <a href="#contact" class="btn btn-outline-primary">Start Your Project</a>
          </div>
          <div class="col-lg-8">
            <div class="row g-4">
              <?php
                $delay = 200;
                foreach ($contentData['services'] as $service) :
              ?>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                  <div class="service-item">
                    <i class="bi bi-briefcase icon"></i>
                    <h3><a href="#services"><?php echo htmlspecialchars($service['title']); ?></a></h3>
                    <?php if (!empty($service['subtitle'])): ?>
                      <small class="text-muted"><?php echo htmlspecialchars($service['subtitle']); ?></small>
                    <?php endif; ?>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                  </div>
                </div><!-- End Service Item -->
              <?php
                $delay += 100;
                endforeach;
              ?>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section" style="display: none;">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Frequently Asked Questions</h2>
        <div class="title-shape">
          <svg viewBox="0 0 200 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,10 C 40,0 60,20 100,10 C 140,0 160,20 200,10" fill="none" stroke="currentColor" stroke-width="2"></path>
          </svg>
        </div>
        <p>Common questions about project management services, processes, and how I can help your team succeed.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

            <div class="faq-container">

              <div class="faq-item faq-active">
                <h3>What methodologies do you use for project management?</h3>
                <div class="faq-content">
                  <p>I primarily use Agile and Scrum methodologies, adapting the framework based on project requirements. I combine these with best practices in stakeholder management, risk mitigation, and user-centered design to ensure successful project delivery.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>How do you integrate UI/UX design into project management?</h3>
                <div class="faq-content">
                  <p>I embed design thinking and user research from the project initiation phase. Using Figma and design systems, I ensure that UX considerations are part of every milestone, leading to products that are not only on-time and on-budget but also user-delightful.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>What's your approach to managing remote or distributed teams?</h3>
                <div class="faq-content">
                  <p>I leverage project management tools, clear communication protocols, and regular sync meetings to keep distributed teams aligned. I focus on transparency, documentation, and asynchronous collaboration to ensure all team members stay connected and productive regardless of location.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>How do you handle scope changes and project risks?</h3>
                <div class="faq-content">
                  <p>I implement robust change management processes and maintain a risk register from project start. Any scope changes are evaluated for impact on timeline, budget, and quality. I proactively communicate risks to stakeholders and develop mitigation strategies early.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Can you help with React development and technical architecture?</h3>
                <div class="faq-content">
                  <p>Yes! I have hands-on experience with React development and can bridge the gap between design and development. I can advise on technical architecture, component design, and best practices to ensure clean, scalable, and maintainable code.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>What industries have you worked with?</h3>
                <div class="faq-content">
                  <p>I've successfully delivered projects across diverse industries including fintech, healthcare, e-commerce, SaaS, and enterprise software. This breadth of experience allows me to bring best practices and innovative solutions to any industry vertical.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div><!-- End Faq Column-->

        </div>

      </div>

    </section><!-- /Faq Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          <div class="col-lg-6">
            <div class="content" data-aos="fade-up" data-aos-delay="200">
              <div class="section-category mb-3">Contact</div>
              <h2 class="display-5 mb-4">Let's Work Together</h2>
              <p class="lead mb-4">Ready to transform your digital vision into reality? Reach out to discuss your project, ask questions, or explore collaboration opportunities.</p>

              <div class="contact-info mt-5">
                <div class="info-item d-flex mb-3">
                  <i class="bi bi-envelope-at me-3"></i>
                  <span>joshishikhar05@gmail.com</span>
                </div>

                <div class="info-item d-flex mb-3">
                  <i class="bi bi-telephone me-3"></i>
                  <span>+977 9845112233</span>
                </div>

                <div class="info-item d-flex mb-4">
                  <i class="bi bi-geo-alt me-3"></i>
                  <span>Nepal</span>
                </div>

                <div class="info-item d-flex mb-4">
                  <i class="bi bi-linkedin me-3"></i>
                  <a href="https://www.linkedin.com/in/joshishikhar" target="_blank">www.linkedin.com/in/joshishikhar</a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="contact-form card" data-aos="fade-up" data-aos-delay="300">
              <div class="card-body p-4 p-lg-5">

                <form action="forms/contact.php" method="post" class="php-email-form">
                  <div class="row gy-4">

                    <div class="col-12">
                      <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                    </div>

                    <div class="col-12 ">
                      <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                    </div>

                    <div class="col-12">
                      <input type="text" class="form-control" name="subject" placeholder="Project Title" required="">
                    </div>

                    <div class="col-12">
                      <textarea class="form-control" name="message" rows="6" placeholder="Tell me about your project..." required=""></textarea>
                    </div>

                    <div class="col-12 text-center">
                      <div class="loading">Loading</div>
                      <div class="error-message"></div>
                      <div class="sent-message">Your message has been sent. Thank you!</div>

                      <button type="submit" class="btn btn-submit w-100">Send Message</button>
                    </div>

                  </div>
                </form>

              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Shikhar Joshi</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href="https://www.linkedin.com/in/joshishikhar" target="_blank"><i class="bi bi-linkedin"></i></a>
        <a href="mailto:joshishikhar05@gmail.com"><i class="bi bi-envelope"></i></a>
      </div>
      <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you've purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
          &nbsp;|&nbsp; Customized and Managed by <a href="index.html">Shikhar Joshi</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>