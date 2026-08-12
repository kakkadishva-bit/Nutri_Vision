<!DOCTYPE html>
<html>
<head>
    <title>NutriVision AI</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ============ Landing page animation layer (visual only) ============ */

        .hero { position: relative; overflow: hidden; }

        .floating-particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .particle {
            position: absolute;
            bottom: -60px;
            font-size: 1.8rem;
            opacity: 0;
            animation: floatUp linear infinite;
            filter: drop-shadow(0 0 8px rgba(0,214,111,0.35));
        }

        @keyframes floatUp {
            0%   { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0; }
            10%  { opacity: 0.85; }
            50%  { transform: translateY(-260px) translateX(20px) rotate(180deg); }
            90%  { opacity: 0.7; }
            100% { transform: translateY(-520px) translateX(-15px) rotate(360deg); opacity: 0; }
        }

        .hero-content { position: relative; z-index: 2; }

        .hero h1 {
            background-size: 200% auto;
            animation: shine 4s linear infinite, heroTextIn 0.8s ease both;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        @keyframes heroTextIn {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero p { animation: heroTextIn 0.8s ease 0.15s both; }

        .hero-cta { animation: heroTextIn 0.8s ease 0.3s both; position: relative; z-index: 2; }

        .hero-cta .btn { position: relative; }

        .hero-cta .btn::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: inherit;
            background: inherit;
            z-index: -1;
            opacity: 0.55;
            animation: pulseRing 2.2s ease-out infinite;
        }

        @keyframes pulseRing {
            0%   { transform: scale(1);   opacity: 0.5; }
            100% { transform: scale(1.35); opacity: 0; }
        }

        /* Scroll-reveal for feature cards */
        .feature-card {
            opacity: 0;
            transform: translateY(28px) scale(0.97);
            transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.22,1,0.36,1);
        }

        .feature-card.in-view { opacity: 1; transform: translateY(0) scale(1); }

        .feature-card:nth-child(1) { transition-delay: 0.05s; }
        .feature-card:nth-child(2) { transition-delay: 0.15s; }
        .feature-card:nth-child(3) { transition-delay: 0.25s; }
        .feature-card:nth-child(4) { transition-delay: 0.35s; }

        .feature-card .icon { display: inline-block; animation: bob 3s ease-in-out infinite; }
        .feature-card:nth-child(2) .icon { animation-delay: 0.3s; }
        .feature-card:nth-child(3) .icon { animation-delay: 0.6s; }
        .feature-card:nth-child(4) .icon { animation-delay: 0.9s; }

        @keyframes bob {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50%      { transform: translateY(-8px) rotate(-6deg); }
        }

        .section-eyebrow {
            display: block;
            text-align: center;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin: 44px 0 6px;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (prefers-reduced-motion: reduce) {
            .particle, .hero h1, .hero p, .hero-cta, .hero-cta .btn::after,
            .feature-card, .feature-card .icon { animation: none !important; transition: none !important; }
            .feature-card { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🥗 NutriVision AI</h2>
</div>

<div class="container">
    <div class="hero">
        <div class="floating-particles">
            <span class="particle" style="left:6%;  font-size:1.6rem; animation-duration:9s;  animation-delay:0s;">🥗</span>
            <span class="particle" style="left:16%; font-size:2.1rem; animation-duration:12s; animation-delay:1.5s;">🍎</span>
            <span class="particle" style="left:28%; font-size:1.4rem; animation-duration:8s;  animation-delay:3s;">💧</span>
            <span class="particle" style="left:42%; font-size:1.9rem; animation-duration:11s; animation-delay:0.8s;">🥑</span>
            <span class="particle" style="left:58%; font-size:1.5rem; animation-duration:10s; animation-delay:2.2s;">🍊</span>
            <span class="particle" style="left:70%; font-size:2rem;   animation-duration:13s; animation-delay:4s;">🌿</span>
            <span class="particle" style="left:82%; font-size:1.6rem; animation-duration:9.5s; animation-delay:1s;">🔥</span>
            <span class="particle" style="left:92%; font-size:1.8rem; animation-duration:10.5s; animation-delay:2.8s;">🍽️</span>
        </div>

        <div class="hero-content">
            <h1>Welcome to NutriVision AI</h1>
            <p>Smart Nutrition & Fitness Assistant</p>
        </div>
    </div>

    <div class="flex flex-center gap-20 hero-cta" style="margin: 30px 0;">
        <a href="login.php" class="btn btn-lg">🔑 Login</a>
        <a href="register.php" class="btn btn-secondary btn-lg">📝 Register</a>
    </div>

    <span class="section-eyebrow">Why NutriVision</span>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="icon">🍽️</div>
            <h3>Multi-Item Meal Logging</h3>
            <p>Pick several foods at once — like Chole and Paratha together — in a single meal entry.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📊</div>
            <h3>Nutrition Tracking</h3>
            <p>Track calories, protein, carbs, fat and more with every meal.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🥗</div>
            <h3>Personalized Diet Plans</h3>
            <p>Get vegetarian meal suggestions tailored to your goals.</p>
        </div>
        <div class="feature-card">
            <div class="icon">💧</div>
            <h3>Water & Goal Tracking</h3>
            <p>Stay hydrated and hit your daily nutrition targets.</p>
        </div>
    </div>
</div>

<script>
    // Scroll-reveal for feature cards (visual only, no data/logic touched)
    const cards = document.querySelectorAll('.feature-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        cards.forEach(card => observer.observe(card));
    } else {
        cards.forEach(card => card.classList.add('in-view'));
    }
</script>

</body>
</html>