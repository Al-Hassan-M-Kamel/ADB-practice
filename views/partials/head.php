<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <style>
    :root {
      --nav-bg: #1b2230;
      --nav-active: #0f141d;
      --nav-text: #d1d5db;
      --nav-muted: #9ca3af;
      --accent: #6d74f5;
      --page-bg: #eceff1;
      --header-bg: #ffffff;
      --title: #111827;
      --dash: #d9dee2;
      --max: 80rem;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      background: var(--page-bg);
      color: var(--title);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      -webkit-font-smoothing: antialiased;
    }

    .container {
      max-width: var(--max);
      margin-inline: auto;
      padding-inline: 1rem;
    }
    @media (min-width: 640px)  { .container { padding-inline: 1.5rem; } }
    @media (min-width: 1024px) { .container { padding-inline: 2rem; } }

    /* ---------- 1. Top navigation (dark bar) ---------- */
    .topnav { background: var(--nav-bg); }

    .bar {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      min-height: 4rem;
    }

    .logo { display: flex; align-items: center; flex-shrink: 0; }
    .logo svg { width: 2.2rem; height: 2.2rem; display: block; }

    .links { display: flex; gap: .25rem; margin-left: 2.25rem; }
    .links a {
      padding: .55rem 1rem;
      border-radius: .45rem;
      color: var(--nav-text);
      font-size: .95rem;
      font-weight: 500;
      text-decoration: none;
    }
    .links a:hover { background: rgba(255, 255, 255, .08); color: #fff; }
    .links a[aria-current="page"] { background: var(--nav-active); color: #fff; }

    .actions { display: flex; align-items: center; gap: 1rem; margin-left: auto; }

    .icon-btn {
      display: inline-flex;
      padding: .4rem;
      border: 0;
      border-radius: 999px;
      background: transparent;
      color: var(--nav-muted);
      cursor: pointer;
    }
    .icon-btn:hover { color: #fff; }
    .icon-btn svg { width: 1.5rem; height: 1.5rem; }

    .avatar {
      width: 2rem;
      height: 2rem;
      border-radius: 50%;
      background: #4b5563;
      display: grid;
      place-items: center;
      overflow: hidden;
      padding: 0;
      border: 0;
      cursor: pointer;
    }
    .avatar svg { width: 100%; height: 100%; }

    .menu-btn { display: none; }
    .menu-btn .close { display: none; }
    .menu-btn[aria-expanded="true"] .open  { display: none; }
    .menu-btn[aria-expanded="true"] .close { display: block; }

    a:focus-visible, button:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

    /* ---------- 2. Page header (white band) ---------- */
    .page-header {
      background: var(--header-bg);
      box-shadow: 0 1px 2px rgba(0, 0, 0, .12);
    }
    .page-header h1 {
      margin: 0;
      padding-block: 1.5rem;
      font-size: 1.875rem;
      line-height: 2.25rem;
      font-weight: 700;
      letter-spacing: -.01em;
    }

    /* ---------- 3. Main content ---------- */
    main { padding-block: 1.5rem; }
    .placeholder {
      height: 24rem;
      border: 4px dashed var(--dash);
    }

    /* ---------- Small screens ---------- */
    @media (max-width: 767px) {
      .menu-btn { display: inline-flex; }
      .actions { gap: .5rem; }
      .links {
        order: 3;
        display: none;
        flex-direction: column;
        width: 100%;
        margin: 0 0 .75rem;
      }
      .links.open { display: flex; }
    }
  </style>
</head>
<body>