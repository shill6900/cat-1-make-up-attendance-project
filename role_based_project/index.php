<?php
// File: index.php
require_once 'config.php';
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sign In</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="auth.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
     <h3>Sign In</h3>
     <p class="auth-sub">Enter your credentials to continue</p>

     <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
     <?php endif; ?>

     <form method="POST" action="auth.php" autocomplete="off">
       <div class="form-group">
         <input class="form-control" type="text" name="username" placeholder="Username" required>
       </div>
       <div class="form-group">
         <input class="form-control" type="password" name="password" placeholder="Password" required>
       </div>
       <button class="btn btn-primary" type="submit">Sign In</button>
     </form>
  </div>
</div>
</body>
</html>