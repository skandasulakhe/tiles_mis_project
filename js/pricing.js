async function loadPricing(){
  const res = await fetch('php/fetch_pricing.php');
  const rows = await res.json();
  rows.pop()
  const tbody = document.querySelector('#pricingTable tbody');
  tbody.innerHTML='';
  rows.forEach(r=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.Product_ID}</td><td><input value='${r.Base_Price_per_sqft}' /></td><td><input value='${r.Discount}' /></td><td><input value='${r.GST}' /></td><td>₹${r.Final_Price_per_sqft}</td><td><button onclick="updatePrice('${r.Product_ID}', this)">Update</button></td>`;
    tbody.appendChild(tr);
  });
}
async function updatePrice(pid, btn){
  const row = btn.parentElement.parentElement;
  const base = row.cells[1].querySelector('input').value;
  const discount = row.cells[2].querySelector('input').value;
  const gst = row.cells[3].querySelector('input').value;
  await fetch('php/update_pricing.php',{method:'POST',headers:{'Content-Type':'application/json'},body: JSON.stringify({product_id:pid, base, discount, gst})});
  alert('Updated');
  loadPricing();
}
document.addEventListener('DOMContentLoaded', loadPricing);
