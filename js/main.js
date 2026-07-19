/**
 * Business Setup Bahrain — Main JS (v2)
 * Loader, cursor glow, scroll reveal, counters, hero bars,
 * process timeline, FAQ accordion, magnetic buttons, ripple,
 * mobile menu, smooth scroll, and AJAX contact form.
 */
(function () {
  'use strict';

  // Mark that JS is active so reveal animations engage (content stays
  // visible if this script never runs).
  document.documentElement.classList.add('js-anim');

  // === LOADER ===
  window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) setTimeout(() => loader.classList.add('hidden'), 900);
  });

  // === CURSOR GLOW ===
  const dot = document.getElementById('cursorDot');
  if (dot && window.innerWidth > 768) {
    document.addEventListener('mousemove', (e) => {
      dot.style.left = e.clientX + 'px';
      dot.style.top = e.clientY + 'px';
    });
  }

  // === HEADER SCROLL ===
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 40);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // === MOBILE MENU ===
  const toggle = document.getElementById('mobile-toggle');
  const nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('active');
      toggle.classList.toggle('active');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.querySelectorAll('a:not(.nav-dropdown > a)').forEach((link) => {
      link.addEventListener('click', () => {
        nav.classList.remove('active');
        toggle.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // === SCROLL REVEAL ===
  const revealEls = document.querySelectorAll('[data-reveal], [data-stagger]');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const revealObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
            revealObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach((el) => revealObs.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('revealed'));
  }

  // === LEGACY REVEAL (.fade-up / .stagger-children on interior pages) ===
  const legacyEls = document.querySelectorAll('.fade-up, .stagger-children');
  if (legacyEls.length && 'IntersectionObserver' in window) {
    const legacyObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            legacyObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );
    legacyEls.forEach((el) => legacyObs.observe(el));
  } else {
    legacyEls.forEach((el) => el.classList.add('visible'));
  }

  // === COUNTER ANIMATION ===
  const animateCounter = (el, target) => {
    const duration = 2000;
    const start = performance.now();
    const tick = (now) => {
      const t = Math.min((now - start) / duration, 1);
      const ease = 1 - Math.pow(1 - t, 4);
      el.textContent = Math.floor(ease * target).toLocaleString() + '+';
      if (t < 1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString() + '+';
    };
    requestAnimationFrame(tick);
  };

  const counterEls = document.querySelectorAll('[data-counter]');
  if (counterEls.length && 'IntersectionObserver' in window) {
    const counterObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const target = parseInt(entry.target.dataset.counter, 10);
            if (target) animateCounter(entry.target, target);
            counterObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.3 }
    );
    counterEls.forEach((el) => counterObs.observe(el));
  }

  // === HERO PROGRESS BARS ===
  if ('IntersectionObserver' in window) {
    const barObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.querySelectorAll('.float-card-bar-fill').forEach((bar) => {
              if (bar.classList.contains('w75')) bar.style.animation = 'bar-fill-75 1.5s var(--ease-out) forwards';
              if (bar.classList.contains('w90')) bar.style.animation = 'bar-fill-90 1.5s var(--ease-out) 0.3s forwards';
            });
            barObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.3 }
    );
    document.querySelectorAll('.hero-right').forEach((el) => barObs.observe(el));
  }

  // === PROCESS TIMELINE ===
  const timeline = document.getElementById('processTimeline');
  const lineFill = document.getElementById('processLineFill');
  if (timeline && lineFill && 'IntersectionObserver' in window) {
    const steps = timeline.querySelectorAll('.process-step');
    const timelineObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            let delay = 0;
            steps.forEach((step, i) => {
              setTimeout(() => {
                step.classList.add('active');
                lineFill.style.height = ((i + 1) / steps.length) * 100 + '%';
              }, delay);
              delay += 400;
            });
            timelineObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 }
    );
    timelineObs.observe(timeline);
  }

  // === FAQ ACCORDION ===
  document.querySelectorAll('.faq-question').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.parentElement;
      const isActive = item.classList.contains('active');
      const expanded = !isActive;
      document.querySelectorAll('.faq-item.active').forEach((open) => {
        if (open !== item) {
          open.classList.remove('active');
          const q = open.querySelector('.faq-question');
          if (q) q.setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.toggle('active', expanded);
      btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  });

  // === SMOOTH SCROLL ===
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    const href = anchor.getAttribute('href');
    if (href === '#' || href.length < 2) return;
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const top = target.getBoundingClientRect().top + window.scrollY - 80;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  // === MAGNETIC BUTTONS ===
  if (window.innerWidth > 768) {
    document.querySelectorAll('.btn-primary, .nav-cta').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
      });
    });
  }

  // === BUTTON RIPPLE ===
  const rippleStyle = document.createElement('style');
  rippleStyle.textContent = '@keyframes ripple-out{to{width:300px;height:300px;opacity:0}}';
  document.head.appendChild(rippleStyle);
  document.querySelectorAll('.btn').forEach((btn) => {
    btn.addEventListener('click', function (e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      ripple.style.cssText = `position:absolute;border-radius:50%;background:rgba(255,255,255,0.3);width:0;height:0;left:${e.clientX - rect.left}px;top:${e.clientY - rect.top}px;transform:translate(-50%,-50%);animation:ripple-out 0.6s ease-out forwards;pointer-events:none`;
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // === CONTACT FORM AJAX ===
  const form = document.getElementById('bsb-contact-form');
  if (form && typeof bsbData !== 'undefined') {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const status = document.getElementById('form-status');
      const btn = form.querySelector('button[type="submit"]');
      const originalText = btn.innerHTML;

      btn.innerHTML = 'Sending...';
      btn.disabled = true;
      if (status) status.style.display = 'none';

      const data = new FormData(form);
      data.append('action', 'bsb_contact');
      data.append('nonce', bsbData.nonce);

      try {
        const response = await fetch(bsbData.ajaxUrl, { method: 'POST', body: data });
        const result = await response.json();
        if (status) {
          status.style.display = 'block';
          if (result.success) {
            status.style.color = '#10B981';
            status.textContent = result.data.message;
            form.reset();
          } else {
            status.style.color = '#F43F5E';
            status.textContent = result.data.message;
          }
        }
      } catch (err) {
        if (status) {
          status.style.display = 'block';
          status.style.color = '#F43F5E';
          status.textContent = 'Network error. Please try again or contact us directly.';
        }
      }

      btn.innerHTML = originalText;
      btn.disabled = false;
    });
  }
})();
