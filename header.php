<?php
session_start();
?>
<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Онлайн книжарница „Прочитател“</title>
  <link rel="icon" type="image/x-icon" href="/img/logo.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/styles.css">
  <link href='https://fonts.googleapis.com/css?family=Cormorant' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<header>
<nav class="navbar navbar-expand-lg navbar-light mx-3 mt-1 px-5 rounded-bottom" style="background:aquamarine !important">
    <a href="index.php"><img src="/img/logo.png" alt="logo"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Начало</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-secondary" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false" onclick="showProducts('Книги')">Книги</a>
        <div class="dropdown-menu text-center" aria-labelledby="navbarDropdown">
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Книги','Художествена литература')">Художествена литература</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Книги','Енциклопедии')">Енциклопедии</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Книги','Детска литература')">Детска литература</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Книги','Езотерика')">Езотерика</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Книги','Психология')">Приложна психология</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-success" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false" onclick="showProducts('Учебници')">Учебници</a>
        <div class="dropdown-menu text-center" aria-labelledby="navbarDropdown">
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Учебници','Математика')">Математика</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Учебници','Български език')">Български език</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Учебници','История')">История и цивилизации</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Учебници','Химия')">Химия и ООС</a>
        </div>
      </li>
       <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-primary" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false" onclick="showProducts('Игри')">Игри</a>
        <div class="dropdown-menu text-center" aria-labelledby="navbarDropdown">
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Игри','Карти за игра')">Карти за игра</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Игри','Пъзели')">Пъзели</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Игри','Логически игри')">Логически игри</a>
          <a class="dropdown-item text-light" href="#" onclick="showProducts('Игри','Настолни игри')">Настолни игри</a>
        </div>
      </li>
    </ul>
  </div>

  <form class="form-inline my-2 mr-5" onsubmit="return false;">
    <input id="searchInput" class="form-control mr-sm-2" type="search" placeholder="Търси продукт..." aria-label="Search">
    <button class="btn mx-2 my-2 my-sm-0 search" type="button" onclick="searchProducts()">🔎</button>
</form>

    <?php if (isset($_SESSION['username'])): ?>
      <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
    <ul class="navbar-nav">
  <li class="nav-item dropdown" style="list-style: none;">
    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <small class="font-weight-bold text-dark">Здравей,</small> <?php echo htmlspecialchars($_SESSION['username']); ?>
    </a>
    <div class="dropdown-menu dropdown-menu-right text-center" aria-labelledby="profileDropdown">
      <a class="dropdown-item text-light" href="orders.php">Моите поръчки</a>
      <a class="dropdown-item text-light" href="settings.php">Настройки</a>
      <a class="dropdown-item text-light text-uppercase bg-danger font-weight-bold" style="a.text-light:hover: background: #540911ff !important;" href="logout.php">Изход</a>
      </div>
    </div>
  </li>
    </ul>
    </div>
<?php else: ?>
<button type="button" class="btn login mr-4" data-toggle="modal" data-target="#loginModal">
  Вход
</button>


<?php endif; ?>

  <div class="ml-3 cart-icon">  
    <a href="basket.php" class="text-dark d-flex justify-content-center">
      <i class="fa fa-shopping-basket" style="font-size:24px"></i>
      <span class="cart-count text-dark text-center" id="cart-count">0</span>
    </a>
  </div>
</nav>
</header>

<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header border-0 d-block text-center">
        <h2 class="modal-title font-weight-bold" id="loginModalLabel">Вход в системата</h2>
        <button type="button" class="close position-absolute" style="right: 1rem; top: 1rem;" data-dismiss="modal" aria-label="Затвори">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body px-4">
        <form method="POST" action="/admin/login.php" class="text-center">
          <div class="form-group text-left mb-4">
            <label for="username">Потребителско име или имейл</label>
            <input type="text" class="form-control mx-auto" id="username" name="username" required>
          </div>
          <div class="form-group text-left mb-4">
            <label for="password">Парола</label>
            <input type="password" class="form-control mx-auto" id="password" name="password" required>
          </div>
          <button type="submit" class="btn btn-success btn-block py-2">Влез</button>
        </form>
      </div>
      <div class="modal-footer border-0 d-flex justify-content-center">
        <small class="text-muted">Нямате акаунт? <a href="register.php">Регистрация</a></small>
      </div>
    </div>
  </div>
</div>

  <div class="ml-3 cart-icon">  
    <a href="basket.php" class="text-dark d-flex justify-content-center">
      <i class="fa fa-shopping-basket"></i>
    </a>
  </div>
</nav>
</header>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

</body>
</html>