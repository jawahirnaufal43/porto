(function () {
  const GAUSSIAN_EDGE = Math.exp(-2);
  const WAVE_PERIOD = 3.2;
  const WAVE_PEAK = 0.7;

  const parseSettings = settings =>
    new Map(
      settings
        .split(',')
        .map(part => part.trim())
        .filter(Boolean)
        .map(part => {
          const [name, value] = part.split(/\s+/);
          return [name.replace(/['"]/g, ''), parseFloat(value)];
        })
    );

  const strengthAt = (distance, radius, falloff) => {
    if (distance >= radius) return 0;
    const norm = 1 - distance / radius;
    switch (falloff) {
      case 'exponential':
        return norm * norm;
      case 'gaussian':
        return (Math.exp(-2 * (distance / radius) ** 2) - GAUSSIAN_EDGE) / (1 - GAUSSIAN_EDGE);
      case 'linear':
      default:
        return norm;
    }
  };

  window.initVariableProximity = function (el, options = {}) {
    if (!el) return;

    const s = Object.assign({
      fromFontVariationSettings: "'wght' 400, 'opsz' 9",
      toFontVariationSettings: "'wght' 1000, 'opsz' 40",
      radius: 100,
      falloff: 'linear',
      smoothing: 0.2,
      scale: 1,
      lift: 0,
      idleWave: false,
      container: el.closest('.hero') || el
    }, options);

    const label = el.textContent.trim().replace(/\s+/g, ' ');
    const fromSettings = parseSettings(s.fromFontVariationSettings);
    const toSettings = parseSettings(s.toFontVariationSettings);
    const axes = Array.from(fromSettings.entries()).map(([axis, fromValue]) => ({
      axis,
      fromValue,
      toValue: toSettings.get(axis) ?? fromValue
    }));

    el.innerHTML = '';
    el.classList.add('variable-proximity');

    const letterEls = [];
    const words = label.split(' ');
    words.forEach((word, wordIndex) => {
      const wordSpan = document.createElement('span');
      wordSpan.setAttribute('data-word', '');
      wordSpan.style.display = 'inline-block';
      wordSpan.style.whiteSpace = 'nowrap';

      for (const ch of word) {
        const chSpan = document.createElement('span');
        chSpan.textContent = ch;
        chSpan.style.display = 'inline-block';
        chSpan.style.fontVariationSettings = s.fromFontVariationSettings;
        chSpan.style.transformOrigin = '50% 80%';
        chSpan.setAttribute('aria-hidden', 'true');
        wordSpan.appendChild(chSpan);
        letterEls.push(chSpan);
      }

      if (wordIndex < words.length - 1) {
        const space = document.createElement('span');
        space.innerHTML = '&nbsp;';
        space.style.display = 'inline-block';
        wordSpan.appendChild(space);
      }

      el.appendChild(wordSpan);
    });

    const sr = document.createElement('span');
    sr.className = 'sr-only';
    sr.textContent = label;
    el.appendChild(sr);

    const pointer = { x: 0, y: 0, active: false };
    const levels = new Array(letterEls.length).fill(0);
    const targets = new Array(letterEls.length).fill(0);
    const written = [];
    const moved = [];
    const growth = (Number(s.scale) || 1) - 1;
    const rise = Number(s.lift) || 0;
    const transformed = growth !== 0 || rise !== 0;

    let frame = 0;
    let lastTime = 0;
    let dirty = true;

    const settingsAt = level =>
      axes.map(({ axis, fromValue, toValue }) => `'${axis}' ${fromValue + (toValue - fromValue) * level}`).join(', ');

    const measure = () => {
      targets.fill(0);
      if (!pointer.active) return;

      const area = s.container.getBoundingClientRect();
      if (area) {
        const dx = Math.max(area.left - pointer.x, 0, pointer.x - area.right);
        const dy = Math.max(area.top - pointer.y, 0, pointer.y - area.bottom);
        if (dx * dx + dy * dy >= s.radius * s.radius) return;
      }

      letterEls.forEach((letter, index) => {
        const rect = letter.getBoundingClientRect();
        const distance = Math.hypot(pointer.x - (rect.left + rect.width / 2), pointer.y - (rect.top + rect.height / 2));
        targets[index] = strengthAt(distance, s.radius, s.falloff);
      });
    };

    const tick = now => {
      frame = 0;
      const delta = lastTime ? Math.min(now - lastTime, 64) : 16;
      lastTime = now;

      if (dirty) {
        measure();
        dirty = false;
      }

      const ease = s.smoothing > 0 ? 1 - Math.exp(-delta / (s.smoothing * 400)) : 1;
      let settling = false;

      letterEls.forEach((letter, index) => {
        const target = targets[index] ?? 0;
        const current = levels[index] ?? 0;
        let next = current + (target - current) * ease;
        if (Math.abs(target - next) < 0.002) {
          next = target;
        } else {
          settling = true;
        }
        levels[index] = next;

        const settings = next === 0 ? s.fromFontVariationSettings : settingsAt(next);
        if (written[index] !== settings) {
          written[index] = settings;
          letter.style.fontVariationSettings = settings;
        }

        if (transformed) {
          const shift =
            next === 0 ? '' : `translateY(${(-rise * next).toFixed(3)}em) scale(${(1 + growth * next).toFixed(3)})`;
          if (moved[index] !== shift) {
            moved[index] = shift;
            letter.style.transform = shift;
          }
        }
      });

      if (settling) {
        frame = requestAnimationFrame(tick);
      } else {
        lastTime = 0;
      }
    };

    const schedule = () => {
      dirty = true;
      if (!frame) frame = requestAnimationFrame(tick);
    };

    window.addEventListener('mousemove', e => {
      pointer.x = e.clientX;
      pointer.y = e.clientY;
      pointer.active = true;
      schedule();
    }, { passive: true });

    window.addEventListener('touchmove', e => {
      const touch = e.touches[0];
      if (touch) {
        pointer.x = touch.clientX;
        pointer.y = touch.clientY;
        pointer.active = true;
        schedule();
      }
    }, { passive: true });

    const leave = () => { pointer.active = false; schedule(); };
    window.addEventListener('touchend', leave);
    window.addEventListener('touchcancel', leave);
    window.addEventListener('scroll', schedule, { capture: true, passive: true });
    document.documentElement.addEventListener('mouseleave', leave);
  };
})();