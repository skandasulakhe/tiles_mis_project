// Fetch summary and charts data from PHP endpoints
async function fetchJSON(url, opts){ const res = await fetch(url, opts); return res.json(); }

async function initDashboard(){
  try{
    const summary = await fetchJSON('php/fetch_data.php');
    document.getElementById('totalSales').textContent = '₹' + (Number(summary.total_sales) || 0).toFixed(2);
    document.getElementById('totalProducts').textContent = summary.total_products || 0;
    document.getElementById('totalStock').textContent = summary.total_stock || 0;

    const monthly = await fetchJSON('php/sales_by_month.php');
    monthly.shift()
    const labels = monthly.map(r=>r.month);
    const values = monthly.map(r=>Number(r.total));
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {type:'bar', data:{labels, datasets:[{label:'Sales', data:values, borderWidth:1}]}, options:{responsive:true}});

    const stockData = await fetchJSON('php/stock_by_product.php');
    stockData.pop()
    const sLabels = stockData.map(r=>r.product);
    const sValues = stockData.map(r=>Number(r.stock));
    const ctx2 = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx2, {type:'horizontalBar' in Chart ? 'horizontalBar' : 'bar', data:{labels:sLabels, datasets:[{label:'Stock', data:sValues, borderWidth:1}]}, options:{indexAxis:'y', responsive:true}});

  }catch(e){
    console.error('Dashboard init error', e);
  }
}
document.addEventListener('DOMContentLoaded', initDashboard);