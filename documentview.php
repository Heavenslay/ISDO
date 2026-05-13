<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>NBI · Dynamic Citizen's Charter & Documents</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 (free icons, for search & UI) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* ---------- global / restyling to match NBI red/gold theme ---------- */
    body {
      background: #fefaf5;
      font-family: 'Segoe UI', Roboto, system-ui, -apple-system, 'Helvetica Neue', sans-serif;
    }

    /* navbar custom (red theme) */
    .custom-navbar {
      background-color: #8b1e1e;
      background: linear-gradient(135deg, #7a1414 0%, #a02525 100%);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      padding: 0.5rem 1rem;
    }

    .navbar-red-btn {
      background: transparent;
      border: none;
      color: #ffecb3;
      font-weight: 600;
      padding: 0.5rem 1rem;
      text-decoration: none;
      display: inline-block;
      transition: all 0.2s ease;
      border-radius: 30px;
      font-size: 0.95rem;
    }

    .navbar-red-btn:hover, .navbar-red-btn:focus {
      background-color: #ffcd7e;
      color: #5e0e0e;
      transform: translateY(-2px);
    }

    .dropdown-menu {
      background-color: #fff5ea;
      border-radius: 16px;
      border: none;
      box-shadow: 0 12px 28px rgba(0,0,0,0.1);
    }

    .dropdown-item:hover {
      background-color: #ffded0;
      color: #8b1e1e;
    }

    /* pdf viewer container */
    .charter-container {
      margin-top: 2rem;
      margin-bottom: 3rem;
    }

    .pdf-sidebar {
      background: #ffffffdd;
      backdrop-filter: blur(2px);
      border-radius: 24px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.05);
      overflow: hidden;
      border: 1px solid rgba(139,30,30,0.15);
    }

    .list-group-item {
      border-left: none;
      border-right: none;
      border-color: #f0e0d0;
      background: transparent;
      transition: all 0.2s;
      font-weight: 500;
      cursor: pointer;
    }

    .list-group-item.active {
      background-color: #8b1e1e;
      border-color: #8b1e1e;
      color: white;
      box-shadow: inset 4px 0 0 #ffcd7e;
    }

    .list-group-item:hover:not(.active) {
      background-color: #fff0e6;
      border-left: 3px solid #f4a261;
    }

    .pdf-viewer-wrapper {
      background: #f6ede5;
      border-radius: 28px;
      padding: 10px;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.2);
      border: 1px solid #fad6bd;
    }

    .pdf-frame {
      width: 100%;
      height: 75vh;
      min-height: 550px;
      border-radius: 20px;
      border: none;
      background: white;
      box-shadow: inset 0 0 0 1px rgba(0,0,0,0.05);
    }

    /* search bar */
    .search-pdf {
      border-radius: 60px;
      border: 1px solid #d4b694;
      background: white;
      padding: 0.6rem 1rem;
      font-size: 0.9rem;
      transition: all 0.2s;
    }
    .search-pdf:focus {
      border-color: #b64926;
      box-shadow: 0 0 0 3px rgba(182,73,38,0.2);
      outline: none;
    }

    .results-badge {
      background: #8b1e1e10;
      border-radius: 40px;
      font-size: 0.75rem;
      padding: 0.3rem 0.8rem;
      color: #6b2e2e;
      font-weight: 600;
    }

    .footer-quick {
      background: #1e1b1a;
      color: #ffefcf;
      padding: 2rem 0 1.2rem;
      margin-top: 3rem;
      border-top-left-radius: 32px;
      border-top-right-radius: 32px;
    }

    .footer-links a {
      color: #ffd8ae;
      text-decoration: none;
      margin: 0 0.6rem;
      font-size: 0.85rem;
    }

    .footer-links a:hover {
      color: white;
      text-decoration: underline;
    }

    .back-to-top {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      background: #8b1e1e;
      color: white;
      border: none;
      border-radius: 50%;
      width: 46px;
      height: 46px;
      font-size: 1.6rem;
      display: none;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 1050;
      box-shadow: 0 6px 14px rgba(0,0,0,0.2);
      transition: all 0.2s;
    }

    .back-to-top:hover {
      background: #b64926;
      transform: scale(1.05);
    }

    .modal.custom-modal .modal-content {
      background: linear-gradient(145deg, #4b0f0f, #7a1f1f);
      border: none;
      border-radius: 32px;
      color: white;
    }

    .mission-vision-tabs button {
      background: rgba(255,245,225,0.2);
      border: none;
      padding: 0.5rem 1.8rem;
      border-radius: 40px;
      color: #ffefcf;
      font-weight: 600;
      margin: 0 0.3rem;
      transition: 0.2s;
    }

    .mission-vision-tabs button.active {
      background: #ffcd7e;
      color: #4b0f0f;
    }

    @media (max-width: 768px) {
      .pdf-frame { height: 55vh; min-height: 400px; }
      .navbar-red-btn { padding: 0.3rem 0.7rem; font-size: 0.8rem;}
    }
  </style>
</head>
<body>

<!-- ====================== NAVBAR (same NBI style) ====================== -->
<nav class="navbar navbar-expand-lg custom-navbar" style="overflow: visible">
  <div class="container-fluid" style="position: relative; overflow: visible">
    <div style="display: flex; align-items: center; width: 100%; flex-wrap: wrap;">
      <!-- logo area -->
      <div style="position: relative; padding-right: 20px; overflow: visible; margin-left: 100px;">
        <a class="navbar-brand" href="index.html" style="padding: 0; margin: 0; position: relative; z-index: 10; display: inline-block; transform: translateY(5px);">
          <img src="images/nbi-logo.png" alt="NBI Logo" width="450" height="150" style="display: block; margin-bottom: -40px; max-width: 280px; height: auto;" 
          onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22280%22%20height%3D%2290%22%20viewBox%3D%220%200%20280%2090%22%3E%3Crect%20width%3D%22280%22%20height%3D%2290%22%20fill%3D%22%233A0A0A%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20fill%3D%22%23FFD966%22%20font-size%3D%2230%22%20font-weight%3D%22bold%22%3ENBI%3C%2Ftext%3E%3C%2Fsvg%3E';">
        </a>
      </div>

      <div class="collapse navbar-collapse show" id="navbarSupportedContent" style="flex-grow: 0">
        <ul class="navbar-nav" style="flex-direction: row; gap: 10px; flex-wrap: wrap;">
          <li class="nav-item"><a class="navbar-red-btn" href="index.html">Home</a></li>
          <li class="nav-item"><a class="navbar-red-btn" href="isabelaofficemap.html">Isabela Offices</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle navbar-red-btn" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">About</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="divisionsandservices.html">Divisions and Services</a></li>
              <li><a class="dropdown-item" href="directors.html">Directors</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle navbar-red-btn" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Transparency Seal</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="citizenscharter.html">Citizen's Charter</a></li>
              <li><a class="dropdown-item" href="freedomofinformation.html">Freedom of Information</a></li>
              <li><a class="dropdown-item" href="gad.html">GAD</a></li>
              <li><a class="dropdown-item" href="opendata.html">Open Data</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="navbar-red-btn" href="https://clearance.nbi.gov.ph/" target="_blank">Apply for Clearance</a></li>
          <li class="nav-item"><button class="navbar-red-btn" data-bs-toggle="modal" data-bs-target="#missionVisionModal">Mission & Vision</button></li>
        </ul>
      </div>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" style="margin-left: auto; background: #ffcd7e;">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </div>
</nav>

<!-- main dynamic area -->
<main class="container-xl charter-container">
  <div class="titleCon mb-4 border-bottom pb-3 border-warning">
    <h1 class="fw-bold" style="color: #770b0b;"><i class="fas fa-file-pdf me-2"></i>NBI Citizen's Charter & Documents</h1>
    <p class="text-muted mb-0">📄 Auto-detected PDF documents — just drop new files into <strong>/documentsfolder/</strong> folder. Use search to filter.</p>
  </div>

  <div class="row g-4">
    <!-- LEFT SIDEBAR with SEARCH -->
    <div class="col-lg-3 col-md-4">
      <div class="pdf-sidebar p-3">
        <div class="d-flex flex-column gap-3">
          <div class="search-wrapper position-relative">
            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="z-index: 2; font-size: 0.9rem;"></i>
            <input type="text" id="pdfSearchInput" class="form-control search-pdf ps-5" placeholder="Search document title..." autocomplete="off">
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="results-badge" id="resultCountBadge">loading documents...</span>
            <small class="text-muted"><i class="far fa-folder-open"></i> auto-scanned</small>
          </div>
          <div class="list-group list-group-flush" id="dynamicPdfList" style="max-height: 65vh; overflow-y: auto;">
            <!-- dynamic list will be injected by javascript -->
            <div class="text-center p-4 text-muted"><i class="fas fa-spinner fa-pulse"></i> Loading PDF index...</div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT PDF VIEWER -->
    <div class="col-lg-9 col-md-8">
      <div class="pdf-viewer-wrapper">
        <iframe id="pdfViewerFrame" class="pdf-frame" title="PDF Document Viewer" src="about:blank"></iframe>
      </div>
      <div class="mt-3 small text-secondary text-center">
        <i class="fas fa-info-circle"></i> Select any document from the left panel. All documents are automatically listed from the <strong>/documentsfolder/</strong> folder.
      </div>
    </div>
  </div>
</main>

<!-- Mission & vision Modal (same as original) -->
<div class="modal fade custom-modal" id="missionVisionModal" tabindex="-1" aria-labelledby="missionVisionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; position: relative; padding-top: 1.8rem;">
        <div class="mission-vision-tabs" role="tablist">
          <button type="button" id="missionTabBtn" class="active" role="tab">Mission</button>
          <button type="button" id="visionTabBtn" role="tab">Vision</button>
        </div>
        <h5 class="modal-title" id="missionVisionModalLabel">NBI Mission</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="text-align: left;">
        <div id="missionVisionContent" style="color: white;">
          <strong><ul style="list-style-position: inside;"><li>To provide quality</li><li>Investigative and forensic services to the people</li><li>Through advanced methods and equipment</li><li>In the pursuit of truth and justice.</li></ul></strong>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- footer -->
<footer class="quick-access-footer footer-quick">
  <div class="footer-content container text-center">
    <h4 class="mb-3">Quick Access</h4>
    <div class="footer-links mb-3 flex-wrap">
      <a href="index.html">Home</a>
      <a href="isabelaofficemap.html">Isabela Offices</a>
      <a href="divisionsandservices.html">Divisions & Services</a>
      <a href="directors.html">Directors</a>
      <a href="citizenscharter.html">Citizen's Charter</a>
      <a href="freedomofinformation.html">Freedom of Information</a>
      <a href="gad.html">GAD</a>
      <a href="opendata.html">Open Data</a>
      <a href="https://clearance.nbi.gov.ph/" target="_blank">Apply for Clearance</a>
    </div>
    <div class="footer-note small">© 2026 National Bureau of Investigation. All rights reserved. <br> Dynamic document viewer — put PDF files inside "documentsfolder" folder.</div>
  </div>
</footer>
<button id="backToTop" class="back-to-top" type="button" aria-label="Back to top">↑</button>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- 
  ========================================================
  DYNAMIC PDF LIST from SERVER FOLDER (auto‑gather)
  ========================================================
  This page uses PHP to scan the "documentsfolder/" directory and embed PDF list.
  Just drop any PDF into /documentsfolder/ and refresh.
  Save this file as .php (e.g., "dynamic-citizen-charter.php") on a PHP-enabled server.
  ========================================================
-->
<?php
// ---------- AUTO SCAN PDF FOLDER (now: documentsfolder) ----------
$documentsFolder = __DIR__ . '/documentsfolder';   // renamed folder as requested
$pdfFiles = [];

if (is_dir($documentsFolder)) {
    $scanned = scandir($documentsFolder);
    foreach ($scanned as $file) {
        // only PDF files, case insensitive
        if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'pdf') {
            $cleanName = pathinfo($file, PATHINFO_FILENAME);
            // make human readable: replace hyphens/underscores with spaces, capitalize words
            $displayName = str_replace(['-', '_'], ' ', $cleanName);
            $displayName = preg_replace('/\s+/', ' ', $displayName);
            $displayName = ucwords(strtolower($displayName));
            $pdfFiles[] = [
                'filename' => $file,
                'display' => $displayName,
                'url' => 'documentsfolder/' . rawurlencode($file)   // folder name updated
            ];
        }
    }
    // sort alphabetically by display name
    usort($pdfFiles, function($a, $b) {
        return strcmp($a['display'], $b['display']);
    });
} else {
    // if folder missing, show instructions
    $pdfFiles = [];
}
?>

<script>
// Inject PDF list generated by PHP (auto-scan from documentsfolder)
const pdfDocuments = <?php echo json_encode($pdfFiles, JSON_HEX_TAG | JSON_HEX_AMP); ?>;

let activePdfUrl = null;
let currentFilter = '';

// Function to render document list based on search filter
function renderPdfList(filterText = '') {
    const listContainer = document.getElementById('dynamicPdfList');
    if (!listContainer) return;
    
    const filterLower = filterText.trim().toLowerCase();
    let filteredDocs = pdfDocuments;
    
    if (filterLower !== '') {
        filteredDocs = pdfDocuments.filter(doc => 
            doc.display.toLowerCase().includes(filterLower) || 
            doc.filename.toLowerCase().includes(filterLower)
        );
    }
    
    // update result badge
    const badge = document.getElementById('resultCountBadge');
    if (badge) {
        if (pdfDocuments.length === 0) {
            badge.innerHTML = '⚠️ No PDF found';
        } else {
            badge.innerHTML = `<i class="fas fa-file-pdf me-1"></i> ${filteredDocs.length} / ${pdfDocuments.length} documents`;
        }
    }
    
    if (filteredDocs.length === 0) {
        listContainer.innerHTML = `<div class="text-center py-5 text-muted">
            <i class="fas fa-folder-open fa-2x mb-2"></i><br>
            No matching PDF documents.<br>
            <small>Try another keyword or add PDFs to /documentsfolder/</small>
        </div>`;
        return;
    }
    
    // generate list items
    let html = '';
    filteredDocs.forEach((doc, idx) => {
        const isActive = (activePdfUrl === doc.url);
        const activeClass = isActive ? 'active' : '';
        // escape display name for safety
        const safeDisplay = escapeHtml(doc.display);
        html += `
            <a class="list-group-item list-group-item-action ${activeClass}" 
               data-pdf-url="${escapeAttr(doc.url)}" 
               data-pdf-name="${escapeAttr(doc.display)}">
                <i class="fas fa-file-pdf me-2" style="color: ${isActive ? '#ffcd7e' : '#b64926'}"></i>
                ${safeDisplay}
                <span class="float-end small text-muted"><i class="fas fa-external-link-alt fa-xs"></i></span>
            </a>
        `;
    });
    listContainer.innerHTML = html;
    
    // attach click handlers to each new generated item
    document.querySelectorAll('#dynamicPdfList .list-group-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const pdfUrl = this.getAttribute('data-pdf-url');
            const pdfName = this.getAttribute('data-pdf-name') || 'Document';
            if (pdfUrl) {
                loadPdfInViewer(pdfUrl, pdfName);
                // update active class
                document.querySelectorAll('#dynamicPdfList .list-group-item').forEach(el => el.classList.remove('active'));
                this.classList.add('active');
                activePdfUrl = pdfUrl;
            }
        });
    });
}

// helper to escape HTML and attributes
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    }).replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
        return c;
    });
}
function escapeAttr(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

function loadPdfInViewer(url, title) {
    const iframe = document.getElementById('pdfViewerFrame');
    if (iframe) {
        iframe.src = url;
        // optional: update page title briefly (nice touch)
        document.title = `NBI · ${title} | Citizen's Charter Reader`;
    } else {
        console.warn("iframe not found");
    }
}

// Search input handler with debouncing
let debounceTimer;
function setupSearch() {
    const searchInput = document.getElementById('pdfSearchInput');
    if (!searchInput) return;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            currentFilter = e.target.value;
            renderPdfList(currentFilter);
            // If after filter the active document is no longer visible, activePdfUrl may point outside current list.
            // We keep iframe as is (no change to viewer)
        }, 280);
    });
}

// Initialize: once DOM ready, show all PDFs, set first as active & load it
document.addEventListener('DOMContentLoaded', () => {
    if (pdfDocuments.length === 0) {
        const listContainer = document.getElementById('dynamicPdfList');
        if (listContainer) {
            listContainer.innerHTML = `<div class="alert alert-warning m-3 text-center">
                <i class="fas fa-exclamation-triangle"></i> No PDF documents found!<br>
                <strong>📂 Create a "documentsfolder" folder</strong> in the same directory as this webpage<br> 
                and add any .pdf files (e.g., Citizen's Charter, handbooks).<br>
                <hr>Current scanning path: <code>./documentsfolder/</code>
            </div>`;
            document.getElementById('resultCountBadge').innerHTML = '❌ 0 documents';
        }
        const iframe = document.getElementById('pdfViewerFrame');
        if (iframe) iframe.src = 'about:blank';
        return;
    }
    
    // render full list
    renderPdfList('');
    setupSearch();
    
    // Set first document as active and load it by default (mimic original behavior)
    const firstDoc = pdfDocuments[0];
    if (firstDoc) {
        activePdfUrl = firstDoc.url;
        loadPdfInViewer(firstDoc.url, firstDoc.display);
        // Highlight first item in list (wait a tick for DOM)
        setTimeout(() => {
            const firstListItem = document.querySelector('#dynamicPdfList .list-group-item');
            if (firstListItem) {
                firstListItem.classList.add('active');
            }
        }, 50);
    }
});

// Mission & Vision Modal functionality (keep original style)
function setupMissionVision() {
    const missionContent = `<strong><ul style="list-style-position: inside; padding-left: 1rem;"><li>To provide quality</li><li>Investigative and forensic services to the people</li><li>Through advanced methods and equipment</li><li>In the pursuit of truth and justice.</li></ul></strong>`;
    const visionContent = `<strong><ul style="list-style-position: inside; padding-left: 1rem;"><li>An effective, efficient and responsive NBI</li><li>Committed to uphold the rule of law</li><li>Maintaining the highest standard of professionalism</li><li>With accountability and integrity</li></ul></strong>`;
    
    const missionBtn = document.getElementById('missionTabBtn');
    const visionBtn = document.getElementById('visionTabBtn');
    const modalTitle = document.getElementById('missionVisionModalLabel');
    const contentDiv = document.getElementById('missionVisionContent');
    
    if (missionBtn && visionBtn && modalTitle && contentDiv) {
        missionBtn.addEventListener('click', () => {
            missionBtn.classList.add('active');
            visionBtn.classList.remove('active');
            modalTitle.innerText = 'NBI Mission';
            contentDiv.style.opacity = '0';
            setTimeout(() => { contentDiv.innerHTML = missionContent; contentDiv.style.opacity = '1'; }, 100);
        });
        visionBtn.addEventListener('click', () => {
            visionBtn.classList.add('active');
            missionBtn.classList.remove('active');
            modalTitle.innerText = 'NBI Vision';
            contentDiv.style.opacity = '0';
            setTimeout(() => { contentDiv.innerHTML = visionContent; contentDiv.style.opacity = '1'; }, 100);
        });
        // on modal show set mission as default
        const modal = document.getElementById('missionVisionModal');
        modal.addEventListener('show.bs.modal', () => {
            missionBtn.click();
        });
    }
}
document.addEventListener('DOMContentLoaded', setupMissionVision);

// Back to top button logic
const backBtn = document.getElementById('backToTop');
if (backBtn) {
    window.addEventListener('scroll', () => {
        backBtn.style.display = window.scrollY > 400 ? 'flex' : 'none';
    });
    backBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// fix for relative path if viewer fails / display friendly message for missing folder
window.addEventListener('load', () => {
    if (pdfDocuments.length === 0) {
        const iframe = document.getElementById('pdfViewerFrame');
        if (iframe && iframe.src === 'about:blank') {
            iframe.srcdoc = '<html style="background:#f4ede7;display:flex;align-items:center;justify-content:center;font-family:sans-serif;"><div style="text-align:center;padding:2rem;"><h3>📂 No PDFs Found</h3><p>Please upload or place PDF files inside the <strong style="color:#b64926;">/documentsfolder/</strong> folder.<br>Refresh this page after adding files.</p><small>⭐ Auto-detect enabled</small></div></html>';
        }
    }
});
</script>

<!-- Note for Server Admin:
     This file requires PHP to automatically scan the "documentsfolder" directory.
     Save as .php extension (e.g., pdf-autoviewer.php). 
     
     For folder: create "documentsfolder" folder next to this file and put your PDFs. 
     No manual href needed — everything is auto-detected.
-->
</body>
</html>