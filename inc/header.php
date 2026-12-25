<?php
// Active link helper (keeps navigation highlighted without changing any URLs)
$currentPage = basename($_SERVER["SCRIPT_NAME"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . " · " : "" ?>Tech News</title>
    <meta name="description" content="Tech News – the latest technology, software and programming news in one place.">
    <link rel="icon" type="image/png" href="admin/post/uploads/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --tn-bg: #f6f8fc;
            --tn-surface: #ffffff;
            --tn-ink: #0f172a;
            --tn-muted: #64748b;
            --tn-line: #e5e9f2;
            --tn-brand: #2563eb;
            --tn-brand-2: #7c3aed;
            --tn-dark: #0b1220;
            --tn-radius: 18px;
            --tn-shadow: 0 1px 2px rgba(15,23,42,.04), 0 8px 24px rgba(15,23,42,.06);
            --tn-shadow-hover: 0 2px 4px rgba(15,23,42,.06), 0 18px 40px rgba(37,99,235,.16);
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--tn-bg);
            color: var(--tn-ink);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; }

        /* ---------- Navbar ---------- */
        .site-nav {
            background: rgba(11,18,32,.88);
            backdrop-filter: saturate(180%) blur(14px);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .site-nav .navbar-brand {
            color: #fff; font-weight: 800; letter-spacing: -.02em; font-size: 1.25rem;
            display: inline-flex; align-items: center; gap: .6rem;
        }
        .brand-mark {
            width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center;
            background: linear-gradient(135deg, var(--tn-brand), var(--tn-brand-2));
            color: #fff; font-size: 1.05rem; box-shadow: 0 6px 16px rgba(37,99,235,.45);
        }
        .site-nav .nav-link { color: rgba(255,255,255,.72); font-weight: 500; padding: .5rem .9rem !important; border-radius: 10px; }
        .site-nav .nav-link:hover { color: #fff; background: rgba(255,255,255,.07); }
        .site-nav .nav-link.active { color: #fff; background: rgba(255,255,255,.12); }
        .site-nav .navbar-toggler { border-color: rgba(255,255,255,.25); }
        .site-nav .navbar-toggler-icon { filter: invert(1); }
        .btn-admin {
            background: #fff; color: var(--tn-dark); font-weight: 600; border-radius: 10px; padding: .45rem 1rem;
        }
        .btn-admin:hover { background: #e8eefc; color: var(--tn-dark); }

        /* ---------- Hero ---------- */
        .hero {
            position: relative; overflow: hidden; color: #fff; text-align: center;
            padding: 5.5rem 0 7rem;
            background:
                radial-gradient(900px 400px at 15% -10%, rgba(37,99,235,.55), transparent 60%),
                radial-gradient(700px 380px at 90% 0%, rgba(124,58,237,.45), transparent 60%),
                var(--tn-dark);
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; opacity: .5;
            background-image:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 44px 44px;
            -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
                    mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
        }
        .hero > .container { position: relative; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem; padding: .35rem .9rem; border-radius: 999px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
            font-size: .82rem; font-weight: 500; color: #cfe0ff; margin-bottom: 1.4rem;
        }
        .hero-badge .dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; box-shadow: 0 0 0 4px rgba(52,211,153,.2); }
        .hero h1 {
            font-weight: 800; letter-spacing: -.035em; line-height: 1.08;
            font-size: clamp(2.2rem, 5.4vw, 4rem); margin-bottom: 1.1rem;
        }
        .hero h1 .grad {
            background: linear-gradient(90deg, #7fb0ff, #c4a8ff);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .hero p.lead { color: #aab6d3; max-width: 620px; margin: 0 auto 2rem; font-size: 1.15rem; }
        .hero-search {
            max-width: 560px; margin: 0 auto; position: relative;
        }
        .hero-search i { position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%); color: #8a97b5; }
        .hero-search input {
            width: 100%; border: 1px solid rgba(255,255,255,.14); background: rgba(255,255,255,.08);
            color: #fff; border-radius: 14px; padding: .95rem 1.1rem .95rem 2.9rem; outline: none;
            transition: .2s;
        }
        .hero-search input::placeholder { color: #8a97b5; }
        .hero-search input:focus { background: rgba(255,255,255,.13); border-color: #7fb0ff; box-shadow: 0 0 0 4px rgba(37,99,235,.25); }

        /* ---------- Section / filters ---------- */
        .section-pull { margin-top: -3.2rem; position: relative; z-index: 2; }
        .filter-bar { display: flex; gap: .5rem; flex-wrap: wrap; justify-content: center; margin-bottom: 2rem; }
        .chip {
            border: 1px solid var(--tn-line); background: var(--tn-surface); color: var(--tn-ink);
            padding: .45rem 1rem; border-radius: 999px; font-size: .88rem; font-weight: 500; cursor: pointer; transition: .18s;
            box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }
        .chip:hover { border-color: var(--tn-brand); color: var(--tn-brand); }
        .chip.active { background: var(--tn-brand); border-color: var(--tn-brand); color: #fff; box-shadow: 0 6px 16px rgba(37,99,235,.35); }

        /* ---------- Cards ---------- */
        .post-card {
            height: 100%; display: flex; flex-direction: column; overflow: hidden;
            background: var(--tn-surface); border: 1px solid var(--tn-line); border-radius: var(--tn-radius);
            box-shadow: var(--tn-shadow); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .post-card:hover { transform: translateY(-6px); box-shadow: var(--tn-shadow-hover); border-color: #c9d8fb; }
        .post-thumb { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: #e9eef8; }
        .post-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .post-card:hover .post-thumb img { transform: scale(1.06); }
        .thumb-empty {
            width: 100%; height: 100%; display: grid; place-items: center; color: #9aa8c4; font-size: 2.4rem;
            background: linear-gradient(135deg, #eef3ff, #f3edff);
        }
        .cat-badge {
            position: absolute; top: .9rem; left: .9rem; padding: .28rem .75rem; border-radius: 999px;
            background: rgba(11,18,32,.78); color: #fff; font-size: .74rem; font-weight: 600; letter-spacing: .02em;
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
        }
        .post-card .card-body { padding: 1.35rem 1.4rem 1.5rem; display: flex; flex-direction: column; flex: 1; }
        .post-card h5 { font-weight: 700; letter-spacing: -.015em; line-height: 1.3; color: var(--tn-ink); margin-bottom: .6rem; }
        .post-card .excerpt {
            color: var(--tn-muted); font-size: .95rem; line-height: 1.6; margin-bottom: 1.2rem;
            display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
        }
        .read-more { margin-top: auto; color: var(--tn-brand); font-weight: 600; display: inline-flex; align-items: center; gap: .4rem; }
        .read-more i { transition: transform .2s; }
        .post-card:hover .read-more i { transform: translateX(5px); }
        .stretched-link::after { border-radius: var(--tn-radius); }

        .empty-state { text-align: center; padding: 4rem 1rem; color: var(--tn-muted); }
        .empty-state i { font-size: 3rem; color: #b5c0d8; }

        /* ---------- Article page ---------- */
        .article-hero { background: var(--tn-dark); padding: 3rem 0 6rem; color: #fff; position: relative; overflow: hidden; }
        .article-hero::before {
            content: ""; position: absolute; inset: 0;
            background: radial-gradient(800px 320px at 10% -20%, rgba(37,99,235,.5), transparent 60%),
                        radial-gradient(600px 300px at 95% 0, rgba(124,58,237,.4), transparent 60%);
        }
        .article-hero .container { position: relative; }
        .back-link { color: #aab6d3; font-weight: 500; display: inline-flex; align-items: center; gap: .4rem; margin-bottom: 1.4rem; }
        .back-link:hover { color: #fff; }
        .article-hero h1 { font-weight: 800; letter-spacing: -.03em; font-size: clamp(1.8rem, 4vw, 3rem); line-height: 1.12; max-width: 820px; }
        .article-card {
            background: var(--tn-surface); border: 1px solid var(--tn-line); border-radius: 22px;
            box-shadow: var(--tn-shadow); overflow: hidden; margin-top: -4rem; position: relative;
        }
        .article-cover { width: 100%; max-height: 460px; object-fit: cover; display: block; }
        .article-body { padding: 2.2rem 2.4rem 2.6rem; font-size: 1.1rem; line-height: 1.85; color: #243049; white-space: pre-line; }
        .comments-wrap { margin: 2rem auto 0; }
        .comments-wrap h2 { font-weight: 700; letter-spacing: -.02em; font-size: 1.4rem; }
        .comment-item {
            display: flex; gap: .9rem; background: var(--tn-surface); border: 1px solid var(--tn-line);
            border-radius: 16px; padding: 1.1rem 1.2rem; margin-bottom: .85rem;
        }
        .avatar {
            flex: 0 0 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; color: #fff; font-weight: 700;
            background: linear-gradient(135deg, var(--tn-brand), var(--tn-brand-2));
        }
        .comment-item .who { font-weight: 600; margin-bottom: .15rem; }
        .comment-item p { margin: 0; color: #3b4760; line-height: 1.6; }

        /* ---------- Footer ---------- */
        .site-footer { background: var(--tn-dark); color: #94a3c0; margin-top: 5rem; padding: 3.5rem 0 1.5rem; }
        .site-footer h6 { color: #fff; font-weight: 600; margin-bottom: 1rem; }
        .site-footer a { color: #94a3c0; }
        .site-footer a:hover { color: #fff; }
        .site-footer ul { list-style: none; padding: 0; margin: 0; }
        .site-footer li { margin-bottom: .55rem; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); margin-top: 2.5rem; padding-top: 1.4rem; font-size: .88rem; }

        .reveal { opacity: 0; transform: translateY(16px); animation: rise .6s ease forwards; }
        @keyframes rise { to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) { .reveal { animation: none; opacity: 1; transform: none; } html { scroll-behavior: auto; } }
        @media (max-width: 575.98px) { .article-body { padding: 1.5rem 1.25rem 1.8rem; font-size: 1.02rem; } .hero { padding: 4rem 0 6rem; } }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand" href="pp.php">
      <span class="brand-mark"><i class="bi bi-cpu-fill"></i></span>
      Tech News
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === "pp.php" ? "active" : "" ?>" href="pp.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === "about.php" ? "active" : "" ?>" href="pp.php#posts">Latest</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <!-- <a class="btn btn-admin" href="admin/zz.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a> -->
        </li>
      </ul>
    </div>
  </div>
</nav>
