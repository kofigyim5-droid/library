<?php
session_start();
require_once 'db.php';

$pageTitle = 'Borrow Book';

$bookInfo = null;
$studentInfo = null;
$error = '';
$success = '';
$checked = false;

$db = getDB();

// Step 1: Check availability
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check') {
    $bookId    = strtoupper(trim($_POST['book_id'] ?? ''));
    $studentId = strtoupper(trim($_POST['student_id'] ?? ''));

    if (!$bookId || !$studentId) {
        $error = 'Please enter both Book ID and Student ID.';
    } else {
        $bookInfo = $db->prepare("SELECT * FROM books WHERE book_id = ?");
        $bookInfo->execute([$bookId]);
        $bookInfo = $bookInfo->fetch();

        $studentInfo = $db->prepare("SELECT * FROM students WHERE student_id = ?");
        $studentInfo->execute([$studentId]);
        $studentInfo = $studentInfo->fetch();

        if (!$bookInfo) {
            $error = "Book ID <strong>$bookId</strong> not found in the system.";
        } elseif (!$studentInfo) {
            $error = "Student ID <strong>$studentId</strong> not found in the system.";
        } elseif ($bookInfo['status'] !== 'available') {
            $error = "This book is currently <strong>borrowed</strong> and not available.";
        } else {
            $checked = true;
        }
    }
}

// Step 2: Confirm borrow
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirm') {
    $bookId    = strtoupper(trim($_POST['book_id'] ?? ''));
    $studentId = strtoupper(trim($_POST['student_id'] ?? ''));

    $borrowDate = date('Y-m-d');
    $dueDate    = date('Y-m-d', strtotime('+14 days'));

    // Insert borrow record
    $stmt = $db->prepare("INSERT INTO borrows (book_id,student_id,borrow_date,due_date,status) VALUES (?,?,?,?,'active')");
    $stmt->execute([$bookId, $studentId, $borrowDate, $dueDate]);

    // Update book status
    $db->prepare("UPDATE books SET status='borrowed' WHERE book_id=?")->execute([$bookId]);

    $success = 'Book borrowed successfully!';
}

include 'header.php';
?>

<header>
  <a href="index.php" class="back-btn">← Home</a>
  <span class="page-title-hdr">📖 Borrow Book</span>
  <div class="spacer"></div>
</header>

<div class="page-wrap">
  <h2 class="section-title">Borrow a Book</h2>

  <?php if ($success): ?>
    <div class="alert alert-success">✅ <?= $success ?></div>
    <a href="borrow.php" class="btn btn-success">Borrow Another Book</a>

  <?php elseif ($checked && $bookInfo && $studentInfo): ?>
    <!-- Show details and confirm -->
    <div class="alert alert-info">📋 Book is available. Please confirm the borrow below.</div>

    <div class="detail-box">
      <div class="detail-row">
        <span class="label">Book Title</span>
        <span class="value"><?= htmlspecialchars($bookInfo['title']) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Book ID</span>
        <span class="value"><?= htmlspecialchars($bookInfo['book_id']) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Student Name</span>
        <span class="value"><?= htmlspecialchars($studentInfo['name']) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Student ID</span>
        <span class="value"><?= htmlspecialchars($studentInfo['student_id']) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Borrow Date</span>
        <span class="value"><?= date('d M Y') ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Due Date</span>
        <span class="value" style="color:var(--rust);"><?= date('d M Y', strtotime('+14 days')) ?> &nbsp;(14 days)</span>
      </div>
    </div>

    <form method="POST">
      <input type="hidden" name="action" value="confirm">
      <input type="hidden" name="book_id" value="<?= htmlspecialchars($bookInfo['book_id']) ?>">
      <input type="hidden" name="student_id" value="<?= htmlspecialchars($studentInfo['student_id']) ?>">
      <button type="submit" class="btn btn-success">✅ Confirm Borrow</button>
      <a href="borrow.php" class="btn btn-primary" style="margin-left:10px;">✕ Cancel</a>
    </form>

  <?php else: ?>
    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <div class="card-box">
      <form method="POST">
        <input type="hidden" name="action" value="check">
        <div class="form-group">
          <label>Book ID</label>
          <input type="text" name="book_id" placeholder="e.g. B1021"
                 value="<?= htmlspecialchars($_POST['book_id'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Student ID</label>
          <input type="text" name="student_id" placeholder="e.g. S001"
                 value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Check Availability</button>
      </form>
    </div>

    <!-- Quick reference -->
    <div style="margin-top:1.5rem;">
      <p style="font-size:0.82rem;color:#999;margin-bottom:0.5rem;">Available books for quick reference:</p>
      <div class="table-wrap card-box" style="padding:0;overflow:hidden;">
        <table>
          <thead><tr><th>Book ID</th><th>Title</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($db->query("SELECT book_id,title,status FROM books ORDER BY title") as $b): ?>
            <tr>
              <td><code style="font-size:0.82rem;"><?= $b['book_id'] ?></code></td>
              <td><?= htmlspecialchars($b['title']) ?></td>
              <td>
                <?php if ($b['status']==='available'): ?>
                  <span class="badge badge-available">🟢 Available</span>
                <?php else: ?>
                  <span class="badge badge-borrowed">🔴 Borrowed</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>

<footer>© School Library System – All Rights Reserved</footer>
</body>
</html>