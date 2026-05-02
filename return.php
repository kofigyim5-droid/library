<?php
session_start();
require_once 'db.php';

$pageTitle = 'Return Book';
$db = getDB();

$borrowInfo = null;
$bookInfo   = null;
$studentInfo = null;
$error   = '';
$success = '';
$checked = false;

// Step 1: Find borrow record
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'find') {
    $bookId = strtoupper(trim($_POST['book_id'] ?? ''));

    if (!$bookId) {
        $error = 'Please enter a Book ID.';
    } else {
        $bookInfo = $db->prepare("SELECT * FROM books WHERE book_id = ?");
        $bookInfo->execute([$bookId]);
        $bookInfo = $bookInfo->fetch();

        if (!$bookInfo) {
            $error = "Book ID <strong>$bookId</strong> not found.";
        } elseif ($bookInfo['status'] !== 'borrowed') {
            $error = "Book <strong>{$bookInfo['title']}</strong> is not currently borrowed.";
        } else {
            // Get active borrow record
            $borrowInfo = $db->prepare("SELECT * FROM borrows WHERE book_id=? AND status='active' ORDER BY id DESC LIMIT 1");
            $borrowInfo->execute([$bookId]);
            $borrowInfo = $borrowInfo->fetch();

            $studentInfo = $db->prepare("SELECT * FROM students WHERE student_id=?");
            $studentInfo->execute([$borrowInfo['student_id'] ?? '']);
            $studentInfo = $studentInfo->fetch();

            $checked = true;
        }
    }
}

// Step 2: Process return
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'return') {
    $bookId   = strtoupper(trim($_POST['book_id'] ?? ''));
    $borrowId = (int)($_POST['borrow_id'] ?? 0);

    $db->prepare("UPDATE borrows SET status='returned', return_date=? WHERE id=?")
       ->execute([date('Y-m-d'), $borrowId]);
    $db->prepare("UPDATE books SET status='available' WHERE book_id=?")
       ->execute([$bookId]);

    $success = 'Book returned successfully!';
}

include 'header.php';
?>

<header>
  <a href="index.php" class="back-btn">← Home</a>
  <span class="page-title-hdr">✅ Return Book</span>
  <div class="spacer"></div>
</header>

<div class="page-wrap">
  <h2 class="section-title">Return a Book</h2>

  <?php if ($success): ?>
    <div class="alert alert-success">✅ <?= $success ?></div>
    <a href="return.php" class="btn btn-success" style="margin-right:10px;">Process Another Return</a>
    <a href="index.php" class="btn btn-primary">🏠 Home</a>

  <?php elseif ($checked && $borrowInfo && $bookInfo): ?>

    <div class="alert alert-info">📋 Active borrow found. Confirm return below.</div>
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
        <span class="label">Borrower</span>
        <span class="value"><?= htmlspecialchars($studentInfo['name'] ?? 'Unknown') ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Student ID</span>
        <span class="value"><?= htmlspecialchars($borrowInfo['student_id']) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Borrow Date</span>
        <span class="value"><?= date('d M Y', strtotime($borrowInfo['borrow_date'])) ?></span>
      </div>
      <div class="detail-row">
        <span class="label">Due Date</span>
        <?php $overdue = strtotime($borrowInfo['due_date']) < time(); ?>
        <span class="value" style="color:<?= $overdue ? 'var(--rust)' : 'var(--forest)' ?>;">
          <?= date('d M Y', strtotime($borrowInfo['due_date'])) ?>
          <?= $overdue ? ' ⚠️ Overdue' : '' ?>
        </span>
      </div>
      <div class="detail-row">
        <span class="label">Return Date</span>
        <span class="value" style="color:var(--forest);"><?= date('d M Y') ?> (Today)</span>
      </div>
    </div>

    <form method="POST">
      <input type="hidden" name="action" value="return">
      <input type="hidden" name="book_id" value="<?= htmlspecialchars($bookInfo['book_id']) ?>">
      <input type="hidden" name="borrow_id" value="<?= $borrowInfo['id'] ?>">
      <button type="submit" class="btn btn-success">✅ Confirm Return</button>
      <a href="return.php" class="btn btn-primary" style="margin-left:10px;">✕ Cancel</a>
    </form>

  <?php else: ?>
    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <div class="card-box">
      <form method="POST">
        <input type="hidden" name="action" value="find">
        <div class="form-group">
          <label>Book ID</label>
          <input type="text" name="book_id" placeholder="e.g. B1023"
                 value="<?= htmlspecialchars($_POST['book_id'] ?? '') ?>" autofocus>
        </div>
        <button type="submit" class="btn btn-danger">🔄 Process Return</button>
      </form>
    </div>

    <!-- Currently borrowed books -->
    <div style="margin-top:1.5rem;">
      <p style="font-size:0.82rem;color:#999;margin-bottom:0.5rem;">Currently borrowed books:</p>
      <div class="card-box" style="padding:0;overflow:hidden;">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Book ID</th><th>Title</th><th>Borrower</th><th>Due Date</th></tr></thead>
            <tbody>
              <?php
              $borrowed = $db->query("
                SELECT b.book_id, bk.title, s.name, b.due_date
                FROM borrows b
                JOIN books bk ON b.book_id = bk.book_id
                JOIN students s ON b.student_id = s.student_id
                WHERE b.status = 'active'
                ORDER BY b.due_date ASC
              ")->fetchAll();
              ?>
              <?php foreach ($borrowed as $row): ?>
              <?php $od = strtotime($row['due_date']) < time(); ?>
              <tr style="<?= $od ? 'background:#fff5f5;' : '' ?>">
                <td><code style="font-size:0.82rem;"><?= $row['book_id'] ?></code></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td style="color:<?= $od ? 'var(--rust)' : 'var(--forest)' ?>;">
                  <?= date('d M Y', strtotime($row['due_date'])) ?>
                  <?= $od ? '⚠️' : '' ?>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($borrowed)): ?>
              <tr><td colspan="4" style="text-align:center;color:#999;padding:20px;">No books currently borrowed.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<footer>© School Library System – All Rights Reserved</footer>
</body>
</html>