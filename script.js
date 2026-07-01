/* FitZone Gym — Main Script */

// ── Loader ───────────────────────────────────────
window.addEventListener('load', () => {
  const loader = document.querySelector('.loader');
  if (!loader) return;
  setTimeout(() => {
    loader.classList.add('hidden');
    // Remove from DOM after transition
    setTimeout(() => loader.remove(), 700);
  }, 900);
});

// ── Navbar scroll effect ─────────────────────────
const navbar = document.querySelector('.navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });
}

// ── Mobile nav toggle ────────────────────────────
const hamburger = document.querySelector('.hamburger');
let mobileNav = document.querySelector('.mobile-nav');

if (hamburger) {
  hamburger.addEventListener('click', () => {
    if (!mobileNav) {
      mobileNav = buildMobileNav();
      document.body.appendChild(mobileNav);
    }
    const isOpen = mobileNav.classList.contains('open');
    mobileNav.classList.toggle('open', !isOpen);
    hamburger.innerHTML = isOpen
      ? '<i class="fas fa-bars"></i>'
      : '<i class="fas fa-times"></i>';
  });
}

function buildMobileNav() {
  const nav = document.createElement('nav');
  nav.className = 'mobile-nav';
  const links = document.querySelectorAll('.nav-links li a');
  links.forEach(link => {
    const a = document.createElement('a');
    a.href = link.href;
    a.textContent = link.textContent.trim();
    if (link.classList.contains('active')) a.classList.add('active');
    nav.appendChild(a);
  });
  return nav;
}

// ── Scroll reveal ────────────────────────────────
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        const delay = entry.target.dataset.delay || 0;
        setTimeout(() => entry.target.classList.add('visible'), delay);
        revealObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
);

document.querySelectorAll('.reveal').forEach((el, i) => {
  el.dataset.delay = el.dataset.delay || (i % 4) * 80;
  revealObserver.observe(el);
});

// ── Auto-add reveal class to major sections ──────
document.querySelectorAll(
  '.feature-card, .pricing-card, .trainer-profile, .gallery-item, .mission-card, .dash-card'
).forEach((el, i) => {
  el.classList.add('reveal');
  el.dataset.delay = (i % 6) * 70;
  revealObserver.observe(el);
});

// ── Hero bg load animation ───────────────────────
const heroBg = document.querySelector('.hero-bg');
if (heroBg) {
  const img = new Image();
  img.onload = () => heroBg.classList.add('loaded');
  img.src = heroBg.style.backgroundImage?.replace(/url\(["']?|["']?\)/g, '') || '';
}

// ── BMI Calculator ───────────────────────────────
function calculateBMI() {
  const heightInput = document.getElementById('height');
  const weightInput = document.getElementById('weight');
  const resultEl = document.getElementById('result');

  if (!heightInput || !weightInput || !resultEl) return;

  const height = parseFloat(heightInput.value);
  const weight = parseFloat(weightInput.value);

  // Validation
  if (!height || !weight || height < 50 || height > 250 || weight < 20 || weight > 300) {
    resultEl.innerHTML = `<p style="color:var(--red)">Please enter valid height (50–250cm) and weight (20–300kg).</p>`;
    resultEl.className = 'bmi-result visible';
    return;
  }

  const bmi = (weight / ((height / 100) ** 2)).toFixed(1);
  let category, advice, className, gaugePercent;

  if (bmi < 18.5) {
    category = 'Underweight';
    advice = 'Consider increasing caloric intake with nutrient-dense foods and consult a nutritionist.';
    className = 'underweight';
    gaugePercent = (bmi / 40) * 100;
  } else if (bmi < 25) {
    category = 'Normal Weight';
    advice = 'Great! Maintain your healthy lifestyle with regular exercise and balanced nutrition.';
    className = 'normal';
    gaugePercent = (bmi / 40) * 100;
  } else if (bmi < 30) {
    category = 'Overweight';
    advice = 'Consider increasing physical activity and improving dietary habits. Our trainers can help!';
    className = 'overweight';
    gaugePercent = (bmi / 40) * 100;
  } else {
    category = 'Obese';
    advice = 'We recommend consulting a healthcare professional for a personalised plan.';
    className = 'obese';
    gaugePercent = Math.min((bmi / 40) * 100, 100);
  }

  resultEl.className = `bmi-result visible ${className}`;
  resultEl.innerHTML = `
    <div class="bmi-value">${bmi}</div>
    <div class="bmi-category">${category}</div>
    <div class="bmi-gauge">
      <div class="bmi-gauge-fill" style="width:0%" data-target="${gaugePercent.toFixed(1)}"></div>
    </div>
    <p class="bmi-advice">${advice}</p>
  `;

  // Animate gauge after render
  requestAnimationFrame(() => {
    setTimeout(() => {
      const fill = resultEl.querySelector('.bmi-gauge-fill');
      if (fill) fill.style.width = fill.dataset.target + '%';
    }, 50);
  });
}

// Allow Enter key to trigger BMI calc
document.querySelectorAll('#height, #weight').forEach(input => {
  input?.addEventListener('keydown', e => {
    if (e.key === 'Enter') calculateBMI();
  });
});

// ── Gallery filter ───────────────────────────────
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;
    document.querySelectorAll('.gallery-item').forEach(item => {
      const show = filter === 'all' || item.dataset.category === filter;
      item.classList.toggle('hidden', !show);

      if (show) {
        item.style.animation = 'none';
        item.offsetHeight; // reflow
        item.style.animation = 'fadeIn 0.3s ease';
      }
    });
  });
});

// ── Counter animation ────────────────────────────
function animateCounter(el) {
  const target = parseInt(el.dataset.target || el.textContent.replace(/\D/g, ''));
  const suffix = el.dataset.suffix || '';
  const duration = 1500;
  const step = target / (duration / 16);
  let current = 0;

  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = Math.floor(current) + suffix;
    if (current >= target) clearInterval(timer);
  }, 16);
}

const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      animateCounter(entry.target);
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('.stat-num, .hero-stat-num').forEach(el => {
  counterObserver.observe(el);
});

// ── Smooth close mobile nav on link click ────────
document.addEventListener('click', (e) => {
  if (mobileNav?.classList.contains('open') && e.target.tagName === 'A') {
    mobileNav.classList.remove('open');
    if (hamburger) hamburger.innerHTML = '<i class="fas fa-bars"></i>';
  }
});
