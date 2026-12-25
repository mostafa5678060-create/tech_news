<?php
// Buffer output so header("Location: ...") redirects in the pages always work
if (!ob_get_level()) { ob_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Tech News</title>
    <link rel="icon" type="image/png" href="<?= (basename(dirname($_SERVER["SCRIPT_NAME"])) === "admin") ? "" : "../" ?>post/uploads/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ad-bg: #f4f6fb;
            --ad-surface: #ffffff;
            --ad-ink: #0f172a;
            --ad-muted: #64748b;
            --ad-line: #e6eaf3;
            --ad-brand: #2563eb;
            --ad-brand-2: #7c3aed;
            --ad-side: #0b1220;
            --ad-radius: 16px;
            --ad-shadow: 0 1px 2px rgba(15,23,42,.04), 0 6px 20px rgba(15,23,42,.05);
        }
        body { font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif; background: var(--ad-bg); color: var(--ad-ink); -webkit-font-smoothing: antialiased; }
        a { text-decoration: none; }

        /* Top bar */
        .admin-top {
            position: sticky; top: 0; z-index: 1030; height: 64px; background: var(--ad-surface);
            border-bottom: 1px solid var(--ad-line); display: flex; align-items: center; padding: 0 1.25rem; gap: .75rem;
        }
        .admin-top .brand { display: inline-flex; align-items: center; gap: .65rem; font-weight: 800; letter-spacing: -.02em; color: var(--ad-ink); font-size: 1.1rem; }
        .brand-mark { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; color: #fff;
            background: linear-gradient(135deg, var(--ad-brand), var(--ad-brand-2)); box-shadow: 0 6px 14px rgba(37,99,235,.35); }
        .admin-top .tag { font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ad-brand);
            background: #e8efff; padding: .2rem .55rem; border-radius: 6px; }
        .btn-side-toggle { display: none; border: 1px solid var(--ad-line); background: #fff; border-radius: 10px; padding: .35rem .6rem; }

        /* Layout */
        .admin-shell { display: flex; min-height: calc(100vh - 64px); }
        .admin-side {
            width: 250px; flex: 0 0 250px; background: var(--ad-side); color: #b6c0d9; padding: 1.25rem .9rem;
            position: sticky; top: 64px; height: calc(100vh - 64px); overflow-y: auto;
        }
        .side-label { font-size: .7rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: #5f6d8c; padding: .3rem .8rem; margin: .8rem 0 .4rem; }
        .admin-side .nav-link {
            display: flex; align-items: center; gap: .75rem; color: #b6c0d9; font-weight: 500; padding: .65rem .85rem;
            border-radius: 11px; margin-bottom: .2rem; transition: .15s;
        }
        .admin-side .nav-link i { font-size: 1.05rem; opacity: .9; }
        .admin-side .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .admin-side .nav-link.active { background: linear-gradient(135deg, var(--ad-brand), #4f46e5); color: #fff; box-shadow: 0 8px 18px rgba(37,99,235,.35); }
        .side-divider { border-color: rgba(255,255,255,.09); margin: 1rem 0; opacity: 1; }

        .admin-main { flex: 1; min-width: 0; padding: 2rem 2.25rem 3rem; }
        .page-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.6rem; }
        .page-head h1 { font-size: 1.65rem; font-weight: 800; letter-spacing: -.025em; margin: 0; display: flex; align-items: center; gap: .65rem; }
        .page-head h1 .ico { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font-size: 1.15rem;
            background: #e8efff; color: var(--ad-brand); }
        .page-head p { margin: .25rem 0 0; color: var(--ad-muted); }

        /* Cards */
        .card { border: 1px solid var(--ad-line); border-radius: var(--ad-radius); box-shadow: var(--ad-shadow); background: var(--ad-surface); }
        .card-header { background: transparent; border-bottom: 1px solid var(--ad-line); font-weight: 700; padding: 1rem 1.3rem; border-radius: var(--ad-radius) var(--ad-radius) 0 0 !important; }
        .card-body { padding: 1.3rem; }
        .form-label { font-weight: 600; font-size: .86rem; color: #334155; margin-bottom: .4rem; }
        .form-control, .form-select { border-radius: 11px; border-color: #d7deec; padding: .62rem .85rem; }
        .form-control:focus, .form-select:focus { border-color: var(--ad-brand); box-shadow: 0 0 0 4px rgba(37,99,235,.14); }
        .btn { border-radius: 11px; font-weight: 600; padding: .55rem 1.05rem; }
        .btn-primary { background: var(--ad-brand); border-color: var(--ad-brand); }
        .btn-primary:hover { background: #1d4fd8; border-color: #1d4fd8; }
        .btn-sm-action { padding: .35rem .7rem; font-size: .85rem; }

        /* Tables */
        .table { margin: 0; --bs-table-hover-bg: #f6f9ff; }
        .table thead th { font-size: .74rem; text-transform: uppercase; letter-spacing: .06em; color: var(--ad-muted); font-weight: 700; border-bottom: 1px solid var(--ad-line); background: #fafbfe; white-space: nowrap; }
        .table td, .table th { padding: .9rem 1rem; vertical-align: middle; border-color: var(--ad-line); }
        .table-wrap { overflow-x: auto; border: 1px solid var(--ad-line); border-radius: 14px; }
        .table-wrap .table tbody tr:last-child td, .table-wrap .table tbody tr:last-child th { border-bottom: 0; }
        .td-clip { max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--ad-muted); }
        .thumb { width: 54px; height: 54px; object-fit: cover; border-radius: 10px; border: 1px solid var(--ad-line); }
        .thumb-none { width: 54px; height: 54px; border-radius: 10px; background: #eef2fa; color: #9aa8c4; display: grid; place-items: center; }
        .pill { display: inline-block; padding: .22rem .65rem; border-radius: 999px; background: #e8efff; color: #1d4fd8; font-size: .78rem; font-weight: 600; }
        .pill.gray { background: #eef1f6; color: #64748b; }
        .row-actions { display: flex; gap: .4rem; flex-wrap: nowrap; }

        /* Stat cards */
        .stat { display: flex; align-items: center; gap: 1rem; padding: 1.35rem; }
        .stat .ic { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; font-size: 1.5rem; color: #fff; }
        .stat .ic.b { background: linear-gradient(135deg, #2563eb, #4f46e5); }
        .stat .ic.v { background: linear-gradient(135deg, #7c3aed, #c026d3); }
        .stat .ic.g { background: linear-gradient(135deg, #059669, #10b981); }
        .stat .num { font-size: 2rem; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
        .stat .lbl { color: var(--ad-muted); font-size: .9rem; margin-top: .25rem; }

        @media (max-width: 991.98px) {
            .btn-side-toggle { display: inline-block; }
            .admin-side { position: fixed; left: 0; top: 64px; z-index: 1025; transform: translateX(-100%); transition: transform .25s; box-shadow: 0 20px 60px rgba(0,0,0,.35); }
            .admin-side.open { transform: none; }
            .admin-main { padding: 1.4rem 1rem 2.5rem; }
        }
    </style>
</head>
<body>
<header class="admin-top">
    <button class="btn-side-toggle" type="button" aria-label="Toggle menu" onclick="document.querySelector('.admin-side').classList.toggle('open')">
        <i class="bi bi-list fs-5"></i>
    </button>
    <a class="brand" href="<?= (basename(dirname($_SERVER["SCRIPT_NAME"])) === "admin") ? "zz.php" : "../zz.php" ?>">
        <span class="brand-mark"><i class="bi bi-cpu-fill"></i></span>
        Tech News <span class="tag">Admin</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <a class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex align-items-center gap-1" href="<?= (basename(dirname($_SERVER["SCRIPT_NAME"])) === "admin") ? "../pp.php" : "../../pp.php" ?>">
            <i class="bi bi-box-arrow-up-right"></i> View site
        </a>
        <a class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1" href="">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</header>
