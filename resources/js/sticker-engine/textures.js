import * as THREE from 'three';

const textureCache = new Map();

/**
 * Draw a scalloped postage-stamp silhouette path on a 2D canvas context.
 */
function tracePostageStampPath(ctx, x, y, w, h, radius = 14, step = 34) {
    ctx.beginPath();
    ctx.moveTo(x, y);

    // Top edge
    for (let px = x + step; px < x + w - step / 2; px += step) {
        ctx.lineTo(px - radius, y);
        ctx.arc(px, y, radius, Math.PI, 0, true);
    }
    ctx.lineTo(x + w, y);

    // Right edge
    for (let py = y + step; py < y + h - step / 2; py += step) {
        ctx.lineTo(x + w, py - radius);
        ctx.arc(x + w, py, radius, -Math.PI / 2, Math.PI / 2, true);
    }
    ctx.lineTo(x + w, y + h);

    // Bottom edge
    for (let px = x + w - step; px > x + step / 2; px -= step) {
        ctx.lineTo(px + radius, y + h);
        ctx.arc(px, y + h, radius, 0, Math.PI, true);
    }
    ctx.lineTo(x, y + h);

    // Left edge
    for (let py = y + h - step; py > y + step / 2; py -= step) {
        ctx.lineTo(x, py + radius);
        ctx.arc(x, py, radius, Math.PI / 2, -Math.PI / 2, true);
    }
    ctx.closePath();
}

/**
 * Draw a rounded rectangle path.
 */
function traceRoundedRect(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + w, y, x + w, y + h, r);
    ctx.arcTo(x + w, y + h, x, y + h, r);
    ctx.arcTo(x, y + h, x, y, r);
    ctx.arcTo(x, y, x + w, y, r);
    ctx.closePath();
}

/**
 * Draw cover-fitted image inside a rectangle.
 */
function drawCoverImage(ctx, img, x, y, w, h) {
    const imgRatio = img.width / img.height;
    const boxRatio = w / h;
    let sx = 0, sy = 0, sw = img.width, sh = img.height;

    if (imgRatio > boxRatio) {
        sw = img.height * boxRatio;
        sx = (img.width - sw) / 2;
    } else {
        sh = img.width / boxRatio;
        sy = (img.height - sh) / 2;
    }

    ctx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
}

/**
 * Wrap text into at most maxLines lines.
 */
function drawWrappedText(ctx, text, x, y, maxWidth, lineHeight, maxLines = 2) {
    const words = String(text || '').split(/\s+/);
    let line = '';
    let lineCount = 0;

    for (let i = 0; i < words.length; i++) {
        const testLine = line ? `${line} ${words[i]}` : words[i];
        if (ctx.measureText(testLine).width > maxWidth && line) {
            lineCount++;
            if (lineCount >= maxLines) {
                ctx.fillText(line.slice(0, -1) + '…', x, y);
                return;
            }
            ctx.fillText(line, x, y);
            line = words[i];
            y += lineHeight;
        } else {
            line = testLine;
        }
    }
    if (line) {
        ctx.fillText(line, x, y);
    }
}

/**
 * Build a Hi-DPI THREE.CanvasTexture for a given sticker item preset.
 */
export function createStickerTexture(item, maxAnisotropy = 4) {
    const cacheKey = `${item.id}:${item.preset}:${item.image || ''}`;
    if (textureCache.has(cacheKey)) {
        return textureCache.get(cacheKey);
    }

    const canvas = document.createElement('canvas');
    const isCoin = item.preset === 'coin-badge';
    const isDieCut = item.preset === 'die-cut';
    const isTypo = item.preset === 'typo-stamp';

    canvas.width = isCoin ? 512 : isDieCut ? 720 : 840;
    canvas.height = isCoin ? 512 : isDieCut ? 880 : isTypo ? 520 : 680;

    const ctx = canvas.getContext('2d');
    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = maxAnisotropy;

    const renderFrame = (loadedImg = null) => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        if (item.preset === 'postage-stamp') {
            renderPostageStamp(ctx, canvas, item, loadedImg);
        } else if (item.preset === 'die-cut') {
            renderDieCutAvatar(ctx, canvas, item, loadedImg);
        } else if (item.preset === 'typo-stamp') {
            renderTypoStamp(ctx, canvas, item);
        } else if (item.preset === 'coin-badge') {
            renderCoinBadge(ctx, canvas, item);
        } else {
            renderNoteStamp(ctx, canvas, item);
        }

        texture.needsUpdate = true;
    };

    // Initial synchronous draw (immediate crisp display before image finishes)
    renderFrame(null);

    // Async image hydration if item has an image URL
    if (item.image) {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => renderFrame(img);
        img.onerror = () => renderFrame(null);
        img.src = item.image;
    }

    textureCache.set(cacheKey, texture);
    return texture;
}

function renderPostageStamp(ctx, canvas, item, img) {
    const pad = 26;
    const w = canvas.width - pad * 2;
    const h = canvas.height - pad * 2;

    // 1. Matte white scalloped postage-stamp base
    ctx.save();
    tracePostageStampPath(ctx, pad, pad, w, h, 14, 38);
    ctx.fillStyle = '#EBEBD8';
    ctx.fill();
    ctx.lineWidth = 3;
    ctx.strokeStyle = 'rgba(0, 0, 0, 0.12)';
    ctx.stroke();
    ctx.restore();

    // 2. Inner photo frame
    const ix = pad + 34;
    const iy = pad + 34;
    const iw = w - 68;
    const ih = h - 150;

    ctx.save();
    traceRoundedRect(ctx, ix, iy, iw, ih, 8);
    ctx.clip();

    if (img) {
        drawCoverImage(ctx, img, ix, iy, iw, ih);
    } else {
        const grad = ctx.createLinearGradient(ix, iy, ix + iw, iy + ih);
        grad.addColorStop(0, '#18181B');
        grad.addColorStop(1, '#27272A');
        ctx.fillStyle = grad;
        ctx.fillRect(ix, iy, iw, ih);
    }

    // Subtle dark vignette at bottom of photo
    const vig = ctx.createLinearGradient(0, iy + ih * 0.55, 0, iy + ih);
    vig.addColorStop(0, 'rgba(0,0,0,0)');
    vig.addColorStop(1, 'rgba(0,0,0,0.45)');
    ctx.fillStyle = vig;
    ctx.fillRect(ix, iy, iw, ih);
    ctx.restore();

    // 3. Accent corner stamp tag
    ctx.save();
    ctx.fillStyle = item.accent || '#637544';
    ctx.fillRect(ix + 14, iy + 14, 110, 34);
    ctx.fillStyle = '#455230';
    ctx.font = '900 18px "Space Mono", monospace';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(String(item.year || '2026'), ix + 69, iy + 32);
    ctx.restore();

    // 4. Retro bold bottom caption strip
    ctx.fillStyle = '#455230';
    ctx.font = '900 34px "Unbounded", "Plus Jakarta Sans", sans-serif';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'top';
    drawWrappedText(ctx, String(item.title || '').toUpperCase(), ix, iy + ih + 18, iw - 120, 38, 1);

    ctx.fillStyle = '#52525B';
    ctx.font = '700 18px "Space Mono", monospace';
    drawWrappedText(ctx, String(item.subtitle || 'PROJECT').toUpperCase(), ix, iy + ih + 64, iw - 120, 22, 1);

    // 5. Right-side neon lime action pill
    ctx.fillStyle = '#455230';
    traceRoundedRect(ctx, ix + iw - 108, iy + ih + 22, 108, 44, 6);
    ctx.fill();
    ctx.fillStyle = '#637544';
    ctx.font = '700 18px "Space Mono", monospace';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('VIEW ↗', ix + iw - 54, iy + ih + 45);
}

function renderDieCutAvatar(ctx, canvas, item, img) {
    const pad = 28;
    const w = canvas.width - pad * 2;
    const h = canvas.height - pad * 2;

    // Thick white die-cut sticker border
    ctx.save();
    traceRoundedRect(ctx, pad, pad, w, h, 46);
    ctx.fillStyle = '#FFFFFF';
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = 'rgba(0,0,0,0.12)';
    ctx.stroke();
    ctx.restore();

    // Inner portrait container
    const ix = pad + 26;
    const iy = pad + 26;
    const iw = w - 52;
    const ih = h - 160;

    ctx.save();
    traceRoundedRect(ctx, ix, iy, iw, ih, 30);
    ctx.clip();
    if (img) {
        drawCoverImage(ctx, img, ix, iy, iw, ih);
    } else {
        ctx.fillStyle = '#18181B';
        ctx.fillRect(ix, iy, iw, ih);
    }
    ctx.restore();

    // Neon lime die-cut nameplate ribbon
    const rx = ix;
    const ry = iy + ih + 18;
    const rw = iw;
    const rh = 92;

    ctx.save();
    traceRoundedRect(ctx, rx, ry, rw, rh, 18);
    ctx.fillStyle = '#637544';
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = '#455230';
    ctx.stroke();

    ctx.fillStyle = '#455230';
    ctx.font = '900 32px "Unbounded", sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    const shortName = String(item.title || 'THORIQ').split(' ')[0].toUpperCase();
    ctx.fillText(shortName, rx + rw / 2, ry + 34);

    ctx.font = '700 17px "Space Mono", monospace';
    ctx.fillText('★ PROFILE & CV ★', rx + rw / 2, ry + 68);
    ctx.restore();
}

function renderTypoStamp(ctx, canvas, item) {
    const pad = 24;
    const w = canvas.width - pad * 2;
    const h = canvas.height - pad * 2;

    // Scalloped cream/white postage stamp
    ctx.save();
    tracePostageStampPath(ctx, pad, pad, w, h, 13, 36);
    ctx.fillStyle = '#EBEBD8';
    ctx.fill();
    ctx.restore();

    const ix = pad + 32;
    const iy = pad + 32;
    const iw = w - 64;
    const ih = h - 64;

    // Subtle vintage paper inner box
    ctx.fillStyle = '#9BA685';
    ctx.fillRect(ix, iy, iw, ih);

    // Big ghosted yellow/lime background word (Chande Bootcamp CHILL / PHÊ style)
    ctx.save();
    ctx.fillStyle = '#637544';
    ctx.globalAlpha = 0.35;
    ctx.font = '900 132px "Unbounded", sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    const bgWord = String(item.title || 'WORK').split(' ')[0].toUpperCase();
    ctx.fillText(bgWord, canvas.width / 2, canvas.height / 2 - 20);
    ctx.restore();

    // Punchy foreground display title
    ctx.fillStyle = item.accent || '#637544';
    ctx.font = '900 54px "Unbounded", sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    drawWrappedText(ctx, String(item.title || '').toUpperCase(), canvas.width / 2, canvas.height / 2 - 24, iw - 40, 62, 2);

    // Bottom retro date & company bar
    ctx.fillStyle = '#455230';
    ctx.fillRect(ix + 18, iy + ih - 72, iw - 36, 52);

    ctx.fillStyle = '#637544';
    ctx.font = '700 20px "Space Mono", monospace';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'middle';
    ctx.fillText(String(item.year || '2026'), ix + 36, iy + ih - 46);

    ctx.fillStyle = '#F8FAFC';
    ctx.textAlign = 'right';
    drawWrappedText(ctx, String(item.subtitle || 'EXPERIENCE').toUpperCase(), ix + iw - 36, iy + ih - 46, iw - 210, 22, 1);
}

function renderCoinBadge(ctx, canvas, item) {
    const cx = canvas.width / 2;
    const cy = canvas.height / 2;
    const r = 236;

    // Outer poker-chip circle
    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, r, 0, Math.PI * 2);
    ctx.fillStyle = item.accent || '#455230';
    ctx.fill();

    // Alternating white edge notches (poker chip rim)
    ctx.strokeStyle = '#EBEBD8';
    ctx.lineWidth = 26;
    ctx.setLineDash([34, 40]);
    ctx.beginPath();
    ctx.arc(cx, cy, r - 18, 0, Math.PI * 2);
    ctx.stroke();
    ctx.setLineDash([]);

    // Inner dark ring
    ctx.beginPath();
    ctx.arc(cx, cy, r - 56, 0, Math.PI * 2);
    ctx.fillStyle = '#455230';
    ctx.fill();
    ctx.lineWidth = 5;
    ctx.strokeStyle = '#637544';
    ctx.stroke();

    // Skill text
    ctx.fillStyle = '#F8FAFC';
    ctx.font = '900 38px "Unbounded", sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    drawWrappedText(ctx, String(item.title || 'SKILL'), cx, cy - 8, 280, 44, 2);

    ctx.fillStyle = '#637544';
    ctx.font = '700 18px "Space Mono", monospace';
    ctx.fillText('★ STACK CHIP ★', cx, cy + 72);
    ctx.restore();
}

function renderNoteStamp(ctx, canvas, item) {
    const pad = 28;
    const w = canvas.width - pad * 2;
    const h = canvas.height - pad * 2;

    // Archival paper card
    ctx.save();
    traceRoundedRect(ctx, pad, pad + 18, w, h - 18, 18);
    ctx.fillStyle = '#EBEBD8';
    ctx.fill();
    ctx.lineWidth = 5;
    ctx.strokeStyle = '#637544';
    ctx.stroke();

    // Neon lime masking tape strip on top center
    ctx.fillStyle = '#637544';
    ctx.fillRect(canvas.width / 2 - 95, pad - 4, 190, 44);
    ctx.fillStyle = '#455230';
    ctx.font = '700 18px "Space Mono", monospace';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(`TESTIMONIAL ${item.year || '5★'}`, canvas.width / 2, pad + 18);

    // Quote body
    ctx.fillStyle = '#455230';
    ctx.font = '700 28px "Plus Jakarta Sans", sans-serif';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'top';
    drawWrappedText(ctx, `"${item.summary || ''}"`, pad + 44, pad + 90, w - 88, 40, 4);

    // Author footer
    ctx.fillStyle = '#455230';
    ctx.font = '900 26px "Unbounded", sans-serif';
    ctx.fillText(String(item.title || '').toUpperCase(), pad + 44, h - 92);

    ctx.fillStyle = '#52525B';
    ctx.font = '700 18px "Space Mono", monospace';
    ctx.fillText(String(item.subtitle || 'CLIENT'), pad + 44, h - 52);
    ctx.restore();
}

export function disposeStickerTextures() {
    textureCache.forEach((tex) => tex.dispose());
    textureCache.clear();
}
