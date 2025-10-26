<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Tokyo Ward Table — Interactive</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<style>
    :root{
        --bg:#ffe6f2;
        --pink1:#fff7fb;
        --pink2:#ffeef7;
        --accent:#c21b7a;
        --header:#ff9ecf;
        --shadow: rgba(198,24,105,0.12);
    }
    *{box-sizing:border-box}
    body{
        margin:0;
        min-height:100vh;
        background:linear-gradient(180deg,#ffe6f2 0%, #ffdce9 100%);
        font-family:'Poppins', Arial, sans-serif;
        display:flex;
        align-items:flex-start;
        justify-content:center;
        padding:36px 18px;
        color:#4a2b44;
    }

    .card{
        width:min(860px,96%);
        background: rgba(255,255,255,0.42);
        border-radius:16px;
        padding:18px;
        box-shadow: 0 12px 30px var(--shadow), inset 0 1px 0 rgba(255,255,255,0.6);
        border:1px solid rgba(255,255,255,0.6);
        backdrop-filter: blur(10px);
    }

    .card-header{
        display:flex;
        gap:12px;
        align-items:center;
        justify-content:space-between;
        margin-bottom:12px;
    }
    .title{
        display:flex;
        flex-direction:column;
    }
    .title h1{
        margin:0;
        font-size:20px;
        color:var(--accent);
        letter-spacing:0.2px;
    }
    .title small{
        color:rgba(70,30,50,0.6);
        font-size:12px;
    }

    /* Search */
    .controls{
        display:flex;
        gap:10px;
        align-items:center;
    }
    .search{
        display:flex;
        gap:8px;
        align-items:center;
        background:rgba(255,255,255,0.75);
        padding:8px 10px;
        border-radius:12px;
        border:1px solid rgba(194,27,122,0.08);
        box-shadow: 0 3px 10px rgba(198,24,105,0.06);
    }
    .search input{
        border:0;
        outline:0;
        font-size:14px;
        background:transparent;
        width:220px;
    }
    .search .hint{ font-size:13px; color:rgba(60,20,40,0.45); }

    /* Table */
    .table-wrap{
        max-height:58vh;
        overflow:auto;
        border-radius:12px;
    }
    table{
        border-collapse:separate;
        border-spacing:0;
        width:100%;
        min-width:320px;
        background:transparent;
    }
    thead tr{
        background:var(--header);
        color:white;
        font-weight:700;
        position:sticky;
        top:0;
        z-index:3;
    }
    th, td{
        padding:12px 14px;
        text-align:left;
        font-size:15px;
        border-bottom:1px solid rgba(255,182,193,0.22);
    }
    td:first-child, th:first-child{ width:60px; text-align:center; font-weight:600; color:var(--accent); }

    tbody tr{
        cursor:pointer;
        transition: background .18s, transform .12s;
    }
    tbody tr:hover{
        background:#ffd9ec;
        transform: translateY(-2px);
    }
    tbody tr[aria-selected="true"]{
        background:#ffd0e6;
        box-shadow: 0 6px 18px rgba(198,24,105,0.06);
    }

    /* zebra */
    tbody tr:nth-child(odd){ background:var(--pink1); }
    tbody tr:nth-child(even){ background:var(--pink2); }

    /* tooltip bubble (initially hidden) */
    .tooltip{
        position:absolute;
        pointer-events:auto;
        transform-origin:center top;
        background: linear-gradient(180deg, #fff4fb, #fff0f8);
        color:#4b2b3a;
        border:1px solid rgba(194,27,122,0.14);
        padding:10px 12px;
        border-radius:12px;
        box-shadow: 0 8px 24px rgba(198,24,105,0.12);
        font-size:13px;
        min-width:180px;
        z-index:50;
        display:none;
    }
    .tooltip:after{
        content:'';
        position:absolute;
        width:12px; height:12px;
        background:inherit;
        transform: rotate(45deg);
        left:calc(50% - 6px);
        top:-6px;
        border-left:1px solid rgba(194,27,122,0.12);
        border-top:1px solid rgba(194,27,122,0.12);
    }

    /* responsive tweaks */
    @media (max-width:560px){
        .search input{ width:120px; }
        th, td{ padding:10px 10px; font-size:14px; }
        .tooltip{ min-width:150px; padding:8px 10px; font-size:13px; }
    }
</style>
</head>
<body>
<div class="card" role="main" aria-label="Cute ward table card">

    <div class="card-header">
        <div class="title">
            <h1>Tokyo Ward Table</h1>
            <small>Click a row to see a tiny sweet note ♡ — use the search to filter</small>
        </div>

        <div class="controls" aria-hidden="false">
            <div class="search" role="search" aria-label="Search wards">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.9"><path d="M21 21l-4.35-4.35" stroke="#c21b7a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="11" cy="11" r="6" stroke="#c21b7a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <input id="searchInput" type="text" placeholder="Search ward..." aria-label="Search wards">
                <span class="hint">Try "Shibuya"</span>
            </div>
        </div>
    </div>

    <div class="table-wrap" id="tableWrap">
        <?php
        $no = array("NO","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
        $kecamatan = array("KECAMATAN (WARD)","Adachi","Arakawa","Bunkyō","Chiyoda","Chūō","Edogawa","Itabashi","Katsushika","Kita","Kōtō","Meguro","Minato","Nakano","Nerima","Ōta","Setagaya","Shibuya","Shinagawa","Shinjuku","Suginami","Sumida","Taitō","Toshima");

        echo "<table id='wardTable' role='table' aria-label='List of wards'>";
        echo "<thead><tr><th scope='col'>NO</th><th scope='col'>KECAMATAN (WARD)</th></tr></thead>";
        echo "<tbody>";
        for ($i = 1; $i <= 23; $i++) {
            $n = htmlspecialchars($no[$i], ENT_QUOTES, 'UTF-8');
            $k = htmlspecialchars($kecamatan[$i], ENT_QUOTES, 'UTF-8');
            // cute tooltip text style B: short cute with ward name included
            $tooltip = htmlspecialchars($k . " — A cozy ward in Tokyo — sounds lovely! ♡", ENT_QUOTES, 'UTF-8');
            echo "<tr role='row' tabindex='0' data-tooltip=\"{$tooltip}\">
                    <td role='cell'>{$n}</td>
                    <td role='cell'>{$k}</td>
                  </tr>";
        }
        echo "</tbody></table>";
        ?>
    </div>

    <!-- tooltip element (positioned by JS) -->
    <div id="tooltip" class="tooltip" role="dialog" aria-hidden="true"></div>

</div>

<script>
(function(){
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('wardTable');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const tooltip = document.getElementById('tooltip');
    const tableWrap = document.getElementById('tableWrap');

    // Live filter (search)
    function filterRows(q){
        q = q.trim().toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (q === "" || text.indexOf(q) !== -1) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
    searchInput.addEventListener('input', (e) => {
        filterRows(e.target.value);
        hideTooltip(); // hide tooltip on search
    });

    // Tooltip placement helper
    function showTooltipForRow(row){
        const tipText = row.getAttribute('data-tooltip') || "A cozy ward in Tokyo — sounds lovely! ♡";
        tooltip.innerText = tipText;
        tooltip.style.display = "block";
        tooltip.setAttribute('aria-hidden','false');

        // compute position: near row, centered horizontally to the row
        const rowRect = row.getBoundingClientRect();
        const wrapRect = tableWrap.getBoundingClientRect();
        const tipRect = tooltip.getBoundingClientRect();

        // default X: centered on row, but ensure inside viewport of wrap
        const centerX = rowRect.left + (rowRect.width / 2);
        let left = centerX - (tipRect.width / 2);
        // keep tooltip inside card boundaries
        const minLeft = wrapRect.left + 8;
        const maxLeft = wrapRect.right - tipRect.width - 8;
        if (left < minLeft) left = minLeft;
        if (left > maxLeft) left = maxLeft;

        // Y: place above the row if enough space, otherwise below
        let top = rowRect.top - tipRect.height - 12;
        const marginTopLimit = 12; // avoid going behind top
        if (top < (wrapRect.top + marginTopLimit)) {
            top = rowRect.bottom + 12; // put below
            tooltip.style.setProperty('--arrow-top', 'auto');
        }

        // Convert to coordinates relative to document and set
        tooltip.style.left = left + 'px';
        tooltip.style.top = top + 'px';

        // Small entrance
        tooltip.style.opacity = 0;
        tooltip.style.transform = 'scale(.98)';
        requestAnimationFrame(()=> {
            tooltip.style.transition = 'opacity .18s ease, transform .18s ease';
            tooltip.style.opacity = 1;
            tooltip.style.transform = 'scale(1)';
        });
    }

    function hideTooltip(){
        tooltip.style.display = 'none';
        tooltip.setAttribute('aria-hidden','true');
        tooltip.style.transition = '';
        rows.forEach(r=> r.removeAttribute('aria-selected'));
    }

    // Row click and keyboard support
    rows.forEach(row => {
        const onActivate = (ev) => {
            // ignore clicks on hidden rows
            if (row.style.display === 'none') return;
            // toggle: if already selected, hide
            const isSelected = row.getAttribute('aria-selected') === 'true';
            if (isSelected) {
                hideTooltip();
            } else {
                rows.forEach(r=> r.removeAttribute('aria-selected'));
                row.setAttribute('aria-selected','true');
                showTooltipForRow(row);
            }
            ev.stopPropagation();
        };
        row.addEventListener('click', onActivate);
        row.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
                e.preventDefault();
                onActivate(e);
            }
            // allow Escape to close tooltip
            if (e.key === 'Escape') hideTooltip();
        });
    });

    // hide tooltip when clicking outside
    document.addEventListener('click', (e) => {
        if (!tooltip.contains(e.target) && !table.contains(e.target)) {
            hideTooltip();
        }
    });
    // also hide on scroll inside the tableWrap
    tableWrap.addEventListener('scroll', () => hideTooltip());

    // small accessibility: focus search on load
    searchInput.setAttribute('aria-label','Search wards by name or number');
    // init: no filter
    filterRows('');
})();
</script>
</body>
</html>
