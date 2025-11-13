async function loadProducts(url = 'php/fetch_products.php') {
  const res = await fetch(url);
  const rows = await res.json();
  const tbody = document.querySelector('#productTable tbody');
  tbody.innerHTML = '';
  const brands = new Set(), cats = new Set();
  rows.forEach(r => {
    brands.add(r.Brand); cats.add(r.Category);
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.Sale_ID}</td><td>${r.Date}</td><td>${r.Product_ID}</td><td>${r.Product_Name}</td><td>${r.Brand}</td><td>${r.Category}</td><td>${r.Size}</td><td>${r.Finish}</td><td>${r.Color}</td><td>₹${r.Final_Price_per_sqft}</td>`;
    tbody.appendChild(tr);
  });
  const brandSel = document.getElementById('brandFilter');
  if (brandSel.options.length <= 1) {
    brands.forEach(b => brandSel.appendChild(new Option(b, b)));
  }
  const catSel = document.getElementById('categoryFilter');
  if (catSel.options.length <= 1) {
    cats.forEach(c => catSel.appendChild(new Option(c, c)));
  }
}

document.addEventListener('DOMContentLoaded', () => {
  loadProducts();
  document.getElementById('applyFilters').addEventListener('click', () => {
    const brand = document.getElementById('brandFilter').value;
    const category = document.getElementById('categoryFilter').value;
    let url = 'php/fetch_products.php?';
    if (brand) url += `brand=${brand}&`;
    if (category) url += `category=${category}&`;
    loadProducts(url);
  });
  document.getElementById('resetFilters').addEventListener('click', () => {
    document.getElementById('brandFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    loadProducts();
  });
});
