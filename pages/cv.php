<?php
/**
 * Dedicated CV Preview Page
 * Muhammad Salman - AI Engineer
 */

defined('SECURE_ACCESS') or die('Direct access forbidden.');

$cvData = get_cv_data();
$summaryData = $cvData['summary']['data'] ?? [];
$profileSummary = $summaryData['text'] ?? "AI Engineer passionate about Artificial Intelligence, emerging technologies, and innovative software solutions.\nI enjoy exploring how technology can solve real-world problems and make everyday tasks smarter and more efficient. My interests include Artificial Intelligence, Machine Learning, AI Agents, Automation, and Software Development.";
$pdfUrl = asset('assets/docs/Muhammad_Salman_CV.pdf');
$canonicalBase = rtrim(get_setting('site_url', 'https://salmankhansherani7-lang.github.io/muhammadsalman-portfolio'), '/');
$livePortfolioCvUrl = $canonicalBase . '/cv.html';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070a12">
  <title>Curriculum Vitae • Muhammad Salman | AI Engineer Portfolio</title>
  <meta name="description" content="Official Curriculum Vitae of Muhammad Salman, AI Developer and AI Engineer — Machine Learning Developer, AI Automation, Python Developer, Experience at Corvit Rawalpindi, and Certifications.">
  <meta name="keywords" content="Muhammad Salman, AI Developer, AI Engineer, Machine Learning Developer, AI Automation, Python Developer, Portfolio, Curriculum Vitae">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= e($livePortfolioCvUrl) ?>">
  <meta property="og:type" content="profile">
  <meta property="og:title" content="Curriculum Vitae • Muhammad Salman | AI Engineer & AI Developer">
  <meta property="og:description" content="Explore Muhammad Salman's Curriculum Vitae, AI Engineering & Python Developer experience, certifications, education, and technical projects.">
  <meta property="og:url" content="<?= e($livePortfolioCvUrl) ?>">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?= asset('assets/css/main.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/cv.css') ?>">
</head>
<body>
  <div class="cv-page-wrapper">
    <!-- Top Action Bar -->
    <div class="cv-actions-bar">
      <a href="<?= BASE_URL ?>/#home" class="btn btn-secondary btn-sm">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        <span>Back to Portfolio</span>
      </a>

      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <button onclick="window.print()" class="btn btn-secondary btn-sm">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect width="12" height="8" x="6" y="14"></rect>
          </svg>
          <span>Print CV</span>
        </button>

        <a href="<?= $pdfUrl ?>" download="Muhammad_Salman_CV.pdf" class="btn btn-primary btn-sm">
          <?= render_icon('download', 'w-4 h-4') ?>
          <span>Download Official PDF</span>
        </a>
      </div>
    </div>

    <!-- Executive Two-Column Navy/Blue CV Document -->
    <div class="cv-document">
      <!-- Top Navy Gradient Banner -->
      <div class="cv-banner">
        <div class="cv-banner-dots-right" aria-hidden="true">
          <span></span><span></span>
          <span></span><span></span>
          <span></span><span></span>
          <span></span><span></span>
          <span></span><span></span>
        </div>

        <h1 class="cv-header-name">MUHAMMAD SALMAN</h1>
        <div class="cv-header-role">AI ENGINEER</div>

        <div class="cv-banner-bullets" aria-hidden="true">
          <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
      </div>

      <!-- Two-Column Body -->
      <div class="cv-body-grid">
        <!-- Left Sidebar Column -->
        <aside class="cv-left-col">
          <!-- Profile -->
          <div class="cv-profile-box">
            <div class="cv-pill-heading">
              <span class="cv-pill-heading-icon">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </span>
              <span>PROFILE</span>
            </div>
            <p class="cv-profile-text"><?= nl2br(e($profileSummary)) ?></p>
          </div>

          <!-- Dark Navy Sidebar -->
          <div class="cv-sidebar-dark">
            <!-- Contact -->
            <div class="cv-sidebar-section">
              <h2 class="cv-sidebar-heading">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                  <circle cx="12" cy="10" r="3"></circle>
                  <path d="M7 21v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"></path>
                </svg>
                <span>CONTACT</span>
              </h2>
              <ul class="cv-contact-list">
                <li class="cv-contact-item">
                  <span class="cv-contact-icon">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                  </span>
                  <a href="tel:+923327768335">+92332-7768335</a>
                </li>
                <li class="cv-contact-item">
                  <span class="cv-contact-icon">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <circle cx="12" cy="12" r="10"></circle>
                      <line x1="2" x2="22" y1="12" y2="12"></line>
                      <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                  </span>
                  <a href="<?= e($livePortfolioCvUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($livePortfolioCvUrl) ?></a>
                </li>
                <li class="cv-contact-item">
                  <span class="cv-contact-icon">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                      <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                  </span>
                  <a href="mailto:muhammadsalman779912@gmail.com">muhammadsalman779912@gmail.com</a>
                </li>
              </ul>
            </div>

            <!-- Certifications -->
            <div class="cv-sidebar-section">
              <h2 class="cv-sidebar-heading">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="8" r="6"></circle>
                  <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                </svg>
                <span>CERTIFICATIONS</span>
              </h2>
              <ul class="cv-sidebar-list">
                <li>Python Basics Pro — ASBots</li>
                <li>5G Basics: What It's All About — Huawei ICT Academy</li>
                <li>5G Network Architecture and Key Technologies — Huawei ICT Academy</li>
                <li>Computer Network — Huawei ICT Academy</li>
                <li>Development and Basic Concepts of Cloud Computing — Huawei ICT Academy</li>
                <li>General Knowledge of Computer Networks — Huawei ICT Academy</li>
                <li>Network Security — Huawei ICT Academy</li>
              </ul>
            </div>

            <!-- Project -->
            <div class="cv-sidebar-section">
              <h2 class="cv-sidebar-heading">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="3"></circle>
                  <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span>PROJECT</span>
              </h2>
              <ul class="cv-sidebar-list">
                <li>AI based classroom attendance system</li>
                <li>Dashboard for PMDU</li>
                <li>Virtual Mouse</li>
              </ul>
            </div>
          </div>
        </aside>

        <!-- Right Main Content Column -->
        <main class="cv-right-col">
          <!-- Work Experience -->
          <section class="cv-main-section">
            <div class="cv-pill-heading">
              <span class="cv-pill-heading-icon">
                <?= render_icon('briefcase', 'w-4 h-4') ?>
              </span>
              <span>WORK EXPERIENCE</span>
            </div>
            <div class="cv-exp-headline">Internship in Corvit Rawalpindi : Present</div>
            <div class="cv-sub-label">Work for :</div>
            <ul class="cv-main-list">
              <li>AI, Machine Learning &amp; Computer Vision</li>
              <li>Generative AI &amp; Autonomous Multi-Agents</li>
              <li>Programming Languages: Python (Advanced OOP/Async), C++ (Firmware &amp; Pointers), JavaScript</li>
              <li>Full-Stack Web &amp; API Architecture</li>
              <li>Prompt Engineering</li>
            </ul>
          </section>

          <!-- Education -->
          <section class="cv-main-section">
            <div class="cv-pill-heading">
              <span class="cv-pill-heading-icon">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                  <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
              </span>
              <span>EDUCATION</span>
            </div>
            <div class="cv-edu-item">Intermediate in Computer Science | 2024-2026</div>
            <div class="cv-edu-item">
              <div>Now,</div>
              <div style="padding-left: 1.5rem;">BS in Computer Science | 2026-2030</div>
            </div>
          </section>

          <!-- Skills -->
          <section class="cv-main-section">
            <div class="cv-pill-heading">
              <span class="cv-pill-heading-icon">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="3"></circle>
                  <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
              </span>
              <span>SKILLS</span>
            </div>
            <ul class="cv-main-list">
              <li>AI, Machine Learning &amp; Computer Vision</li>
              <li>Generative AI &amp; Autonomous Multi-Agents</li>
              <li>Programming Languages: Python (Advanced OOP/Async), C++ (Firmware &amp; Pointers), JavaScript</li>
              <li>Full-Stack Web &amp; API Architecture</li>
            </ul>
          </section>

          <!-- Achievements -->
          <section class="cv-main-section">
            <div class="cv-pill-heading">
              <span class="cv-pill-heading-icon">
                <?= render_icon('award', 'w-4 h-4') ?>
              </span>
              <span>ACHIEVEMENTS</span>
            </div>
            <ul class="cv-main-list">
              <li><strong>AI &amp; Technology Enthusiast:</strong> Continuously exploring Artificial Intelligence, Machine Learning, and emerging technologies to develop innovative solutions.</li>
              <li><strong>Project Development:</strong> Designed and developed practical technology projects, transforming creative ideas into functional applications.</li>
            </ul>
          </section>
        </main>
      </div>
    </div>
  </div>
</body>
</html>
