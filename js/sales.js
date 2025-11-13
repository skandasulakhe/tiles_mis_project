document.getElementById('saleForm')?.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = Object.fromEntries(fd.entries());
  const res = await fetch('php/add_sale.php',{method:'POST',body: JSON.stringify(payload)});
  const data = await res.json();
  alert(data.msg || 'Sale added');
  location.reload();
});
async function loadSales(){
  const res = await fetch('php/fetch_sales.php');
  const rows = await res.json();
  const tbody = document.querySelector('#salesTable tbody');
  tbody.innerHTML='';
  rows.forEach(r=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.Sale_ID}</td><td>${r.Date}</td><td>${r.Product_ID}</td><td>${r.Quantity_Sold}</td><td>₹${r.Total_Amount}</td>`;
    tbody.appendChild(tr);
  });
}
document.addEventListener('DOMContentLoaded', loadSales);
