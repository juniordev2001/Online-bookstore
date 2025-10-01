<?php
include "../includes/header.php";
require_once "../includes/db.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$msg = "";

// Извличане на текущите данни
$stmt = $conn->prepare("SELECT email FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_email = trim($_POST['email']);
    $new_pass  = $_POST['password'];
    $new_pass2 = $_POST['password2'];

    if (!empty($new_pass)) {
        if ($new_pass === $new_pass2) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET email=?, password=? WHERE username=?");
            $stmt->bind_param("sss", $new_email, $hashed, $username);
            $stmt->execute();
            $msg = "Настройките са обновени успешно!";
        } else {
            $msg = "Паролите не съвпадат!";
        }
    } else {
        $stmt = $conn->prepare("UPDATE users SET email=? WHERE username=?");
        $stmt->bind_param("ss", $new_email, $username);
        $stmt->execute();
        $msg = "Имейлът е обновен успешно!";
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Моите настройки</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container text-white">
  <h2 class="mb-4 text-center display-4">Настройки на профила</h2>

  <?php if ($msg): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" class="fw-bolder">
    <div class="form-group">
      <label>Имейл</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
    </div>
    <div class="form-group">
      <label>Нова парола</label> <span class="text-success">(*по желание)</span>
      <input type="password" name="password" class="form-control">
    </div>
    <div class="form-group">
      <label>Потвърди парола</label>
      <input type="password" name="password2" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Запази промените</button>
  </form>
</div>
</body>
</html>
