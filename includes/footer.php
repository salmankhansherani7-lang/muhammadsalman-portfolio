<?php
/**
 * Public Website Footer
 * Muhammad Salman - AI Engineer Portfolio
 */

defined('SECURE_ACCESS') or die('Direct access forbidden.');

$profile = get_profile();
$socials = get_social_links(true);
$services = get_services(true);
$tagline = get_setting('footer_tagline', 'Engineered with precision for intelligence, autonomy, and speed.');
?>
    <!-- Site Footer (No admin links) -->
    <footer class="site-footer">
      <div class="container">
        <div class="footer-top">
          <div class="footer-brand">
            <h3><?= e($profile['full_name']) ?></h3>
            <p class="brand-role" style="margin-bottom: 0.85rem;"><?= e($profile['profession']) ?></p>
            <p class="footer-tagline"><?= e($tagline) ?></p>
            <div class="hero-socials" style="margin-bottom: 0;">
              <?php foreach ($socials as $s): ?>
                <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-icon-btn" aria-label="<?= e($s['platform_name']) ?>">
                  <?= render_icon($s['platform_icon'], 'w-4 h-4') ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="footer-col">
            <h4 class="footer-col-title">Navigation</h4>
            <ul class="footer-links">
              <li><a href="#home" class="footer-link">Home</a></li>
              <li><a href="#about" class="footer-link">About Identity</a></li>
              <li><a href="#skills" class="footer-link">Technical Skills</a></li>
              <li><a href="#portfolio" class="footer-link">Portfolio Projects</a></li>
              <li><a href="#experience" class="footer-link">Experience & Education</a></li>
              <li><a href="#certifications" class="footer-link">Certifications</a></li>
              <li><a href="#contact" class="footer-link">Get In Touch</a></li>
              <li><a href="<?= BASE_URL ?>/cv.php" class="footer-link">Official Curriculum Vitae</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h4 class="footer-col-title">Core Services</h4>
            <ul class="footer-links">
              <?php foreach (array_slice($services, 0, 5) as $srv): ?>
                <li><a href="#services" class="footer-link"><?= e($srv['title']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <p>&copy; <?= date('Y') ?> <?= e($profile['full_name']) ?>. All Rights Reserved. Built with performance & security.</p>
          <button id="back-to-top" class="back-to-top-btn" aria-label="Back to top">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"></path>
            </svg>
          </button>
        </div>
      </div>
    </footer>
  </div><!-- /.main-wrapper -->

  <!-- Project Details Glass Modal -->
  <div id="project-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-container glass-card">
      <button id="modal-close-btn" class="modal-close-btn" aria-label="Close modal">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <div style="position: relative; width: 100%; height: 260px; border-radius: var(--radius-md); overflow: hidden; margin-bottom: 1.5rem; background: #080c18;">
        <img id="modal-project-img" src="" alt="Project Preview" style="width: 100%; height: 100%; object-fit: cover;">
        <span id="modal-project-badge" class="project-badge-overlay"></span>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.85rem;">
        <div>
          <span id="modal-project-domain" style="font-size: 0.8rem; font-weight: 600; color: var(--accent-cyan-light); text-transform: uppercase;"></span>
          <h3 id="modal-project-title" style="font-size: 1.6rem; color: #ffffff; margin-top: 0.25rem;"></h3>
        </div>
        <div style="display: flex; gap: 0.75rem;">
          <a id="modal-project-demo" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
            <?= render_icon('external-link', 'w-4 h-4') ?>
            <span>Live Demo</span>
          </a>
          <a id="modal-project-github" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
            <?= render_icon('github', 'w-4 h-4') ?>
            <span>GitHub</span>
          </a>
        </div>
      </div>

      <p id="modal-project-desc" style="color: var(--text-muted); line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;"></p>

      <div style="padding-top: 1rem; border-top: 1px solid var(--border-subtle);">
        <p style="font-size: 0.8rem; font-weight: 700; color: var(--text-dim); text-transform: uppercase; margin-bottom: 0.5rem;">Technologies Used</p>
        <div id="modal-project-tags" class="project-tags"></div>
      </div>
    </div>
  </div>

  <?php
    // Assemble STRICTLY PUBLIC portfolio knowledge payload for AI chatbot
    $pkSkills = [];
    foreach (get_all_skills_grouped(true) as $cat) {
        $pkSkills[] = [
            'name' => $cat['name'],
            'items' => array_map(fn($s) => $s['name'], $cat['skills'])
        ];
    }
    $pkProjects = array_map(fn($p) => [
        'title' => $p['title'],
        'category' => $p['category'],
        'short_desc' => $p['short_desc'],
        'tech_stack' => $p['tech_stack']
    ], get_projects(null, true));
    $pkExp = array_map(fn($ex) => [
        'role' => $ex['role_title'],
        'company' => $ex['company_name'],
        'location' => $ex['location'],
        'period' => (!empty($ex['start_date']) && $ex['start_date'] !== $ex['end_date']) ? $ex['start_date'] . ' - ' . $ex['end_date'] : ($ex['end_date'] ?: 'Present')
    ], get_experience(true));
    $pkEdu = array_map(fn($ed) => [
        'degree' => $ed['degree_title'],
        'period' => $ed['start_year'] . '-' . $ed['end_year']
    ], get_education(true));
    $pkCerts = array_map(fn($c) => [
        'title' => $c['title'],
        'issuer' => $c['issuer'],
        'year' => $c['issue_year']
    ], get_certifications(true));
    $pkServices = array_map(fn($srv) => [
        'title' => $srv['title'],
        'desc' => $srv['short_desc']
    ], $services);

    $publicKnowledge = [
        'profile' => [
            'name' => $profile['full_name'],
            'profession' => $profile['profession'],
            'bio' => $profile['full_bio'],
            'location' => $profile['location'],
            'degree' => $profile['academic_degree'],
            'email' => $profile['direct_email'],
            'phone' => $profile['direct_phone'],
            'availability' => $profile['availability_status']
        ],
        'skills' => $pkSkills,
        'projects' => $pkProjects,
        'experience' => $pkExp,
        'education' => $pkEdu,
        'certifications' => $pkCerts,
        'services' => $pkServices
    ];

    $whatsappUrl = 'https://wa.me/923327768335?text=' . rawurlencode('Hello Muhammad Salman! I visited your portfolio and would like to discuss a project or collaboration.');
  ?>
  <script id="portfolio-knowledge-data" type="application/json"><?= json_encode($publicKnowledge, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

  <!-- Floating AI Chat Window (Hidden by default until user clicks launcher) -->
  <section id="salman-chat-window" class="salman-chat-window" role="dialog" aria-label="Salman AI Assistant" aria-hidden="true">
    <!-- Chat Header -->
    <div class="chat-header">
      <div class="chat-header-left">
        <div class="chat-header-avatar">
          <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M12 8V4H8"/>
            <rect width="16" height="12" x="4" y="8" rx="2"/>
            <path d="M2 14h2"/>
            <path d="M20 14h2"/>
            <path d="M15 13v2"/>
            <path d="M9 13v2"/>
          </svg>
          <span class="chat-online-dot" title="Online"></span>
        </div>
        <div class="chat-header-info">
          <h3 class="chat-header-title">Salman AI Assistant</h3>
          <div class="chat-header-subtitle">
            <span class="chat-subtitle-dot"></span>
            <span>Active Knowledge Engine</span>
          </div>
        </div>
      </div>

      <div class="chat-header-actions">
        <button id="chat-clear-btn" class="chat-icon-btn" type="button" title="Clear conversation" aria-label="Clear conversation">
          <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="3 6 5 6 21 6"/>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
          </svg>
        </button>
        <button id="chat-minimize-btn" class="chat-icon-btn" type="button" title="Minimize chat" aria-label="Minimize chat">
          <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="5" x2="19" y1="12" y2="12"/>
          </svg>
        </button>
        <button id="chat-close-btn" class="chat-icon-btn" type="button" title="Close chat" aria-label="Close chat">
          <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="18" x2="6" y1="6" y2="18"/>
            <line x1="6" x2="18" y1="6" y2="18"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Scrollable Messages Stream -->
    <div id="chat-messages" class="chat-messages" aria-live="polite"></div>

    <!-- Suggested Quick Questions -->
    <div class="chat-quick-chips" aria-label="Suggested Questions">
      <button type="button" class="chat-chip-btn" data-question="About Muhammad Salman">About Muhammad Salman</button>
      <button type="button" class="chat-chip-btn" data-question="My Top Projects">My Top Projects</button>
      <button type="button" class="chat-chip-btn" data-question="My AI &amp; Robotics Skills">My AI &amp; Robotics Skills</button>
      <button type="button" class="chat-chip-btn" data-question="My Certifications">My Certifications</button>
      <button type="button" class="chat-chip-btn" data-question="Hire / Contact Me">Hire / Contact Me</button>
    </div>

    <!-- Message Input Form -->
    <form id="chat-form" class="chat-input-form">
      <input
        type="text"
        id="chat-input"
        class="chat-input-field"
        placeholder="Ask about AI, projects, skills..."
        maxlength="600"
        autocomplete="off"
        required
      >
      <button id="chat-send-btn" class="chat-send-btn" type="submit" aria-label="Send message">
        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
          <line x1="22" x2="11" y1="2" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </form>

    <!-- Chat Footer Bar -->
    <div class="chat-window-footer">
      <span>Powered by Salman Portfolio Engine</span>
      <a href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer" class="chat-direct-wa-link">
        <span>Direct WhatsApp</span>
        <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
          <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .08 5.38.08 11.98c0 2.11.55 4.17 1.6 5.99L0 24l6.22-1.63a11.92 11.92 0 0 0 5.83 1.49h.01c6.6 0 11.98-5.38 11.98-11.98 0-3.2-1.25-6.21-3.52-8.4ZM12.06 21.84h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.69.97.99-3.6-.24-.37a9.89 9.89 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.9-9.9 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.46-4.44 9.91-9.91 9.91Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.08-.12-.27-.2-.57-.35Z"/>
        </svg>
      </a>
    </div>
  </section>

  <!-- Fixed Bottom-Right Floating Stack: Separate AI Assistant & WhatsApp Buttons -->
  <div class="floating-widgets-stack">
    <!-- 1. AI Chatbot Launcher -->
    <div class="floating-btn-row">
      <span class="floating-tooltip" role="tooltip">
        <span class="floating-tooltip-dot"></span>
        <span>Chat with Salman AI ✨</span>
      </span>
      <button
        id="salman-ai-toggle"
        class="ai-launcher-btn"
        type="button"
        aria-label="Open Salman AI Assistant"
        aria-expanded="false"
        aria-controls="salman-chat-window"
      >
        <!-- Robot Icon (Default Closed State) -->
        <svg class="icon-robot" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 2a1.5 1.5 0 0 1 1.5 1.5c0 .57-.32 1.07-.8 1.32V6h3.8A3.5 3.5 0 0 1 20 9.5V11h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v1.5A3.5 3.5 0 0 1 16.5 21h-9A3.5 3.5 0 0 1 4 17.5V16H3a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h1V9.5A3.5 3.5 0 0 1 7.5 6h3.8V4.82A1.5 1.5 0 0 1 12 2Zm-3 9.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm6 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/>
        </svg>
        <!-- Close X Icon (Open State) -->
        <svg class="icon-close" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
          <line x1="18" x2="6" y1="6" y2="18"/>
          <line x1="6" x2="18" y1="6" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- 2. Direct WhatsApp Conversation Button -->
    <div class="floating-btn-row">
      <span class="floating-tooltip" role="tooltip">
        <span class="floating-tooltip-dot"></span>
        <span>WhatsApp: +92332-7768335</span>
      </span>
      <a
        id="whatsapp-direct-btn"
        href="<?= e($whatsappUrl) ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="whatsapp-float-btn"
        aria-label="Direct WhatsApp Conversation with Muhammad Salman"
        title="Chat directly on WhatsApp (+92332-7768335)"
      >
        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .08 5.38.08 11.98c0 2.11.55 4.17 1.6 5.99L0 24l6.22-1.63a11.92 11.92 0 0 0 5.83 1.49h.01c6.6 0 11.98-5.38 11.98-11.98 0-3.2-1.25-6.21-3.52-8.4ZM12.06 21.84h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.69.97.99-3.6-.24-.37a9.89 9.89 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.9-9.9 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.46-4.44 9.91-9.91 9.91Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.08-.12-.27-.2-.57-.35Z"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- JavaScript Libraries & Modules -->
  <script src="<?= asset('assets/js/network.js') ?>" defer></script>
  <script src="<?= asset('assets/js/main.js') ?>" defer></script>
  <script src="<?= asset('assets/js/chatbot.js') ?>" defer></script>
</body>
</html>

