<?php
// File: update_profile.php
require_once 'config.php';
require_once 'models.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
$userModel = new UserModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'Full_Name' => $_POST['Full_Name'] ?? $user['full_name'],
        'email' => $_POST['email'] ?? $user['email'],
        'phone_Number' => $_POST['phone_Number'] ?? $user['phone_Number'],
        'Address' => $_POST['Address'] ?? $user['Address']
    ];
    if (!empty($_POST['Password'])) {
        $data['Password'] = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    }
    $userModel->update($user['userId'], $data);
    $_SESSION['user'] = array_merge($_SESSION['user'], [
        'full_name' => $data['Full_Name'],
        'email' => $data['email'],
        'phone_Number' => $data['phone_Number'],
        'Address' => $data['Address']
    ]);
    $success = "Profile updated successfully.";
}

// Fetch current user data from database to ensure consistency
$currentUser = $userModel->findById($user['userId']);
if (!$currentUser) {
    $_SESSION['flash_error'] = "User not found.";
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="UserType-banner <?php echo $user['UserType'] === 'Super_User' ? 'banner-super' : ($user['UserType'] === 'Administrator' ? 'banner-admin' : 'banner-author'); ?>">
    <div>
      <h3>Update Profile</h3>
      <div class="text-muted">You are: <?php echo htmlspecialchars($user['username'] . " (" . $user['UserType'] . ")"); ?></div>
    </div>
    <div class="nav-row">
      <a class="nav-btn" href="dashboard.php">Back</a>
    </div>
  </div>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
  <?php endif; ?>

  <div class="card">
    <form method="POST">
      <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="Full_Name" placeholder="Full Name" value="<?php echo htmlspecialchars($currentUser['Full_Name'] ?? ''); ?>" required></div>
        <div class="col-md-4"><input class="form-control" name="email" placeholder="Email" value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>" required></div>
        <div class="col-md-4"><input class="form-control" name="phone_Number" placeholder="Phone" value="<?php echo htmlspecialchars($currentUser['phone_Number'] ?? ''); ?>"></div>
        <div class="col-md-4"><input class="form-control" name="Password" placeholder="New Password (leave blank to keep current)" type="password"></div>
        <div class="col-md-4"><textarea class="form-control" name="Address" placeholder="Address"><?php echo htmlspecialchars($currentUser['Address'] ?? ''); ?></textarea></div>
        <div class="col-12 mt-2"><button class="btn btn-primary">Update Profile</button></div>
      </div>
    </form>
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