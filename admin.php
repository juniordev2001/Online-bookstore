<?php
require_once "../includes/db.php";

$msg = "";

// Добавяне на продукт
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $manufacturer = $_POST['manufacturer'];
    $img = $_POST['img'];

    $stmt = $conn->prepare("INSERT INTO products (title, price, category, manufacturer, img) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $title, $price, $category, $manufacturer, $img);

    if ($stmt->execute()) {
        $msg = "✅ Продуктът е добавен успешно! Промените вече са видими в магазина.";
    } else {
        $msg = "❌ Грешка при добавяне: " . $conn->error;
    }
    $stmt->close();
}

// Изтриване на продукт
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM products WHERE id = $id")) {
        $msg = "🗑 Продуктът е изтрит. Промените вече са видими в магазина.";
    } else {
        $msg = "❌ Грешка при изтриване: " . $conn->error;
    }
}

// Редактиране на продукт
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $manufacturer = $_POST['manufacturer'];
    $img = $_POST['img'];

    $stmt = $conn->prepare("UPDATE products SET title=?, price=?, category=?, manufacturer=?, img=? WHERE id=?");
    $stmt->bind_param("sdsssi", $title, $price, $category, $manufacturer, $img, $id);

    if ($stmt->execute()) {
        $msg = "✏ Продуктът е обновен успешно! Промените вече са видими в магазина.";
    } else {
        $msg = "❌ Грешка при редакция: " . $conn->error;
    }
    $stmt->close();
}

// Вземаме всички продукти
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Админ панел - Управление на продукти</title>
  <link rel="icon" type="image/x-icon" href="/img/logo.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/styles.css">
  <link href='https://fonts.googleapis.com/css?family=Cormorant' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="p-4">

<div class="container">
  <h1 class="mb-4 text-center text-warning display-4">Админ панел - Управление на продукти</h1>

  <?php if ($msg): ?>
    <div class="alert alert-info text-center"><?= $msg ?></div>
  <?php endif; ?>

  <!-- Форма за добавяне -->
  <div class="card mb-4">
    <div class="card-header bg-success text-white">Добави нов продукт</div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Заглавие</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Категория</label>
            <input type="text" name="category" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Производител</label>
            <input type="text" name="manufacturer" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Цена</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <form action="/action_page.php">
  <input type="file" id="myfile" name="filename" class="my-5 ml-3">
  <input type="submit">
</form>
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-success">➕ Добави</button>
      </form>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-header bg-warning text-white">Редактирай продукт</div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Заглавие</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Категория</label>
            <input type="text" name="category" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Производител</label>
            <input type="text" name="manufacturer" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Цена</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <form action="/action_page.php">
  <input type="file" id="myfile" name="filename" class="my-5 ml-3">
  <input type="submit">
</form>
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-warning">✏️ Редактирай</button>
      </form>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-header bg-danger text-white">Изтрий продукт</div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Заглавие</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Категория</label>
            <input type="text" name="category" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Производител</label>
            <input type="text" name="manufacturer" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Цена</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <form action="/action_page.php">
  <input type="file" id="myfile" name="filename" class="my-5 ml-3">
  <input type="submit">
</form>
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-danger">❌ Изтрий</button>
      </form>
    </div>
  </div>

  <!-- Таблица с продукти -->
  <h2 class="mb-3 text-center text-white">Списък с продукти</h2>
  <table class="table table-bordered table-striped text-center">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>Заглавие</th>
        <th>Категория</th>
        <th>Производител</th>
        <th>Цена</th>
        <th>Снимка</th>
        <th>Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <form method="POST">
            <td class="text-white"><?= $row['id'] ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
            <td><input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" class="form-control"></td>
            <td><input type="text" name="category" value="<?= htmlspecialchars($row['category']) ?>" class="form-control"></td>
            <td><input type="text" name="manufacturer" value="<?= htmlspecialchars($row['manufacturer']) ?>" class="form-control"></td>
            <td><input type="number" step="0.01" name="price" value="<?= $row['price'] ?>" class="form-control"></td>
            <td><input type="text" name="img" value="<?= htmlspecialchars($row['img']) ?>" class="form-control"></td>
            <td>
              <button type="submit" name="update" class="btn btn-warning btn-sm">✏ Обнови</button>
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Сигурни ли сте?')">🗑 Изтрий</a>
            </td>
          </form>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
