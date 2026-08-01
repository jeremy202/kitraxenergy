// ---- Nav
const nav = document.getElementById('nav');
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
const onScroll = () => {
  nav.classList.toggle('scrolled', window.scrollY > 40);
  document.getElementById('backTop').classList.toggle('show', window.scrollY > 600);
};
window.addEventListener('scroll', onScroll, {passive:true});
onScroll();
navToggle.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  navToggle.setAttribute('aria-expanded', open);
  document.body.style.overflow = open ? 'hidden' : '';
});
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', e => {
  // On mobile, tapping a parent with sub first opens the submenu
  const li = a.closest('li.has-sub');
  if (li && window.innerWidth <= 760 && a.parentElement === li && !li.classList.contains('open-sub')) {
    e.preventDefault();
    li.classList.add('open-sub');
    return;
  }
  nav.classList.remove('open');
  navToggle.setAttribute('aria-expanded', 'false');
  document.body.style.overflow = '';
}));

// ---- Back to top
document.getElementById('backTop').addEventListener('click', () => window.scrollTo({top:0, behavior:'smooth'}));

// ---- Scroll reveal
const io = new IntersectionObserver(entries => {
  entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); } });
}, {threshold:.12});
document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// ---- Animated counters
const counterIO = new IntersectionObserver(entries => {
  entries.forEach(en => {
    if (!en.isIntersecting) return;
    const el = en.target, target = +el.dataset.target, dur = 1600, t0 = performance.now();
    const tick = now => {
      const p = Math.min((now - t0) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
    counterIO.unobserve(el);
  });
}, {threshold:.6});
document.querySelectorAll('.counter').forEach(el => counterIO.observe(el));

// ---- Service card expanders
document.querySelectorAll('.service-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const card = btn.closest('.service-card');
    const expanded = card.classList.toggle('expanded');
    btn.setAttribute('aria-expanded', expanded);
    btn.firstChild.textContent = expanded ? 'Hide Details' : 'View Details';
  });
});

// ---- Accordions (well engineering + FAQ)
document.querySelectorAll('.acc-head').forEach(head => {
  head.addEventListener('click', () => {
    const item = head.closest('.acc-item');
    const body = item.querySelector('.acc-body');
    const isOpen = item.classList.contains('open');
    // close siblings within same accordion
    item.parentElement.querySelectorAll('.acc-item.open').forEach(o => {
      if (o !== item) { o.classList.remove('open'); o.querySelector('.acc-body').style.maxHeight = null; o.querySelector('.acc-head').setAttribute('aria-expanded','false'); }
    });
    item.classList.toggle('open', !isOpen);
    head.setAttribute('aria-expanded', !isOpen);
    body.style.maxHeight = isOpen ? null : body.scrollHeight + 'px';
  });
});

// ---- Testimonial slider
const track = document.getElementById('testiTrack');
if (track) {
const slides = track.children.length;
const dotsWrap = document.getElementById('testiDots');
let idx = 0, timer;
for (let i = 0; i < slides; i++) {
  const d = document.createElement('button');
  d.className = 'testi-dot' + (i === 0 ? ' active' : '');
  d.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
  d.addEventListener('click', () => go(i));
  dotsWrap.appendChild(d);
}
function go(i) {
  idx = (i + slides) % slides;
  track.style.transform = 'translateX(-' + idx * 100 + '%)';
  dotsWrap.querySelectorAll('.testi-dot').forEach((d, j) => d.classList.toggle('active', j === idx));
  restart();
}
function restart() { clearInterval(timer); timer = setInterval(() => go(idx + 1), 6000); }
document.getElementById('testiPrev').addEventListener('click', () => go(idx - 1));
document.getElementById('testiNext').addEventListener('click', () => go(idx + 1));
restart();
}

// ---- Contact form
const contactForm = document.getElementById('contactForm');
if (contactForm) {
  contactForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn  = document.getElementById('formSubmitBtn');
    const note = document.getElementById('formNote');
    const name  = contactForm.querySelector('[name="name"]').value.trim();
    const email = contactForm.querySelector('[name="email"]').value.trim();
    const msg   = contactForm.querySelector('[name="message"]').value.trim();

    // Basic client-side validation
    if (!name || !email || !msg) {
      showNote(note, false, 'Please fill in all required fields (Name, Email, Message).');
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showNote(note, false, 'Please enter a valid email address.');
      return;
    }

    // Loading state
    btn.disabled = true;
    btn.style.opacity = '0.7';
    btn.firstChild.textContent = 'Sending… ';

    try {
      const res  = await fetch('send_mail.php', {method:'POST', body: new FormData(contactForm)});
      const data = await res.json();
      showNote(note, data.success, data.message);
      if (data.success) contactForm.reset();
    } catch (_) {
      showNote(note, false, 'Network error. Please email us directly at info@kitraxenergy.com.');
    } finally {
      btn.disabled = false;
      btn.style.opacity = '';
      btn.firstChild.textContent = 'Send Message ';
    }
  });
}

function showNote(el, success, text) {
  el.textContent = text;
  el.style.display = 'block';
  el.style.background = success ? '#EAF7EE' : '#FEF2F2';
  el.style.border     = '1px solid ' + (success ? '#BCE5C8' : '#FECACA');
  el.style.color      = success ? '#1E7A3C' : '#B91C1C';
  el.scrollIntoView({behavior:'smooth', block:'nearest'});
}

// ---- Map tabs switching
document.querySelectorAll('.map-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    const target = tab.dataset.target;
    const parent = tab.closest('.map-container');
    
    // Switch active class on tab buttons
    parent.querySelectorAll('.map-tab').forEach(t => t.classList.toggle('active', t === tab));
    
    // Switch active class on map iframes
    parent.querySelectorAll('.map-iframe').forEach(iframe => {
      iframe.classList.toggle('active', iframe.id === `map-${target}`);
    });
  });
});