<?php
// product.php (в корена на проекта)
include '../includes/header.php';
?>
<title>Продукт</title>

<div class="container my-5" id="product-container">
  <!-- тук JS ще рендерира продукта -->
  <div class="text-center text-muted">Зареждане...</div>
</div>

<?php
// Включваме products (той трябва да поставя JS масива `products`)
include '../includes/products.php';
?>

<script>
(function(){
  // помощна: взима id от query string
  function getIdFromUrl(){
    const p = new URLSearchParams(window.location.search);
    const v = p.get('id');
    return v ? parseInt(v, 10) : NaN;
  }

  // безопасен escape за HTML
  function escapeHtml(s){
    return String(s === undefined || s === null ? '' : s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/'/g,"&#39;");
  }

  const container = document.getElementById('product-container');
  const id = getIdFromUrl();

  if (!Array.isArray(products)) {
    container.innerHTML = '<div class="alert alert-danger">Продуктите не са налични. Увери се, че <code>includes/products.php</code> е включен.</div>';
    return;
  }

  if (!id || isNaN(id)) {
    container.innerHTML = '<div class="alert alert-warning">Невалиден продукт (липсва параметър <code>id</code>).</div>';
    return;
  }

  const product = products.find(p => Number(p.id) === Number(id));

  if (!product) {
    container.innerHTML = '<div class="alert alert-warning">Продуктът не е намерен. <a href="/index.php">Върни се в магазина</a></div>';
    return;
  }

  // рендираме детайлите
  container.innerHTML = `
    <div class="row">
      <div class="col-md-5 mb-4">
        <img src="${escapeHtml(product.img)}" class="img-fluid rounded shadow" alt="${escapeHtml(product.title)}">
      </div>
      <div class="col-md-7 text-light">
        <h1 class="mb-3 display-4">${escapeHtml(product.title)}</h1> <hr class="d-flex justify-content-start">
        ${product.author ? `<p><strong>Автор:</strong> ${escapeHtml(product.author)}</p>` : ''}
        <p><strong>Категория:</strong> ${escapeHtml(product.subcategory || product.category || '—')}</p>
        <p><strong>Цена:</strong> ${Number(product.price).toFixed(2)} лв.</p>
        <p><strong>Издателство:</strong> ${product.publisher || 'Няма информация'}</p>

        <div class="d-flex align-items-center mt-3">
          <button id="addToCartBtn" class="btn btn-success mr-3">🛒 Добави в кошницата</button>
          <a href="index.php" class="btn btn-outline-light text-dark bg-warning">⬅ Продължи пазаруването</a>
        </div>
      </div>
    </div>
    <h2 class="text-center text-light mt-4">Описание</h2> <hr>
      <p class="text-light text-justify mt-5"> ${product.description}</p>
  `;

  document.getElementById('addToCartBtn').addEventListener('click', () => {
    const prod = {
      id: Number(product.id),
      title: product.title,
      price: Number(product.price),
      img: product.img,
      qty: 1
    };

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(x => Number(x.id) === Number(prod.id));
    if (existing) {
      existing.qty = (existing.qty || 1) + 1;
    } else {
      cart.push(prod);
    }
    localStorage.setItem('cart', JSON.stringify(cart));

    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
      const totalQty = cart.reduce((s, it) => s + (it.qty || 0), 0);
      cartCountEl.innerText = totalQty;
    }

  });

})();
</script>
<?php include '../includes/footer.php'; ?>
