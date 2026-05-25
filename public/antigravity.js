/* ==========================================================================
   🌾 KHETBAZAAR FRONTEND JS ENGINE — LIGHT/DARK THEME & INTERACTIONS
   ========================================================================== */

// ===== 1. THEME ENGINE (LOCAL CACHE SYNC) =====
(function initThemeEngine() {
  const getSavedTheme = () => localStorage.getItem('theme');
  const getSystemTheme = () => window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  
  // Retrieve active state
  let currentTheme = getSavedTheme() || getSystemTheme();
  
  // Set theme on html tag
  const applyTheme = (theme) => {
    if (theme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
    localStorage.setItem('theme', theme);
    currentTheme = theme;
    
    // Broadcast event for dynamic canvas recalibrations
    window.dispatchEvent(new CustomEvent('themechanged', { detail: { theme } }));
    updateToggleIcons();
  };

  // Synchronize dynamic toggle elements across layouts
  const updateToggleIcons = () => {
    const buttons = document.querySelectorAll('.theme-toggle-btn');
    buttons.forEach(btn => {
      // Toggle inner icons or labels if needed
      if (currentTheme === 'dark') {
        btn.setAttribute('aria-label', 'Switch to Light Mode');
        btn.innerHTML = `
          <svg viewBox="0 0 24 24"><path d="M12 7c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zM2 13h2c.55 0 1-.45 1-1s-.45-1-1-1H2c-.55 0-1 .45-1 1s.45 1 1 1zm18 0h2c.55 0 1-.45 1-1s-.45-1-1-1h-2c-.55 0-1 .45-1 1s.45 1 1 1zM11 2v2c0 .55.45 1 1 1s1-.45 1-1V2c0-.55-.45-1-1-1s-1 .45-1 1zm0 18v2c0 .55.45 1 1 1s1-.45 1-1v-2c0-.55-.45-1-1-1s-1 .45-1 1zM5.99 4.58c-.39-.39-1.03-.39-1.41 0s-.39 1.03 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0s.39-1.03 0-1.41L5.99 4.58zm12.37 12.37c-.39-.39-1.03-.39-1.41 0s-.39 1.03 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0s.39-1.03 0-1.41l-1.06-1.06zm1.06-10.96c.39-.39.39-1.03 0-1.41s-1.03-.39-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06zM7.05 18.01c.39-.39.39-1.03 0-1.41s-1.03-.39-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06z"/></svg>
        `;
      } else {
        btn.setAttribute('aria-label', 'Switch to Dark Mode');
        btn.innerHTML = `
          <svg viewBox="0 0 24 24"><path d="M12.3 22h-.1c-5.5 0-10-4.5-10-10 0-4.8 3.5-8.9 8.2-9.8.6-.1 1.2.3 1.3.9.1.6-.3 1.2-.9 1.3-3.7.7-6.4 4-6.4 7.8 0 4.4 3.6 8 8 8 3.8 0 7.1-2.7 7.8-6.4.1-.6.7-1 1.3-.9.6.1 1 .7.9 1.3-.9 4.7-5 8.2-9.8 8.2z"/></svg>
        `;
      }
    });
  };

  // Expose toggle globally
  window.toggleKhetBazaarTheme = () => {
    applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
  };

  // Boot theme instantly (prevents flashing)
  applyTheme(currentTheme);

  // Bind to dynamic DOM updates
  document.addEventListener('DOMContentLoaded', () => {
    updateToggleIcons();
    
    // Delegate clicks to toggle buttons
    document.addEventListener('click', (e) => {
      const toggleBtn = e.target.closest('.theme-toggle-btn');
      if (toggleBtn) {
        window.toggleKhetBazaarTheme();
      }
    });
  });
})();


// ===== 2. DYNAMIC CURSOR GLOW SPOTLIGHT =====
(function initCursorGlow() {
  const registerInteractiveCards = () => {
    // Collect all containers that should exhibit cursor highlighting
    const selectors = [
      '.produce-card',
      '.farmer-profile',
      '.trust-item',
      '.guest-card',
      '.glass-card',
      '.app-content .bg-white'
    ];
    
    document.querySelectorAll(selectors.join(',')).forEach(card => {
      if (!card.classList.contains('interactive-card')) {
        card.classList.add('interactive-card');
        
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          card.style.setProperty('--mouse-x', `${x}px`);
          card.style.setProperty('--mouse-y', `${y}px`);
        });
      }
    });
  };

  // Run on load and periodically in case of Alpine dynamic components
  document.addEventListener('DOMContentLoaded', () => {
    registerInteractiveCards();
    
    // Watch for dynamic insertions (like search filters)
    const observer = new MutationObserver(() => registerInteractiveCards());
    observer.observe(document.body, { childList: true, subtree: true });
  });
})();


// ===== 3. DYNAMIC AMBIENT PARTICLE DUST =====
(function initAmbientDust() {
  const canvas = document.getElementById('starfield');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let particles = [];
  const COUNT = 160;
  let activeTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';

  function resize() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  }

  // earth tones for light mode, vibrant neon tones for dark mode
  const getParticleHue = () => {
    if (activeTheme === 'dark') {
      return Math.random() > 0.5 ? '16, 185, 129' : '245, 158, 11'; // neon emerald and bright amber
    } else {
      return Math.random() > 0.5 ? '27, 158, 90' : '200, 139, 46'; // forest green and gold
    }
  };

  function create() {
    particles = [];
    for (let i = 0; i < COUNT; i++) {
      particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        radius: Math.random() * 2 + 0.4,
        alpha: Math.random() * 0.12 + 0.03,
        drift: Math.random() * 0.10 + 0.02,
        phase: Math.random() * Math.PI * 2,
        hue: getParticleHue()
      });
    }
  }

  function draw(time) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => {
      const flicker = Math.sin(time * 0.0008 * p.drift + p.phase) * 0.45 + 0.55;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${p.hue}, ${p.alpha * flicker})`;
      ctx.fill();
    });
    requestAnimationFrame(draw);
  }

  resize();
  create();
  requestAnimationFrame(draw);

  // Recalibrate colors on theme change broadcasts
  window.addEventListener('themechanged', (e) => {
    activeTheme = e.detail.theme;
    particles.forEach(p => {
      p.hue = getParticleHue();
    });
  });

  window.addEventListener('resize', () => { resize(); create(); });
})();


// ===== 4. SCROLL REVEAL OBSERVER =====
(function initScrollReveal() {
  const registerScrollReveal = () => {
    const sections = document.querySelectorAll('.reveal-section');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
    sections.forEach(s => observer.observe(s));
  };
  
  document.addEventListener('DOMContentLoaded', registerScrollReveal);
})();


// ===== 5. STATS ANIMATED COUNTER =====
(function initStatCounters() {
  const registerCounters = () => {
    const counters = document.querySelectorAll('[data-count]');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          if (el.dataset.counted) return;
          el.dataset.counted = "true";
          
          const target = parseInt(el.dataset.count, 10);
          let current = 0;
          const duration = 1800; // ms
          const start = performance.now();

          function update(now) {
            const progress = Math.min((now - start) / duration, 1);
            // Ease out cubic
            const ease = 1 - Math.pow(1 - progress, 3);
            current = Math.floor(ease * target);
            el.textContent = current.toLocaleString('en-IN');
            
            if (progress < 1) {
              requestAnimationFrame(update);
            } else {
              el.textContent = target.toLocaleString('en-IN');
            }
          }
          requestAnimationFrame(update);
        }
      });
    }, { threshold: 0.25 });
    
    counters.forEach(c => observer.observe(c));
  };

  document.addEventListener('DOMContentLoaded', registerCounters);
})();


// ===== 6. NAVBAR SCROLL SCALING =====
(function initNavbarScroll() {
  const nav = document.getElementById('navbar');
  if (!nav) return;
  
  const handleScroll = () => {
    if (window.scrollY > 40) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  };
  
  window.addEventListener('scroll', handleScroll);
  handleScroll();
})();


// ===== 7. MOBILE NAVIGATION SYSTEM =====
(function initMobileNav() {
  const toggle = document.getElementById('mobile-toggle');
  const links = document.getElementById('nav-links');
  if (!toggle || !links) return;
  
  toggle.addEventListener('click', () => {
    const open = links.style.display === 'flex';
    links.style.display = open ? 'none' : 'flex';
    links.style.flexDirection = 'column';
    links.style.position = 'absolute';
    links.style.top = '72px';
    links.style.left = '0';
    links.style.right = '0';
    links.style.background = 'var(--surface-solid)';
    links.style.padding = '20px 24px';
    links.style.borderRadius = '0 0 20px 20px';
    links.style.gap = '20px';
    links.style.borderBottom = '1px solid var(--glass-border)';
    links.style.boxShadow = 'var(--shadow-card)';
    
    if (open) links.removeAttribute('style');
  });
})();


// ===== 8. HERO TYPEWRITER ANIMATION (LOOPING TYPE & DELETE) =====
(function initHeroTypewriter() {
  const line1 = document.getElementById('typewriter-line-1');
  const line2 = document.getElementById('typewriter-line-2');
  const cursor = document.getElementById('typewriter-cursor');
  if (!line1 || !line2 || !cursor) return;

  const phrase1 = [
    { text: "Skip the ", style: "" },
    { text: "Middleman.", style: "typed-green" }
  ];

  const phrase2 = [
    { text: "Shop the ", style: "" },
    { text: "Harvest.", style: "typed-gold" }
  ];

  const maxLen1 = phrase1.reduce((acc, p) => acc + p.text.length, 0);
  const maxLen2 = phrase2.reduce((acc, p) => acc + p.text.length, 0);

  let len1 = 0;
  let len2 = 0;
  let mode = 'typing'; // 'typing' or 'deleting'

  function renderLine(element, segments, charCount) {
    element.innerHTML = '';
    let charsRemaining = charCount;
    for (let seg of segments) {
      if (charsRemaining <= 0) break;
      const len = seg.text.length;
      const showLen = Math.min(len, charsRemaining);
      const span = document.createElement('span');
      if (seg.style) span.className = seg.style;
      span.textContent = seg.text.substring(0, showLen);
      element.appendChild(span);
      charsRemaining -= showLen;
    }
  }

  function updateCursor() {
    if (len2 > 0) {
      if (cursor.previousElementSibling !== line2) {
        line2.after(cursor);
      }
    } else {
      if (cursor.previousElementSibling !== line1) {
        line1.after(cursor);
      }
    }
  }

  function tick() {
    if (mode === 'typing') {
      cursor.classList.remove('hidden');
      if (len1 < maxLen1) {
        len1++;
        renderLine(line1, phrase1, len1);
        updateCursor();
        setTimeout(tick, 80 + Math.random() * 40);
      } else if (len2 < maxLen2) {
        // Pause briefly before starting line 2
        if (len2 === 0) {
          setTimeout(() => {
            len2++;
            renderLine(line2, phrase2, len2);
            updateCursor();
            setTimeout(tick, 80 + Math.random() * 40);
          }, 300);
        } else {
          len2++;
          renderLine(line2, phrase2, len2);
          updateCursor();
          setTimeout(tick, 80 + Math.random() * 40);
        }
      } else {
        // Fully typed. Pause, then delete.
        setTimeout(() => {
          mode = 'deleting';
          tick();
        }, 4000); // 4 seconds read time
      }
    } else if (mode === 'deleting') {
      if (len2 > 0) {
        len2--;
        renderLine(line2, phrase2, len2);
        updateCursor();
        setTimeout(tick, 30 + Math.random() * 20); // delete faster
      } else if (len1 > 0) {
        // Pause briefly before deleting line 1
        if (len2 === 0 && cursor.previousElementSibling !== line1) {
          updateCursor();
          setTimeout(() => {
            len1--;
            renderLine(line1, phrase1, len1);
            setTimeout(tick, 30 + Math.random() * 20);
          }, 200);
        } else {
          len1--;
          renderLine(line1, phrase1, len1);
          updateCursor();
          setTimeout(tick, 30 + Math.random() * 20);
        }
      } else {
        // Fully empty. Pause, then type again.
        setTimeout(() => {
          mode = 'typing';
          tick();
        }, 600);
      }
    }
  }

  // Start the typing loop
  setTimeout(tick, 500);
})();


