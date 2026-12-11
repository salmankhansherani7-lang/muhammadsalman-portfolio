/**
 * Floating AI Chatbot & Direct WhatsApp Widget Logic
 * Muhammad Salman - AI Engineer Portfolio
 */

document.addEventListener('DOMContentLoaded', function () {
  const aiToggleBtn = document.getElementById('salman-ai-toggle');
  const chatWindow = document.getElementById('salman-chat-window');
  const chatMinimizeBtn = document.getElementById('chat-minimize-btn');
  const chatCloseBtn = document.getElementById('chat-close-btn');
  const chatClearBtn = document.getElementById('chat-clear-btn');
  const chatMessages = document.getElementById('chat-messages');
  const chatForm = document.getElementById('chat-form');
  const chatInput = document.getElementById('chat-input');
  const chipBtns = document.querySelectorAll('.chat-chip-btn');

  if (!aiToggleBtn || !chatWindow || !chatMessages) return;

  // Load public portfolio knowledge strictly from DOM (zero secrets/admin data)
  let publicKnowledge = null;
  const knowledgeEl = document.getElementById('portfolio-knowledge-data');
  if (knowledgeEl) {
    try {
      publicKnowledge = JSON.parse(knowledgeEl.textContent);
    } catch (_) {
      publicKnowledge = null;
    }
  }

  let hasGreeted = false;
  let isBusy = false;

  const ROBOT_MINI_SVG = `
    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <path d="M12 8V4H8"/>
      <rect width="16" height="12" x="4" y="8" rx="2"/>
      <path d="M2 14h2"/>
      <path d="M20 14h2"/>
      <path d="M15 13v2"/>
      <path d="M9 13v2"/>
    </svg>`;

  function getTimeNow() {
    const now = new Date();
    return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  function formatReplyHtml(text) {
    let safe = escapeHtml(text);
    // Bold **...**
    safe = safe.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    // Line breaks
    safe = safe.replace(/\n/g, '<br>');
    return safe;
  }

  function scrollToBottom() {
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function appendMessage(role, text, isRawHtml = false) {
    const row = document.createElement('div');
    row.className = `chat-msg-row ${role}`;

    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble';

    const contentDiv = document.createElement('div');
    contentDiv.innerHTML = isRawHtml ? text : formatReplyHtml(text);

    const timeDiv = document.createElement('div');
    timeDiv.className = 'chat-msg-time';
    timeDiv.textContent = getTimeNow();

    bubble.appendChild(contentDiv);
    bubble.appendChild(timeDiv);

    if (role === 'bot') {
      const avatar = document.createElement('div');
      avatar.className = 'chat-msg-mini-avatar';
      avatar.innerHTML = ROBOT_MINI_SVG;
      row.appendChild(avatar);
    }

    row.appendChild(bubble);
    chatMessages.appendChild(row);
    scrollToBottom();
    return row;
  }

  function showWelcomeMessage() {
    if (chatMessages.children.length > 0) return;
    const welcome = `Hi! I'm **Salman AI Assistant**.\n\nI can answer questions strictly using **Muhammad Salman's** verified portfolio — his AI & Machine Learning projects, technical skills, certifications, Corvit internship experience, services, and direct contact options.\n\nHow can I help you today?`;
    appendMessage('bot', welcome);
    hasGreeted = true;
  }

  function openChat() {
    showWelcomeMessage();
    chatWindow.classList.add('open');
    chatWindow.setAttribute('aria-hidden', 'false');
    aiToggleBtn.classList.add('is-open');
    aiToggleBtn.setAttribute('aria-expanded', 'true');
    setTimeout(() => {
      chatInput?.focus();
      scrollToBottom();
    }, 180);
  }

  function closeChat() {
    chatWindow.classList.remove('open');
    chatWindow.setAttribute('aria-hidden', 'true');
    aiToggleBtn.classList.remove('is-open');
    aiToggleBtn.setAttribute('aria-expanded', 'false');
  }

  function toggleChat(e) {
    if (e) e.stopPropagation();
    if (chatWindow.classList.contains('open')) {
      closeChat();
    } else {
      openChat();
    }
  }

  function clearConversation() {
    chatMessages.innerHTML = '';
    hasGreeted = false;
    showWelcomeMessage();
  }

  function addTypingIndicator() {
    const row = document.createElement('div');
    row.className = 'chat-msg-row bot';
    row.id = 'chat-typing-row';

    const avatar = document.createElement('div');
    avatar.className = 'chat-msg-mini-avatar';
    avatar.innerHTML = ROBOT_MINI_SVG;

    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble';
    bubble.innerHTML = '<div class="chat-typing-dots"><span></span><span></span><span></span></div>';

    row.appendChild(avatar);
    row.appendChild(bubble);
    chatMessages.appendChild(row);
    scrollToBottom();
    return row;
  }

  function getStaticPortfolioReply(query) {
    const q = query.toLowerCase();
    const k = publicKnowledge || {};
    const profile = k.profile || {};
    const email = profile.email || 'muhammadsalman779912@gmail.com';
    const phone = profile.phone || '+92332-7768335';
    const location = profile.location || 'Rawalpindi / Islamabad, Pakistan';

    if (/admin|password|login|secret|api[ _-]?key|\.env|database|sqlite|token/i.test(q)) {
      return `I don't have access to private settings, admin panels, or credentials. I can only share information from **Muhammad Salman's** publicly available portfolio — his AI Engineering projects, skills, certifications, experience, and contact details.`;
    }

    if (/^(hi|hello|hey|salam|assalam)/i.test(q.trim())) {
      return `Hello! I'm **Salman AI Assistant**. Ask me about Muhammad Salman's background, AI & Machine Learning projects, robotics/IoT skills, Huawei certifications, or how to contact him.`;
    }

    if (/about|who|bio|profile|intro|salman|background/i.test(q)) {
      return `**Muhammad Salman** is an **${profile.profession || 'AI Engineer'}** based in **${location}** (${profile.degree || 'BS in Computer Science (2026–2030)'}).\n\n${profile.bio || ''}\n\n• **Status:** ${profile.availability || 'Available for Opportunities'}`;
    }

    if (/project|portfolio|pmdu|mouse|attendance|rover|rag|laptop|whatsapp chat|certifai|build|work/i.test(q)) {
      const projects = k.projects || [];
      if (projects.length > 0) {
        const list = projects.slice(0, 6).map(p => `• **${p.title}** (${p.category}): ${p.short_desc} [${p.tech_stack}]`).join('\n');
        return `Here are Muhammad Salman's featured projects:\n\n${list}\n\nYou can explore all projects and details in the **Portfolio** section.`;
      }
    }

    if (/skill|robot|iot|esp32|python|pytorch|ai|ml|web|language|stack|tech|prompt/i.test(q)) {
      const skills = k.skills || [];
      if (skills.length > 0) {
        const list = skills.map(cat => `• **${cat.name}**: ${cat.items.slice(0, 4).join(', ')}`).join('\n');
        return `Muhammad Salman's verified technical skills cover:\n\n${list}`;
      }
    }

    if (/cert|huawei|asbots|5g|cloud|network|security|badge|course/i.test(q)) {
      const certs = k.certifications || [];
      if (certs.length > 0) {
        const list = certs.map(c => `• **${c.title}** — ${c.issuer}${c.year ? ` (${c.year})` : ''}`).join('\n');
        return `Muhammad Salman holds these verified certifications:\n\n${list}`;
      }
    }

    if (/exp|intern|corvit|edu|degree|bscs|ics|study|career/i.test(q)) {
      const exp = (k.experience || []).map(e => `• **${e.role}** at ${e.company} (${e.location} • ${e.period})`).join('\n');
      const edu = (k.education || []).map(ed => `• **${ed.degree}** (${ed.period})`).join('\n');
      return `**Experience:**\n${exp}\n\n**Education:**\n${edu}`;
    }

    if (/service|offer|freelance|consulting|training/i.test(q)) {
      const services = (k.services || []).map(s => `• **${s.title}**: ${s.desc}`).join('\n');
      return `Services offered by Muhammad Salman:\n\n${services}`;
    }

    if (/hire|contact|whatsapp|email|phone|number|reach|call|github|linkedin/i.test(q)) {
      return `You can connect directly with **Muhammad Salman**:\n\n• **WhatsApp**: ${phone} (click the green WhatsApp button below)\n• **Email**: ${email}\n• **Location**: ${location}\n• **Contact Form**: Scroll to the Contact section to send a message directly.`;
    }

    return `I'm limited to answering questions about **Muhammad Salman's** public portfolio (profile, AI & Robotics skills, projects, certifications, Corvit internship, education, services, and contact details).\n\nFor anything else or project discussions, please message him directly on **WhatsApp (${phone})** or email **${email}**.`;
  }

  async function requestAiReply(userText) {
    // 1. Try secure PHP backend endpoint when available (skip direct fetch on github.io static hosts if not PHP)
    const isStaticHost = window.location.hostname.includes('github.io') || window.location.protocol === 'file:';
    if (!isStaticHost) {
      try {
        const res = await fetch('api/chat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ message: userText })
        });
        const contentType = res.headers.get('content-type') || '';
        if (res.ok && contentType.includes('application/json')) {
          const data = await res.json();
          if (data && data.reply) {
            return data.reply;
          }
        }
      } catch (_) {
        // Fall through to grounded portfolio knowledge engine below
      }
    }

    // 2. Grounded Portfolio Knowledge Engine fallback (strictly verified portfolio facts)
    await new Promise(resolve => setTimeout(resolve, 480));
    return getStaticPortfolioReply(userText);
  }

  async function handleUserMessage(text) {
    const clean = text.trim();
    if (!clean || isBusy) return;

    isBusy = true;
    appendMessage('user', clean);
    chatInput.value = '';

    const typingRow = addTypingIndicator();
    try {
      const reply = await requestAiReply(clean);
      typingRow?.remove();
      appendMessage('bot', reply);
    } catch (_) {
      typingRow?.remove();
      appendMessage('bot', 'Sorry, I could not process that request right now. Please contact Muhammad Salman directly on WhatsApp (+92332-7768335).');
    } finally {
      isBusy = false;
      chatInput?.focus();
    }
  }

  // Event Listeners
  aiToggleBtn.addEventListener('click', toggleChat);
  chatMinimizeBtn?.addEventListener('click', closeChat);
  chatCloseBtn?.addEventListener('click', closeChat);
  chatClearBtn?.addEventListener('click', clearConversation);

  chatForm?.addEventListener('submit', function (e) {
    e.preventDefault();
    handleUserMessage(chatInput.value);
  });

  chipBtns.forEach(chip => {
    chip.addEventListener('click', function () {
      const question = this.getAttribute('data-question') || this.textContent;
      handleUserMessage(question);
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && chatWindow.classList.contains('open')) {
      closeChat();
    }
  });
});

