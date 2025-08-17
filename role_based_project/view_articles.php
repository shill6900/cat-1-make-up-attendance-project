<?php
// File: view_articles.php
require_once 'config.php';
require_once 'models.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$current = $_SESSION['user'];
$UserType = $current['UserType'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Articles</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="UserType-banner <?php echo $UserType === 'Super_User' ? 'banner-super' : ($UserType === 'Administrator' ? 'banner-admin' : 'banner-author'); ?>">
    <div>
      <h3>View Articles</h3>
      <div class="text-muted">You are: <?php echo htmlspecialchars($current['username'] . " (" . $UserType . ")"); ?></div>
    </div>
    <div class="nav-row">
      <a class="nav-btn" href="dashboard.php">Back</a>
    </div>
  </div>

  <div class="card">
    <h4>Latest Articles</h4>
    <?php
      $articleModel = new ArticleModel($pdo);
      $articles = $articleModel->all(6);
      if (empty($articles)) {
          echo "<p class='text-muted'>No articles yet.</p>";
      } else {
          echo "<ul class='list-group'>";
          foreach ($articles as $a) {
              echo "<li class='list-group-item'>";
              echo "<div><strong>" . htmlspecialchars($a['article_title']) . "</strong></div>";
              echo "<p>" . htmlspecialchars(substr($a['article_full_text'], 0, 100)) . (strlen($a['article_full_text']) > 100 ? '...' : '') . "</p>";
              echo "<small class='text-muted'>Created: " . htmlspecialchars($a['article_created_date']) . "</small>";
              echo "</li>";
          }
          echo "</ul>";
      }
    ?>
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