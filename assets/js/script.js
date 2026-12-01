// PaletteCraft - Color Palette Studio
let harmony = 'random';
let locked = [null, null, null, null, null];
let currentColors = [];
let generatedCount = 48;

function readStrip() {
  currentColors = Array.from(document.querySelectorAll('#paletteStrip .color-swatch'))
    .map(el => el.dataset.hex);
}

function paintStrip(colors) {
  const swatches = document.querySelectorAll('#paletteStrip .color-swatch');
  swatches.forEach((el, i) => {
    el.style.background = colors[i];
    el.dataset.hex = colors[i];
    el.querySelector('.hex-label').textContent = colors[i];
  });
  currentColors = colors.slice();
  const hidden = document.getElementById('paletteColors');
  if (hidden) hidden.value = JSON.stringify(colors);
  const preview = document.getElementById('gradientPreview');
  if (preview && !preview.classList.contains('d-none')) {
    preview.style.background = 'linear-gradient(90deg, ' + colors.join(', ') + ')';
  }
}

function showToast(text) {
  const toast = document.getElementById('copyToast');
  toast.textContent = text;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 1600);
}

function copyText(text) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(() => showToast(text + ' copied'));
  } else {
    const ta = document.createElement('textarea');
    ta.value = text;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    showToast(text + ' copied');
  }
}

async function generatePalette() {
  const params = new URLSearchParams({
    harmony: harmony,
    locked: JSON.stringify(locked)
  });
  try {
    const res = await fetch('generate.php?' + params.toString());
    const data = await res.json();
    paintStrip(data.colors);
    generatedCount++;
    const stat = document.getElementById('statGenerated');
    if (stat) stat.textContent = generatedCount;
  } catch (e) {
    // Fallback: random palette generated client-side if the PHP endpoint is unreachable.
    const colors = Array.from({ length: 5 }, (_, i) =>
      locked[i] || '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0').toUpperCase());
    paintStrip(colors);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  readStrip();

  document.querySelectorAll('.harmony-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.harmony-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      harmony = btn.dataset.harmony;
      generatePalette();
    });
  });

  const genBtn = document.getElementById('generateBtn');
  if (genBtn) genBtn.addEventListener('click', generatePalette);

  document.addEventListener('keydown', e => {
    if (e.code === 'Space' && document.activeElement.tagName !== 'INPUT') {
      e.preventDefault();
      generatePalette();
    }
  });

  document.querySelectorAll('#paletteStrip .color-swatch').forEach(swatch => {
    swatch.addEventListener('click', e => {
      if (e.target.classList.contains('lock-btn')) return;
      copyText(swatch.dataset.hex);
      const stat = document.getElementById('statCopied');
      if (stat) stat.textContent = parseInt(stat.textContent, 10) + 1;
    });
  });

  document.querySelectorAll('.lock-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const i = parseInt(btn.dataset.index, 10);
      const swatch = btn.closest('.color-swatch');
      if (locked[i]) {
        locked[i] = null;
        btn.classList.remove('locked');
        swatch.classList.remove('locked');
        btn.innerHTML = '&#128275;';
      } else {
        locked[i] = swatch.dataset.hex;
        btn.classList.add('locked');
        swatch.classList.add('locked');
        btn.innerHTML = '&#128274;';
      }
    });
  });

  document.querySelectorAll('.mini-swatch.copyable').forEach(el => {
    el.addEventListener('click', () => copyText(el.dataset.hex));
  });

  const exportBtn = document.getElementById('exportBtn');
  if (exportBtn) {
    exportBtn.addEventListener('click', () => {
      const css = currentColors.map((c, i) => '  --color-' + (i + 1) + ': ' + c + ';').join('\n');
      const pre = document.getElementById('cssExport');
      pre.textContent = ':root {\n' + css + '\n}';
      pre.classList.remove('d-none');
      copyText('CSS variables copied');
    });
  }

  const gradientBtn = document.getElementById('gradientBtn');
  if (gradientBtn) {
    gradientBtn.addEventListener('click', () => {
      const preview = document.getElementById('gradientPreview');
      preview.style.background = 'linear-gradient(90deg, ' + currentColors.join(', ') + ')';
      preview.classList.remove('d-none');
    });
  }

  const saveForm = document.getElementById('saveForm');
  if (saveForm) {
    saveForm.addEventListener('submit', () => {
      document.getElementById('saveMsg').textContent = 'Saving...';
    });
  }

  const params = new URLSearchParams(window.location.search);
  if (params.get('saved') === '1') {
    showToast('Palette saved to your library');
  }
});
