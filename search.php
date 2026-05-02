<?php
session_start();
require_once 'db.php';

$pageTitle = 'Search Books';
include 'header.php';

$results = [];
$searched = false;
$query = '';


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q']) && trim($_GET['q']) !== '') {
    $query = trim($_GET['q']);
    $searched = true;
    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM books WHERE
        title LIKE ? OR author LIKE ? OR isbn LIKE ? OR book_id LIKE ?
        ORDER BY title ASC");

    $search = "%" . $query . "%";

    $stmt->execute([$search, $search, $search, $search]);

    $results = $stmt->fetchAll();
}
?>

<header>
  <a href="index.php" class="back-btn">← Home</a>
  <span class="page-title-hdr">🔍 Search Books</span>
  <div class="spacer"></div>
</header>

<div class="page-wrap">
  <h2 class="section-title">Find a Book</h2>

  <div class="card-box" style="margin-bottom:2rem;">
    <form method="GET" action="search.php">
      <div class="form-group">
        <label>Search by Title, Author, or ISBN</label>
        <input type="text" name="q"
               value="<?= htmlspecialchars($query) ?>"
               placeholder="e.g. Maths 101, A. Mensah, 978…"
               autofocus>
      </div>
      <button type="submit" class="btn btn-sky">🔍 Search</button>
      <?php if ($searched): ?>
        <a href="search.php" class="btn btn-primary" style="margin-left:10px;">✕ Clear</a>
      <?php endif; ?>
    </form>
  </div>

  <?php if ($searched): ?>
    <?php if (empty($results)): ?>
      <div class="alert alert-info">ℹ️ No books found matching "<strong><?= htmlspecialchars($query) ?></strong>".</div>
    <?php else: ?>
      <div class="card-box">
        <p style="font-size:0.88rem;color:#888;margin-bottom:1rem;">
          <?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> for "<strong><?= htmlspecialchars($query) ?></strong>"
        </p>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Book ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($results as $book): ?>
              <tr>
                <td><code style="background:#f0e8d8;padding:2px 7px;border-radius:4px;font-size:0.85rem;"><?= htmlspecialchars($book['book_id']) ?></code></td>
                <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td style="font-size:0.85rem;color:#888;"><?= htmlspecialchars($book['isbn']) ?></td>
                <td>
                  <?php if ($book['status'] === 'available'): ?>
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

  <?php else: ?>
    <!-- Show all books by default -->
    <?php
      $db = getDB();
      $allBooks = $db->query("SELECT * FROM books ORDER BY title ASC")->fetchAll();
    ?>
    <div class="card-box">
      <p style="font-size:0.88rem;color:#888;margin-bottom:1rem;">Showing all <?= count($allBooks) ?> books in the library</p>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Book ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($allBooks as $book): ?>
            <tr>
              <td><code style="background:#f0e8d8;padding:2px 7px;border-radius:4px;font-size:0.85rem;"><?= htmlspecialchars($book['book_id']) ?></code></td>
              <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
              <td><?= htmlspecialchars($book['author']) ?></td>
              <td style="font-size:0.85rem;color:#888;"><?= htmlspecialchars($book['isbn']) ?></td>
              <td>
                <?php if ($book['status'] === 'available'): ?>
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