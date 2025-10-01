<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Вашата кошница</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="icon" type="image/x-icon" href="/img/logo.png">
</head>
<body>
<?php
include '../includes/header.php';
include '../includes/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $user_id = $_SESSION['user_id'] ?? null;
    $cart = json_decode($_POST['cart_data'], true) ?? [];

    if ($user_id && !empty($cart)) {
        $total = 0;
        foreach ($cart as $item) {
            $qty = $item['quantity'] ?? 1;
            $price = $item['price'] ?? 0;
            $total += $qty * $price;
        }

        $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, created_at) VALUES (?, ?, 'Нова', NOW())");
        $stmt->bind_param("id", $user_id, $total);

        if ($stmt->execute()) {
            $msg = "Благодарим Ви за поръчката! В момента се изчаква одобрение от администратор.";
        } else {
            $msg = "Възникна грешка при създаване на поръчката.";
        }
        $stmt->close();
    } elseif (!$user_id) {
        $msg = "Трябва да сте влезли, за да финализирате поръчката.";
    } else {
        $msg = "Кошницата е празна.";
    }
}
?>

<div class="text-center">
  <div class="container ">
    <h1 class="display-4 text-warning text-center">Вашата кошница</h1>

    <div id="orderMessage">
      <?php if ($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>
    </div>

    <form id="checkoutForm" method="POST">
      <input type="hidden" name="cart_data" id="cart_data">
      <div id="product-list" class="row d-flex justify-content-center"></div>
      <h3 class="mt-4 font-italic text-white text-center">Обща сума: <span id="cart-total">0</span> лв.</h3>
      <div class="text-center mt-3">
        <a href="index.php" class="btn btn-light text-uppercase mt-3 font-weight-bold">🛒 Продължи с пазаруването</a> </br>
        <button type="submit" id="checkoutBtn" name="checkout" class="btn btn-success mt-5 font-weight-bold text-uppercase">✅ Финализирай поръчката</button>
      </div>
    </form>
  </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];
const cartItemsDiv = document.getElementById('product-list');
const cartTotalEl = document.getElementById('cart-total');
const checkoutForm = document.getElementById('checkoutForm');
const cartDataInput = document.getElementById('cart_data');
const checkoutBtn = document.getElementById('checkoutBtn');
const orderMessageDiv = document.getElementById('orderMessage');

function renderCart() {
    cartItemsDiv.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        cartItemsDiv.innerHTML = "<p class='ml-3 text-white'>Кошницата е празна.</p>";
        checkoutBtn.style.display = 'none';
    } else {
        checkoutBtn.style.display = 'inline-block';
        cart.forEach((p, index) => {
            if (!p.quantity || p.quantity < 1) p.quantity = 1;
            total += p.price * p.quantity;

            cartItemsDiv.innerHTML += `
            <div class="col-md-3">
                <div class="product-card shadow-sm">
                    <img src="${p.img}" class="card-img-top" alt="${p.title}">
                    <div class="card-body text-center">
                        <h5 class="card-title">${p.title}</h5>
                        <p class="card-text">${p.price} лв.</p>
                        <div class="d-flex justify-content-center align-items-center mb-2">
                            <button class="btn btn-outline-secondary btn-sm mx-2" onclick="changeQuantity(${index}, -1)">➖</button>
                            <span class="mx-2">${p.quantity}</span>
                            <button class="btn btn-outline-secondary btn-sm mx-2" onclick="changeQuantity(${index}, 1)">➕</button>
                        </div>
                    </div>
                </div>
                    <button class="btn btn-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i> Премахни
                    </button>
            </div>`;
        });
    }

    cartTotalEl.innerText = total.toFixed(2);
    totalInput.value = total.toFixed(2);
}

function changeQuantity(index, delta) {
    if (!cart[index].quantity) cart[index].quantity = 1;
    cart[index].quantity += delta;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
}

checkoutForm.addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert("Кошницата е празна. Добавете продукти, преди да финализирате поръчка.");
        return;
    }
    cartDataInput.value = JSON.stringify(cart);
    // след изпращане се изчиства локалното хранилище
    localStorage.removeItem('cart');
    cart = [];
    renderCart();
});

renderCart();
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>
