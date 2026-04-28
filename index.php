<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR AI System — Select Your Role</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --neon-cyan: #00f5ff;
            --neon-purple: #bf00ff;
            --neon-red: #ff003c;
            --neon-green: #00ff88;
            --dark-bg: #020510;
            --card-bg: rgba(5, 15, 40, 0.85);
            --grid-color: rgba(0, 245, 255, 0.04);
        }

        body {
            min-height: 100vh;
            background-color: var(--dark-bg);
            font-family: 'Rajdhani', sans-serif;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── Animated grid background ── */
        .grid-bg {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0%   { background-position: 0 0; }
            100% { background-position: 50px 50px; }
        }

        /* ── Canvas particles ── */
        #particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
        }

        /* ── Glowing orbs in background ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: orbFloat 8s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: var(--neon-purple); top: -150px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: var(--neon-cyan);   bottom: -100px; right: -80px;  animation-delay: -4s; }
        .orb-3 { width: 300px; height: 300px; background: var(--neon-red);    top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: -2s; }

        @keyframes orbFloat {
            0%, 100% { transform: scale(1) translateY(0); }
            50%       { transform: scale(1.1) translateY(-20px); }
        }
        .orb-3 { animation-name: orbFloat3; }
        @keyframes orbFloat3 {
            0%, 100% { transform: translate(-50%,-50%) scale(1); }
            50%       { transform: translate(-50%,-50%) scale(1.15); }
        }

        /* ── Scan line effect ── */
        .scanlines {
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(0, 0, 0, 0.03) 2px,
                rgba(0, 0, 0, 0.03) 4px
            );
            pointer-events: none;
            z-index: 1;
        }

        /* ── Main container ── */
        .container {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2.5rem;
            padding: 2rem;
        }

        /* ── Top badge ── */
        .system-badge {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(0, 245, 255, 0.08);
            border: 1px solid rgba(0, 245, 255, 0.25);
            border-radius: 50px;
            padding: 0.4rem 1.2rem;
            animation: badgePulse 3s ease-in-out infinite;
        }
        .system-badge .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--neon-green);
            box-shadow: 0 0 8px var(--neon-green);
            animation: dotBlink 1.5s ease-in-out infinite;
        }
        .system-badge span {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--neon-cyan);
            text-transform: uppercase;
        }
        @keyframes badgePulse {
            0%, 100% { border-color: rgba(0, 245, 255, 0.25); box-shadow: 0 0 10px rgba(0,245,255,0.1); }
            50%       { border-color: rgba(0, 245, 255, 0.6);  box-shadow: 0 0 20px rgba(0,245,255,0.2); }
        }
        @keyframes dotBlink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }

        /* ── Logo / Title ── */
        .logo-section {
            text-align: center;
        }
        .logo-icon {
            font-size: 4rem;
            display: block;
            margin-bottom: 0.5rem;
            filter: drop-shadow(0 0 20px var(--neon-cyan));
            animation: iconGlow 3s ease-in-out infinite;
        }
        @keyframes iconGlow {
            0%, 100% { filter: drop-shadow(0 0 15px var(--neon-cyan)); }
            50%       { filter: drop-shadow(0 0 35px var(--neon-cyan)) drop-shadow(0 0 60px var(--neon-purple)); }
        }
        .main-title {
            font-family: 'Orbitron', monospace;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            line-height: 1.1;
            color: #fff;
            text-shadow: 0 0 30px rgba(0,245,255,0.5);
            letter-spacing: 2px;
        }
        .main-title .highlight {
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .sub-title {
            font-size: 1rem;
            color: rgba(255,255,255,0.45);
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-top: 0.6rem;
            font-weight: 300;
        }

        /* ── Main card ── */
        .card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 245, 255, 0.15);
            border-radius: 20px;
            padding: 3rem 3.5rem;
            width: min(600px, 90vw);
            backdrop-filter: blur(20px);
            box-shadow:
                0 0 0 1px rgba(0,245,255,0.05),
                0 20px 60px rgba(0,0,0,0.6),
                inset 0 1px 0 rgba(255,255,255,0.05);
            position: relative;
            overflow: hidden;
        }

        /* Card corner accents */
        .card::before, .card::after {
            content: '';
            position: absolute;
            width: 20px; height: 20px;
        }
        .card::before {
            top: 12px; left: 12px;
            border-top: 2px solid var(--neon-cyan);
            border-left: 2px solid var(--neon-cyan);
            border-radius: 4px 0 0 0;
        }
        .card::after {
            bottom: 12px; right: 12px;
            border-bottom: 2px solid var(--neon-cyan);
            border-right: 2px solid var(--neon-cyan);
            border-radius: 0 0 4px 0;
        }
        .corner-tr, .corner-bl {
            position: absolute;
            width: 20px; height: 20px;
        }
        .corner-tr {
            top: 12px; right: 12px;
            border-top: 2px solid var(--neon-cyan);
            border-right: 2px solid var(--neon-cyan);
            border-radius: 0 4px 0 0;
        }
        .corner-bl {
            bottom: 12px; left: 12px;
            border-bottom: 2px solid var(--neon-cyan);
            border-left: 2px solid var(--neon-cyan);
            border-radius: 0 0 0 4px;
        }

        .card-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .card-header h2 {
            font-family: 'Orbitron', monospace;
            font-size: 1rem;
            letter-spacing: 4px;
            color: var(--neon-cyan);
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }
        .card-header p {
            color: rgba(255,255,255,0.4);
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0,245,255,0.3), transparent);
        }
        .divider-text {
            font-family: 'Orbitron', monospace;
            font-size: 0.6rem;
            color: rgba(0,245,255,0.5);
            letter-spacing: 3px;
            white-space: nowrap;
        }

        /* ── Role buttons ── */
        .role-buttons {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .btn-role {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            text-decoration: none;
            padding: 1.2rem 1.8rem;
            border-radius: 12px;
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        /* Shine sweep on hover */
        .btn-role::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.08) 50%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
        }
        .btn-role:hover::before { transform: translateX(100%); }

        /* Admin button */
        .btn-admin {
            background: linear-gradient(135deg, rgba(255,0,60,0.12), rgba(191,0,255,0.12));
            border-color: rgba(255, 0, 60, 0.4);
            box-shadow: 0 0 20px rgba(255,0,60,0.1), inset 0 1px 0 rgba(255,255,255,0.05);
        }
        .btn-admin:hover {
            background: linear-gradient(135deg, rgba(255,0,60,0.25), rgba(191,0,255,0.2));
            border-color: rgba(255, 0, 60, 0.8);
            box-shadow: 0 0 40px rgba(255,0,60,0.25), 0 8px 30px rgba(0,0,0,0.4);
            transform: translateY(-3px);
        }

        /* Employee button */
        .btn-employee {
            background: linear-gradient(135deg, rgba(0,245,255,0.1), rgba(0,255,136,0.1));
            border-color: rgba(0, 245, 255, 0.35);
            box-shadow: 0 0 20px rgba(0,245,255,0.1), inset 0 1px 0 rgba(255,255,255,0.05);
        }
        .btn-employee:hover {
            background: linear-gradient(135deg, rgba(0,245,255,0.22), rgba(0,255,136,0.18));
            border-color: rgba(0, 245, 255, 0.8);
            box-shadow: 0 0 40px rgba(0,245,255,0.25), 0 8px 30px rgba(0,0,0,0.4);
            transform: translateY(-3px);
        }

        /* Button icon */
        .btn-icon {
            width: 52px; height: 52px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
            position: relative;
        }
        .btn-admin .btn-icon {
            background: rgba(255, 0, 60, 0.15);
            border: 1px solid rgba(255, 0, 60, 0.3);
        }
        .btn-employee .btn-icon {
            background: rgba(0, 245, 255, 0.1);
            border: 1px solid rgba(0, 245, 255, 0.25);
        }

        .btn-info { flex: 1; }
        .btn-title {
            font-family: 'Orbitron', monospace;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 0.2rem;
        }
        .btn-admin .btn-title  { text-shadow: 0 0 15px rgba(255,0,60,0.6); }
        .btn-employee .btn-title { text-shadow: 0 0 15px rgba(0,245,255,0.6); }

        .btn-desc {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.5px;
        }

        .btn-arrow {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.3);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .btn-role:hover .btn-arrow {
            color: #fff;
            transform: translateX(5px);
        }
        .btn-admin:hover .btn-arrow  { color: var(--neon-red); }
        .btn-employee:hover .btn-arrow { color: var(--neon-cyan); }

        /* ── Footer info ── */
        .footer-info {
            text-align: center;
            color: rgba(255,255,255,0.2);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-family: 'Orbitron', monospace;
        }

        /* ── Entrance animations ── */
        .container { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .system-badge { animation-delay: 0.1s; animation-fill-mode: both; }
        .logo-section  { animation-delay: 0.2s; animation-fill-mode: both; }
        .card          { animation-delay: 0.3s; animation-fill-mode: both; }
        .footer-info   { animation-delay: 0.5s; animation-fill-mode: both; }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .card { padding: 2rem 1.5rem; }
            .btn-role { padding: 1rem 1.2rem; gap: 1rem; }
            .btn-icon { width: 44px; height: 44px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>

    <!-- Background layers -->
    <div class="grid-bg"></div>
    <canvas id="particles"></canvas>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="scanlines"></div>

    <!-- Main content -->
    <div class="container">

        <!-- Live badge -->
        <div class="system-badge">
            <span class="dot"></span>
            <span>System Online</span>
        </div>

        <!-- Title -->
        <div class="logo-section">
            <span class="logo-icon">⚡</span>
            <h1 class="main-title">HR <span class="highlight">AI</span> NEXUS</h1>
            <p class="sub-title">AI-Powered Employee Analytics</p>
        </div>

        <!-- Role selection card -->
        <div class="card">
            <div class="corner-tr"></div>
            <div class="corner-bl"></div>

            <div class="card-header">
                <h2>Access Portal</h2>
                <p>Choose your identity to enter the system</p>
            </div>

            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">SELECT ROLE</span>
                <div class="divider-line"></div>
            </div>

            <div class="role-buttons">
                <a href="admin/login.php" class="btn-role btn-admin" id="btn-admin">
                    <div class="btn-icon">🛡️</div>
                    <div class="btn-info">
                        <span class="btn-title">ADMINISTRATOR</span>
                        <span class="btn-desc">Full system access · Manage employees & analytics</span>
                    </div>
                    <span class="btn-arrow">›</span>
                </a>

                <a href="employee/login.php" class="btn-role btn-employee" id="btn-employee">
                    <div class="btn-icon">👤</div>
                    <div class="btn-info">
                        <span class="btn-title">EMPLOYEE</span>
                        <span class="btn-desc">View your profile · Salary & performance insights</span>
                    </div>
                    <span class="btn-arrow">›</span>
                </a>
            </div>
        </div>

        <p class="footer-info">v2.0 &nbsp;·&nbsp; Secure &nbsp;·&nbsp; AI-Enhanced</p>
    </div>

    <script>
        // ── Particle System ──
        const canvas = document.getElementById('particles');
        const ctx = canvas.getContext('2d');

        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            canvas.width  = window.innerWidth;
            canvas.height = window.innerHeight;
        });

        const colors = ['#00f5ff', '#bf00ff', '#ff003c', '#00ff88'];
        const particles = [];

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x     = Math.random() * canvas.width;
                this.y     = Math.random() * canvas.height;
                this.size  = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.4;
                this.speedY = (Math.random() - 0.5) * 0.4;
                this.color = colors[Math.floor(Math.random() * colors.length)];
                this.alpha = Math.random() * 0.6 + 0.1;
                this.life  = 0;
                this.maxLife = Math.random() * 200 + 100;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                this.life++;
                if (this.life > this.maxLife) this.reset();
            }
            draw() {
                const progress = this.life / this.maxLife;
                const fade = progress < 0.1 ? progress * 10 : progress > 0.9 ? (1 - progress) * 10 : 1;
                ctx.save();
                ctx.globalAlpha = this.alpha * fade;
                ctx.fillStyle   = this.color;
                ctx.shadowColor = this.color;
                ctx.shadowBlur  = 6;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }

        for (let i = 0; i < 120; i++) particles.push(new Particle());

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => { p.update(); p.draw(); });
            requestAnimationFrame(animate);
        }
        animate();

        // ── Button click ripple ──
        document.querySelectorAll('.btn-role').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect   = this.getBoundingClientRect();
                const size   = Math.max(rect.width, rect.height) * 2;
                ripple.style.cssText = `
                    position:absolute; border-radius:50%;
                    width:${size}px; height:${size}px;
                    left:${e.clientX - rect.left - size/2}px;
                    top:${e.clientY - rect.top  - size/2}px;
                    background:rgba(255,255,255,0.12);
                    transform:scale(0); animation:rippleFx 0.6s linear;
                    pointer-events:none;
                `;
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Inject ripple keyframe
        const style = document.createElement('style');
        style.textContent = `@keyframes rippleFx { to { transform:scale(1); opacity:0; } }`;
        document.head.appendChild(style);
    </script>
</body>
</html>