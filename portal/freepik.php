<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("Location: login.php"); exit(); }
$tool_files = glob('*.php');
$excluded_files = ['login.php','dashboard.php','logout.php','footer.php','default.php','index.php','user_session_manager.php','tool_backend_interface.php','system_health_monitor.php','remote_config_sync.php','encryption_core.php','data_validator.phpdata_validator.php','data_protocol_integrity.php','core_licensing_engine.php','portal.php','api_connector_interface.php','api_gateway_v2.php','data_validator.php'];
$tool_files = array_filter($tool_files, fn($f)=>!in_array($f,$excluded_files));
function getToolIcon($n){$m=['seo'=>'fa-search-dollar','analytics'=>'fa-chart-line','social'=>'fa-share-alt','content'=>'fa-file-alt','chat'=>'fa-comments','default'=>'fa-cube'];$l=strtolower($n);foreach($m as $k=>$i){if(strpos($l,$k)!==false)return $i;}return $m['default'];}
$this_tool_title = ucfirst('Freepik');
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($this_tool_title) ?> | ToolsDashboard</title>
<link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="dist/css/adminlte.min.css">
<link rel="stylesheet" href="plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<style>
.sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active{background:#4e73df}
.nav-icon{width:1.2rem;text-align:center;margin-right:.5rem}
code{padding:2px 6px;background:#f8f9fa;border-radius:4px}
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed"><div class="wrapper">

<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0">
  <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
  <ul class="navbar-nav ml-auto"><li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-user-circle fa-lg"></i></a>
    <div class="dropdown-menu dropdown-menu-right"><a href="logout.php" class="dropdown-item"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a></div>
  </li></ul>
</nav>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="dashboard.php" class="brand-link text-center"><span class="brand-text font-weight-light"><b>Tools</b>Dashboard</span></a>
  <div class="sidebar"><nav class="mt-3">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
      <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a></li>
      <li class="nav-header">YOUR TOOLS</li>
      <?php foreach ($tool_files as $file): $nm=pathinfo($file,PATHINFO_FILENAME); $active=(basename($_SERVER['PHP_SELF'])==$file)?'active':''; ?>
      <li class="nav-item"><a href="<?= htmlspecialchars($file) ?>" class="nav-link <?= $active ?>"><i class="nav-icon fas <?= getToolIcon($nm) ?>"></i><p><?= htmlspecialchars($nm) ?></p></a></li>
      <?php endforeach; ?>
    </ul>
  </nav></div>
</aside>

<div class="content-wrapper">
  <div class="content-header"><div class="container-fluid"><div class="row mb-2">
    <div class="col-sm-6"><h1 class="m-0 text-dark"><?= htmlspecialchars($this_tool_title) ?></h1></div>
    <div class="col-sm-6"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active"><?= htmlspecialchars($this_tool_title) ?></li></ol></div>
  </div></div></div>

  <section class="content"><div class="container-fluid"><div class="row" id="tool-fields">
    <!-- TOOL_FIELDS_START -->
                    <div class="col-12"><div class="card card-primary">
                      <div class="card-header"><h3 class="card-title">Freepik 1 Cookies</h3></div>
                      <div class="card-body">
                        <div class="form-group">
                          <label for="freepik1Url">URL</label>
                          <input type="text" class="form-control" id="freepik1Url" data-service="freepik1" placeholder="URL">
                          <small class="text-muted d-block mt-1">ID: <code>freepik1Url</code></small>
                        </div>
                        <div class="form-group">
                          <label for="freepik1Cookies">Cookies</label>
                          <input type="text" class="form-control" id="freepik1Cookies" data-service="freepik1" placeholder="json">
                          <small class="text-muted d-block mt-1">ID: <code>freepik1Cookies</code></small>
                        </div>
                      </div>
                      <div class="card-footer">
                        <button type="button" onclick="saveCookiesData('freepik1')" class="btn btn-primary">Save Freepik 1 Cookies</button>
                        <button type="button" onclick="clearCookiesField('freepik1Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
                        <div id="freepik1SuccessMessage" style="display:none;color:green;" class="mt-2">Freepik 1 Cookies saved successfully!</div>
                      </div>
                    </div></div>
                    <div class="col-12"><div class="card card-primary">
                      <div class="card-header"><h3 class="card-title">Freepik 2 Cookies</h3></div>
                      <div class="card-body">
                        <div class="form-group">
                          <label for="freepik2Url">URL</label>
                          <input type="text" class="form-control" id="freepik2Url" data-service="freepik2" placeholder="URL">
                          <small class="text-muted d-block mt-1">ID: <code>freepik2Url</code></small>
                        </div>
                        <div class="form-group">
                          <label for="freepik2Cookies">Cookies</label>
                          <input type="text" class="form-control" id="freepik2Cookies" data-service="freepik2" placeholder="json">
                          <small class="text-muted d-block mt-1">ID: <code>freepik2Cookies</code></small>
                        </div>
                      </div>
                      <div class="card-footer">
                        <button type="button" onclick="saveCookiesData('freepik2')" class="btn btn-primary">Save Freepik 2 Cookies</button>
                        <button type="button" onclick="clearCookiesField('freepik2Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
                        <div id="freepik2SuccessMessage" style="display:none;color:green;" class="mt-2">Freepik 2 Cookies saved successfully!</div>
                      </div>
                    </div></div>
                    <div class="col-12"><div class="card card-primary">
                      <div class="card-header"><h3 class="card-title">Freepik 3 Cookies</h3></div>
                      <div class="card-body">
                        <div class="form-group">
                          <label for="freepik3Url">URL</label>
                          <input type="text" class="form-control" id="freepik3Url" data-service="freepik3" placeholder="URL">
                          <small class="text-muted d-block mt-1">ID: <code>freepik3Url</code></small>
                        </div>
                        <div class="form-group">
                          <label for="freepik3Cookies">Cookies</label>
                          <input type="text" class="form-control" id="freepik3Cookies" data-service="freepik3" placeholder="json">
                          <small class="text-muted d-block mt-1">ID: <code>freepik3Cookies</code></small>
                        </div>
                      </div>
                      <div class="card-footer">
                        <button type="button" onclick="saveCookiesData('freepik3')" class="btn btn-primary">Save Freepik 3 Cookies</button>
                        <button type="button" onclick="clearCookiesField('freepik3Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
                        <div id="freepik3SuccessMessage" style="display:none;color:green;" class="mt-2">Freepik 3 Cookies saved successfully!</div>
                      </div>
                    </div></div>
                    <div class="col-12"><div class="card card-primary">
                      <div class="card-header"><h3 class="card-title">Freepik 4 Cookies</h3></div>
                      <div class="card-body">
                        <div class="form-group">
                          <label for="freepik4Url">URL</label>
                          <input type="text" class="form-control" id="freepik4Url" data-service="freepik4" placeholder="URL">
                          <small class="text-muted d-block mt-1">ID: <code>freepik4Url</code></small>
                        </div>
                        <div class="form-group">
                          <label for="freepik4Cookies">Cookies</label>
                          <input type="text" class="form-control" id="freepik4Cookies" data-service="freepik4" placeholder="json">
                          <small class="text-muted d-block mt-1">ID: <code>freepik4Cookies</code></small>
                        </div>
                      </div>
                      <div class="card-footer">
                        <button type="button" onclick="saveCookiesData('freepik4')" class="btn btn-primary">Save Freepik 4 Cookies</button>
                        <button type="button" onclick="clearCookiesField('freepik4Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
                        <div id="freepik4SuccessMessage" style="display:none;color:green;" class="mt-2">Freepik 4 Cookies saved successfully!</div>
                      </div>
                    </div></div>
                    <div class="col-12"><div class="card card-primary">
                      <div class="card-header"><h3 class="card-title">Freepik 5 Cookies</h3></div>
                      <div class="card-body">
                        <div class="form-group">
                          <label for="freepik5Url">URL</label>
                          <input type="text" class="form-control" id="freepik5Url" data-service="freepik5" placeholder="URL">
                          <small class="text-muted d-block mt-1">ID: <code>freepik5Url</code></small>
                        </div>
                        <div class="form-group">
                          <label for="freepik5Cookies">Cookies</label>
                          <input type="text" class="form-control" id="freepik5Cookies" data-service="freepik5" placeholder="json">
                          <small class="text-muted d-block mt-1">ID: <code>freepik5Cookies</code></small>
                        </div>
                      </div>
                      <div class="card-footer">
                        <button type="button" onclick="saveCookiesData('freepik5')" class="btn btn-primary">Save Freepik 5 Cookies</button>
                        <button type="button" onclick="clearCookiesField('freepik5Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
                        <div id="freepik5SuccessMessage" style="display:none;color:green;" class="mt-2">Freepik 5 Cookies saved successfully!</div>
                      </div>
                    </div></div>
    <div class="col-12"><div class="card card-primary">
      <div class="card-header"><h3 class="card-title"><?= htmlspecialchars($this_tool_title) ?> Cookies</h3></div>
      <div class="card-body">
        <div class="form-group">
          <label for="<?= htmlspecialchars($this_tool_title) ?>Url">URL</label>
          <input type="text" class="form-control" id="<?= htmlspecialchars($this_tool_title) ?>Url" data-service="<?= htmlspecialchars($this_tool_title) ?>" placeholder="URL">
          <small class="text-muted d-block mt-1">ID: <code><?= htmlspecialchars($this_tool_title) ?>Url</code></small>
        </div>
        <div class="form-group">
          <label for="<?= htmlspecialchars($this_tool_title) ?>Cookies">Cookies</label>
          <input type="text" class="form-control" id="<?= htmlspecialchars($this_tool_title) ?>Cookies" data-service="<?= htmlspecialchars($this_tool_title) ?>" placeholder="json">
          <small class="text-muted d-block mt-1">ID: <code><?= htmlspecialchars($this_tool_title) ?>Cookies</code></small>
        </div>
      </div>
      <div class="card-footer">
        <button type="button" onclick="saveCookiesData('<?= htmlspecialchars($this_tool_title) ?>')" class="btn btn-primary">Save <?= htmlspecialchars($this_tool_title) ?> Cookies</button>
        <button type="button" onclick="clearCookiesField('<?= htmlspecialchars($this_tool_title) ?>Cookies')" class="btn btn-outline-secondary ml-2">Clear Cookies</button>
        <div id="<?= htmlspecialchars($this_tool_title) ?>SuccessMessage" style="display:none;color:green;" class="mt-2"><?= htmlspecialchars($this_tool_title) ?> Cookies saved successfully!</div>
      </div>
    </div></div>
    <!-- TOOL_FIELDS_END -->
  </div></div></section>
</div>

<footer class="main-footer">
    <div class="p-2 bg-primary text-white text-center mb-2 rounded shadow-sm">
        <h5 class="m-0">🚀 Premium Tools & Subscriptions at the Lowest Rates! 💰</h5>
        <small>Fuel your SEO and marketing needs with our most affordable plans.</small>
        
        <div class="mt-2">
            <a href="https://telegram.me/DigiSandesh" target="_blank" class="btn btn-warning btn-sm font-weight-bold">
                <i class="fab fa-telegram-plane mr-1"></i> Get Access Here!
            </a>
        </div>
        </div>
    <div class="text-center mt-1">
        <div><i class="fas fa-code"></i> Developer — <strong>Sandesh Kushwaha</strong></div>
        <small>
            <a href="http://sandeshkushwaha.com" target="_blank" class="text-muted">SandeshKushwaha.com</a>
        </small>
    </div>
    </footer>

</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/select2/js/select2.full.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/pages/custom.js"></script>
<script>
function clearCookiesField(inputId){var el=document.getElementById(inputId); if(el){el.value=''; el.focus();}}
</script>
</body></html>