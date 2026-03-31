/* ===== INIT AOS ===== */
AOS.init({ duration: 800, once: true, offset: 80 });

/* ===== NAVBAR SCROLL ===== */
window.addEventListener('scroll', () => {
    document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 60);
});

/* ===== COUNTER ANIMATION ===== */
const counters = document.querySelectorAll('.stat-number');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = +el.dataset.count;
        const step = Math.ceil(target / 60);
        let current = 0;
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString();
            if (current >= target) clearInterval(timer);
        }, 30);
        observer.unobserve(el);
    });
}, { threshold: 0.5 });
counters.forEach(c => observer.observe(c));

/* ===== SPACE CANVAS ===== */
const canvas = document.getElementById('spaceCanvas');
const ctx = canvas.getContext('2d');
let W, H;

/* --- Death Star (declarado antes de resize) --- */
const deathStar = { x: 0, y: 0, r: 180, floatAngle: 0 };

function resize() {
    W = canvas.width  = window.innerWidth;
    H = canvas.height = window.innerHeight;
    deathStar.x = W * 0.78;
    deathStar.y = H * 0.38;
    deathStar.r = Math.min(W, H) * 0.22;
}
resize();
window.addEventListener('resize', resize);

/* --- Stars --- */
const stars = Array.from({ length: 280 }, () => ({
    x: Math.random() * window.innerWidth,
    y: Math.random() * window.innerHeight,
    r: Math.random() * 1.6 + 0.2,
    alpha: Math.random(),
    speed: Math.random() * 0.3 + 0.05,
    twinkleSpeed: Math.random() * 0.02 + 0.005,
    twinkleDir: Math.random() > 0.5 ? 1 : -1,
}));

/* --- Shooting Stars --- */
const shootingStars = [];
function spawnShootingStar() {
    shootingStars.push({
        x: Math.random() * W,
        y: Math.random() * H * 0.5,
        len: Math.random() * 120 + 60,
        speed: Math.random() * 8 + 6,
        angle: Math.PI / 4 + (Math.random() - 0.5) * 0.4,
        alpha: 1, life: 0,
        maxLife: Math.random() * 40 + 30,
    });
}
setInterval(spawnShootingStar, 2200);

/* --- Ships --- */
function createShip() {
    const fromLeft = Math.random() > 0.5;
    return {
        x: fromLeft ? -120 : W + 120,
        y: Math.random() * H * 0.7 + 50,
        speed: (Math.random() * 1.2 + 0.5) * (fromLeft ? 1 : -1),
        scale: Math.random() * 0.6 + 0.5,
        type: Math.floor(Math.random() * 3),
        alpha: 0, engineGlow: 0, engineDir: 1,
    };
}
const ships = Array.from({ length: 4 }, createShip);

function drawShipType0(c, scale) {
    c.save(); c.scale(scale, scale);
    c.beginPath(); c.moveTo(0,0); c.lineTo(-40,12); c.lineTo(-30,0); c.lineTo(-40,-12); c.closePath();
    c.fillStyle = 'rgba(180,200,220,0.85)'; c.fill();
    c.beginPath(); c.ellipse(-8,0,10,6,0,0,Math.PI*2);
    c.fillStyle = 'rgba(0,212,255,0.6)'; c.fill();
    c.beginPath(); c.moveTo(-15,0); c.lineTo(-35,28); c.lineTo(-28,0); c.closePath();
    c.fillStyle = 'rgba(140,160,180,0.7)'; c.fill();
    c.beginPath(); c.moveTo(-15,0); c.lineTo(-35,-28); c.lineTo(-28,0); c.closePath(); c.fill();
    c.restore();
}
function drawShipType1(c, scale) {
    c.save(); c.scale(scale, scale);
    c.beginPath(); c.moveTo(20,0); c.lineTo(-20,8); c.lineTo(-14,0); c.lineTo(-20,-8); c.closePath();
    c.fillStyle = 'rgba(200,200,220,0.85)'; c.fill();
    c.beginPath(); c.ellipse(-10,14,12,4,-0.3,0,Math.PI*2);
    c.fillStyle = 'rgba(160,160,190,0.7)'; c.fill();
    c.beginPath(); c.ellipse(-10,-14,12,4,0.3,0,Math.PI*2); c.fill();
    c.restore();
}
function drawShipType2(c, scale) {
    c.save(); c.scale(scale, scale);
    c.beginPath(); c.moveTo(30,0); c.lineTo(-20,18); c.lineTo(-10,0); c.lineTo(-20,-18); c.closePath();
    c.fillStyle = 'rgba(160,160,200,0.85)'; c.fill();
    c.beginPath(); c.moveTo(20,0); c.lineTo(-15,0);
    c.strokeStyle = 'rgba(0,212,255,0.5)'; c.lineWidth = 2; c.stroke();
    c.restore();
}
const drawShipFns = [drawShipType0, drawShipType1, drawShipType2];

function drawEngineGlow(x, y, scale, alpha, glow) {
    const g = ctx.createRadialGradient(x, y, 0, x, y, 18 * scale);
    g.addColorStop(0,   `rgba(180,220,255,${0.9 * alpha * (0.6 + glow * 0.4)})`);
    g.addColorStop(0.4, `rgba(100,180,255,${0.5 * alpha * (0.6 + glow * 0.4)})`);
    g.addColorStop(1,   'rgba(0,0,0,0)');
    ctx.beginPath(); ctx.arc(x, y, 18 * scale, 0, Math.PI * 2);
    ctx.fillStyle = g; ctx.fill();
}

/* --- Nebulas --- */
const nebulas = Array.from({ length: 4 }, () => ({
    x: Math.random() * window.innerWidth,
    y: Math.random() * window.innerHeight,
    r: Math.random() * 180 + 80,
    hue: Math.random() > 0.5 ? 200 : 220,
    alpha: Math.random() * 0.04 + 0.01,
}));

/* --- Draw Death Star --- */
function drawDeathStar(x, y, r) {
    ctx.save();
    ctx.translate(x, y);

    // Halo exterior
    const outerGlow = ctx.createRadialGradient(0, 0, r * 0.85, 0, 0, r * 1.5);
    outerGlow.addColorStop(0, 'rgba(160,200,255,0.08)');
    outerGlow.addColorStop(1, 'transparent');
    ctx.beginPath(); ctx.arc(0, 0, r * 1.5, 0, Math.PI * 2);
    ctx.fillStyle = outerGlow; ctx.fill();

    // Cuerpo
    const body = ctx.createRadialGradient(-r * 0.3, -r * 0.3, r * 0.05, 0, 0, r);
    body.addColorStop(0,    'rgba(100,115,125,0.95)');
    body.addColorStop(0.4,  'rgba(60,70,78,0.92)');
    body.addColorStop(0.75, 'rgba(30,36,42,0.94)');
    body.addColorStop(1,    'rgba(8,10,14,0.97)');
    ctx.beginPath(); ctx.arc(0, 0, r, 0, Math.PI * 2);
    ctx.fillStyle = body; ctx.fill();

    // Clip
    ctx.save();
    ctx.beginPath(); ctx.arc(0, 0, r, 0, Math.PI * 2); ctx.clip();

    // Línea ecuatorial principal
    ctx.beginPath(); ctx.moveTo(-r, 0); ctx.lineTo(r, 0);
    ctx.strokeStyle = 'rgba(160,185,205,0.6)'; ctx.lineWidth = r * 0.028; ctx.stroke();

    // Líneas horizontales de superficie
    [-0.55, -0.38, -0.2, 0.2, 0.38, 0.55].forEach(off => {
        const yy = r * off;
        const hw = Math.sqrt(Math.max(0, r * r - yy * yy));
        ctx.beginPath(); ctx.moveTo(-hw, yy); ctx.lineTo(hw, yy);
        ctx.strokeStyle = 'rgba(130,155,175,0.2)'; ctx.lineWidth = r * 0.01; ctx.stroke();
    });

    // Líneas verticales
    [-0.55, -0.28, 0.28, 0.55].forEach(off => {
        ctx.beginPath(); ctx.moveTo(r * off, -r); ctx.lineTo(r * off, r);
        ctx.strokeStyle = 'rgba(130,155,175,0.12)'; ctx.lineWidth = r * 0.008; ctx.stroke();
    });

    // Cráteres
    [
        { cx: -r*0.3,  cy: -r*0.42, cr: r*0.07 },
        { cx:  r*0.42, cy:  r*0.28, cr: r*0.05 },
        { cx: -r*0.52, cy:  r*0.18, cr: r*0.04 },
        { cx:  r*0.18, cy: -r*0.55, cr: r*0.06 },
        { cx: -r*0.12, cy:  r*0.48, cr: r*0.035 },
        { cx:  r*0.55, cy: -r*0.22, cr: r*0.045 },
    ].forEach(({ cx, cy, cr }) => {
        const cg = ctx.createRadialGradient(cx - cr*0.3, cy - cr*0.3, 0, cx, cy, cr);
        cg.addColorStop(0,   'rgba(200,220,240,0.18)');
        cg.addColorStop(0.5, 'rgba(15,20,25,0.45)');
        cg.addColorStop(1,   'transparent');
        ctx.beginPath(); ctx.arc(cx, cy, cr, 0, Math.PI * 2);
        ctx.fillStyle = cg; ctx.fill();
    });

    // Superlaser
    const slX = -r * 0.36, slY = -r * 0.26, slR = r * 0.19;
    const slG = ctx.createRadialGradient(slX, slY, 0, slX, slY, slR);
    slG.addColorStop(0,   'rgba(0,220,255,0.95)');
    slG.addColorStop(0.35,'rgba(0,160,210,0.65)');
    slG.addColorStop(0.7, 'rgba(0,90,130,0.3)');
    slG.addColorStop(1,   'transparent');
    ctx.beginPath(); ctx.arc(slX, slY, slR, 0, Math.PI * 2);
    ctx.fillStyle = slG; ctx.fill();

    // Anillos superlaser
    [0.78, 0.48].forEach((ratio, i) => {
        ctx.beginPath(); ctx.arc(slX, slY, slR * ratio, 0, Math.PI * 2);
        ctx.strokeStyle = `rgba(0,212,255,${0.7 - i * 0.2})`;
        ctx.lineWidth = r * (0.02 - i * 0.006); ctx.stroke();
    });

    // Centro brillante
    const cg = ctx.createRadialGradient(slX, slY, 0, slX, slY, slR * 0.28);
    cg.addColorStop(0,   'rgba(255,255,255,1)');
    cg.addColorStop(0.4, 'rgba(0,220,255,0.85)');
    cg.addColorStop(1,   'transparent');
    ctx.beginPath(); ctx.arc(slX, slY, slR * 0.28, 0, Math.PI * 2);
    ctx.fillStyle = cg; ctx.fill();

    ctx.restore(); // fin clip

    // Sombra lateral 3D
    const shadow = ctx.createRadialGradient(r*0.2, r*0.2, r*0.05, r*0.45, r*0.45, r);
    shadow.addColorStop(0, 'transparent');
    shadow.addColorStop(1, 'rgba(0,0,0,0.7)');
    ctx.beginPath(); ctx.arc(0, 0, r, 0, Math.PI * 2);
    ctx.fillStyle = shadow; ctx.fill();

    ctx.restore();
}

/* ===== MAIN LOOP ===== */
function animate() {
    ctx.clearRect(0, 0, W, H);

    // Fondo
    const bg = ctx.createLinearGradient(0, 0, 0, H);
    bg.addColorStop(0, '#010306');
    bg.addColorStop(1, '#020810');
    ctx.fillStyle = bg; ctx.fillRect(0, 0, W, H);

    // Nebulas
    nebulas.forEach(n => {
        const g = ctx.createRadialGradient(n.x, n.y, 0, n.x, n.y, n.r);
        g.addColorStop(0, `hsla(${n.hue},60%,55%,${n.alpha})`);
        g.addColorStop(1, 'transparent');
        ctx.beginPath(); ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
        ctx.fillStyle = g; ctx.fill();
    });

    // Estrella de la Muerte
    deathStar.floatAngle += 0.004;
    drawDeathStar(
        deathStar.x + Math.cos(deathStar.floatAngle * 0.5) * 6,
        deathStar.y + Math.sin(deathStar.floatAngle) * 12,
        deathStar.r
    );

    // Estrellas
    stars.forEach(s => {
        s.alpha += s.twinkleSpeed * s.twinkleDir;
        if (s.alpha >= 1 || s.alpha <= 0.1) s.twinkleDir *= -1;
        s.y += s.speed * 0.1;
        if (s.y > H) { s.y = 0; s.x = Math.random() * W; }
        ctx.beginPath(); ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255,255,255,${s.alpha})`; ctx.fill();
    });

    // Estrellas fugaces
    for (let i = shootingStars.length - 1; i >= 0; i--) {
        const s = shootingStars[i];
        s.life++; s.x += Math.cos(s.angle) * s.speed; s.y += Math.sin(s.angle) * s.speed;
        s.alpha = 1 - s.life / s.maxLife;
        if (s.life >= s.maxLife) { shootingStars.splice(i, 1); continue; }
        const tail = ctx.createLinearGradient(s.x, s.y,
            s.x - Math.cos(s.angle) * s.len, s.y - Math.sin(s.angle) * s.len);
        tail.addColorStop(0, `rgba(220,240,255,${s.alpha})`);
        tail.addColorStop(1, 'transparent');
        ctx.beginPath(); ctx.moveTo(s.x, s.y);
        ctx.lineTo(s.x - Math.cos(s.angle) * s.len, s.y - Math.sin(s.angle) * s.len);
        ctx.strokeStyle = tail; ctx.lineWidth = 2; ctx.stroke();
    }

    // Naves
    ships.forEach((ship, idx) => {
        ship.x += ship.speed;
        ship.alpha = Math.min(ship.alpha + 0.01, 0.9);
        ship.engineGlow += 0.05 * ship.engineDir;
        if (ship.engineGlow >= 1 || ship.engineGlow <= 0) ship.engineDir *= -1;
        if (ship.speed > 0 ? ship.x > W + 150 : ship.x < -150) {
            ships[idx] = createShip(); return;
        }
        ctx.save();
        ctx.globalAlpha = ship.alpha;
        ctx.translate(ship.x, ship.y);
        if (ship.speed < 0) ctx.scale(-1, 1);
        drawEngineGlow(-40 * ship.scale, 0, ship.scale, ship.alpha, ship.engineGlow);
        drawShipFns[ship.type](ctx, ship.scale);
        ctx.restore();
    });

    requestAnimationFrame(animate);
}
animate();

/* ===== RESERVATION FORM AJAX ===== */
document.getElementById('reservationForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const btn  = this.querySelector('button[type="submit"]');
    const msg  = document.getElementById('reservaMsg');
    const data = new FormData(this);

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Enviando...';
    msg.style.display = 'none';

    fetch('includes/reservar.php', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            msg.style.display = 'block';
            if (res.ok) {
                msg.className = 'alert alert-success';
                msg.innerHTML = `<i class="fas fa-check-circle me-2"></i>${res.msg} <small class="d-block mt-1 opacity-75">ID: ${res.id}</small>`;
                this.reset();
            } else {
                msg.className = 'alert alert-danger';
                msg.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i>${res.msg}`;
            }
            btn.innerHTML = '<i class="fas fa-rocket me-2"></i> Confirmar Reserva';
            btn.disabled = false;
        })
        .catch(() => {
            msg.style.display = 'block';
            msg.className = 'alert alert-danger';
            msg.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Error de conexión, intenta nuevamente.';
            btn.innerHTML = '<i class="fas fa-rocket me-2"></i> Confirmar Reserva';
            btn.disabled = false;
        });
});
