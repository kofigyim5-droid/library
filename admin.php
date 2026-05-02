<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$db = getDB();
$msg = '';

// ---- Handle Actions ----

// Add Book
if (($_POST['action'] ?? '') === 'add_book') {
    $bid    = strtoupper(trim($_POST['book_id'] ?? ''));
    $title  = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn   = trim($_POST['isbn'] ?? '');

    if ($bid && $title && $author && $isbn) {
        try {
            $db->prepare("INSERT INTO books (book_id, title, author, isbn) VALUES (?,?,?,?)")
               ->execute([$bid, $title, $author, $isbn]);
            $msg = "✅ Book '$title' added successfully.";
        } catch (Exception $e) {
            $msg = "❌ Book ID already exists.";
        }
    } else {
        $msg = "❌ All fields are required.";
    }
}

// Delete Book
if (($_POST['action'] ?? '') === 'delete_book') {
    $bid = $_POST['book_id'] ?? '';

    if ($bid) {
        $db->prepare("DELETE FROM books WHERE book_id=?")->execute([$bid]);
        $msg = "🗑️ Book removed.";
    } else {
        $msg = "❌ No book selected.";
    }
}


// Add Student
if (($_POST['action'] ?? '') === 'add_student') {
    $sid   = strtoupper(trim($_POST['student_id'] ?? ''));
    $name  = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');

    if ($sid && $name) {
        try {
            $db->prepare("INSERT INTO students (student_id,name,class) VALUES (?,?,?)")
               ->execute([$sid, $name, $class]);
            $msg = "✅ Student '$name' added.";
        } catch (Exception $e) {
            $msg = "❌ Student ID already exists.";
        }
    } else {
        $msg = "❌ Student ID and Name are required.";
    }
}

// Delete Student
if (($_POST['action'] ?? '') === 'delete_student') {
    $sid = $_POST['student_id'] ?? '';

    if ($sid) {
        $db->prepare("DELETE FROM students WHERE student_id=?")->execute([$sid]);
        $msg = "🗑️ Student removed.";
    } else {
        $msg = "❌ No student selected.";
    }
}


// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// ---- Fetch Data ----
$books    = $db->query("SELECT * FROM books ORDER BY title")->fetchAll();
$students = $db->query("SELECT * FROM students ORDER BY name")->fetchAll();
$borrows  = $db->query("
    SELECT br.*, bk.title, s.name as student_name
    FROM borrows br
    JOIN books bk ON br.book_id = bk.book_id
    JOIN students s ON br.student_id = s.student_id
    ORDER BY br.id DESC LIMIT 30
")->fetchAll();

$totalBooks     = count($books);
$borrowedCount  = count(array_filter($books, fn($b) => $b['status']==='borrowed'));
$availableCount = $totalBooks - $borrowedCount;
$totalStudents  = count($students);
$activeborrows  = count(array_filter($borrows, fn($b) => $b['status']==='active'));

$pageTitle = 'Admin Dashboard';
include 'header.php';
?>
<style>
.tab-nav { display:flex; gap:0; margin-bottom:2rem; border-radius:10px; overflow:hidden; border:1px solid #e0d8c8; }
.tab-btn { flex:1; padding:12px; background:#f5f0e8; border:none; font-family:'DM Sans',sans-serif;
           font-size:0.9rem;font-weight:600;cursor:pointer;transition:all 0.2s;color:#666; }
.tab-btn.active { background:var(--ink); color:var(--gold); }
.tab-btn:hover:not(.active) { background:#ede8e0; }
.tab-pane { display:none; }
.tab-pane.active { display:block; }
.stats-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:1rem; margin-bottom:2rem; }
.stat-card { background:var(--card-bg); border-radius:12px; padding:1.25rem; text-align:center; box-shadow:var(--shadow); }
.stat-card .num { font-family:'Playfair Display',serif; font-size:2rem; font-weight:900; color:var(--ink); }
.stat-card .lbl { font-size:0.78rem; color:#999; text-transform:uppercase; letter-spacing:0.05em; margin-top:4px; }
.mini-form { display:flex; flex-wrap:wrap; gap:0.75rem; align-items:flex-end; background:#fdfaf5; border:1px solid #e8e0d0; border-radius:10px; padding:1.25rem; margin-bottom:1.5rem; }
.mini-form .fg { flex:1; min-width:130px; }
.mini-form .fg label { font-size:0.78rem; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:0.05em; display:block; margin-bottom:4px; }
.mini-form .fg input { width:100%; padding:9px 12px; border:1.5px solid #e0d8c8; border-radius:7px; font-family:'DM Sans',sans-serif; font-size:0.9rem; background:#fff; outline:none; }
.mini-form .fg input:focus { border-color:var(--gold); }
.del-btn { background:none; border:1px solid #fca5a5; color:var(--rust); padding:5px 10px; border-radius:6px; cursor:pointer; font-size:0.8rem; font-weight:600; transition:all 0.15s; }
.del-btn:hover { background:var(--rust); color:#fff; }
</style>

<header>
  <span class="page-title-hdr">⚙️ Admin Dashboard</span>
  <span style="color:#888;font-size:0.85rem;">Welcome, <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
  <a href="?logout=1" class="back-btn">🚪 Logout</a>
</header>

<div class="page-wrap" style="max-width:1000px;">
  <h2 class="section-title">Admin Panel</h2>

  <?php if ($msg): ?>
    <div class="alert <?= str_starts_with($msg,'✅') ? 'alert-success' : (str_starts_with($msg,'❌') ? 'alert-error' : 'alert-info') ?>">
      <?= htmlspecialchars($msg) ?>
    </div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-card"><div class="num"><?= $totalBooks ?></div><div class="lbl">Total Books</div></div>
    <div class="stat-card"><div class="num" style="color:var(--forest);"><?= $availableCount ?></div><div class="lbl">Available</div></div>
    <div class="stat-card"><div class="num" style="color:var(--rust);"><?= $borrowedCount ?></div><div class="lbl">Borrowed</div></div>
    <div class="stat-card"><div class="num" style="color:var(--sky);"><?= $totalStudents ?></div><div class="lbl">Students</div></div>
    <div class="stat-card"><div class="num" style="color:var(--gold);"><?= $activeborrows ?></div><div class="lbl">Active Borrows</div></div>
  </div>

  <!-- Tabs -->
  <div class="tab-nav">
    <button class="tab-btn active" onclick="switchTab('books',this)">📚 Books</button>
    <button class="tab-btn" onclick="switchTab('students',this)">👤 Students</button>
    <button class="tab-btn" onclick="switchTab('borrows',this)">📋 Borrow History</button>
  </div>

  <!-- BOOKS TAB -->
  <div class="tab-pane active" id="tab-books">
    <form method="POST" class="mini-form">
      <input type="hidden" name="action" value="add_book">
      <div class="fg"><label>Book ID</label><input name="book_id" placeholder="B1030" required></div>
      <div class="fg"><label>Title</label><input name="title" placeholder="Book Title" required></div>
      <div class="fg"><label>Author</label><input name="author" placeholder="Author Name" required></div>
      <div class="fg"><label>ISBN</label><input name="isbn" placeholder="978-…" required></div>
      <button type="submit" class="btn btn-success">+ Add Book</button>
    </form>
    <div class="card-box" style="padding:0;overflow:hidden;">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($books as $b): ?>
            <tr>
              <td><code style="font-size:0.82rem;"><?= $b['book_id'] ?></code></td>
              <td><?= htmlspecialchars($b['title']) ?></td>
              <td><?= htmlspecialchars($b['author']) ?></td>
              <td style="font-size:0.8rem;color:#999;"><?= htmlspecialchars($b['isbn']) ?></td>
              <td><?= $b['status']==='available'
                    ? '<span class="badge badge-available">🟢 Available</span>'
                    : '<span class="badge badge-borrowed">🔴 Borrowed</span>' ?></td>
              <td>
                <?php if ($b['status']==='available'): ?>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this book?')">
                  <input type="hidden" name="action" value="delete_book">
                  <input type="hidden" name="book_id" value="<?= $b['book_id'] ?>">
                  <button class="del-btn" type="submit">🗑 Delete</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- STUDENTS TAB -->
  <div class="tab-pane" id="tab-students">
    <form method="POST" class="mini-form">
      <input type="hidden" name="action" value="add_student">
      <div class="fg"><label>Student ID</label><input name="student_id" placeholder="S005" required></div>
      <div class="fg"><label>Full Name</label><input name="name" placeholder="Student Name" required></div>
      <div class="fg"><label>Class</label><input name="class" placeholder="Form 1A"></div>
      <button type="submit" class="btn btn-sky">+ Add Student</button>
    </form>
    <div class="card-box" style="padding:0;overflow:hidden;">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Student ID</th><th>Name</th><th>Class</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
              <td><code style="font-size:0.82rem;"><?= $s['student_id'] ?></code></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td><?= htmlspecialchars($s['class'] ?? '—') ?></td>
              <td>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this student?')">
                  <input type="hidden" name="action" value="delete_student">
                  <input type="hidden" name="student_id" value="<?= $s['student_id'] ?>">
                  <button class="del-btn" type="submit">🗑 Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- BORROWS TAB -->
  <div class="tab-pane" id="tab-borrows">
    <div class="card-box" style="padding:0;overflow:hidden;">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Book ID</th><th>Title</th><th>Student</th><th>Borrow Date</th><th>Due Date</th><th>Return Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($borrows as $bor): ?>
            <?php $od = $bor['status']==='active' && strtotime($bor['due_date'])<time(); ?>
            <tr style="<?= $od ? 'background:#fff8f5;' : '' ?>">
              <td><code style="font-size:0.8rem;"><?= $bor['book_id'] ?></code></td>
              <td><?= htmlspecialchars($bor['title']) ?></td>
              <td><?= htmlspecialchars($bor['student_name']) ?></td>
              <td><?= date('d M Y', strtotime($bor['borrow_date'])) ?></td>
              <td style="color:<?= $od ? 'var(--rust)' : 'inherit' ?>;"><?= date('d M Y', strtotime($bor['due_date'])) ?></td>
              <td><?= $bor['return_date'] ? date('d M Y', strtotime($bor['return_date'])) : '—' ?></td>
              <td>
                <?php if ($bor['status']==='active'): ?>
                  <span class="badge badge-borrowed"><?= $od ? '⚠️ Overdue' : '📖 Active' ?></span>
                <?php else: ?>
                  <span class="badge badge-available">✅ Returned</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($borrows)): ?>
            <tr><td colspan="7" style="text-align:center;color:#999;padding:20px;">No borrow records yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<footer>© School Library System – All Rights Reserved</footer>

<script>
function switchTab(name, btn) {
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  btn.classList.add('active');
}
</script>
</body>
</html>