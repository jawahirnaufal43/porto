window.initPillNav = function (container, options = {}) {
  if (!container) return;

  const s = Object.assign({
    logoText: 'JN',
    logoHref: 'index.php',
    items: [
      { label: 'Beranda', href: 'index.php' },
      { label: 'Profil', href: 'profil.php' },
      { label: 'Galeri', href: 'galeri.php' },
      { label: 'Pengalaman', href: 'index.php#pengalaman' },
      { label: 'Project', href: 'index.php#project' },
      { label: 'Kontak', href: 'index.php#kontak' }
    ],
    activeHref: 'index.php',
    bounce: 0.3,
    intro: true
  }, options);

  const activeIndex = Math.max(0, s.items.findIndex(item => item.href === s.activeHref));

  const nav = document.createElement('nav');
  nav.className = 'pill-nav';
  nav.setAttribute('aria-label', 'Main');

  // Logo Circle
  const logoSpan = document.createElement('span');
  logoSpan.className = 'pill-nav__logo pill-nav__surface';
  logoSpan.innerHTML = `
    <a href="${s.logoHref}" class="pill-nav__logo-link" aria-label="Home">
      <span class="pill-nav__mark">${s.logoText}</span>
    </a>
    <span class="pill-nav__rim"></span>
  `;
  const logoMark = logoSpan.querySelector('.pill-nav__mark');
  logoSpan.addEventListener('pointerenter', e => {
    if (e.pointerType === 'touch' || logoMark.getAnimations().length) return;
    logoMark.animate([{ transform: 'rotate(0deg)' }, { transform: 'rotate(360deg)' }], {
      duration: 900,
      easing: 'cubic-bezier(0.65, 0, 0.25, 1)'
    });
  });

  // Desktop Bar
  const bar = document.createElement('div');
  bar.className = 'pill-nav__bar pill-nav__surface';

  const track = document.createElement('div');
  track.className = 'pill-nav__track';

  const list = document.createElement('ul');
  list.className = 'pill-nav__list';

  const slots = [];
  s.items.forEach((item, index) => {
    const li = document.createElement('li');
    li.className = 'pill-nav__slot';
    li.innerHTML = `
      <a href="${item.href}" class="pill-nav__item" ${index === activeIndex ? 'aria-current="page"' : ''}>
        <span class="pill-nav__fill" aria-hidden="true"></span>
        <span class="pill-nav__face">${item.label}</span>
        <span class="pill-nav__face-alt" aria-hidden="true">${item.label}</span>
      </a>
    `;
    list.appendChild(li);
    slots.push(li);
  });

  const dot = document.createElement('span');
  dot.className = 'pill-nav__dot';
  dot.setAttribute('aria-hidden', 'true');

  track.append(list, dot);
  bar.append(track);
  bar.insertAdjacentHTML('beforeend', '<span class="pill-nav__rim"></span>');

  // Mobile Toggle & Panel
  const toggleBtn = document.createElement('button');
  toggleBtn.type = 'button';
  toggleBtn.className = 'pill-nav__toggle pill-nav__surface';
  toggleBtn.setAttribute('aria-label', 'Toggle menu');
  toggleBtn.innerHTML = `
    <span class="pill-nav__burger" aria-hidden="true">
      <span class="pill-nav__line pill-nav__line--top"></span>
      <span class="pill-nav__line pill-nav__line--bottom"></span>
    </span>
    <span class="pill-nav__rim"></span>
  `;

  const panel = document.createElement('div');
  panel.className = 'pill-nav__panel pill-nav__surface';
  const menuUl = document.createElement('ul');
  menuUl.className = 'pill-nav__menu';
  s.items.forEach((item, index) => {
    menuUl.innerHTML += `<li><a href="${item.href}" class="pill-nav__row" ${index === activeIndex ? 'aria-current="page"' : ''}>${item.label}</a></li>`;
  });
  panel.append(menuUl);
  panel.insertAdjacentHTML('beforeend', '<span class="pill-nav__rim"></span>');

  nav.append(logoSpan, bar, toggleBtn, panel);
  container.innerHTML = '';
  container.appendChild(nav);

  // Measure fill reach & Dot spring physics
  const rects = [];
  let dotX = 0, dotV = 0, dotAlpha = 0, raf = 0, last = 0, hovered = -1;

  function measure() {
    slots.forEach((slot, i) => {
      rects[i] = { left: slot.offsetLeft, width: slot.offsetWidth };
      const reach = Math.ceil(2 * Math.sqrt((slot.offsetWidth / 2) ** 2 + slot.offsetHeight ** 2)) + 2;
      slot.style.setProperty('--pn-fill', reach + 'px');
    });
  }

  function tick(now) {
    raf = 0;
    const dt = last ? Math.min(0.05, (now - last) / 1000) : 1 / 60;
    last = now;
    const target = rects[activeIndex];
    let busy = false;

    if (target) {
      const center = target.left + target.width / 2;
      if (dotAlpha < 0.02) { dotX = center; dotV = 0; }
      const k = 360;
      dotV += (-k * (dotX - center) - 2 * (1 - 0.5 * s.bounce) * Math.sqrt(k) * dotV) * dt;
      dotX += dotV * dt;
      dotAlpha += (1 - dotAlpha) * (1 - Math.exp(-dt / 0.1));
      if (Math.abs(dotX - center) > 0.05 || Math.abs(dotV) > 0.5 || dotAlpha < 0.999) busy = true;
    }

    const pull = Math.min(2.2, Math.abs(dotV) / 700);
    dot.style.transform = `translate3d(${dotX}px, 0, 0) scaleX(${1 + pull})`;
    dot.style.opacity = `${dotAlpha}`;
    if (busy) raf = requestAnimationFrame(tick);
  }

  slots.forEach((slot, i) => {
    slot.addEventListener('pointerenter', e => {
      if (e.pointerType === 'touch') return;
      hovered = i;
      slots.forEach((sl, idx) => sl.toggleAttribute('data-hover', idx === i));
      nav.toggleAttribute('data-dot-lit', i === activeIndex);
    });
  });

  track.addEventListener('pointerleave', () => {
    hovered = -1;
    slots.forEach(sl => sl.removeAttribute('data-hover'));
    nav.removeAttribute('data-dot-lit');
  });

  // Responsive Collapse
  function checkCollapse() {
    const mobile = window.innerWidth < 720;
    nav.toggleAttribute('data-collapsed', mobile);
    bar.style.display = mobile ? 'none' : 'flex';
    toggleBtn.style.display = mobile ? 'inline-grid' : 'none';
    if (!mobile) {
      nav.removeAttribute('data-open');
      measure();
      if (!raf) raf = requestAnimationFrame(tick);
    }
  }

  toggleBtn.addEventListener('click', () => {
    nav.toggleAttribute('data-open');
  });

  panel.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => nav.removeAttribute('data-open'));
  });

  window.addEventListener('resize', checkCollapse);
  checkCollapse();
  measure();
  raf = requestAnimationFrame(tick);

  // Intro animation
  if (s.intro) {
    logoSpan.animate([{ opacity: 0, transform: 'scale(0.6)' }, { opacity: 1, transform: 'scale(1)' }], {
      duration: 650, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)'
    });
    slots.forEach((slot, i) => {
      slot.animate([{ opacity: 0, transform: 'translateX(-10px)' }, { opacity: 1, transform: 'translateX(0)' }], {
        duration: 520, delay: 160 + i * 45, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', fill: 'backwards'
      });
    });
  }
};