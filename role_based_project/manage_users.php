<?php
// File: manage_users.php
require_once 'config.php';
require_once 'models.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$current = $_SESSION['user'];
$UserType = $current['UserType'] ?? 'Author';

if (!in_array($UserType, ['Super_User', 'Administrator'])) {
    die("Access Denied - only Super_User and Administrator may access this page.");
}

$userModel = new UserModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $data = [
        'Full_Name' => $_POST['Full_Name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone_Number' => $_POST['phone_Number'] ?? '',
        'username' => $_POST['username'] ?? '',
        'Password' => password_hash($_POST['Password'] ?? '', PASSWORD_DEFAULT),
        'UserType' => $_POST['UserType'] ?? 'Author',
        'Address' => $_POST['Address'] ?? ''
    ];
    if ($UserType === 'Administrator' && $data['UserType'] !== 'Author') {
        $error = "Administrator may only create Author accounts.";
    } elseif ($UserType === 'Super_User' && $data['UserType'] === 'Super_User') {
        $error = "Super_User cannot create another Super_User.";
    } else {
        $userModel->create($data);
        $success = "User created.";
    }
}

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId === (int)$current['userId']) {
        $error = "You cannot delete your own account.";
    } else {
        $target = $userModel->findById($delId);
        if (!$target) {
            $error = "User not found.";
        } elseif ($UserType === 'Administrator' && $target['UserType'] !== 'Author') {
            $error = "Administrator cannot delete non-Author accounts.";
        } elseif ($target['UserType'] === 'Super_User') {
            $error = "Cannot delete Super_User accounts.";
        } else {
            $userModel->delete($delId);
            $success = "User deleted.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $editId = (int)$_POST['userId'];
    $target = $userModel->findById($editId);
    if (!$target) {
        $error = "User not found.";
    } elseif ($UserType === 'Administrator' && $target['UserType'] !== 'Author') {
        $error = "Administrator can only update Author accounts.";
    } elseif ($target['UserType'] === 'Super_User') {
        $error = "Cannot update Super_User accounts.";
    } else {
        $data = [
            'Full_Name' => $_POST['Full_Name'],
            'email' => $_POST['email'],
            'phone_Number' => $_POST['phone_Number'],
            'Address' => $_POST['Address']
        ];
        if (!empty($_POST['Password'])) {
            $data['Password'] = password_hash($_POST['Password'], PASSWORD_DEFAULT);
        }
        $userModel->update($editId, $data);
        $success = "User updated.";
    }
}

$users = $userModel->all($UserType === 'Administrator' ? 'Author' : null);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="UserType-banner <?php echo $UserType === 'Super_User' ? 'banner-super' : 'banner-admin'; ?>">
    <div>
      <h3>Manage <?php echo $UserType === 'Super_User' ? 'Other Users' : 'Authors'; ?></h3>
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
    <h5>Create User</h5>
    <form method="POST">
      <input type="hidden" name="action" value="create">
      <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="Full_Name" placeholder="Full Name" required></div>
        <div class="col-md-4"><input class="form-control" name="email" placeholder="Email" required></div>
        <div class="col-md-4"><input class="form-control" name="phone_Number" placeholder="Phone"></div>
        <div class="col-md-4"><input class="form-control" name="username" placeholder="Username" required></div>
        <div class="col-md-4"><input class="form-control" name="Password" placeholder="Password" required></div>
        <div class="col-md-4">
          <select name="UserType" class="form-control">
            <?php if ($UserType === 'Super_User'): ?>
              <option value="Administrator">Administrator</option>
            <?php endif; ?>
            <option value="Author" selected>Author</option>
          </select>
        </div>
        <div class="col-md-4"><textarea class="form-control" name="Address" placeholder="Address"></textarea></div>
        <div class="col-12 mt-2"><button class="btn btn-primary">Create User</button></div>
      </div>
    </form>
  </div>

  <div class="card mt-3">
    <h5>All Users</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?php echo (int)$u['userId']; ?></td>
            <td><?php echo htmlspecialchars($u['Full_Name']); ?></td>
            <td><?php echo htmlspecialchars($u['username']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['UserType']); ?></td>
            <td>
              <?php if ((int)$u['userId'] !== (int)$current['userId'] && $u['UserType'] !== 'Super_User' && ($UserType !== 'Administrator' || $u['UserType'] === 'Author')): ?>
                <button class="btn btn-outline" onclick="document.getElementById('edit-<?php echo (int)$u['userId']; ?>').style.display='block'">Edit</button>
                <a class="btn btn-danger" href="?delete=<?php echo (int)$u['userId']; ?>" onclick="return confirm('Delete user?')">Delete</a>
                <div id="edit-<?php echo (int)$u['userId']; ?>" style="display:none; margin-top:8px;">
                  <form method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="userId" value="<?php echo (int)$u['userId']; ?>">
                    <div class="mb-1"><input class="form-control" name="Full_Name" value="<?php echo htmlspecialchars($u['Full_Name']); ?>" required></div>
                    <div class="mb-1"><input class="form-control" name="email" value="<?php echo htmlspecialchars($u['email']); ?>" required></div>
                    <div class="mb-1"><input class="form-control" name="phone_Number" value="<?php echo htmlspecialchars($u['phone_Number']); ?>"></div>
                    <div class="mb-1"><input class="form-control" name="Password" placeholder="New Password (leave blank to keep current)"></div>
                    <div class="mb-1"><textarea class="form-control" name="Address"><?php echo htmlspecialchars($u['Address']); ?></textarea></div>
                    <div><button class="btn btn-primary">Save</button></div>
                  </form>
                </div>
              <?php else: ?>
                <span class="text-muted"><?php echo $u['userId'] === $current['userId'] ? 'You' : 'No actions'; ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    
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