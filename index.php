<?php session_start(); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>School Library Book Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap"
      rel="stylesheet"
    />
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
        --shadow: 0 8px 40px rgba(26, 26, 46, 0.12);
      }
      *,
      *::before,
      *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      body {
        font-family: "DM Sans", sans-serif;
        background: var(--cream);
        background-image:
          radial-gradient(
            ellipse at 10% 20%,
            rgba(201, 168, 76, 0.08) 0%,
            transparent 50%
          ),
          radial-gradient(
            ellipse at 90% 80%,
            rgba(69, 123, 157, 0.08) 0%,
            transparent 50%
          );
        min-height: 100vh;
        color: var(--ink);
      }

      /* HEADER */
      header {
        background: var(--ink);
        padding: 0 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 72px;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
      }
      .logo-area {
        display: flex;
        align-items: center;
        gap: 14px;
      }
      .logo-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--gold), #e8c76a);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        box-shadow: 0 0 20px rgba(201, 168, 76, 0.3);
      }
      .logo-area span {
        font-family: "Playfair Display", serif;
        color: var(--cream);
        font-size: 0.9rem;
        line-height: 1.2;
        max-width: 140px;
      }
      .site-title {
        font-family: "Playfair Display", serif;
        color: var(--gold);
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        text-align: center;
        flex: 1;
      }
      .admin-btn {
        background: transparent;
        border: 1.5px solid var(--gold);
        color: var(--gold);
        padding: 8px 18px;
        border-radius: 6px;
        font-family: "DM Sans", sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        letter-spacing: 0.03em;
      }
      .admin-btn:hover {
        background: var(--gold);
        color: var(--ink);
      }

      /* HERO */
      .hero {
        text-align: center;
        padding: 3.5rem 2rem 2rem;
      }
      .hero h1 {
        font-family: "Playfair Display", serif;
        font-size: clamp(2rem, 5vw, 3.2rem);
        font-weight: 900;
        color: var(--ink);
        line-height: 1.15;
        margin-bottom: 0.75rem;
      }
      .hero h1 span {
        color: var(--gold);
      }
      .hero p {
        color: #666;
        font-size: 1.05rem;
        font-weight: 300;
        max-width: 480px;
        margin: 0 auto;
      }

      /* CARDS GRID */
      .cards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        max-width: 820px;
        margin: 2.5rem auto 4rem;
        padding: 0 2rem;
      }
      @media (max-width: 600px) {
        .cards-grid {
          grid-template-columns: 1fr;
        }
        .site-title {
          font-size: 1rem;
        }
      }

      .card {
        background: var(--card-bg);
        border-radius: 18px;
        padding: 2rem 1.75rem;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
        position: relative;
        overflow: hidden;
        transition:
          transform 0.25s,
          box-shadow 0.25s;
        border: 1px solid rgba(0, 0, 0, 0.04);
        text-decoration: none;
        color: inherit;
      }
      .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 50px rgba(26, 26, 46, 0.18);
      }
      .card::before {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        opacity: 0.06;
        transition: all 0.3s;
      }
      .card:hover::before {
        transform: scale(1.5);
        opacity: 0.1;
      }

      .card.search::before {
        background: var(--sky);
      }
      .card.borrow::before {
        background: var(--forest);
      }
      .card.return::before {
        background: var(--rust);
      }
      .card.admin::before {
        background: var(--ink);
      }

      .card-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
      }
      .search .card-icon {
        background: rgba(69, 123, 157, 0.12);
      }
      .borrow .card-icon {
        background: rgba(45, 106, 79, 0.12);
      }
      .return .card-icon {
        background: rgba(184, 92, 56, 0.1);
      }
      .admin .card-icon {
        background: rgba(26, 26, 46, 0.08);
      }

      .card h3 {
        font-family: "Playfair Display", serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ink);
      }
      .card p {
        font-size: 0.9rem;
        color: #777;
        line-height: 1.5;
        flex: 1;
      }
      .card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        margin-top: 0.5rem;
        text-decoration: none;
        transition: all 0.2s;
        letter-spacing: 0.02em;
      }
      .search .card-cta {
        background: var(--sky);
        color: #fff;
      }
      .borrow .card-cta {
        background: var(--forest);
        color: #fff;
      }
      .return .card-cta {
        background: var(--rust);
        color: #fff;
      }
      .admin .card-cta {
        background: var(--ink);
        color: var(--gold);
      }
      .card-cta:hover {
        filter: brightness(1.1);
        transform: scale(1.03);
      }

      /* FOOTER */
      footer {
        text-align: center;
        padding: 1.5rem;
        font-size: 0.82rem;
        color: #999;
        border-top: 1px solid rgba(0, 0, 0, 0.07);
      }
    </style>
  </head>
  <body>
    <header>
      <div class="logo-area">
        <div class="logo-icon">📚</div>
        <span>School<br />Library</span>
      </div>
      <div class="site-title">School Library Book Tracker</div>
      <a href="admin_login.php" class="admin-btn">🔐 Admin Login</a>
    </header>

    <section class="hero">
      <h1>Welcome to the<br /><span>Library System</span></h1>
      <p>
        Search, borrow, and return books with ease. Managed for students and
        staff.
      </p>
    </section>

    

    <div class="cards-grid">
      <a href="search.php" class="card search">
        <div class="card-icon">🔍</div>
        <h3>Search Books</h3>
        <p>Find books by title, author, or ISBN in the library catalogue.</p>
        <span class="card-cta">Search Books →</span>
      </a>

      <a href="borrow.php" class="card borrow">
        <div class="card-icon">📖</div>
        <h3>Borrow Book</h3>
        <p>Borrow books for students quickly and track due dates.</p>
        <span class="card-cta">Borrow Book →</span>
      </a>

      <a href="return.php" class="card return">
        <div class="card-icon">✅</div>
        <h3>Return Book</h3>
        <p>Process book returns and update availability instantly.</p>
        <span class="card-cta">Return Book →</span>
      </a>

      <a href="admin_login.php" class="card admin">
        <div class="card-icon">🔐</div>
        <h3>Admin Panel</h3>
        <p>Manage books, students, and library records securely.</p>
        <span class="card-cta">Login →</span>
      </a>
    </div>

    <footer>© School Library System – All Rights Reserved</footer>
  </body>
</html>
