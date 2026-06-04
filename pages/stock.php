<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock LTH</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Noto+Sans+Lao:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{font-family:'IBM Plex Sans Thai','Noto Sans Lao',sans-serif!important;}
body{background:#f1f5f9;margin:0;padding:0;}
/* ── Loading ── */
#loader{position:fixed;inset:0;background:rgba(255,255,255,.92);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:9999;}
.spin{width:48px;height:48px;border:5px solid #e2e8f0;border-top-color:#16a34a;border-radius:50%;animation:spin .9s linear infinite;margin-bottom:12px;}
@keyframes spin{to{transform:rotate(360deg)}}
/* ── Multi-select dropdown ── */
.ms-wrap{position:relative;}
.ms-panel{position:absolute;top:calc(100% + 6px);left:0;min-width:220px;max-width:280px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.12);z-index:200;overflow:hidden;}
.ms-search{padding:8px;border-bottom:1px solid #f1f5f9;}
.ms-search input{width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;outline:none;}
.ms-list{max-height:200px;overflow-y:auto;padding:4px 0;}
.ms-item{display:flex;align-items:center;gap:8px;padding:7px 12px;cursor:pointer;font-size:12px;color:#374151;}
.ms-item:hover{background:#f0fdf4;}
.ms-item input[type=checkbox]{accent-color:#16a34a;width:14px;height:14px;flex-shrink:0;}
.ms-footer{padding:8px 10px;border-top:1px solid #f1f5f9;display:flex;gap:6px;}
.ms-footer button{flex:1;padding:5px;border-radius:7px;font-size:11px;font-weight:600;cursor:pointer;border:none;}
.chip{display:inline-flex;align-items:center;gap:4px;background:#dcfce7;color:#15803d;padding:3px 8px 3px 10px;border-radius:999px;font-size:11px;font-weight:600;}
.chip button{background:none;border:none;cursor:pointer;color:#15803d;font-size:13px;line-height:1;padding:0;}
/* ── Table ── */
.tbl-wrap{overflow-x:auto;max-height:calc(100vh - 360px);min-height:300px;}
table{width:100%;border-collapse:collapse;font-size:13px;}
thead th{background:#065f46;color:#fff;padding:10px 12px;text-align:left;position:sticky;top:0;z-index:10;white-space:nowrap;}
tbody tr{border-bottom:1px solid #f1f5f9;transition:background .12s;}
tbody tr:hover{background:#f0fdf4;}
tbody td{padding:9px 12px;color:#374151;}
.qty-cell{font-weight:700;color:#065f46;}
.lowstock{color:#dc2626!important;}
mark{background:#fef08a;color:#000;border-radius:2px;padding:0 2px;}
/* ── Qty bar ── */
.qty-bar-wrap{display:flex;align-items:center;gap:6px;}
.qty-bar{height:4px;border-radius:2px;background:#dcfce7;min-width:30px;max-width:60px;}
.qty-bar-fill{height:100%;border-radius:2px;background:#16a34a;transition:width .3s;}
/* ── Scrollbar ── */
.tbl-wrap::-webkit-scrollbar{width:5px;height:5px;}
.tbl-wrap::-webkit-scrollbar-thumb{background:#a7f3d0;border-radius:4px;}
@media(max-width:768px){
  .stats-grid{grid-template-columns:repeat(2,1fr)!important;}
  .filter-row{flex-direction:column;}
  .tbl-wrap{max-height:none;}
}
</style>
</head>
<body>
<!-- Loading -->
<div id="loader">
  <div class="spin"></div>
  <p style="color:#16a34a;font-weight:700;font-size:14px;">ກຳລັງໂຫຼດຂໍ້ມູນ Stock...</p>
</div>

<!-- Back button -->
<div style="max-width:1400px;margin:12px auto;padding:0 16px;">
  <button onclick="window.parent.postMessage({type:'changePage',id:'retail'},'*')"
    class="flex items-center gap-2 px-4 py-2 bg-white text-emerald-700 border-2 border-emerald-600 rounded-xl font-bold text-sm hover:bg-emerald-50 transition-colors">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    ກັບຄືນໜ້າເລືອກ
  </button>
</div>

<div style="max-width:1400px;margin:0 auto;padding:0 16px 24px;">

  <!-- Header + Stats -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-4 overflow-hidden">
    <div class="bg-gradient-to-r from-emerald-800 to-emerald-600 px-6 py-4 flex items-center justify-between">
      <div>
        <p class="text-emerald-200 text-xs uppercase tracking-widest font-semibold">LTH Real-time</p>
        <h1 class="text-white font-black text-xl">📦 Stock Inventory</h1>
      </div>
      <div class="flex items-center gap-2">
        <span id="status-dot" class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
        <span id="status-text" class="text-emerald-200 text-xs">ກຳລັງໂຫຼດ...</span>
      </div>
    </div>
    <div class="stats-grid grid grid-cols-4 divide-x divide-slate-100 p-0">
      <div class="px-5 py-3 text-center">
        <p class="text-2xl font-black text-emerald-700" id="stat-total">—</p>
        <p class="text-xs text-slate-500 font-semibold">ລາຍການທັງໝົດ</p>
      </div>
      <div class="px-5 py-3 text-center">
        <p class="text-2xl font-black text-blue-700" id="stat-qty">—</p>
        <p class="text-xs text-slate-500 font-semibold">ຈຳນວນລວມ</p>
      </div>
      <div class="px-5 py-3 text-center">
        <p class="text-2xl font-black text-violet-700" id="stat-locs">—</p>
        <p class="text-xs text-slate-500 font-semibold">Location</p>
      </div>
      <div class="px-5 py-3 text-center">
        <p class="text-2xl font-black text-amber-700" id="stat-brands">—</p>
        <p class="text-xs text-slate-500 font-semibold">ຍີ່ຫໍ້</p>
      </div>
    </div>
  </div>

  <!-- Filters -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-4 p-4">
    <!-- Search + quick group -->
    <div class="flex flex-wrap gap-3 mb-3">
      <div class="flex-1 min-w-48 relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input id="descInput" type="text" placeholder="ຄົ້ນຫາ Description / ItemCode..."
          class="w-full pl-9 pr-3 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400"
          oninput="handleSearch()">
      </div>
      <!-- Quick group buttons -->
      <button id="btn-ce" onclick="filterByCategory('CE')"
        class="px-4 py-2 rounded-xl text-sm font-bold border-2 border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors">
        📺 CE
      </button>
      <button id="btn-im" onclick="filterByCategory('IM')"
        class="px-4 py-2 rounded-xl text-sm font-bold border-2 border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors">
        📱 IM
      </button>
      <button onclick="resetAll()"
        class="px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
        🔄 Reset
      </button>
      <button onclick="downloadCSV()"
        class="px-4 py-2 rounded-xl text-sm font-bold bg-slate-800 text-white hover:bg-slate-700 transition-colors">
        ⬇️ Export
      </button>
    </div>

    <!-- Multi-select row -->
    <div class="filter-row flex flex-wrap gap-3">
      <!-- Location multi-select -->
      <div class="ms-wrap" id="ms-location">
        <button onclick="toggleMS('location')"
          class="flex items-center gap-2 px-3 py-2.5 text-sm border border-slate-200 rounded-xl hover:border-emerald-400 bg-white min-w-[140px] justify-between"
          id="ms-btn-location">
          <span class="text-slate-600 font-semibold">📍 Location</span>
          <span id="ms-cnt-location" class="text-xs font-bold bg-emerald-100 text-emerald-700 px-1.5 rounded-full hidden">0</span>
          <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="ms-panel hidden" id="ms-panel-location">
          <div class="ms-search"><input type="text" placeholder="ຄົ້ນຫາ..." oninput="filterMsOptions('location',this.value)"></div>
          <div class="ms-list" id="ms-list-location"></div>
          <div class="ms-footer">
            <button onclick="clearMS('location')" style="background:#fee2e2;color:#dc2626;">ລ້າງ</button>
            <button onclick="selectAllMS('location')" style="background:#dcfce7;color:#16a34a;">ທັງໝົດ</button>
          </div>
        </div>
      </div>

      <!-- Brand multi-select -->
      <div class="ms-wrap" id="ms-brand">
        <button onclick="toggleMS('brand')"
          class="flex items-center gap-2 px-3 py-2.5 text-sm border border-slate-200 rounded-xl hover:border-emerald-400 bg-white min-w-[140px] justify-between"
          id="ms-btn-brand">
          <span class="text-slate-600 font-semibold">🏷️ Brand</span>
          <span id="ms-cnt-brand" class="text-xs font-bold bg-emerald-100 text-emerald-700 px-1.5 rounded-full hidden">0</span>
          <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="ms-panel hidden" id="ms-panel-brand">
          <div class="ms-search"><input type="text" placeholder="ຄົ້ນຫາ..." oninput="filterMsOptions('brand',this.value)"></div>
          <div class="ms-list" id="ms-list-brand"></div>
          <div class="ms-footer">
            <button onclick="clearMS('brand')" style="background:#fee2e2;color:#dc2626;">ລ້າງ</button>
            <button onclick="selectAllMS('brand')" style="background:#dcfce7;color:#16a34a;">ທັງໝົດ</button>
          </div>
        </div>
      </div>

      <!-- Type multi-select -->
      <div class="ms-wrap" id="ms-type">
        <button onclick="toggleMS('type')"
          class="flex items-center gap-2 px-3 py-2.5 text-sm border border-slate-200 rounded-xl hover:border-emerald-400 bg-white min-w-[140px] justify-between"
          id="ms-btn-type">
          <span class="text-slate-600 font-semibold">📂 Type</span>
          <span id="ms-cnt-type" class="text-xs font-bold bg-emerald-100 text-emerald-700 px-1.5 rounded-full hidden">0</span>
          <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="ms-panel hidden" id="ms-panel-type">
          <div class="ms-search"><input type="text" placeholder="ຄົ້ນຫາ..." oninput="filterMsOptions('type',this.value)"></div>
          <div class="ms-list" id="ms-list-type"></div>
          <div class="ms-footer">
            <button onclick="clearMS('type')" style="background:#fee2e2;color:#dc2626;">ລ້າງ</button>
            <button onclick="selectAllMS('type')" style="background:#dcfce7;color:#16a34a;">ທັງໝົດ</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Active filter chips -->
    <div id="chips-row" class="flex flex-wrap gap-2 mt-3 hidden"></div>
  </div>

  <!-- Results + Table -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Table header bar -->
    <div class="flex items-center justify-between px-4 py-2.5 border-b border-slate-100 bg-slate-50">
      <span id="result-count" class="text-sm font-bold text-slate-600">— ລາຍການ</span>
      <span id="page-info" class="text-xs text-slate-400"></span>
    </div>
    <!-- Table -->
    <div class="tbl-wrap">
      <table id="stockTable">
        <thead>
          <tr>
            <th onclick="sortBy('LocationID')" class="cursor-pointer hover:bg-emerald-700 select-none">📍 Location <span id="sort-LocationID"></span></th>
            <th onclick="sortBy('ItemCode')" class="cursor-pointer hover:bg-emerald-700 select-none">ລະຫັດສິນຄ້າ <span id="sort-ItemCode"></span></th>
            <th onclick="sortBy('BrandID')" class="cursor-pointer hover:bg-emerald-700 select-none">Brand <span id="sort-BrandID"></span></th>
            <th onclick="sortBy('ItemTypeID')" class="cursor-pointer hover:bg-emerald-700 select-none">ປະເພດ <span id="sort-ItemTypeID"></span></th>
            <th>ຄຳອະທິບາຍ</th>
            <th onclick="sortBy('StockQty')" class="cursor-pointer hover:bg-emerald-700 select-none text-right">ຈຳນວນ <span id="sort-StockQty"></span></th>
          </tr>
        </thead>
        <tbody id="inventoryBody"></tbody>
      </table>
    </div>
    <!-- Pagination -->
    <div id="pagination" class="flex items-center justify-center gap-3 px-4 py-3 border-t border-slate-100 bg-slate-50 hidden">
      <button id="btn-prev" onclick="changePage(-1)" class="px-4 py-1.5 rounded-lg border border-slate-200 text-sm font-semibold hover:bg-slate-100 disabled:opacity-40" disabled>← ກ່ອນ</button>
      <span id="page-num" class="text-sm font-bold text-slate-600"></span>
      <button id="btn-next" onclick="changePage(1)" class="px-4 py-1.5 rounded-lg border border-slate-200 text-sm font-semibold hover:bg-slate-100 disabled:opacity-40">ຕໍ່ → </button>
    </div>
  </div>
</div>

<script>
const TOKEN = "Bearer LTH-SECURE-ACCESS-2024";
let mainData=[], filteredData=[], sortedData=[];
let currentPage=1; const ROWS=300;
let activeGroup='';
let sortField='', sortDir=1;
// Multi-select state
const MS = { location: new Set(), brand: new Set(), type: new Set() };
const MS_KEY = { location:'LocationID', brand:'BrandID', type:'ItemTypeID' };
let typingTimer;

// ── Load data ────────────────────────────────────────────────
async function loadData() {
  document.getElementById('loader').style.display='flex';
  try {
    const res = await fetch('../api/stock_api.php', { headers:{Authorization:TOKEN} });
    const json = await res.json();
    if (json.status === 'success') {
      mainData = json.data;
      rebuildDropdowns();
      applyFilters();
      document.getElementById('status-dot').style.background='#22c55e';
      document.getElementById('status-text').textContent = 'ອັບເດດ: '+new Date().toLocaleTimeString();
    }
  } catch(e) {
    document.getElementById('status-text').textContent='ຂໍ້ຜິດພາດ: ເຊື່ອມ API ບໍ່ໄດ້';
  } finally { document.getElementById('loader').style.display='none'; }
}

// ── Multi-select helpers ──────────────────────────────────────
function toggleMS(key) {
  ['location','brand','type'].forEach(k => {
    if(k!==key) document.getElementById('ms-panel-'+k).classList.add('hidden');
  });
  document.getElementById('ms-panel-'+key).classList.toggle('hidden');
}
document.addEventListener('click', e => {
  ['location','brand','type'].forEach(k=>{
    if(!document.getElementById('ms-'+k).contains(e.target))
      document.getElementById('ms-panel-'+k).classList.add('hidden');
  });
});

function buildMsList(key, items) {
  const list = document.getElementById('ms-list-'+key);
  list.innerHTML = items.map(v=>`
    <label class="ms-item" data-value="${v}">
      <input type="checkbox" value="${v}" ${MS[key].has(v)?'checked':''} onchange="toggleMsVal('${key}','${v}',this.checked)">
      <span>${v}</span>
    </label>`).join('');
}

function toggleMsVal(key, val, checked) {
  if(checked) MS[key].add(val); else MS[key].delete(val);
  updateMsUI(key);
  applyFilters();
  rebuildDropdowns();
}

function filterMsOptions(key, q) {
  const items = document.querySelectorAll(`#ms-list-${key} .ms-item`);
  items.forEach(el => {
    el.style.display = el.dataset.value.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
  });
}

function clearMS(key) {
  MS[key].clear(); updateMsUI(key); applyFilters(); rebuildDropdowns();
}
function selectAllMS(key) {
  document.querySelectorAll(`#ms-list-${key} input[type=checkbox]`).forEach(cb=>{
    cb.checked=true; MS[key].add(cb.value);
  });
  updateMsUI(key); applyFilters();
}

function updateMsUI(key) {
  const cnt=MS[key].size;
  const el=document.getElementById('ms-cnt-'+key);
  if(cnt>0){el.textContent=cnt;el.classList.remove('hidden');}
  else el.classList.add('hidden');
  renderChips();
}

function renderChips() {
  const row=document.getElementById('chips-row');
  let html='';
  ['location','brand','type'].forEach(k=>{
    MS[k].forEach(v=>{
      html+=`<span class="chip">${v}<button onclick="toggleMsVal('${k}','${v}',false);document.querySelector('#ms-list-${k} input[value=\\'${v.replace(/'/g,"\\'")}\\']').checked=false;">×</button></span>`;
    });
  });
  if(activeGroup) html+=`<span class="chip" style="background:#dbeafe;color:#1d4ed8;">กลุ่ม ${activeGroup}<button onclick="filterByCategory('')">×</button></span>`;
  row.innerHTML=html;
  row.classList.toggle('hidden', !html);
}

function rebuildDropdowns() {
  // Available options based on current filters (excluding own filter)
  ['location','brand','type'].forEach(key=>{
    const field=MS_KEY[key];
    const others=['location','brand','type'].filter(k=>k!==key);
    const data=mainData.filter(item=>{
      let pass=true;
      others.forEach(ok=>{ if(MS[ok].size&&!MS[ok].has(item[MS_KEY[ok]])) pass=false; });
      if(activeGroup==='CE') pass=pass&&CE_TYPES.includes(item.ItemTypeID);
      else if(activeGroup==='IM') pass=pass&&IM_TYPES.includes(item.ItemTypeID);
      return pass;
    });
    const vals=[...new Set(data.map(i=>i[field]))].filter(Boolean).sort();
    buildMsList(key, vals);
  });
}

// ── Apply filters ─────────────────────────────────────────────
function applyFilters() {
  currentPage=1;
  const kw=document.getElementById('descInput').value.toLowerCase().trim();
  const terms=kw?kw.split(/\s+/).filter(Boolean):[];

  filteredData=mainData.filter(item=>{
    if(MS.location.size && !MS.location.has(item.LocationID)) return false;
    if(MS.brand.size   && !MS.brand.has(item.BrandID))       return false;
    if(MS.type.size    && !MS.type.has(item.ItemTypeID))      return false;
    if(activeGroup==='CE' && !CE_TYPES.includes(item.ItemTypeID)) return false;
    if(activeGroup==='IM' && !IM_TYPES.includes(item.ItemTypeID)) return false;
    if(terms.length){
      const c=(item.ItemCode||'').toLowerCase();
      const d=(item.Description||'').toLowerCase();
      if(!terms.every(t=>c.includes(t)||d.includes(t))) return false;
    }
    return true;
  });

  sortedData=sortData([...filteredData]);
  renderTable();
  updateStats();
}

// ── Sort ──────────────────────────────────────────────────────
function sortBy(field) {
  if(sortField===field) sortDir*=-1; else{sortField=field;sortDir=1;}
  ['LocationID','ItemCode','BrandID','ItemTypeID','StockQty'].forEach(f=>{
    const el=document.getElementById('sort-'+f);
    if(el) el.textContent=f===field?(sortDir===1?' ↑':' ↓'):'';
  });
  sortedData=sortData([...filteredData]);
  currentPage=1; renderTable();
}
function sortData(arr) {
  if(!sortField) return arr;
  return arr.sort((a,b)=>{
    const av=sortField==='StockQty'?+(a[sortField]||0):String(a[sortField]||'').toLowerCase();
    const bv=sortField==='StockQty'?+(b[sortField]||0):String(b[sortField]||'').toLowerCase();
    return av>bv?sortDir:av<bv?-sortDir:0;
  });
}

// ── Render table ──────────────────────────────────────────────
function renderTable() {
  const tbody=document.getElementById('inventoryBody');
  const kw=document.getElementById('descInput').value.trim();
  const terms=kw?kw.split(/\s+/).filter(Boolean):[];
  const total=sortedData.reduce((s,i)=>s+(+i.StockQty||0),0);
  const maxQty=Math.max(...sortedData.map(i=>+i.StockQty||0),1);
  const pages=Math.ceil(sortedData.length/ROWS)||1;
  if(currentPage>pages) currentPage=pages;
  const slice=sortedData.slice((currentPage-1)*ROWS, currentPage*ROWS);

  function hl(str) {
    if(!terms.length) return str||'';
    let s=str||'';
    terms.forEach(t=>{ const re=new RegExp(`(${t.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')})`, 'ig'); s=s.replace(re,'<mark>$1</mark>'); });
    return s;
  }

  tbody.innerHTML=slice.map(item=>{
    const qty=+item.StockQty||0;
    const pct=Math.min((qty/maxQty)*100,100);
    const isLow=qty<1;
    return `<tr>
      <td><span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg">${item.LocationID||'—'}</span></td>
      <td class="font-mono text-xs font-bold text-slate-700">${hl(item.ItemCode)}</td>
      <td class="text-xs text-slate-500">${item.BrandID||'—'}</td>
      <td class="text-xs text-slate-500">${item.ItemTypeID||'—'}</td>
      <td class="text-sm">${hl(item.Description)}</td>
      <td class="text-right">
        <div class="qty-bar-wrap justify-end">
          <div class="qty-bar"><div class="qty-bar-fill" style="width:${pct}%"></div></div>
          <span class="${isLow?'lowstock':'qty-cell'}" style="min-width:40px;text-align:right;">
            ${isLow?'<span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded font-bold">0</span>':qty.toLocaleString()}
          </span>
        </div>
      </td>
    </tr>`;
  }).join('');

  document.getElementById('result-count').textContent=`${sortedData.length.toLocaleString()} ລາຍການ | ລວມ ${total.toLocaleString()} ເຄື່ອງ`;
  
  // Pagination
  const pg=document.getElementById('pagination');
  const pn=document.getElementById('page-info');
  if(sortedData.length>ROWS){
    pg.classList.remove('hidden');
    document.getElementById('page-num').textContent=`ໜ້າ ${currentPage}/${pages}`;
    document.getElementById('btn-prev').disabled=currentPage===1;
    document.getElementById('btn-next').disabled=currentPage===pages;
    pn.textContent=`(ໜ້າ ${currentPage}/${pages})`;
  } else {
    pg.classList.add('hidden');
    pn.textContent='';
  }
}

// ── Stats ─────────────────────────────────────────────────────
function updateStats() {
  const total=filteredData.length;
  const qty=filteredData.reduce((s,i)=>s+(+i.StockQty||0),0);
  const locs=new Set(filteredData.map(i=>i.LocationID)).size;
  const brands=new Set(filteredData.map(i=>i.BrandID)).size;
  document.getElementById('stat-total').textContent=total.toLocaleString();
  document.getElementById('stat-qty').textContent=qty.toLocaleString();
  document.getElementById('stat-locs').textContent=locs;
  document.getElementById('stat-brands').textContent=brands;
}

function changePage(d){ currentPage+=d; renderTable(); }

function handleSearch(){ clearTimeout(typingTimer); typingTimer=setTimeout(applyFilters,300); }

function filterByCategory(g) {
  activeGroup=activeGroup===g?'':g;
  // Update button styles
  document.getElementById('btn-ce').className=document.getElementById('btn-ce').className.replace(' bg-emerald-600 text-white border-emerald-600',' border-slate-200 text-slate-600');
  document.getElementById('btn-im').className=document.getElementById('btn-im').className.replace(' bg-emerald-600 text-white border-emerald-600',' border-slate-200 text-slate-600');
  if(activeGroup==='CE') document.getElementById('btn-ce').classList.add('bg-emerald-600','text-white','border-emerald-600');
  if(activeGroup==='IM') document.getElementById('btn-im').classList.add('bg-emerald-600','text-white','border-emerald-600');
  renderChips(); rebuildDropdowns(); applyFilters();
}

function resetAll() {
  MS.location.clear(); MS.brand.clear(); MS.type.clear();
  activeGroup='';
  document.getElementById('descInput').value='';
  sortField=''; sortDir=1;
  ['location','brand','type'].forEach(k=>{ document.getElementById('ms-cnt-'+k).classList.add('hidden'); });
  ['LocationID','ItemCode','BrandID','ItemTypeID','StockQty'].forEach(f=>{ const el=document.getElementById('sort-'+f); if(el) el.textContent=''; });
  renderChips(); rebuildDropdowns(); applyFilters();
}

function downloadCSV() {
  if(!filteredData.length){alert('ບໍ່ມີຂໍ້ມູນ');return;}
  const rows=['\ufeffLocation,ItemCode,BrandID,Type,Description,Qty'];
  sortedData.forEach(i=>rows.push(`"${i.LocationID}","${i.ItemCode}","${i.BrandID}","${i.ItemTypeID}","${(i.Description||'').replace(/"/g,'""')}","${i.StockQty}"`));
  const a=document.createElement('a');
  a.href=URL.createObjectURL(new Blob([rows.join('\n')],{type:'text/csv;charset=utf-8;'}));
  a.download='LTH_Stock_'+new Date().toISOString().slice(0,10)+'.csv';
  a.click();
}

const CE_TYPES=['AIR COOLER','Air Fryer','Air Purifier','Air-Conditioner','Air-Conditioner (Out door)','Battery','Blender','CE Accessory','CE Premium','Dry Iron','Dryer','Electric Pan','Electric Stove','Fan','Food Steamer','FREEZER','Garment Steamer','Gas Stove','Griller','Home Theater','Hot Pot','Induction cooker','Iron','Juicer','Kettle','Mixer','Oven','Personal care','Refrigerator','Rice Cooker','Sandwich Maker','Steam Iron','Thermopot','Toaster','TV','Vacuum Cleaner','Washing Machine','Water Dispenser','water Heater','Coffee Maker','Wine Cabinet','Monitor','Slow Cooker','Mini Bar','Wall Mount','Speaker','FRYER','Air Dresser','Projector'];
const IM_TYPES=['Computer','Computer Accessory','Free','Gadgets','Handheld Fan','Headset','Mouse','Phone','Phone Accessory','Phone Premium','Phone Refill','Premium','Tablets','Flash drive','Keyboard set','Printer'];

loadData();
</script>
</body>
</html>
