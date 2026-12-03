<style>
    /* Encabezado de página */
    .pj-hero { padding: 140px 0 60px 0; background: linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%); text-align: center; }
    .pj-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(230, 57, 70, 0.08); color: var(--primary);
        padding: 8px 22px; border-radius: 50px; font-weight: 700; font-size: 0.88rem;
        text-transform: uppercase; letter-spacing: 1px; border: 1px solid rgba(230, 57, 70, 0.15); margin-bottom: 1.4rem;
    }
    .pj-hero h1 { font-family: var(--font-heading); color: var(--secondary); font-size: 3rem; font-weight: 800; line-height: 1.15; margin: 0 auto 1rem auto; max-width: 900px; }
    .pj-hero .pj-sub { font-size: 1.2rem; color: var(--text-dark); max-width: 760px; margin: 0 auto 2rem auto; line-height: 1.7; }
    .pj-actions { display: flex; gap: 0.8rem; justify-content: center; flex-wrap: wrap; }
    .pj-actions .btn { display: inline-flex; align-items: center; gap: 0.5rem; }
    .btn-pj-outline { background: #ffffff; border: 2px solid var(--secondary); color: var(--secondary); }
    .btn-pj-outline:hover { background: var(--secondary); color: #ffffff; }

    /* Bloques */
    .pj-section { padding: 4.5rem 0; }
    .pj-section.alt { background: #f8fafc; }
    .pj-narrow { max-width: 820px; margin: 0 auto; }
    .pj-section h2 { font-family: var(--font-heading); color: var(--secondary); font-size: 2.1rem; font-weight: 800; margin: 0 0 1.2rem 0; line-height: 1.2; }
    .pj-section h2 i { color: var(--primary); margin-right: 0.5rem; font-size: 1.6rem; }
    .pj-section p { color: var(--text-dark); font-size: 1.08rem; line-height: 1.8; margin: 0 0 1rem 0; }
    .pj-center { text-align: center; }

    /* Tarjetas de proyecto */
    .pj-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.4rem; }
    .pj-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 6px 18px -10px rgba(0, 16, 62, 0.15); transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .pj-card:hover { transform: translateY(-5px); box-shadow: 0 18px 32px -14px rgba(0, 16, 62, 0.25); }
    .pj-card.is-done { opacity: 0.85; }
    a.pj-card-img { display: block; }
    .pj-card-title { color: inherit; text-decoration: none; }
    .pj-card-title:hover, .pj-card-title:focus-visible { color: var(--primary); }
    .pj-card-img { position: relative; aspect-ratio: 4 / 3; background: #e2e8f0; overflow: hidden; }
    .pj-card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pj-card.is-done .pj-card-img img { filter: grayscale(0.6); }
    .pj-status { position: absolute; top: 14px; right: 14px; color: #ffffff; font-weight: 800; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; padding: 6px 13px; border-radius: 30px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); }
    .pj-card-body { padding: 1.2rem 1.15rem 1.3rem 1.15rem; display: flex; flex-direction: column; flex-grow: 1; }
    .pj-card-body h3 { font-family: var(--font-heading); color: var(--secondary); font-size: 1.15rem; font-weight: 700; line-height: 1.3; margin: 0 0 0.5rem 0; }
    .pj-place { color: #64748b; font-size: 0.92rem; font-weight: 600; margin-bottom: 0.8rem; display: flex; gap: 0.45rem; align-items: center; }
    .pj-place i { color: var(--primary); }
    .pj-highlight { color: var(--text-dark); font-size: 0.92rem; line-height: 1.55; margin: 0 0 1.4rem 0; }
    .pj-btn { margin-top: auto; display: flex; justify-content: center; align-items: center; gap: 0.5rem; background: var(--primary); color: #ffffff; border-radius: 12px; padding: 0.9rem; font-weight: 700; text-decoration: none; transition: background 0.2s, transform 0.2s; }
    .pj-btn:hover { background: #c92f3b; color: #ffffff; transform: translateY(-2px); }
    .pj-btn.is-muted { background: #e2e8f0; color: var(--secondary); }
    .pj-vids { margin: -0.4rem 0 1.3rem 0; }
    .pj-vids-title { display: block; font-size: 0.85rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.55rem; }
    .pj-vids-title i { color: var(--primary); }
    .pj-vids-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem; }
    .pj-vids.is-single .pj-vids-row { grid-template-columns: 1fr; }
    .pj-vids.is-single .pj-vid { aspect-ratio: 16 / 9; }
    .pj-vids.is-single .pj-vid img { object-position: center 30%; }
    .pj-vid { position: relative; aspect-ratio: 9 / 12; border: none; padding: 0; border-radius: 12px; overflow: hidden; background: #0b1020; cursor: pointer; }
    .pj-vid img { width: 100%; height: 100%; object-fit: cover; object-position: center 60%; display: block; transition: transform 0.4s ease; }
    .pj-vid:hover img { transform: scale(1.05); }
    .pj-vid-play { position: absolute; top: 38%; left: 50%; transform: translate(-50%, -50%); width: 46px; height: 46px; border-radius: 50%; background: rgba(230, 57, 70, 0.92); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1rem; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35); }
    .pj-vid-play i { margin-left: 3px; }
    .pj-vid-label { display: none; position: absolute; left: 0; right: 0; bottom: 0; padding: 1.4rem 0.5rem 0.5rem 0.5rem; background: linear-gradient(transparent, rgba(0, 0, 0, 0.75)); color: #fff; font-size: 0.78rem; font-weight: 700; line-height: 1.25; text-align: center; }
    .pj-vid:focus-visible { outline: 3px solid var(--primary); outline-offset: 2px; }
    .pj-player { border: none; padding: 0; background: transparent; max-width: min(420px, 92vw); width: 100%; overflow: visible; margin: auto; position: fixed; inset: 0; height: fit-content; }
    .pj-player::backdrop { background: rgba(0, 16, 62, 0.8); }
    .pj-player video { width: 100%; max-height: 86vh; aspect-ratio: 9 / 16; background: #000; border-radius: 18px; display: block; }
    .pj-player-close { position: absolute; top: -14px; right: -14px; width: 42px; height: 42px; border-radius: 50%; border: none; background: #fff; color: var(--secondary); font-size: 1.1rem; cursor: pointer; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3); z-index: 2; }
    .pj-done-title { font-family: var(--font-heading); color: #64748b; font-size: 1.4rem; margin: 3.5rem 0 1.5rem 0; text-align: center; }

    /* Cifras */
    .pj-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.4rem; margin: 2rem 0 1.6rem 0; }
    .pj-stat { background: #ffffff; border: 1px solid rgba(230, 57, 70, 0.18); border-radius: 18px; padding: 1.8rem 1rem; text-align: center; box-shadow: 0 8px 20px -14px rgba(230, 57, 70, 0.5); }
    .pj-stat strong { display: block; font-family: var(--font-heading); font-size: 3rem; line-height: 1; color: var(--primary); margin-bottom: 0.5rem; }
    .pj-stat span { color: var(--secondary); font-weight: 600; }

    /* Video y galería */
    .pj-media { display: grid; grid-template-columns: minmax(260px, 360px) 1fr; gap: 2rem; align-items: start; }
    .pj-video { aspect-ratio: 9 / 16; border-radius: 22px; overflow: hidden; background: #0b1020; box-shadow: 0 22px 45px -18px rgba(0, 16, 62, 0.45); }
    .pj-video video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pj-gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.8rem; }
    .pj-gallery img { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-radius: 14px; display: block; }

    /* Cómo ayudar */
    .pj-help { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1.3rem; margin-top: 1.5rem; }
    .pj-help-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 1.6rem 1.4rem; }
    .pj-help-card i { width: 50px; height: 50px; border-radius: 14px; background: rgba(230, 57, 70, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 1rem; }
    .pj-help-card h3 { font-family: var(--font-heading); color: var(--secondary); font-size: 1.12rem; margin: 0 0 0.5rem 0; }
    .pj-help-card p { font-size: 0.95rem; line-height: 1.6; margin: 0; }

    /* Contacto */
    .pj-contact { background: linear-gradient(135deg, #00103e 0%, #002266 100%); border-radius: 24px; padding: 3rem; color: #ffffff; display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex-wrap: wrap; }
    .pj-contact h2 { color: #ffffff; margin-bottom: 0.6rem; }
    .pj-contact p { color: rgba(255, 255, 255, 0.85); margin: 0.2rem 0; }
    .pj-contact a.pj-wa { display: inline-flex; align-items: center; gap: 0.6rem; background: #25d366; color: #ffffff; font-weight: 800; font-size: 1.1rem; padding: 1rem 2rem; border-radius: 14px; text-decoration: none; box-shadow: 0 10px 24px -10px rgba(37, 211, 102, 0.7); }
    .pj-contact a.pj-wa:hover { transform: translateY(-2px); color: #ffffff; }
    .pj-credits { text-align: center; color: #94a3b8; font-size: 0.82rem; margin-top: 1.6rem; }

    @media (max-width: 1100px) {
        .pj-grid { grid-template-columns: repeat(2, 1fr); gap: 1.6rem; }
    }
    @media (max-width: 768px) {
        .pj-hero { padding: 115px 0 45px 0; }
        .pj-hero h1 { font-size: 2.1rem; }
        .pj-hero .pj-sub { font-size: 1.05rem; }
        .pj-actions .btn { width: 100%; justify-content: center; }
        .pj-section { padding: 3.2rem 0; }
        .pj-section h2 { font-size: 1.7rem; }
        .pj-grid { grid-template-columns: 1fr; }
        .pj-stats { grid-template-columns: 1fr; }
        .pj-media { grid-template-columns: 1fr; }
        .pj-video { max-width: 340px; width: 100%; margin: 0 auto; }
        .pj-gallery { grid-template-columns: repeat(2, 1fr); }
        .pj-contact { padding: 2rem 1.4rem; text-align: center; justify-content: center; }
        .pj-contact a.pj-wa { width: 100%; justify-content: center; }
    }
</style>
