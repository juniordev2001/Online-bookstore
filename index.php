<!DOCTYPE html>
<html lang="bg">
<?php include '../includes/header.php'; ?>
<?php include '../includes/products.php'; ?>
<script>
function searchProducts() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const productList = document.getElementById('product-list');
    const noResults = document.getElementById('no-results-msg');
    let found = false;

    Array.from(productList.children).forEach(product => {
    const title = product.querySelector('.card-title').innerText.toLowerCase();
    const price = product.querySelector('.card-text').innerText.toLowerCase();

    if (title.includes(input) || price.includes(input)) {
        product.style.display = "flex";
        found = true;
    } else {
        product.style.display = "none"
    }
});

if (!found || input.trim() === "" || /[^a-zA-Z0-9а-яА-Я0-9\s]/.test(input)) {
    noResults.style.display = "block";
    noResults.innerText = "Няма намерени продукти.";
} else {
    noResults.style.display = "none";
}
}

document.getElementById("searchInput").addEventListener("keyup", function(e) {
    if (e.key === "Enter") {
        searchProducts();
    }
});
</script>

<title>Онлайн книжарница</title>
<body>

<main class="container my-5">
  <div class="row" id="product-list"></div>
</main>

<?php include '../includes/footer.php'; ?>

<script>
function showProducts(category = "all", subcategory = null) {
  const productList = document.getElementById("product-list");
  productList.innerHTML = "";

  let filtered = products;
  if (category !== "all") {
    filtered = products.filter(p => p.category === category);
    if (subcategory) {
      filtered = filtered.filter(p => p.subcategory === subcategory);
    }
  }

  filtered.forEach(p => {
    productList.innerHTML += `
      <div class="col-md-3 mb-3">
        <div class="card product-card shadow-sm">
          <a href="product.php?id=${p.id}">
            <img src="${p.img}" class="card-img-top" alt="${p.title}">
          </a>
          <div class="card-body text-center">
            <h5 class="card-title">
              <p class="text-dark">${p.title}</p>
            </h5>
            <p class="card-text">${p.price} лв.</p>
            <button class="btn btn-info text-dark font-weight-bold add-to-cart" 
                    data-id="${p.id}" 
                    data-title="${p.title}" 
                    data-price="${p.price}" 
                    data-img="${p.img}">
              Добави в кошницата
            </button>
          </div>
        </div>
      </div>
    `;
  });

  attachCartEvents();
}

function attachCartEvents() {
  document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", () => {
      let product = {
        id: btn.dataset.id,
        title: btn.dataset.title,
        price: parseFloat(btn.dataset.price),
        img: btn.dataset.img
      };

      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push(product);
      localStorage.setItem("cart", JSON.stringify(cart));
      updateCartCount();
    });
  });
}

function updateCartCount() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let countEl = document.getElementById("cart-count");
  if (countEl) {
    countEl.innerText = cart.length;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  showProducts("all");
  updateCartCount();
});


</script>
</body>
</html>
