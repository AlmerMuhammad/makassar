<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Makassar Budaya — Destinasi Wisata Adat</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --gold: #C9A84C;
    --gold-light: #E8CC7A;
    --dark: #1A0F05;
    --dark2: #2C1A08;
    --dark3: #3D2510;
    --cream: #F5EDD6;
    --cream2: #EDE0C4;
    --red: #8B2500;
    --red-light: #C04020;
    --text: #F0E4C8;
    --shadow: rgba(0,0,0,0.6);
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    background: var(--dark);
    color: var(--text);
    font-family: 'Lato', sans-serif;
    overflow-x: hidden;
    cursor: default;
  }

  /* Batik pattern background */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: 
      repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(201,168,76,0.03) 20px, rgba(201,168,76,0.03) 21px),
      repeating-linear-gradient(-45deg, transparent, transparent 20px, rgba(201,168,76,0.03) 20px, rgba(201,168,76,0.03) 21px);
    pointer-events: none;
    z-index: 0;
  }

  /* ===== HERO ===== */
  .hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    padding: 2rem;
  }

  .hero-bg {
    position: absolute;
    inset: 0;
    background: 
      radial-gradient(ellipse at 50% 0%, rgba(139,37,0,0.4) 0%, transparent 60%),
      radial-gradient(ellipse at 0% 100%, rgba(201,168,76,0.15) 0%, transparent 50%),
      radial-gradient(ellipse at 100% 50%, rgba(201,168,76,0.1) 0%, transparent 50%),
      linear-gradient(180deg, #0D0600 0%, #1A0F05 40%, #2C1A08 100%);
    z-index: 0;
  }

  /* Decorative circles */
  .hero-bg::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    border-radius: 50%;
    border: 1px solid rgba(201,168,76,0.12);
    top: 50%; left: 50%;
    transform: translate(-50%,-50%);
    animation: pulse 4s ease-in-out infinite;
  }

  .hero-bg::after {
    content: '';
    position: absolute;
    width: 900px; height: 900px;
    border-radius: 50%;
    border: 1px solid rgba(201,168,76,0.06);
    top: 50%; left: 50%;
    transform: translate(-50%,-50%);
    animation: pulse 4s ease-in-out 1s infinite;
  }

  @keyframes pulse {
    0%,100% { opacity: 0.5; transform: translate(-50%,-50%) scale(1); }
    50% { opacity: 1; transform: translate(-50%,-50%) scale(1.04); }
  }

  .hero-content {
    position: relative;
    z-index: 1;
    animation: fadeUp 1.2s ease forwards;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .hero-badge {
    display: inline-block;
    border: 1px solid var(--gold);
    color: var(--gold);
    font-family: 'Cinzel', serif;
    font-size: 0.7rem;
    letter-spacing: 0.4em;
    padding: 0.4rem 1.5rem;
    margin-bottom: 1.5rem;
    position: relative;
  }

  .hero-badge::before, .hero-badge::after {
    content: '✦';
    position: absolute;
    top: 50%; transform: translateY(-50%);
    color: var(--gold);
    font-size: 0.6rem;
  }
  .hero-badge::before { left: 0.5rem; }
  .hero-badge::after { right: 0.5rem; }

  .hero h1 {
    font-family: 'Cinzel', serif;
    font-size: clamp(2.5rem, 8vw, 6rem);
    line-height: 1.05;
    letter-spacing: 0.05em;
    color: var(--cream);
    text-shadow: 0 0 80px rgba(201,168,76,0.3);
    margin-bottom: 0.3rem;
  }

  .hero h1 span {
    color: var(--gold);
    display: block;
    font-style: italic;
    font-family: 'Playfair Display', serif;
  }

  .hero-sub {
    font-size: 1rem;
    color: rgba(240,228,200,0.6);
    letter-spacing: 0.2em;
    margin: 1.5rem 0 2.5rem;
    font-weight: 300;
  }

  .hero-divider {
    width: 120px; height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    margin: 0 auto 2.5rem;
    position: relative;
  }

  .hero-divider::before {
    content: '◆';
    position: absolute;
    left: 50%; top: 50%;
    transform: translate(-50%,-50%);
    color: var(--gold);
    font-size: 0.6rem;
    background: var(--dark);
    padding: 0 4px;
  }

  .scroll-hint {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    color: rgba(201,168,76,0.5);
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    animation: bob 2s ease-in-out infinite;
  }

  @keyframes bob {
    0%,100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(8px); }
  }

  .scroll-arrow {
    width: 20px; height: 20px;
    border-right: 1px solid var(--gold-light);
    border-bottom: 1px solid var(--gold-light);
    transform: rotate(45deg);
    opacity: 0.5;
  }

  /* ===== SECTION BASE ===== */
  section {
    position: relative;
    z-index: 1;
  }

  .section-header {
    text-align: center;
    padding: 4rem 2rem 3rem;
  }

  .section-label {
    font-family: 'Cinzel', serif;
    font-size: 0.65rem;
    letter-spacing: 0.5em;
    color: var(--gold);
    margin-bottom: 1rem;
    display: block;
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3.5rem);
    color: var(--cream);
    margin-bottom: 0.8rem;
  }

  .section-desc {
    color: rgba(240,228,200,0.55);
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.8;
    font-size: 0.95rem;
  }

  .gold-line {
    width: 60px; height: 2px;
    background: var(--gold);
    margin: 1.5rem auto 0;
  }

  /* ===== DESTINASI CARDS ===== */
  .destinations {
    padding: 0 2rem 5rem;
  }

  .dest-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    max-width: 1100px;
    margin: 0 auto;
  }

  .dest-card {
    background: var(--dark2);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 2px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    animation: fadeUp 0.8s ease both;
  }

  .dest-card:hover {
    transform: translateY(-6px);
    border-color: var(--gold);
    box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 30px rgba(201,168,76,0.08);
  }

  .dest-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: 0;
    transition: opacity 0.3s;
  }

  .dest-card:hover::before { opacity: 1; }

  .dest-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    background: var(--dark3);
    position: relative;
    overflow: hidden;
  }

  /* Placeholder image pattern */
  .dest-img-placeholder {
    width: 100%;
    height: 200px;
    position: relative;
    overflow: hidden;
  }

  .dest-img-placeholder::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(26,15,5,0.9) 100%);
  }

  .dest-img-bg {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
  }

  .dest-body { padding: 1.5rem; }

  .dest-tag {
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.3em;
    color: var(--gold);
    border: 1px solid rgba(201,168,76,0.3);
    padding: 0.2rem 0.6rem;
    display: inline-block;
    margin-bottom: 0.8rem;
  }

  .dest-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--cream);
    margin-bottom: 0.5rem;
  }

  .dest-desc {
    color: rgba(240,228,200,0.5);
    font-size: 0.85rem;
    line-height: 1.7;
    margin-bottom: 1rem;
  }

  .dest-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .stars { color: var(--gold); font-size: 0.85rem; letter-spacing: 2px; }
  .rating-num { color: var(--gold); font-weight: 700; font-size: 0.9rem; }
  .rating-count { color: rgba(240,228,200,0.4); font-size: 0.8rem; }

  /* ===== REVIEW SECTION ===== */
  .review-section {
    background: var(--dark2);
    border-top: 1px solid rgba(201,168,76,0.1);
    border-bottom: 1px solid rgba(201,168,76,0.1);
    padding: 5rem 2rem;
  }

  .review-container {
    max-width: 900px;
    margin: 0 auto;
  }

  /* Form */
  .review-form-wrap {
    background: var(--dark);
    border: 1px solid rgba(201,168,76,0.2);
    border-radius: 2px;
    padding: 2.5rem;
    margin-bottom: 3rem;
    position: relative;
  }

  .review-form-wrap::before {
    content: 'TULIS ULASAN';
    font-family: 'Cinzel', serif;
    font-size: 0.6rem;
    letter-spacing: 0.5em;
    color: var(--gold);
    position: absolute;
    top: -0.6rem;
    left: 2rem;
    background: var(--dark);
    padding: 0 0.5rem;
  }

  .form-row { margin-bottom: 1.2rem; }

  .form-row label {
    display: block;
    font-size: 0.75rem;
    letter-spacing: 0.2em;
    color: rgba(201,168,76,0.7);
    margin-bottom: 0.5rem;
    font-family: 'Cinzel', serif;
  }

  .form-row input,
  .form-row select,
  .form-row textarea {
    width: 100%;
    background: var(--dark2);
    border: 1px solid rgba(201,168,76,0.2);
    border-radius: 1px;
    color: var(--text);
    padding: 0.8rem 1rem;
    font-family: 'Lato', sans-serif;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.3s;
  }

  .form-row input:focus,
  .form-row select:focus,
  .form-row textarea:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 2px rgba(201,168,76,0.08);
  }

  .form-row textarea { resize: vertical; min-height: 110px; }
  .form-row select option { background: var(--dark2); }

  /* Star rating input */
  .star-input {
    display: flex;
    gap: 0.3rem;
    font-size: 1.8rem;
  }

  .star-input span {
    cursor: pointer;
    color: rgba(201,168,76,0.2);
    transition: color 0.15s, transform 0.15s;
    user-select: none;
  }

  .star-input span:hover,
  .star-input span.active {
    color: var(--gold);
    transform: scale(1.1);
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  @media(max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }

  .btn-submit {
    background: linear-gradient(135deg, var(--red) 0%, var(--red-light) 100%);
    color: var(--cream);
    border: none;
    padding: 0.9rem 2.5rem;
    font-family: 'Cinzel', serif;
    font-size: 0.75rem;
    letter-spacing: 0.3em;
    cursor: pointer;
    border-radius: 1px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    overflow: hidden;
    margin-top: 0.5rem;
  }

  .btn-submit::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, transparent, rgba(255,255,255,0.1));
    opacity: 0;
    transition: opacity 0.3s;
  }

  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(139,37,0,0.4);
  }

  .btn-submit:hover::before { opacity: 1; }
  .btn-submit:active { transform: translateY(0); }

  /* Reviews list */
  .reviews-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(201,168,76,0.1);
  }

  .reviews-header h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: var(--cream);
  }

  .reviews-count {
    font-size: 0.8rem;
    color: rgba(201,168,76,0.6);
    font-family: 'Cinzel', serif;
    letter-spacing: 0.1em;
  }

  .review-card {
    background: var(--dark);
    border: 1px solid rgba(201,168,76,0.1);
    border-radius: 2px;
    padding: 1.8rem;
    margin-bottom: 1.2rem;
    position: relative;
    animation: slideIn 0.5s ease forwards;
    transition: border-color 0.3s;
  }

  .review-card:hover { border-color: rgba(201,168,76,0.3); }

  @keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
  }

  .review-card::before {
    content: '"';
    position: absolute;
    top: 0.5rem;
    right: 1.5rem;
    font-family: 'Playfair Display', serif;
    font-size: 5rem;
    color: rgba(201,168,76,0.05);
    line-height: 1;
    pointer-events: none;
  }

  .review-top {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .reviewer-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--red), var(--gold));
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: var(--cream);
    font-weight: 700;
    flex-shrink: 0;
  }

  .reviewer-info { flex: 1; }

  .reviewer-name {
    font-family: 'Playfair Display', serif;
    color: var(--cream);
    font-size: 1rem;
    margin-bottom: 0.2rem;
  }

  .reviewer-meta {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    flex-wrap: wrap;
  }

  .review-stars { color: var(--gold); font-size: 0.8rem; letter-spacing: 2px; }

  .review-destination {
    font-size: 0.7rem;
    border: 1px solid rgba(201,168,76,0.3);
    color: var(--gold);
    padding: 0.15rem 0.5rem;
    font-family: 'Cinzel', serif;
    letter-spacing: 0.1em;
  }

  .review-date {
    font-size: 0.75rem;
    color: rgba(240,228,200,0.3);
  }

  .review-text {
    color: rgba(240,228,200,0.75);
    line-height: 1.8;
    font-size: 0.9rem;
  }

  .review-like {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    margin-top: 1rem;
    color: rgba(201,168,76,0.4);
    font-size: 0.8rem;
    cursor: pointer;
    width: fit-content;
    transition: color 0.2s;
    user-select: none;
  }

  .review-like:hover { color: var(--gold); }
  .review-like.liked { color: var(--gold); }

  .like-icon { font-size: 1rem; }

  /* Sorts & filters */
  .filter-bar {
    display: flex;
    gap: 0.8rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
  }

  .filter-btn {
    background: transparent;
    border: 1px solid rgba(201,168,76,0.2);
    color: rgba(240,228,200,0.5);
    padding: 0.4rem 1rem;
    font-family: 'Cinzel', serif;
    font-size: 0.65rem;
    letter-spacing: 0.2em;
    cursor: pointer;
    border-radius: 1px;
    transition: all 0.2s;
  }

  .filter-btn.active,
  .filter-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
    background: rgba(201,168,76,0.05);
  }

  /* Overall rating summary */
  .rating-summary {
    background: var(--dark3);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 2px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 3rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
  }

  .rating-big {
    text-align: center;
    flex-shrink: 0;
  }

  .rating-big .num {
    font-family: 'Playfair Display', serif;
    font-size: 4rem;
    color: var(--gold);
    line-height: 1;
  }

  .rating-big .stars { font-size: 1.1rem; }
  .rating-big .total { color: rgba(240,228,200,0.4); font-size: 0.8rem; margin-top: 0.3rem; }

  .rating-bars { flex: 1; min-width: 200px; }

  .rating-bar-row {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.5rem;
    font-size: 0.8rem;
  }

  .rating-bar-label { color: var(--gold); width: 14px; text-align: right; flex-shrink: 0; }

  .rating-bar-track {
    flex: 1;
    height: 6px;
    background: rgba(255,255,255,0.08);
    border-radius: 3px;
    overflow: hidden;
  }

  .rating-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--red), var(--gold));
    border-radius: 3px;
    transition: width 1s ease;
  }

  .rating-bar-count { color: rgba(240,228,200,0.4); width: 20px; text-align: right; font-size: 0.75rem; }

  /* ===== FOOTER ===== */
  footer {
    border-top: 1px solid rgba(201,168,76,0.1);
    text-align: center;
    padding: 3rem 2rem;
    position: relative;
    z-index: 1;
  }

  footer .logo {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: var(--gold);
    letter-spacing: 0.2em;
    margin-bottom: 0.5rem;
  }

  footer p {
    color: rgba(240,228,200,0.3);
    font-size: 0.8rem;
  }

  .footer-ornament {
    color: var(--gold);
    font-size: 1.2rem;
    letter-spacing: 1rem;
    opacity: 0.4;
    margin: 1rem 0;
  }

  /* ===== TOAST ===== */
  .toast {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    background: var(--dark2);
    border: 1px solid var(--gold);
    color: var(--cream);
    padding: 1rem 1.5rem;
    border-radius: 2px;
    font-size: 0.85rem;
    z-index: 100;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.4s ease;
  }

  .toast.show {
    transform: translateY(0);
    opacity: 1;
  }

  /* Ornamental divider */
  .ornament-divider {
    text-align: center;
    color: var(--gold);
    letter-spacing: 1.5rem;
    font-size: 0.9rem;
    opacity: 0.3;
    padding: 1.5rem 0;
  }

  /* Empty state */
  .empty-state {
    text-align: center;
    padding: 3rem;
    color: rgba(240,228,200,0.3);
  }

  .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
  .empty-state p { font-size: 0.9rem; }
</style>
</head>
<body>

<!-- HERO -->
<header class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-badge">Sulawesi Selatan • Indonesia</div>
    <h1>MAKASSAR<span>Budaya & Wisata</span></h1>
    <p class="hero-sub">Jelajahi Warisan Adat Leluhur</p>
    <div class="hero-divider"></div>
    <p style="color:rgba(240,228,200,0.5); font-size:0.9rem; max-width:420px; line-height:1.8;">
      Temukan keindahan tradisi, kuliner, dan keajaiban alam dari tanah Anging Mamiri yang kaya budaya.
    </p>
  </div>
  <div class="scroll-hint">
    <span>JELAJAHI</span>
    <div class="scroll-arrow"></div>
  </div>
</header>

<!-- DESTINASI -->
<section>
  <div class="section-header">
    <span class="section-label">Destinasi Pilihan</span>
    <h2 class="section-title">Wisata Adat Makassar</h2>
    <p class="section-desc">Dari pantai eksotis hingga benteng bersejarah, setiap sudut menyimpan cerita warisan nenek moyang.</p>
    <div class="gold-line"></div>
  </div>
  <div class="destinations">
    <div class="dest-grid">

      <div class="dest-card" onclick="selectDestination('Fort Rotterdam')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #2C1A08, #8B2500);">🏰</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">SEJARAH</span>
          <h3 class="dest-name">Fort Rotterdam</h3>
          <p class="dest-desc">Benteng kolonial abad ke-17 yang menjadi saksi bisu perjuangan Sultan Hasanuddin dan kejayaan kerajaan Gowa.</p>
          <div class="dest-rating">
            <span class="stars">★★★★★</span>
            <span class="rating-num">4.8</span>
            <span class="rating-count">(1.2k ulasan)</span>
          </div>
        </div>
      </div>

      <div class="dest-card" onclick="selectDestination('Pantai Losari')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #0D2A4A, #1A5276);">🌅</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">ALAM</span>
          <h3 class="dest-name">Pantai Losari</h3>
          <p class="dest-desc">Ikon kota Makassar dengan sunset memukau dan deretan kuliner khas seperti coto, pisang epe, dan es pallu butung.</p>
          <div class="dest-rating">
            <span class="stars">★★★★★</span>
            <span class="rating-num">4.7</span>
            <span class="rating-count">(3.4k ulasan)</span>
          </div>
        </div>
      </div>

      <div class="dest-card" onclick="selectDestination('Tana Toraja')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #1A2C08, #3D5E10);">🏔️</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">BUDAYA</span>
          <h3 class="dest-name">Tana Toraja</h3>
          <p class="dest-desc">Upacara Rambu Solo, rumah adat Tongkonan, dan pemakaman batu tebing yang menjadi warisan budaya dunia.</p>
          <div class="dest-rating">
            <span class="stars">★★★★★</span>
            <span class="rating-num">4.9</span>
            <span class="rating-count">(2.8k ulasan)</span>
          </div>
        </div>
      </div>

      <div class="dest-card" onclick="selectDestination('Pulau Samalona')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #084A3D, #0E7A64);">🏝️</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">BAHARI</span>
          <h3 class="dest-name">Pulau Samalona</h3>
          <p class="dest-desc">Pulau kecil dengan pasir putih dan snorkeling terbaik, berjarak 30 menit dari pelabuhan Makassar.</p>
          <div class="dest-rating">
            <span class="stars">★★★★☆</span>
            <span class="rating-num">4.5</span>
            <span class="rating-count">(890 ulasan)</span>
          </div>
        </div>
      </div>

      <div class="dest-card" onclick="selectDestination('Pasar Tradisional Pabaeng-baeng')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #4A2E08, #8B6020);">🛍️</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">KULINER</span>
          <h3 class="dest-name">Pasar Pabaeng-baeng</h3>
          <p class="dest-desc">Surga kuliner tradisional — dari konro bakar, mie titi, hingga aneka kue tradisional khas Bugis-Makassar.</p>
          <div class="dest-rating">
            <span class="stars">★★★★☆</span>
            <span class="rating-num">4.4</span>
            <span class="rating-count">(560 ulasan)</span>
          </div>
        </div>
      </div>

      <div class="dest-card" onclick="selectDestination('Museum La Galigo')">
        <div class="dest-img-placeholder">
          <div class="dest-img-bg" style="background: linear-gradient(135deg, #2A084A, #5E1090);">🏛️</div>
        </div>
        <div class="dest-body">
          <span class="dest-tag">MUSEUM</span>
          <h3 class="dest-name">Museum La Galigo</h3>
          <p class="dest-desc">Koleksi lengkap artefak suku Bugis-Makassar, naskah lontara, dan sejarah kerajaan-kerajaan Sulawesi Selatan.</p>
          <div class="dest-rating">
            <span class="stars">★★★★☆</span>
            <span class="rating-num">4.3</span>
            <span class="rating-count">(445 ulasan)</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="ornament-divider">◆ ◆ ◆</div>

<!-- REVIEW SECTION -->
<section class="review-section" id="reviews">
  <div class="review-container">

    <div class="section-header" style="padding-top:0;">
      <span class="section-label">Komunitas Wisatawan</span>
      <h2 class="section-title">Ulasan & Pengalaman</h2>
      <p class="section-desc">Bagikan cerita perjalananmu dan bantu wisatawan lain menemukan keindahan Makassar.</p>
      <div class="gold-line"></div>
    </div>

    <!-- Rating Summary -->
    <div class="rating-summary" id="ratingSummary">
      <div class="rating-big">
        <div class="num" id="avgRating">4.7</div>
        <div class="stars">★★★★★</div>
        <div class="total" id="totalReviews">0 ulasan</div>
      </div>
      <div class="rating-bars" id="ratingBars">
        <div class="rating-bar-row">
          <span class="rating-bar-label">5</span>
          <div class="rating-bar-track"><div class="rating-bar-fill" id="bar5" style="width:0%"></div></div>
          <span class="rating-bar-count" id="cnt5">0</span>
        </div>
        <div class="rating-bar-row">
          <span class="rating-bar-label">4</span>
          <div class="rating-bar-track"><div class="rating-bar-fill" id="bar4" style="width:0%"></div></div>
          <span class="rating-bar-count" id="cnt4">0</span>
        </div>
        <div class="rating-bar-row">
          <span class="rating-bar-label">3</span>
          <div class="rating-bar-track"><div class="rating-bar-fill" id="bar3" style="width:0%"></div></div>
          <span class="rating-bar-count" id="cnt3">0</span>
        </div>
        <div class="rating-bar-row">
          <span class="rating-bar-label">2</span>
          <div class="rating-bar-track"><div class="rating-bar-fill" id="bar2" style="width:0%"></div></div>
          <span class="rating-bar-count" id="cnt2">0</span>
        </div>
        <div class="rating-bar-row">
          <span class="rating-bar-label">1</span>
          <div class="rating-bar-track"><div class="rating-bar-fill" id="bar1" style="width:0%"></div></div>
          <span class="rating-bar-count" id="cnt1">0</span>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="review-form-wrap">
      <div class="form-row">
        <label>Pilih Destinasi</label>
        <select id="destSelect">
          <option value="">— Pilih destinasi —</option>
          <option>Fort Rotterdam</option>
          <option>Pantai Losari</option>
          <option>Tana Toraja</option>
          <option>Pulau Samalona</option>
          <option>Pasar Tradisional Pabaeng-baeng</option>
          <option>Museum La Galigo</option>
        </select>
      </div>
      <div class="form-grid">
        <div class="form-row">
          <label>Nama Anda</label>
          <input type="text" id="reviewName" placeholder="Mis. Ahmad Bahari">
        </div>
        <div class="form-row">
          <label>Tanggal Kunjungan</label>
          <input type="date" id="reviewDate">
        </div>
      </div>
      <div class="form-row">
        <label>Rating</label>
        <div class="star-input" id="starInput">
          <span onclick="setRating(1)">★</span>
          <span onclick="setRating(2)">★</span>
          <span onclick="setRating(3)">★</span>
          <span onclick="setRating(4)">★</span>
          <span onclick="setRating(5)">★</span>
        </div>
      </div>
      <div class="form-row">
        <label>Ulasan Anda</label>
        <textarea id="reviewText" placeholder="Ceritakan pengalaman Anda mengunjungi destinasi ini..."></textarea>
      </div>
      <button class="btn-submit" onclick="submitReview()">KIRIM ULASAN ✦</button>
    </div>

    <!-- Filter -->
    <div class="filter-bar">
      <button class="filter-btn active" onclick="filterReviews('all', this)">Semua</button>
      <button class="filter-btn" onclick="filterReviews('5', this)">★ 5</button>
      <button class="filter-btn" onclick="filterReviews('4', this)">★ 4</button>
      <button class="filter-btn" onclick="filterReviews('3', this)">★ 3</button>
      <button class="filter-btn" onclick="filterReviews('terbaru', this)">Terbaru</button>
    </div>

    <!-- Reviews List -->
    <div class="reviews-header">
      <h3>Ulasan Terkini</h3>
      <span class="reviews-count" id="reviewsCountLabel">0 ulasan</span>
    </div>

    <div id="reviewsList"></div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="logo">MAKASSAR BUDAYA</div>
  <div class="footer-ornament">◆ ✦ ◆</div>
  <p>© 2025 Wisata Adat Makassar — Sulawesi Selatan, Indonesia</p>
  <p style="margin-top:0.5rem; font-size:0.75rem; opacity:0.5;">Lestarikan budaya, jaga warisan leluhur</p>
</footer>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
  let reviews = [
    {
      id: 1, name: "Andi Pratama", dest: "Fort Rotterdam", rating: 5,
      text: "Tempat yang sangat bersejarah! Arsitektur benteng masih terawat dengan baik. Guide di sana sangat informatif menjelaskan sejarah Sultan Hasanuddin. Wajib dikunjungi kalau ke Makassar!",
      date: "2025-01-15", likes: 24, liked: false
    },
    {
      id: 2, name: "Siti Nurfadillah", dest: "Pantai Losari", rating: 5,
      text: "Sunset di Pantai Losari sungguh luar biasa indah! Pisang epe-nya enak banget, sambil duduk di pinggir pantai menikmati sore hari. Suasana kuliner malamnya sangat meriah dan autentik.",
      date: "2025-02-03", likes: 18, liked: false
    },
    {
      id: 3, name: "Bahar Mangkulo", dest: "Tana Toraja", rating: 5,
      text: "Tana Toraja adalah pengalaman budaya yang tak terlupakan. Menyaksikan upacara Rambu Solo membuat saya makin menghargai kekayaan adat Sulawesi Selatan. Tongkonan-nya megah dan penuh makna.",
      date: "2025-01-28", likes: 41, liked: false
    },
    {
      id: 4, name: "Dewi Ratnasari", dest: "Pulau Samalona", rating: 4,
      text: "Snorkeling di Samalona luar biasa! Air jernihnya memperlihatkan terumbu karang yang cantik. Tapi perahu kecil agak bergoyang di tengah laut, jadi siapkan mental. Overall sangat recommended!",
      date: "2025-02-10", likes: 12, liked: false
    }
  ];

  let currentRating = 0;
  let currentFilter = 'all';

  function setRating(n) {
    currentRating = n;
    const stars = document.querySelectorAll('#starInput span');
    stars.forEach((s, i) => {
      s.classList.toggle('active', i < n);
    });
  }

  function selectDestination(dest) {
    document.getElementById('destSelect').value = dest;
    document.getElementById('reviews').scrollIntoView({ behavior: 'smooth' });
    showToast('✦ Destinasi dipilih: ' + dest);
  }

  function submitReview() {
    const name = document.getElementById('reviewName').value.trim();
    const dest = document.getElementById('destSelect').value;
    const text = document.getElementById('reviewText').value.trim();
    const date = document.getElementById('reviewDate').value || new Date().toISOString().split('T')[0];

    if (!name) { showToast('⚠ Mohon isi nama Anda'); return; }
    if (!dest) { showToast('⚠ Mohon pilih destinasi'); return; }
    if (!currentRating) { showToast('⚠ Mohon beri rating bintang'); return; }
    if (!text) { showToast('⚠ Mohon tulis ulasan Anda'); return; }

    const newReview = {
      id: Date.now(),
      name, dest, rating: currentRating, text, date,
      likes: 0, liked: false
    };

    reviews.unshift(newReview);

    // Reset form
    document.getElementById('reviewName').value = '';
    document.getElementById('destSelect').value = '';
    document.getElementById('reviewText').value = '';
    document.getElementById('reviewDate').value = '';
    setRating(0);
    currentRating = 0;

    renderReviews();
    updateStats();
    showToast('✦ Ulasan berhasil dikirim! Terima kasih');
  }

  function filterReviews(type, btn) {
    currentFilter = type;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderReviews();
  }

  function getFilteredReviews() {
    let r = [...reviews];
    if (currentFilter === '5') r = r.filter(x => x.rating === 5);
    else if (currentFilter === '4') r = r.filter(x => x.rating === 4);
    else if (currentFilter === '3') r = r.filter(x => x.rating === 3);
    else if (currentFilter === 'terbaru') r.sort((a, b) => new Date(b.date) - new Date(a.date));
    return r;
  }

  function starsHtml(n) {
    return '★'.repeat(n) + '☆'.repeat(5 - n);
  }

  function formatDate(d) {
    const date = new Date(d);
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  }

  function getInitials(name) {
    return name.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
  }

  function toggleLike(id) {
    const r = reviews.find(x => x.id === id);
    if (!r) return;
    r.liked = !r.liked;
    r.likes += r.liked ? 1 : -1;
    renderReviews();
  }

  function renderReviews() {
    const list = document.getElementById('reviewsList');
    const filtered = getFilteredReviews();

    document.getElementById('reviewsCountLabel').textContent = filtered.length + ' ulasan';

    if (filtered.length === 0) {
      list.innerHTML = `
        <div class="empty-state">
          <span class="icon">✦</span>
          <p>Belum ada ulasan. Jadilah yang pertama berbagi pengalaman!</p>
        </div>`;
      return;
    }

    list.innerHTML = filtered.map(r => `
      <div class="review-card">
        <div class="review-top">
          <div class="reviewer-avatar">${getInitials(r.name)}</div>
          <div class="reviewer-info">
            <div class="reviewer-name">${r.name}</div>
            <div class="reviewer-meta">
              <span class="review-stars">${starsHtml(r.rating)}</span>
              <span class="review-destination">${r.dest}</span>
              <span class="review-date">${formatDate(r.date)}</span>
            </div>
          </div>
        </div>
        <p class="review-text">${r.text}</p>
        <div class="review-like ${r.liked ? 'liked' : ''}" onclick="toggleLike(${r.id})">
          <span class="like-icon">${r.liked ? '♥' : '♡'}</span>
          <span>Membantu (${r.likes})</span>
        </div>
      </div>
    `).join('');
  }

  function updateStats() {
    if (reviews.length === 0) return;
    const avg = (reviews.reduce((s, r) => s + r.rating, 0) / reviews.length).toFixed(1);
    document.getElementById('avgRating').textContent = avg;
    document.getElementById('totalReviews').textContent = reviews.length + ' ulasan';

    for (let i = 1; i <= 5; i++) {
      const cnt = reviews.filter(r => r.rating === i).length;
      const pct = reviews.length ? (cnt / reviews.length * 100) : 0;
      document.getElementById('bar' + i).style.width = pct + '%';
      document.getElementById('cnt' + i).textContent = cnt;
    }
  }

  function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
  }

  // Set default date to today
  document.getElementById('reviewDate').valueAsDate = new Date();

  // Init
  renderReviews();
  updateStats();

  // Animate cards on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        e.target.style.animationDelay = (i * 0.1) + 's';
        e.target.style.opacity = '1';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.dest-card').forEach(c => observer.observe(c));
</script>
</body>
</html>