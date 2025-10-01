<?php
session_start();
require_once "../includes/db.php";

$msg = "";

// малък helper за алерти
function flash($text, $type = 'info') {
    return "<div class='alert alert-$type text-center mb-3'>"
         . htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
         . "</div>";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password']  ?? '';
    $pass2 = $_POST['password2'] ?? '';

    // базова валидация
    if ($name === '' || $email === '' || $pass === '' || $pass2 === '') {
        $msg = flash("Моля, попълнете всички полета.", "danger");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = flash("Невалиден имейл.", "danger");
    } elseif ($pass !== $pass2) {
        $msg = flash("Паролите не съвпадат!", "danger");
    } elseif (mb_strlen($pass) < 8) {
        $msg = flash("Паролата трябва да е поне 8 знака.", "danger");
    } else {
        // проверка за дубликат
        if (!$check = $conn->prepare("SELECT 1 FROM users WHERE username = ? OR email = ?")) {
            $msg = flash("Грешка при заявката (check): " . $conn->error, "danger");
        } else {
            $check->bind_param("ss", $name, $email);
            if (!$check->execute()) {
                $msg = flash("Грешка при изпълнение (check): " . $check->error, "danger");
            } else {
                $check->store_result();
                if ($check->num_rows > 0) {
                    $msg = flash("Има вече регистриран профил с това потребителско име или имейл.", "danger");
                } else {
                    $hashed = password_hash($pass, PASSWORD_DEFAULT);
                    if (!$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)")) {
                        $msg = flash("Грешка при заявката (insert): " . $conn->error, "danger");
                    } else {
                        $stmt->bind_param("sss", $name, $email, $hashed);
                        if ($stmt->execute()) {
                            $msg = flash("Регистрацията е успешна! Може да влезете.", "success");
                        } else {
                            $msg = flash("Грешка при запис: " . $stmt->error, "danger");
                        }
                        $stmt->close();
                    }
                }
            }
            $check->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Регистрация</title>
  <link rel="icon" type="image/x-icon" href="/img/logo.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container mt-1">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="text-center mb-4">Регистрация</h3>
          <?= $msg ?>

          <form method="POST" class="fw-bolder" novalidate>
            <div class="form-group">
              <label>Потребителско име</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Махнато поле „Фамилия“, защото не се записва -->

            <div class="form-group">
              <label>Имейл</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Парола</label>
              <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="form-group">
              <label>Потвърди парола</label>
              <input type="password" name="password2" class="form-control" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block text-decoration-none">Регистрация</button>
            <p class="text-center mt-3">
              Имате акаунт? <a href="login.php" class="btn btn-success text-decoration-none">Вход</a>
            </p>
              <a href="login_admin.php" class="text-warning d-flex justify-content-center admin-btn text-decoration-none">Влез като администратор</a>
            <p class="text-center mt-3">
              <a class="text-muted" href="../admin/index.php">Продължете като гост</a>
            </p>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>