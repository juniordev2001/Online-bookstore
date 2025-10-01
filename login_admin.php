<?php
session_start();

// Проверка дали формата е подадена
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Статични админ данни (само тези са валидни)
    $admin_user = "admin";
    $admin_pass = "ProchitatelBG2025";

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Невалидно потребителско име или парола!";
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Вход за администратори</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
<link rel = "stylesheet" href="/css/styles.css">
<link rel="icon" type="image/x-icon" href="/img/logo.png">

</head>
<body class="bg-info">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
  <div class="card shadow p-4" style="width: 400px; height: 450px;">
    <h3 class="text-center mb-4">Админ вход</h3>


    <?php if (!empty($error)) { ?>
      <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php } ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="username">Потребителско име</label>
        <input type="text" class="form-control" name="username" required>
      </div>

      <div class="form-group">
        <label for="password">Парола</label>
        <input type="password" class="form-control" name="password" required>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Вход</button>
    </form>
    <a href="index.php" class="text-center mt-5 text-decoration-none text-success">Обратно в началото</a>
  </div>
</div>

</body>
</html>
