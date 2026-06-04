<?php
// =========================================================
// sellout1.php — Sell Out Summary Dashboard (redesigned)
// =========================================================
ini_set('memory_limit', '1024M');
date_default_timezone_set('Asia/Vientiane');

// ── Branch mapping ────────────────────────────────────────
$branchMapping = [
    "1895"=>"LTH Store Khounta (LTH KT)","2064"=>"LTH Phonhong (LTH PH)",
    "2132"=>"LTH Savannakhet","2135"=>"LTH Luangprabang","2215"=>"LTH Big C Plaza",
    "2227"=>"LTH Big C Supermarket","2242"=>"Mongo Phone Dongpalane SH",
    "2265"=>"Mango Trust","7"=>"Mango Trust","5"=>"LTH Luangprabang Mango",
    "1"=>"Mongo Phone Dongpalane Mango","1560"=>"LTH Sales Booth",
    "1940"=>"LTH Store Dongdok","2166"=>"LTH Online",
    "2244"=>"Showroom Samsung CSP","851"=>"Samsung Dongpalane",
    "852"=>"LTH Store Dongpalane","857"=>"Samsung iTecc Mall",
    "971"=>"LTH Store Dongpalane SO","2375"=>"LTH Store Dongpalane Vat",
    "2376"=>"Samsung Dongpalane Vat",
];

// ── Fetch API ─────────────────────────────────────────────
function getSellOut(string $s, string $e, array $map): ?array {
    $ch = curl_init("http://localhost/sale_api/api.php");
    curl_setopt_array($ch,[
        CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
        CURLOPT_POSTFIELDS=>json_encode(["fromDate"=>$s,"toDate"=>$e]),
        CURLOPT_HTTPHEADER=>["Content-Type: application/json"],
        CURLOPT_TIMEOUT=>60,CURLOPT_SSL_VERIFYPEER=>false,CURLOPT_SSL_VERIFYHOST=>false,
    ]);
    $resp=curl_exec($ch); $code=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
    if($code!==200) return null;
    $res=json_decode($resp,true);
    if(!isset($res['datas'])) return null;
    $out=[];
    foreach($res['datas'] as $r){
        $cid=(string)($r['CUSTOMERID']??'');
        $out[]=[
            'InvoiceNo'   =>$r['INVOICENO']??'',
            'InvoiceDate' =>$r['INVOICEDATE']??'',
            'BranchName'  =>$map[$cid]??($cid?:'-'),
            'CustomerID'  =>$cid,
            'CustomerName'=>$r['CUSTOMERNAME']??'',
            'BrandID'     =>$r['BRANDID']??'',
            'ItemTypeID'  =>$r['ITEMTYPEID']??'',
            'Description' =>trim(($r['MODELID']??'').' '.($r['COLORID']??'')),
            'TotalPrice'  =>(float)($r['TOTALPRICE']??0),
            'Price'       =>(float)($r['PRICE']??0),
            'QtyOrder'    =>(int)($r['QTYORDER']??0),
        ];
    }
    return $out;
}

// ── Date range ────────────────────────────────────────────
$endDate   = date('Y-m-d');
$startDate = date('Y-m-d',strtotime('-29 days'));
if(DateTime::createFromFormat('Y-m-d',$_GET['endDate']??'')) $endDate=$_GET['endDate'];
if(DateTime::createFromFormat('Y-m-d',$_GET['startDate']??'')) $startDate=$_GET['startDate'];
$diff=(new DateTime($startDate))->diff(new DateTime($endDate));
if($diff->days>730) $startDate=date('Y-m-d',strtotime('-730 days',strtotime($endDate)));

// ── Load ──────────────────────────────────────────────────
$t0=microtime(true);
$items=getSellOut($startDate,$endDate,$branchMapping)??[];
$loadTime=round(microtime(true)-$t0,2);
$isError=empty($items)&&$loadTime>0;

// ── Server-side aggregations ──────────────────────────────
$byBranch=[];$byBrand=[];$byType=[];
$grandAmt=0;$grandQty=0;$invoiceSet=[];
foreach($items as $r){
    $b=$r['BranchName'];$br=$r['BrandID'];$ty=$r['ItemTypeID'];
    $a=$r['TotalPrice'];$q=$r['QtyOrder'];
    $byBranch[$b]['amt']  =($byBranch[$b]['amt']??0)+$a;
    $byBranch[$b]['qty']  =($byBranch[$b]['qty']??0)+$q;
    $byBranch[$b]['inv']  =($byBranch[$b]['inv']??0)+1;
    $byBrand[$br]['amt']  =($byBrand[$br]['amt']??0)+$a;
    $byBrand[$br]['qty']  =($byBrand[$br]['qty']??0)+$q;
    $byType[$ty]['amt']   =($byType[$ty]['amt']??0)+$a;
    $byType[$ty]['qty']   =($byType[$ty]['qty']??0)+$q;
    $grandAmt+=$a;$grandQty+=$q;$invoiceSet[$r['InvoiceNo']]=1;
}
arsort($byBranch);arsort($byBrand);arsort($byType);
$grandInv=count($invoiceSet);
$jsonItems=json_encode($items,JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Sell Out Report — LTH</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Noto+Sans+Lao:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{font-family:'IBM Plex Sans Thai','Noto Sans Lao',sans-serif!important;}
body{background:#f0fdf4;margin:0;}
#loader{position:fixed;inset:0;background:rgba(255,255,255,.93);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:9999;}
.spin{width:44px;height:44px;border:5px solid #d1fae5;border-top-color:#059669;border-radius:50%;animation:spin .9s linear infinite;margin-bottom:10px;}
@keyframes spin{to{transform:rotate(360deg)}}
table{width:100%;border-collapse:collapse;}
thead th{background:#065f46;color:#fff;padding:9px 12px;text-align:left;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;position:sticky;top:0;z-index:5;}
thead th:last-child{text-align:right;}
tbody tr{border-bottom:1px solid #f1f5f9;transition:background .12s;}
tbody tr:hover{background:#f0fdf4;}
tbody td{padding:9px 12px;font-size:13px;color:#374151;}
.bar-wrap{display:flex;align-items:center;gap:6px;}
.bar{height:5px;border-radius:3px;background:#d1fae5;flex:1;min-width:40px;}
.bar-fill{height:100%;border-radius:3px;background:#059669;}
@media(max-width:768px){.grid-2{grid-template-columns:1fr!important;}.stats-grid{grid-template-columns:repeat(2,1fr)!important;}}
</style>
</head>
<body>

<div id="loader">
  <div class="spin"></div>
  <p style="color:#059669;font-weight:700;font-size:14px;">ກຳລັງໂຫຼດ Sell Out Report...</p>
</div>

<!-- Back -->
<div style="max-width:1400px;margin:12px auto;padding:0 16px;">
  <button onclick="window.parent.postMessage({type:'changePage',id:'retail'},'*')"
    class="flex items-center gap-2 px-4 py-2 bg-white text-emerald-700 border-2 border-emerald-600 rounded-xl font-bold text-sm hover:bg-emerald-50">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7 7-7m-7 7h18"/></svg>
    ກັບຄືນໜ້າເລືອກ
  </button>
</div>

<div style="max-width:1400px;margin:0 auto;padding:0 16px 32px;">

<!-- ── Header card ── -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-4 overflow-hidden">
  <div class="bg-gradient-to-r from-emerald-800 to-emerald-600 px-6 py-4 flex flex-wrap items-center justify-between gap-3">
    <div>
      <p class="text-emerald-200 text-xs uppercase tracking-widest font-semibold">LTH Retail Operations</p>
      <h1 class="text-white font-black text-xl">📈 Sell Out Report</h1>
    </div>
    <!-- Date form -->
    <form method="GET" class="flex flex-wrap items-center gap-2">
      <div class="flex items-center gap-1.5 bg-white/10 px-3 py-2 rounded-xl">
        <span class="text-emerald-200 text-xs font-semibold">ຈາກ</span>
        <input type="date" name="startDate" value="<?=htmlspecialchars($startDate)?>"
          class="bg-transparent text-white text-sm font-semibold border-none outline-none">
      </div>
      <div class="flex items-center gap-1.5 bg-white/10 px-3 py-2 rounded-xl">
        <span class="text-emerald-200 text-xs font-semibold">ຫາ</span>
        <input type="date" name="endDate" value="<?=htmlspecialchars($endDate)?>"
          class="bg-transparent text-white text-sm font-semibold border-none outline-none">
      </div>
      <button type="submit" class="px-4 py-2 bg-white text-emerald-800 rounded-xl font-bold text-sm hover:bg-emerald-50 transition-colors">
        🔍 ໂຫຼດ
      </button>
    </form>
  </div>

  <!-- Stats bar -->
  <div class="stats-grid grid grid-cols-4 divide-x divide-slate-100">
    <div class="px-5 py-3 text-center">
      <p class="text-2xl font-black text-emerald-700">$<?=number_format(floor($grandAmt*100)/100,2,'.',',')?></p>
      <p class="text-xs text-slate-500 font-semibold">💰 ຍອດລວມ (USD)</p>
    </div>
    <div class="px-5 py-3 text-center">
      <p class="text-2xl font-black text-blue-700"><?=number_format($grandInv)?></p>
      <p class="text-xs text-slate-500 font-semibold">🧾 ໃບບິນ</p>
    </div>
    <div class="px-5 py-3 text-center">
      <p class="text-2xl font-black text-violet-700"><?=number_format($grandQty)?></p>
      <p class="text-xs text-slate-500 font-semibold">📦 ຈຳນວນ (ຊິ້ນ)</p>
    </div>
    <div class="px-5 py-3 text-center">
      <p class="text-xl font-black text-slate-700"><?=htmlspecialchars($startDate)?> → <?=htmlspecialchars($endDate)?></p>
      <p class="text-xs text-slate-500 font-semibold">📅 ຊ່ວງເວລາ (<?=$diff->days+1?> ວັນ)</p>
    </div>
  </div>
</div>

<?php if($isError): ?>
<div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-red-700 mb-4">
  ⚠️ <strong>ບໍ່ສາມາດດຶງຂໍ້ມູນໄດ້</strong> — ກວດສອບ API: <code>http://localhost/sale_api/api.php</code>
</div>
<?php elseif(empty($items)): ?>
<div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-amber-700 mb-4 text-center">
  📭 ບໍ່ພົບຂໍ້ມູນການຂາຍໃນຊ່ວງ <?=htmlspecialchars($startDate)?> – <?=htmlspecialchars($endDate)?>
</div>
<?php else: ?>

<!-- ── Download Excel button ── -->
<div class="flex justify-end mb-4">
  <button onclick="downloadExcel()"
    class="flex items-center gap-2.5 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition-all">
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
    Download Excel (ລາຍລະອຽດ)
    <span class="text-emerald-200 text-xs"><?=number_format(count($items))?> ລາຍການ</span>
  </button>
</div>

<!-- ── Filter bar ── -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-wrap gap-3 items-center">
  <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">ກັ່ນຕອງ Summary:</span>
  <select id="fBranch" onchange="rebuildSummary()" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
    <option value="">ທຸກ Shop</option>
    <?php foreach(array_keys($byBranch) as $b): ?>
      <option value="<?=htmlspecialchars($b)?>"><?=htmlspecialchars($b)?></option>
    <?php endforeach; ?>
  </select>
  <select id="fBrand" onchange="rebuildSummary()" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
    <option value="">ທຸກ Brand</option>
    <?php foreach(array_keys($byBrand) as $b): ?>
      <option value="<?=htmlspecialchars($b)?>"><?=htmlspecialchars($b)?></option>
    <?php endforeach; ?>
  </select>
  <select id="fType" onchange="rebuildSummary()" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
    <option value="">ທຸກ ItemType</option>
    <?php foreach(array_keys($byType) as $t): ?>
      <option value="<?=htmlspecialchars($t)?>"><?=htmlspecialchars($t)?></option>
    <?php endforeach; ?>
  </select>
  <button onclick="resetFilters()" class="text-xs font-semibold text-slate-500 hover:text-red-500 px-3 py-2 rounded-xl hover:bg-red-50 transition-colors">✕ Reset</button>
  <span id="filter-count" class="ml-auto text-xs text-slate-400"></span>
</div>

<!-- ── Summary tables grid ── -->
<div class="grid-2 grid grid-cols-2 gap-4 mb-4">

  <!-- Branch Summary -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-black text-slate-700 text-sm">🏪 ຍອດຂາຍຕາມສາຂາ</h2>
      <span class="text-xs text-slate-400" id="branch-count"></span>
    </div>
    <div style="max-height:360px;overflow-y:auto;">
      <table>
        <thead><tr>
          <th>ສາຂາ</th>
          <th style="text-align:right">ຍອດ ($)</th>
          <th style="text-align:right">ຊິ້ນ</th>
        </tr></thead>
        <tbody id="tbl-branch"></tbody>
      </table>
    </div>
  </div>

  <!-- Brand Summary -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-black text-slate-700 text-sm">🏷️ ຍອດຂາຍຕາມ Brand</h2>
      <span class="text-xs text-slate-400" id="brand-count"></span>
    </div>
    <div style="max-height:360px;overflow-y:auto;">
      <table>
        <thead><tr>
          <th>Brand</th>
          <th style="text-align:right">ຍອດ ($)</th>
          <th style="text-align:right">ຊິ້ນ</th>
        </tr></thead>
        <tbody id="tbl-brand"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- ItemType Summary (full width) -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-4">
  <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
    <h2 class="font-black text-slate-700 text-sm">📦 ຍອດຂາຍຕາມ ItemType</h2>
    <span class="text-xs text-slate-400" id="type-count"></span>
  </div>
  <div style="max-height:280px;overflow-y:auto;">
    <table>
      <thead><tr>
        <th>ItemType</th>
        <th style="text-align:center">ສ່ວນແບ່ງ</th>
        <th style="text-align:right">ຍອດ ($)</th>
        <th style="text-align:right">ຊິ້ນ</th>
      </tr></thead>
      <tbody id="tbl-type"></tbody>
    </table>
  </div>
</div>

<!-- Footer note -->
<p class="text-center text-xs text-slate-400 mt-2">
  ໂຫຼດໃນ <?=number_format($loadTime,2)?> ວິ · ທັງໝົດ <?=number_format(count($items))?> transactions
  · ກົດ "Download Excel" ເພື່ອດາວໂຫຼດຂໍ້ມູນລາຍລະອຽດ
</p>

<?php endif; ?>
</div><!-- /main container -->

<script>
const RAW = <?=$jsonItems?>;

function fmt(n){ return new Intl.NumberFormat('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}).format(n); }
function fmtQ(n){ return n.toLocaleString(); }

function aggregate(data){
  const branch={}, brand={}, type={};
  let total=0, qty=0;
  data.forEach(r=>{
    const a=+r.TotalPrice, q=+r.QtyOrder;
    total+=a; qty+=q;
    ['BranchName','BrandID','ItemTypeID'].forEach((k,i)=>{
      const map=[branch,brand,type][i];
      const v=r[k]||'—';
      if(!map[v]) map[v]={amt:0,qty:0,inv:0};
      map[v].amt+=a; map[v].qty+=q; map[v].inv++;
    });
  });
  return {branch,brand,type,total,qty};
}

function renderTable(tbodyId, map, totalAmt, showBar=false){
  const sorted=Object.entries(map).sort((a,b)=>b[1].amt-a[1].amt);
  const tbody=document.getElementById(tbodyId);
  if(!tbody) return sorted.length;
  tbody.innerHTML=sorted.map(([k,v])=>{
    const pct=totalAmt>0?Math.min((v.amt/totalAmt)*100,100):0;
    const barCell=showBar
      ?`<td><div class="bar-wrap"><div class="bar"><div class="bar-fill" style="width:${pct.toFixed(0)}%"></div></div><span style="font-size:11px;color:#6b7280;min-width:32px;text-align:right;">${pct.toFixed(0)}%</span></div></td>`
      :'';
    return `<tr>
      <td class="font-semibold text-slate-700">${k}</td>
      ${barCell}
      <td class="text-right font-bold text-emerald-700">$${fmt(v.amt)}</td>
      <td class="text-right text-slate-500">${fmtQ(v.qty)}</td>
    </tr>`;
  }).join('');
  return sorted.length;
}

function rebuildSummary(){
  const fB=document.getElementById('fBranch').value;
  const fBr=document.getElementById('fBrand').value;
  const fT=document.getElementById('fType').value;

  const filtered=RAW.filter(r=>
    (!fB  || r.BranchName===fB)  &&
    (!fBr || r.BrandID===fBr)    &&
    (!fT  || r.ItemTypeID===fT)
  );

  const {branch,brand,type,total,qty}=aggregate(filtered);

  const bc=renderTable('tbl-branch',branch,total);
  const brc=renderTable('tbl-brand',brand,total);
  const tc=renderTable('tbl-type',type,total,true);

  const el=document.getElementById('branch-count'); if(el) el.textContent=bc+' ສາຂາ';
  const el2=document.getElementById('brand-count'); if(el2) el2.textContent=brc+' Brand';
  const el3=document.getElementById('type-count'); if(el3) el3.textContent=tc+' ປະເພດ';

  const fc=document.getElementById('filter-count');
  if(fc) fc.textContent=filtered.length.toLocaleString()+' transactions · $'+fmt(total);
}

function resetFilters(){
  ['fBranch','fBrand','fType'].forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});
  rebuildSummary();
}

// ── Excel Download via SheetJS ─────────────────────────────
function downloadExcel(){
  if(!RAW||!RAW.length){alert('ບໍ່ມີຂໍ້ມູນ');return;}
  const fB=document.getElementById('fBranch')?.value||'';
  const fBr=document.getElementById('fBrand')?.value||'';
  const fT=document.getElementById('fType')?.value||'';
  const data=RAW.filter(r=>(!fB||r.BranchName===fB)&&(!fBr||r.BrandID===fBr)&&(!fT||r.ItemTypeID===fT));

  const wb=XLSX.utils.book_new();

  // ── Sheet 1: Detail ──────────────────────────────────────
  const detailRows=data.map(r=>({
    'Invoice No':r.InvoiceNo,
    'Date':r.InvoiceDate,
    'Shop/Branch':r.BranchName,
    'Customer':r.CustomerName,
    'Brand':r.BrandID,
    'Item Type':r.ItemTypeID,
    'Description':r.Description,
    'Qty':+r.QtyOrder,
    'Price':+r.Price,
    'Total Price ($)':+r.TotalPrice,
  }));
  const ws1=XLSX.utils.json_to_sheet(detailRows);
  // Column widths
  ws1['!cols']=[{wch:14},{wch:12},{wch:28},{wch:24},{wch:10},{wch:18},{wch:36},{wch:6},{wch:12},{wch:14}];
  XLSX.utils.book_append_sheet(wb,ws1,'Detail');

  // ── Sheet 2: Branch Summary ──────────────────────────────
  const {branch,brand,type,total}=aggregate(data);
  const bRows=Object.entries(branch).sort((a,b)=>b[1].amt-a[1].amt)
    .map(([k,v])=>({'Shop/Branch':k,'Total ($)':+v.amt.toFixed(2),'Qty':v.qty,'% Share':+(v.amt/total*100).toFixed(1)}));
  const ws2=XLSX.utils.json_to_sheet(bRows);
  ws2['!cols']=[{wch:30},{wch:14},{wch:8},{wch:10}];
  XLSX.utils.book_append_sheet(wb,ws2,'Branch Summary');

  // ── Sheet 3: Brand Summary ───────────────────────────────
  const brRows=Object.entries(brand).sort((a,b)=>b[1].amt-a[1].amt)
    .map(([k,v])=>({'Brand':k,'Total ($)':+v.amt.toFixed(2),'Qty':v.qty,'% Share':+(v.amt/total*100).toFixed(1)}));
  const ws3=XLSX.utils.json_to_sheet(brRows);
  ws3['!cols']=[{wch:18},{wch:14},{wch:8},{wch:10}];
  XLSX.utils.book_append_sheet(wb,ws3,'Brand Summary');

  // ── Sheet 4: Type Summary ────────────────────────────────
  const tRows=Object.entries(type).sort((a,b)=>b[1].amt-a[1].amt)
    .map(([k,v])=>({'Item Type':k,'Total ($)':+v.amt.toFixed(2),'Qty':v.qty,'% Share':+(v.amt/total*100).toFixed(1)}));
  const ws4=XLSX.utils.json_to_sheet(tRows);
  ws4['!cols']=[{wch:24},{wch:14},{wch:8},{wch:10}];
  XLSX.utils.book_append_sheet(wb,ws4,'Type Summary');

  const fname='LTH_SellOut_<?=htmlspecialchars($startDate)?>_<?=htmlspecialchars($endDate)?>.xlsx';
  XLSX.writeFile(wb,fname);
}

// Init
rebuildSummary();

window.addEventListener('load',()=>{
  const l=document.getElementById('loader');
  if(l){l.style.transition='opacity .4s';l.style.opacity='0';setTimeout(()=>l.style.display='none',420);}
});
</script>
</body>
</html>
