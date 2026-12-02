import gsap from 'gsap';

function escapeHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

const FALLBACK_IMG = 'https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?auto=format&fit=crop&w=900&q=80';

/**
 * Render Archival Paper / Kraft Stationery Pop-Up Card inside #sticker-modal-root.
 */
export function openStickerModal(item, { onClose, onNext } = {}) {
    const root = document.getElementById('sticker-modal-root');
    if (!root || !item) return;

    const bodyHtml = renderModalBody(item);

    root.innerHTML = `
        <div class="w-full max-w-2xl md:ml-auto md:mr-6 lg:mr-10 max-h-[86vh] flex flex-col brutalist-modal-card rounded-xl overflow-hidden text-[#455230]" data-modal-card>
            <!-- Paper Binder / Brass Tape Header Bar -->
            <div class="flex items-center justify-between px-4 sm:px-5 py-3 bg-[#637544] text-[#EBEBD8] border-b-2 border-[#455230] shrink-0">
                <div class="flex items-center gap-2 font-mono text-[11px] font-bold uppercase tracking-wider">
                    <span class="px-2 py-0.5 bg-[#455230] text-[#EBEBD8] rounded-xs">${escapeHtml(item.type)}</span>
                    <span class="text-[#EBEBD8]">${escapeHtml(item.year || '2026')}</span>
                </div>
                <div class="flex items-center gap-2">
                    ${
                        typeof onNext === 'function'
                            ? `<button type="button" id="modal-next-sticker" class="px-2.5 py-1 bg-[#EBEBD8] text-[#455230] hover:bg-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-mono text-[10px] font-bold uppercase tracking-wider rounded-xs transition-colors cursor-pointer">NEXT STICKER &rarr;</button>`
                            : ''
                    }
                    <button type="button" id="modal-close-btn" class="w-7 h-7 bg-[#455230] text-[#EBEBD8] hover:bg-[#637544] flex items-center justify-center font-mono text-sm font-bold rounded-xs transition-colors cursor-pointer" aria-label="Close modal">&times;</button>
                </div>
            </div>

            <!-- Scrollable Archival Paper Content Body -->
            <div class="p-5 sm:p-7 overflow-y-auto space-y-5 flex-1">
                ${bodyHtml}
            </div>
        </div>
    `;

    root.classList.remove('hidden');
    root.classList.add('flex');
    root.setAttribute('aria-hidden', 'false');

    const card = root.querySelector('[data-modal-card]');
    if (card) {
        gsap.fromTo(
            card,
            { y: 26, scale: 0.95, opacity: 0 },
            { y: 0, scale: 1, opacity: 1, duration: 0.38, ease: 'back.out(1.4)' }
        );
    }

    bindGalleryControls(root, item);

    const closeBtn = root.querySelector('#modal-close-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            closeStickerModal();
            if (typeof onClose === 'function') onClose();
        });
    }

    const nextBtn = root.querySelector('#modal-next-sticker');
    if (nextBtn && typeof onNext === 'function') {
        nextBtn.addEventListener('click', () => onNext(item));
    }

    root.onclick = (e) => {
        if (e.target === root) {
            closeStickerModal();
            if (typeof onClose === 'function') onClose();
        }
    };
}

export function closeStickerModal() {
    const root = document.getElementById('sticker-modal-root');
    if (!root) return;
    root.classList.add('hidden');
    root.classList.remove('flex');
    root.setAttribute('aria-hidden', 'true');
    root.innerHTML = '';
}

function renderModalBody(item) {
    if (item.type === 'project') return renderProjectBody(item);
    if (item.type === 'profile') return renderProfileBody(item);
    if (item.type === 'experience') return renderExperienceBody(item);
    if (item.type === 'badge') return renderBadgeBody(item);
    if (item.type === 'testimonial') return renderTestimonialBody(item);
    if (item.type === 'contact') return renderContactBody(item);
    return `<p class="text-sm text-[#637544]">${escapeHtml(item.description || item.summary)}</p>`;
}

function renderProjectBody(item) {
    const fallbackUrl = item.image || FALLBACK_IMG;
    const gallery = Array.isArray(item.gallery) && item.gallery.length > 0
        ? item.gallery
        : [{ url: fallbackUrl, badge: 'Cover' }];

    const badgesHtml = (item.badges || [])
        .map((b) => `<span class="px-2.5 py-1 bg-[#EBEBD8] border border-[#637544] text-[#455230] font-mono text-[10px] font-bold uppercase rounded-xs">${escapeHtml(b)}</span>`)
        .join('');

    const galleryHtml = `
        <div class="relative rounded-md overflow-hidden border-2 border-[#455230] bg-[#EBEBD8] p-1.5 shadow-[4px_4px_0px_#9BA685]">
            <div class="relative aspect-[16/10] overflow-hidden bg-[#455230] rounded-xs">
                <img id="modal-gallery-img"
                     src="${escapeHtml(gallery[0].url || fallbackUrl)}"
                     onerror="this.onerror=null;this.src='${escapeHtml(fallbackUrl)}';"
                     alt="${escapeHtml(item.title)}"
                     class="w-full h-full object-cover transition-opacity duration-200">
                ${
                    gallery.length > 1
                        ? `
                            <button type="button" id="modal-gal-prev" class="absolute left-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-[#EBEBD8]/95 hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-bold cursor-pointer transition-colors">&larr;</button>
                            <button type="button" id="modal-gal-next" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-[#EBEBD8]/95 hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-bold cursor-pointer transition-colors">&rarr;</button>
                            <span id="modal-gal-counter" class="absolute bottom-2 right-2 px-2.5 py-0.5 bg-[#EBEBD8] font-mono text-[10px] font-bold text-[#455230] border border-[#455230]">1 / ${gallery.length}</span>
                        `
                        : ''
                }
            </div>
        </div>
    `;

    return `
        <div class="space-y-2">
            <h2 class="font-brand text-xl sm:text-2xl font-black text-[#455230] leading-tight">${escapeHtml(item.title)}</h2>
            ${badgesHtml ? `<div class="flex flex-wrap gap-1.5 pt-1">${badgesHtml}</div>` : ''}
        </div>
        ${galleryHtml}
        <div class="text-sm sm:text-[15px] text-[#455230] leading-relaxed space-y-3 [&_p]:mb-2 [&_h2]:font-bold [&_h2]:text-[#455230] [&_h3]:font-bold [&_ul]:list-disc [&_ul]:pl-5">
            ${item.description || `<p>${escapeHtml(item.summary)}</p>`}
        </div>
        <div class="flex flex-wrap items-center gap-3 pt-4 paper-dashed-divider">
            ${
                item.link
                    ? `<a href="${escapeHtml(item.link)}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider rounded-xs transition-colors shadow-[3px_3px_0px_#637544]">LIVE DEMO &rarr;</a>`
                    : ''
            }
            ${
                item.detail_url
                    ? `<a href="${escapeHtml(item.detail_url)}" class="px-5 py-2.5 bg-[#637544] hover:bg-[#455230] border border-[#455230] text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider rounded-xs transition-colors shadow-[3px_3px_0px_#455230]">READ FULL ARTICLE &rarr;</a>`
                    : ''
            }
        </div>
    `;
}

function renderProfileBody(item) {
    const meta = item.meta || {};
    const experiences = (meta.experiences || [])
        .map(
            (e) => `
            <div class="p-3.5 bg-[#EBEBD8] border border-[#637544]/60 rounded-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-sm text-[#455230]">${escapeHtml(e.position)}</span>
                    <span class="font-mono text-[10px] font-bold text-[#637544]">${escapeHtml(e.period)}</span>
                </div>
                <span class="font-mono text-[11px] text-[#455230] block mt-0.5">${escapeHtml(e.company)}</span>
            </div>
        `
        )
        .join('');

    const educations = (meta.educations || [])
        .map(
            (ed) => `
            <div class="p-3.5 bg-[#EBEBD8] border border-[#637544]/60 rounded-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-sm text-[#455230]">${escapeHtml(ed.degree)}</span>
                    <span class="font-mono text-[10px] font-bold text-[#637544]">${escapeHtml(ed.period)}</span>
                </div>
                <span class="font-mono text-[11px] text-[#455230] block mt-0.5">${escapeHtml(ed.institution)}</span>
            </div>
        `
        )
        .join('');

    const socials = (meta.socials || [])
        .map(
            (s) =>
                `<a href="${escapeHtml(s.url)}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 bg-[#EBEBD8] hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-mono text-[11px] font-bold uppercase rounded-xs transition-colors">${escapeHtml(s.name)} ↗</a>`
        )
        .join('');

    return `
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            ${item.image ? `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.title)}" class="w-20 h-20 rounded-md object-cover border-2 border-[#455230] p-0.5 bg-[#EBEBD8] shrink-0">` : ''}
            <div>
                <h2 class="font-brand text-xl sm:text-2xl font-black text-[#455230]">${escapeHtml(item.title)}</h2>
                <p class="font-mono text-xs font-bold text-[#637544] uppercase tracking-wider mt-0.5">${escapeHtml(item.subtitle)}</p>
                <p class="font-mono text-[11px] text-[#637544] mt-1">${escapeHtml(meta.domicile || 'Indonesia')}</p>
            </div>
        </div>
        <p class="text-sm text-[#455230] leading-relaxed">${escapeHtml(item.description)}</p>

        <div class="flex flex-wrap items-center gap-3">
            ${
                meta.cv_url
                    ? `<a href="${escapeHtml(meta.cv_url)}" target="_blank" class="px-5 py-2.5 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider rounded-xs transition-colors shadow-[3px_3px_0px_#637544]">⬇ DOWNLOAD CV (PDF)</a>`
                    : ''
            }
            ${
                meta.email
                    ? `<a href="mailto:${escapeHtml(meta.email)}" class="px-4 py-2.5 bg-[#EBEBD8] hover:bg-[#455230] border border-[#455230] text-[#455230] hover:text-[#EBEBD8] font-mono text-xs font-bold uppercase tracking-wider rounded-xs transition-colors">EMAIL ME</a>`
                    : ''
            }
        </div>

        ${experiences ? `<div class="space-y-2 pt-3 paper-dashed-divider"><h3 class="font-mono text-xs font-bold uppercase tracking-widest text-[#637544]">// EXPERIENCE</h3>${experiences}</div>` : ''}
        ${educations ? `<div class="space-y-2 pt-3 paper-dashed-divider"><h3 class="font-mono text-xs font-bold uppercase tracking-widest text-[#637544]">// EDUCATION</h3>${educations}</div>` : ''}
        ${socials ? `<div class="flex flex-wrap gap-2 pt-4 paper-dashed-divider">${socials}</div>` : ''}
    `;
}

function renderExperienceBody(item) {
    const meta = item.meta || {};
    const points = (meta.points || [])
        .map((p) => `<li class="flex items-start gap-2"><span class="text-[#637544] font-bold">▸</span><span>${escapeHtml(p)}</span></li>`)
        .join('');

    return `
        <div>
            <span class="font-mono text-xs font-bold text-[#637544] uppercase tracking-widest">${escapeHtml(meta.period || item.year)}</span>
            <h2 class="font-brand text-xl sm:text-2xl font-black text-[#455230] mt-1">${escapeHtml(item.title)}</h2>
            <p class="font-mono text-xs font-bold text-[#637544] uppercase mt-1">${escapeHtml(meta.company || item.subtitle)}</p>
        </div>
        ${
            points
                ? `<ul class="space-y-2 text-sm text-[#455230] leading-relaxed">${points}</ul>`
                : `<p class="text-sm text-[#455230] leading-relaxed whitespace-pre-line">${escapeHtml(item.description || item.summary)}</p>`
        }
    `;
}

function renderBadgeBody(item) {
    const allBadges = ((item.meta && item.meta.all_badges) || [])
        .map((b) => `<span class="px-3 py-1 bg-[#EBEBD8] border border-[#637544] font-mono text-xs font-bold text-[#455230] rounded-xs">${escapeHtml(b)}</span>`)
        .join('');

    return `
        <div>
            <span class="font-mono text-xs font-bold text-[#637544] uppercase tracking-widest">// VERIFIED SKILL CHIP</span>
            <h2 class="font-brand text-2xl sm:text-3xl font-black text-[#455230] mt-1">${escapeHtml(item.title)}</h2>
        </div>
        <p class="text-sm text-[#455230] leading-relaxed">${escapeHtml(item.description)}</p>
        ${allBadges ? `<div class="space-y-2 pt-3 paper-dashed-divider"><span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#637544] block">FULL TECH STACK</span><div class="flex flex-wrap gap-2">${allBadges}</div></div>` : ''}
    `;
}

function renderTestimonialBody(item) {
    const rating = (item.meta && item.meta.rating) || 5;
    const stars = '★'.repeat(rating) + '☆'.repeat(Math.max(0, 5 - rating));

    return `
        <div class="space-y-4">
            <div class="text-[#637544] text-xl tracking-widest">${stars}</div>
            <blockquote class="text-lg sm:text-xl font-semibold text-[#455230] leading-relaxed border-l-4 border-[#637544] bg-[#EBEBD8] p-4">
                &ldquo;${escapeHtml(item.description || item.summary)}&rdquo;
            </blockquote>
            <div>
                <p class="font-brand text-base font-bold text-[#455230]">${escapeHtml(item.title)}</p>
                <p class="font-mono text-xs text-[#637544] uppercase mt-0.5">${escapeHtml(item.subtitle)}</p>
            </div>
        </div>
    `;
}

function renderContactBody(item) {
    const meta = item.meta || {};
    const socials = (meta.socials || [])
        .map(
            (s) =>
                `<a href="${escapeHtml(s.url)}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-[#EBEBD8] hover:bg-[#455230] text-[#455230] hover:text-[#EBEBD8] border border-[#455230] font-mono text-xs font-bold uppercase rounded-xs transition-colors">${escapeHtml(s.name)} ↗</a>`
        )
        .join('');

    return `
        <div class="space-y-2">
            <span class="font-mono text-xs font-bold text-[#637544] uppercase tracking-widest">// AVAILABLE FOR COLLABORATION</span>
            <h2 class="font-brand text-2xl sm:text-3xl font-black text-[#455230]">LET'S WORK TOGETHER</h2>
            <p class="text-sm text-[#455230] leading-relaxed">
                Have a project idea, product engineering need, or creative collaboration? Reach out directly via email or social channels below.
            </p>
        </div>
        <div class="p-4 bg-[#EBEBD8] border-2 border-[#455230] rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="font-mono text-sm font-bold text-[#455230] break-all">${escapeHtml(meta.email)}</span>
            <a href="mailto:${escapeHtml(meta.email)}" class="px-5 py-2 bg-[#455230] hover:bg-[#637544] text-[#EBEBD8] font-mono text-xs font-bold uppercase rounded-xs text-center shrink-0">SEND EMAIL &rarr;</a>
        </div>
        <div class="flex flex-wrap gap-2 pt-3 paper-dashed-divider">
            ${meta.cv_url ? `<a href="${escapeHtml(meta.cv_url)}" target="_blank" class="px-4 py-2 bg-[#637544] hover:bg-[#455230] text-[#EBEBD8] font-mono text-xs font-bold uppercase rounded-xs transition-colors">⬇ DOWNLOAD CV PDF</a>` : ''}
            ${socials}
        </div>
    `;
}

function bindGalleryControls(root, item) {
    const gallery = item.gallery || [];
    if (gallery.length <= 1) return;

    let idx = 0;
    const imgEl = root.querySelector('#modal-gallery-img');
    const counterEl = root.querySelector('#modal-gal-counter');
    const prevBtn = root.querySelector('#modal-gal-prev');
    const nextBtn = root.querySelector('#modal-gal-next');

    const show = (nextIdx) => {
        idx = (nextIdx + gallery.length) % gallery.length;
        if (imgEl) {
            imgEl.style.opacity = '0.35';
            setTimeout(() => {
                imgEl.src = gallery[idx].url || item.image || FALLBACK_IMG;
                imgEl.style.opacity = '1';
            }, 110);
        }
        if (counterEl) counterEl.textContent = `${idx + 1} / ${gallery.length}`;
    };

    if (prevBtn) prevBtn.addEventListener('click', () => show(idx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => show(idx + 1));
}
