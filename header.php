<?php
// header.php — shared layout partial
// Usage: include 'header.php'; at top of each page
// Set $pageTitle before including

$pageTitle = $pageTitle ?? 'Library';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — School Library</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #1a1a2e;
    --cream: #f5f0e8;
    --gold: #c9a84c;
    --gold-light: #e8d5a3;
    --rust: #b85c38;
    --forest: #2d6a4f;
    --sky: #457b9d;
    --card-bg: #ffffff;
    --shadow: 0 8px 40px rgba(26,26,46,0.12);
    --radius: 14px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    background-image: radial-gradient(ellipse at 10% 20%, rgba(201,168,76,0.07) 0%, transparent 50%),
                      radial-gradient(ellipse at 90% 80%, rgba(69,123,157,0.07) 0%, transparent 50%);
    min-height: 100vh;
    color: var(--ink);
  }
  header {
    background: var(--ink);
    padding: 0 2.5rem;
    display: flex; align-items: center; justify-content: space-between;
    height: 66px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.25);
  }
  .back-btn {
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--gold);
    text-decoration: none;
    font-size: 0.88rem; font-weight: 500;
    padding: 7px 14px;
    border: 1px solid rgba(201,168,76,0.4);
    border-radius: 7px;
    transition: all 0.2s;
  }
  .back-btn:hover { background: rgba(201,168,76,0.1); }
  .page-title-hdr {
    font-family: 'Playfair Display', serif;
    color: var(--gold);
    font-size: 1.2rem;
    font-weight: 700;
  }
  .spacer { width: 100px; }

  /* PAGE BODY */
  .page-wrap {
    max-width: 860px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem 4rem;
  }
  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem; font-weight: 900;
    color: var(--ink);
    margin-bottom: 1.5rem;
  }
  .card-box {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding: 2rem;
    box-shadow: var(--shadow);
    border: 1px solid rgba(0,0,0,0.04);
  }

  /* FORM ELEMENTS */
  .form-group { margin-bottom: 1.25rem; }
  .form-group label {
    display: block;
    font-size: 0.85rem; font-weight: 600;
    color: #555;
    margin-bottom: 6px;
    text-transform: uppercase; letter-spacing: 0.05em;
  }
  .form-group input, .form-group select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e8e0d0;
    border-radius: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    background: #fdfaf5;
    color: var(--ink);
    transition: border 0.2s;
    outline: none;
  }
  .form-group input:focus, .form-group select:focus {
    border-color: var(--gold);
    background: #fff;
  }

  /* BUTTONS */
  .btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 12px 26px;
    border-radius: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem; font-weight: 600;
    border: none; cursor: pointer;
    transition: all 0.2s; text-decoration: none;
    letter-spacing: 0.02em;
  }
  .btn-primary { background: var(--ink); color: var(--gold); }
  .btn-primary:hover { background: #2a2a4a; transform: translateY(-1px); }
  .btn-success { background: var(--forest); color: #fff; }
  .btn-success:hover { filter: brightness(1.1); transform: translateY(-1px); }
  .btn-sky { background: var(--sky); color: #fff; }
  .btn-sky:hover { filter: brightness(1.1); }
  .btn-danger { background: var(--rust); color: #fff; }
  .btn-danger:hover { filter: brightness(1.1); }

  /* ALERTS */
  .alert {
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 0.92rem; font-weight: 500;
    margin-bottom: 1.25rem;
    display: flex; align-items: flex-start; gap: 10px;
  }
  .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
  .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
  .alert-info    { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }

  /* TABLE */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 0.93rem; }
  thead th {
    background: var(--ink);
    color: var(--gold);
    padding: 12px 14px;
    text-align: left;
    font-weight: 600; font-size: 0.82rem;
    text-transform: uppercase; letter-spacing: 0.05em;
  }
  thead th:first-child { border-radius: 10px 0 0 0; }
  thead th:last-child  { border-radius: 0 10px 0 0; }
  tbody tr { border-bottom: 1px solid #f0e8d8; transition: background 0.15s; }
  tbody tr:hover { background: #fdfaf5; }
  tbody td { padding: 12px 14px; color: #333; vertical-align: middle; }

  .badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 20px;
    font-size: 0.78rem; font-weight: 600;
  }
  .badge-available { background: #d1fae5; color: #065f46; }
  .badge-borrowed  { background: #fee2e2; color: #991b1b; }

  /* DETAIL BOX */
  .detail-box {
    background: linear-gradient(135deg, #f0fdf4, #fdf8ec);
    border: 1.5px solid #a7f3d0;
    border-radius: 12px;
    padding: 1.5rem;
    margin: 1.25rem 0;
  }
  .detail-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    font-size: 0.93rem;
  }
  .detail-row:last-child { border-bottom: none; }
  .detail-row .label { color: #777; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.04em; }
  .detail-row .value { font-weight: 600; color: var(--ink); }

  footer {
    text-align: center; padding: 1.5rem;
    font-size: 0.82rem; color: #999;
    border-top: 1px solid rgba(0,0,0,0.07);
  }
</style>
</head>
<body>