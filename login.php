<?php
session_start();
require_once "../includes/db.php";

$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usernameOrEmail = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usernameOrEmail && $password) {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($userId, $username, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $userId;
                $_SESSION['username'] = $username;

                header("Location: ../admin/index.php");
                exit;
            } else {
                $error = "Грешно потребителско име или парола.";
            }
        } else {
            $error = "Грешно потребителско име или парола.";
        }
        $stmt->close();
    } else {
        $error = "Моля, попълнете всички полета.";
    }
}
?>


<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Вход</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="icon" type="image/x-icon" href="/img/logo.png">
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="text-center mb-4">Вход</h3>
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="POST" action="login.php">
            <div class="form-group">
              <label for="username">Потребителско име или имейл</label>
              <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="form-group">
              <label for="password">Парола</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-success btn-block text-decoration-none">Влез</button>
            <p class="text-center mt-3">
              <a href="login_admin.php" class="text-warning d-flex justify-content-center admin-btn text-decoration-none">Влез като администратор</a>
              Нямате акаунт? <a class="text-decoration-none" href="register.php">Регистрация</a>
            </p>
            <p class="text-center mt-3">
              <a class="text-muted text-decoration-none" href="../admin/index.php">Продължете без профил</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
