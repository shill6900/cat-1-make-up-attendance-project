<?php
// File: dashboard.php
require_once 'config.php';
require_once 'models.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
$UserType = $user['UserType'] ?? 'Author';

$UserTypeClass = match($UserType) {
    "Super_User" => "banner-super",
    "Administrator" => "banner-admin",
    default => "banner-author",
};
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="UserType-banner <?php echo $UserTypeClass; ?>">
    <div>
      <h2><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></h2>
      <div class="text-muted">User Type: <?php echo htmlspecialchars($UserType); ?></div>
    </div>
    <div class="nav-row">
      <a class="nav-btn" href="update_profile.php">Update My Profile</a>
      <?php if ($UserType === 'Super_User'): ?>
        <a class="nav-btn" href="manage_users.php">Manage Other Users</a>
      <?php elseif ($UserType === 'Administrator'): ?>
        <a class="nav-btn" href="manage_users.php">Manage Authors</a>
      <?php endif; ?>
      <a class="nav-btn" href="manage_articles.php"><?php echo $UserType === 'Author' ? 'Manage My Articles' : 'Manage Articles'; ?></a>
      <a class="nav-btn" href="view_articles.php">View Articles</a>
      <a class="nav-btn" href="logout.php">Logout</a>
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
              echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
              echo "<div><strong>" . htmlspecialchars($a['article_title']) . "</strong></div>";
              echo "<small class='text-muted'>" . htmlspecialchars($a['article_created_date']) . "</small>";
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