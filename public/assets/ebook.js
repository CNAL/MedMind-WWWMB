const reader = document.querySelector('[data-reader]');
const picker = reader.querySelector('select');
const sheet = reader.querySelector('[data-sheet]');
const image = reader.querySelector('[data-leaf]');
const pageError = reader.querySelector('[data-page-error]');
const count = reader.querySelector('[data-page-count]');
const navigation = [...reader.querySelectorAll('[data-step]')];
const pages = [...picker.options];

function pageUrl(page) {
    const url = new URL(reader.dataset.base);
    if (page !== 'cover') url.searchParams.set('page', page);
    return url;
}

function showPage(index, updateUrl = true) {
    const page = pages[index];
    if (!page || index === picker.selectedIndex && image.dataset.page === page.value) return;

    picker.selectedIndex = index;
    image.hidden = false;
    pageError.hidden = true;
    image.dataset.page = page.value;
    image.alt = `E-book MedMind, halaman ${page.text}`;
    image.src = page.dataset.image;
    count.textContent = `${index + 1} / ${pages.length}`;

    for (const link of navigation) {
        const target = pages[index + Number(link.dataset.step)];
        if (target) {
            link.href = pageUrl(target.value);
            link.removeAttribute('aria-disabled');
        } else {
            link.removeAttribute('href');
            link.setAttribute('aria-disabled', 'true');
        }
    }

    if (updateUrl) history.pushState(null, '', pageUrl(page.value));
}

function turn(step) {
    showPage(picker.selectedIndex + step);
}

image.dataset.page = picker.value;
image.addEventListener('error', () => {
    image.hidden = true;
    pageError.hidden = false;
});
if (image.complete && !image.naturalWidth) image.dispatchEvent(new Event('error'));

picker.addEventListener('change', () => showPage(picker.selectedIndex));
for (const link of navigation) {
    link.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        turn(Number(link.dataset.step));
    });
}

window.addEventListener('popstate', () => {
    const page = new URL(location.href).searchParams.get('page') ?? 'cover';
    showPage(Math.max(0, pages.findIndex(({ value }) => value === page)), false);
});

document.addEventListener('keydown', (event) => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    if (event.target.closest('input, select, textarea, button, a, model-viewer, [contenteditable]')) return;
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    turn(event.key === 'ArrowRight' ? 1 : -1);
});

let touchStart;
sheet.addEventListener('pointerdown', (event) => {
    if (event.pointerType === 'touch' && event.isPrimary) touchStart = [event.clientX, event.clientY];
});
sheet.addEventListener('pointerup', (event) => {
    if (!touchStart || !event.isPrimary) return;
    const horizontal = event.clientX - touchStart[0];
    const vertical = event.clientY - touchStart[1];
    touchStart = undefined;
    if (Math.abs(horizontal) > 60 && Math.abs(horizontal) > Math.abs(vertical) * 1.5) turn(horizontal < 0 ? 1 : -1);
});
sheet.addEventListener('pointercancel', () => { touchStart = undefined; });

const audio = reader.querySelector('audio');
const audioButton = reader.querySelector('[data-audio-toggle]');
const audioIcon = audioButton.querySelector('img');
const audioStatus = reader.querySelector('[data-audio-status]');

function updateAudio() {
    const playing = !audio.paused && !audio.ended;
    audioButton.setAttribute('aria-pressed', String(playing));
    audioButton.setAttribute('aria-label', playing ? 'Jeda audio' : 'Nyalakan audio');
    audioIcon.src = playing ? audioIcon.dataset.on : audioIcon.dataset.off;
}

audio.addEventListener('play', updateAudio);
audio.addEventListener('pause', updateAudio);
audio.addEventListener('ended', updateAudio);
audioButton.addEventListener('click', async () => {
    if (!audio.paused) {
        audio.pause();
        return;
    }
    audioStatus.hidden = true;
    try {
        await audio.play();
    } catch {
        audioStatus.textContent = 'Audio gagal diputar. Coba tekan lagi.';
        audioStatus.hidden = false;
        updateAudio();
    }
});
