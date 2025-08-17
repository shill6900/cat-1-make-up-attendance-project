<?php
// File: manage_articles.php
require_once 'config.php';
require_once 'models.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$current = $_SESSION['user'];
$UserType = $current['UserType'];
$userId = (int)$current['userId'];
$articleModel = new ArticleModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $data = [
        'authorId' => $userId,
        'article_title' => $_POST['article_title'] ?? '',
        'article_full_text' => $_POST['article_full_text'] ?? '',
        'article_display' => $_POST['article_display'] ?? 'Yes',
        'article_order' => (int)($_POST['article_order'] ?? 0)
    ];
    $articleModel->create($data);
    $success = "Article created.";
}

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $target = $articleModel->get($delId);
    if (!$target) {
        $error = "Article not found.";
    } elseif ($UserType === 'Author' && (int)$target['authorId'] !== $userId) {
        $error = "You can only delete your own articles.";
    } else {
        $articleModel->delete($delId);
        $success = "Article deleted.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $editId = (int)($_POST['articleId'] ?? 0);
    $target = $articleModel->get($editId);
    if (!$target) {
        $error = "Article not found.";
    } elseif ($UserType === 'Author' && (int)$target['authorId'] !== $userId) {
        $error = "You can only edit your own articles.";
    } else {
        $articleModel->update($editId, [
            'article_title' => $_POST['article_title'],
            'article_full_text' => $_POST['article_full_text'],
            'article_display' => $_POST['article_display'] ?? 'Yes',
            'article_order' => (int)($_POST['article_order'] ?? 0)
        ]);
        $success = "Article updated.";
    }
}

$articles = $UserType === 'Author' ? $articleModel->byAuthor($userId) : $articleModel->all();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Articles</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="UserType-banner <?php echo $UserType === 'Super_User' ? 'banner-super' : ($UserType === 'Administrator' ? 'banner-admin' : 'banner-author'); ?>">
    <div>
      <h3><?php echo $UserType === 'Author' ? 'Manage My Articles' : 'Manage Articles'; ?></h3>
      <div class="text-muted">You are: <?php echo htmlspecialchars($current['username'] . " (" . $UserType . ")"); ?></div>
    </div>
    <div class="nav-row">
      <a class="nav-btn" href="dashboard.php">Back</a>
    </div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <div class="card">
    <h5>Create Article</h5>
    <form method="POST">
      <input type="hidden" name="action" value="create">
      <div class="mb-2"><input class="form-control" name="article_title" placeholder="Title" required></div>
      <div class="mb-2"><textarea class="form-control" name="article_full_text" placeholder="Content" rows="4" required></textarea></div>
      <div class="mb-2">
        <select class="form-control" name="article_display">
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div>
      <div class="mb-2"><input class="form-control" name="article_order" placeholder="Order" type="number" value="0"></div>
      <div><button class="btn btn-primary">Create</button></div>
    </form>
  </div>

  <div class="card mt-3">
    <h5><?php echo $UserType === 'Author' ? 'Your Articles' : 'All Articles'; ?></h5>
    <?php if (empty($articles)): ?>
      <p class="text-muted">No articles to show.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>ID</th><th>Title</th><th>Created</th><th>Display</th><th>Order</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($articles as $a): ?>
            <tr>
              <td><?php echo (int)$a['articleId']; ?></td>
              <td><?php echo htmlspecialchars($a['article_title']); ?></td>
              <td><?php echo htmlspecialchars($a['article_created_date']); ?></td>
              <td><?php echo htmlspecialchars($a['article_display']); ?></td>
              <td><?php echo (int)$a['article_order']; ?></td>
              <td>
                <?php if ($UserType !== 'Author' || (int)$a['authorId'] === $userId): ?>
                  <button class="btn btn-outline" onclick="document.getElementById('edit-<?php echo (int)$a['articleId']; ?>').style.display='block'">Edit</button>
                  <a class="btn btn-danger" href="?delete=<?php echo (int)$a['articleId']; ?>" onclick="return confirm('Delete article?')">Delete</a>
                  <div id="edit-<?php echo (int)$a['articleId']; ?>" style="display:none; margin-top:8px;">
                    <form method="POST">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="articleId" value="<?php echo (int)$a['articleId']; ?>">
                      <div class="mb-1"><input class="form-control" name="article_title" value="<?php echo htmlspecialchars($a['article_title']); ?>" required></div>
                      <div class="mb-1"><textarea class="form-control" name="article_full_text" rows="3" required><?php echo htmlspecialchars($a['article_full_text']); ?></textarea></div>
                      <div class="mb-1">
                        <select class="form-control" name="article_display">
                          <option value="Yes" <?php echo $a['article_display'] === 'Yes' ? 'selected' : ''; ?>>Yes</option>
                          <option value="No" <?php echo $a['article_display'] === 'No' ? 'selected' : ''; ?>>No</option>
                        </select>
                      </div>
                      <div class="mb-1"><input class="form-control" name="article_order" value="<?php echo (int)$a['article_order']; ?>" type="number"></div>
                      <div><button class="btn btn-primary">Save</button></div>
                    </form>
                  </div>
                <?php else: ?>
                  <span class="text-muted">No actions</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    
  </div>
</div>
</body>
<footer class="footer">
        <div class="footer-content">
            <div class="footer-info">
                <p>&copy; <?php echo date('Y'); ?> Role-Based System. All rights reserved.</p>
            </div>
        </div>
    </footer>
</html>