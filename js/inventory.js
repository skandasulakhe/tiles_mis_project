async function loadInventory(q=''){
  const res = await fetch('php/fetch_inventory.php?q='+encodeURIComponent(q));
  const rows = await res.json();
  const tbody = document.querySelector('#inventoryTable tbody');
  tbody.innerHTML = '';
  rows.forEach(r=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.Sale_ID}</td><td>${r.Product_ID}</td><td>${r.Product_Name}</td><td>${r.Warehouse_Location}</td><td>${r.Quantity_in_Stock}</td><td>${r.Reorder_Level}</td><td><button onclick="editStock('${r.Product_ID}')">Edit</button></td>`;
    tbody.appendChild(tr);
  });
}
document.getElementById('searchBtn')?.addEventListener('click', ()=>{ loadInventory(document.getElementById('search').value) });
document.addEventListener('DOMContentLoaded', ()=>loadInventory());
function editStock(pid){ const newQty = prompt('Enter new stock qty for '+pid); if(!newQty) return; fetch('php/update_stock.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({product_id:pid, qty: Number(newQty)})}).then(()=>loadInventory()); }
