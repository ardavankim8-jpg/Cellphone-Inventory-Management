<?php
// ============================================
// index.php — Dashboard + Inventory List
// ============================================
session_start();
require_once 'db.php';
requireLogin();

// Stats
$stats = [];
$stats['total_phones']   = $pdo->query("SELECT COUNT(*) FROM cellphones")->fetchColumn();
$stats['total_units']    = $pdo->query("SELECT COALESCE(SUM(quantity),0) FROM cellphones")->fetchColumn();
$stats['total_value']    = $pdo->query("SELECT COALESCE(SUM(quantity*price),0) FROM cellphones")->fetchColumn();
$stats['low_stock']      = $pdo->query("SELECT COUNT(*) FROM cellphones WHERE quantity <= low_stock_threshold")->fetchColumn();
$stats['brands']         = $pdo->query("SELECT COUNT(*) FROM brands")->fetchColumn();

// Search & Filter
$search   = sanitize($_GET['search'] ?? '');
$brand_f  = (int)($_GET['brand'] ?? 0);
$status_f = sanitize($_GET['status'] ?? '');
$sort     = sanitize($_GET['sort'] ?? 'id');
$order    = ($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 10;

$allowed_sorts = ['id','model_name','brand','price','quantity','status','updated_at'];
if (!in_array($sort, $allowed_sorts)) $sort = 'id';

$where = "WHERE 1=1";
$params = [];
if ($search) {
    $where .= " AND (c.model_name LIKE ? OR c.sku LIKE ? OR b.name LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like]);
}
if ($brand_f)  { $where .= " AND c.brand_id = ?";  $params[] = $brand_f; }
if ($status_f) { $where .= " AND c.status = ?";    $params[] = $status_f; }

$sortCol = $sort === 'brand' ? 'b.name' : "c.$sort";
$totalQ  = $pdo->prepare("SELECT COUNT(*) FROM cellphones c JOIN brands b ON c.brand_id=b.id JOIN categories cat ON c.category_id=cat.id $where");
$totalQ->execute($params);
$total = $totalQ->fetchColumn();
$pages = max(1, ceil($total / $perPage));
$offset = ($page - 1) * $perPage;

$sql = "SELECT c.*, b.name AS brand, cat.name AS category
        FROM cellphones c
        JOIN brands b ON c.brand_id=b.id
        JOIN categories cat ON c.category_id=cat.id
        $where
        ORDER BY $sortCol $order
        LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$phones = $stmt->fetchAll();

$brands = $pdo->query("SELECT * FROM brands ORDER BY name")->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — CellTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --bg: #0a0f1e;
  --surface: #111827;
  --surface2: #1a2236;
  --surface3: #243049;
  --accent: #00e5ff;
  --accent2: #7c3aed;
  --accent3: #f59e0b;
  --text: #e2e8f0;
  --muted: #64748b;
  --border: #1e293b;
  --danger: #ef4444;
  --success: #10b981;
  --warning: #f59e0b;
  --radius: 12px;
}
* { margin:0; padding:0; box-sizing:border-box; }
html, body { height:100%; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  display: flex;
  min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
  width: 240px;
  min-width: 240px;
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
}
.sidebar-brand {
  padding: 1.5rem 1.25rem;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 0.75rem;
}
.sidebar-brand-icon {
  width: 38px; height: 38px;
  background: linear-gradient(135deg, var(--accent2), var(--accent));
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1rem;
}
.sidebar-brand h2 {
  font-family: 'Syne', sans-serif;
  font-size: 1.2rem;
  font-weight: 800;
  background: linear-gradient(135deg, #fff, var(--accent));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.sidebar-nav { padding: 1rem 0.75rem; flex: 1; }
.nav-label {
  font-size: 0.7rem;
  color: var(--muted);
  font-weight: 600;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 0.5rem 0.5rem 0.25rem;
  margin-top: 0.75rem;
}
.nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.65rem 0.75rem;
  border-radius: 8px;
  color: var(--muted);
  text-decoration: none;
  font-size: 0.9rem;
  transition: all 0.15s;
  margin-bottom: 2px;
}
.nav-item:hover { background: var(--surface2); color: var(--text); }
.nav-item.active { background: rgba(0,229,255,0.1); color: var(--accent); }
.nav-item i { width: 18px; text-align: center; }
.sidebar-user {
  padding: 1rem 1.25rem;
  border-top: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 0.75rem;
}
.user-avatar {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, var(--accent2), var(--accent));
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700;
  font-size: 0.9rem;
}
.user-info { flex:1; min-width:0; }
.user-name { font-size: 0.875rem; font-weight: 600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.user-role { font-size: 0.75rem; color: var(--muted); text-transform:capitalize; }
.logout-btn {
  color: var(--muted);
  text-decoration: none;
  font-size: 0.85rem;
  transition: color 0.15s;
}
.logout-btn:hover { color: var(--danger); }

/* MAIN */
.main { flex: 1; overflow-x: hidden; }
.topbar {
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  padding: 1rem 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 100;
}
.topbar-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; }
.topbar-subtitle { font-size: 0.8rem; color: var(--muted); }
.btn {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.55rem 1rem;
  border-radius: 8px;
  font-size: 0.875rem;
  font-family: 'DM Sans', sans-serif;
  font-weight: 500;
  border: none;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.15s;
}
.btn-primary { background: linear-gradient(135deg, var(--accent2), var(--accent)); color: #fff; }
.btn-primary:hover { opacity: 0.9; }
.btn-danger { background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
.btn-danger:hover { background: rgba(239,68,68,0.25); }
.btn-edit { background: rgba(245,158,11,0.15); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3); }
.btn-edit:hover { background: rgba(245,158,11,0.25); }
.btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8rem; }
.btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
.btn-outline:hover { border-color: var(--accent); color: var(--accent); }

/* PAGE CONTENT */
.page-content { padding: 1.5rem; }

/* STATS */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}
.stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.25rem;
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  transition: border-color 0.2s;
}
.stat-card:hover { border-color: var(--accent); }
.stat-icon {
  width: 44px; height: 44px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}
.stat-icon.blue  { background: rgba(0,229,255,0.1); color: var(--accent); }
.stat-icon.purple{ background: rgba(124,58,237,0.1); color: #a78bfa; }
.stat-icon.amber { background: rgba(245,158,11,0.1); color: var(--warning); }
.stat-icon.red   { background: rgba(239,68,68,0.1);  color: #f87171; }
.stat-icon.green { background: rgba(16,185,129,0.1); color: var(--success); }
.stat-num {
  font-family: 'Syne', sans-serif;
  font-size: 1.5rem;
  font-weight: 800;
  line-height: 1;
}
.stat-label { font-size: 0.8rem; color: var(--muted); margin-top: 0.2rem; }

/* FILTER BAR */
.filter-bar {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1rem 1.25rem;
  margin-bottom: 1.25rem;
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
  align-items: flex-end;
}
.filter-group { display: flex; flex-direction: column; gap: 0.3rem; }
.filter-group label { font-size: 0.75rem; color: var(--muted); font-weight: 500; }
.filter-group input,
.filter-group select {
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 0.5rem 0.75rem;
  color: var(--text);
  font-size: 0.875rem;
  font-family: 'DM Sans', sans-serif;
  outline: none;
  transition: border-color 0.2s;
}
.filter-group input:focus,
.filter-group select:focus { border-color: var(--accent); }
.filter-group input { min-width: 220px; }
.filter-group select { min-width: 140px; }

/* TABLE */
.table-wrap {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
}
.table-header {
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.table-title { font-family: 'Syne', sans-serif; font-weight: 700; }
.table-count { font-size: 0.8rem; color: var(--muted); }
table { width: 100%; border-collapse: collapse; }
thead th {
  background: var(--surface2);
  padding: 0.75rem 1rem;
  text-align: left;
  font-size: 0.78rem;
  color: var(--muted);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  white-space: nowrap;
}
thead th a { color: var(--muted); text-decoration: none; display: flex; align-items: center; gap: 0.25rem; }
thead th a:hover { color: var(--accent); }
tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: var(--surface2); }
td { padding: 0.75rem 1rem; font-size: 0.875rem; vertical-align: middle; }
.model-name { font-weight: 600; color: var(--text); }
.sku { font-size: 0.75rem; color: var(--muted); font-family: monospace; }
.badge {
  display: inline-flex;
  align-items: center;
  padding: 0.2rem 0.6rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
}
.badge-active    { background: rgba(16,185,129,0.1); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.3); }
.badge-disc      { background: rgba(100,116,139,0.1); color: var(--muted); border: 1px solid var(--border); }
.badge-oos       { background: rgba(239,68,68,0.1); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
.badge-low       { background: rgba(245,158,11,0.1); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3); }
.price { font-weight: 600; color: var(--success); font-family: 'Syne', sans-serif; }
.qty  { font-weight: 700; font-family: 'Syne', sans-serif; }
.qty.low { color: var(--warning); }
.qty.ok  { color: var(--success); }
.qty.zero { color: var(--danger); }
.actions { display: flex; gap: 0.4rem; }

/* PAGINATION */
.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  padding: 1rem;
  border-top: 1px solid var(--border);
}
.page-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px; height: 34px;
  border-radius: 8px;
  background: var(--surface2);
  border: 1px solid var(--border);
  color: var(--text);
  text-decoration: none;
  font-size: 0.875rem;
  transition: all 0.15s;
}
.page-link:hover { border-color: var(--accent); color: var(--accent); }
.page-link.active { background: rgba(0,229,255,0.1); border-color: var(--accent); color: var(--accent); font-weight: 700; }

/* ALERT */
.alert {
  padding: 0.8rem 1rem;
  border-radius: 10px;
  margin-bottom: 1rem;
  font-size: 0.9rem;
  display: flex; align-items: center; gap: 0.5rem;
}
.alert-success { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7; }
.alert-danger  { background: rgba(239,68,68,0.1);  border: 1px solid rgba(239,68,68,0.3);  color: #fca5a5; }

/* EMPTY */
.empty-state { text-align: center; padding: 3rem 1rem; color: var(--muted); }
.empty-state i { font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.4; display: block; }

@media (max-width: 900px) {
  .sidebar { display: none; }
  .filter-bar { flex-direction: column; }
  .filter-group input, .filter-group select { min-width: unset; width: 100%; }
  .stats-grid { grid-template-columns: 1fr 1fr; }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="fas fa-mobile-alt"></i></div>
    <h2>CellTrack</h2>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Main</div>
    <a href="index.php" class="nav-item active"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="create.php" class="nav-item"><i class="fas fa-plus-circle"></i> Add Phone</a>

    <div class="nav-label">Inventory</div>
    <a href="index.php?status=active" class="nav-item"><i class="fas fa-check-circle"></i> Active Stock</a>
    <a href="index.php?status=out_of_stock" class="nav-item"><i class="fas fa-exclamation-triangle"></i> Out of Stock</a>
    <?php $lowQ = $pdo->query("SELECT COUNT(*) FROM cellphones WHERE quantity <= low_stock_threshold AND quantity > 0")->fetchColumn(); ?>
    <a href="index.php?low_stock=1" class="nav-item">
      <i class="fas fa-bell"></i> Low Stock
      <?php if ($lowQ > 0): ?>
        <span style="margin-left:auto;background:var(--warning);color:#000;border-radius:20px;padding:0.1rem 0.5rem;font-size:0.7rem;font-weight:700;"><?= $lowQ ?></span>
      <?php endif; ?>
    </a>

    <?php if (isAdmin()): ?>
    <div class="nav-label">Admin</div>
    <a href="?admin=users" class="nav-item"><i class="fas fa-users"></i> Users</a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($_SESSION['full_name'], 0, 1)) ?></div>
    <div class="user-info">
      <div class="user-name"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
      <div class="user-role"><?= $_SESSION['role'] ?></div>
    </div>
    <a href="logout.php" class="logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
  </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main">
  <div class="topbar">
    <div>
      <div class="topbar-title">Inventory Dashboard</div>
      <div class="topbar-subtitle"><?= date('l, F j, Y') ?></div>
    </div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Phone</a>
  </div>

  <div class="page-content">

    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>">
        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-mobile-alt"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['total_phones']) ?></div>
          <div class="stat-label">Phone Models</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-boxes"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['total_units']) ?></div>
          <div class="stat-label">Total Units</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-peso-sign"></i></div>
        <div>
          <div class="stat-num">₱<?= number_format($stats['total_value'], 0) ?></div>
          <div class="stat-label">Stock Value</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['low_stock']) ?></div>
          <div class="stat-label">Low Stock</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber"><i class="fas fa-tags"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['brands']) ?></div>
          <div class="stat-label">Brands</div>
        </div>
      </div>
    </div>

    <!-- FILTERS -->
    <form method="GET" class="filter-bar">
      <div class="filter-group">
        <label><i class="fas fa-search"></i> Search</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Model, SKU, brand...">
      </div>
      <div class="filter-group">
        <label>Brand</label>
        <select name="brand">
          <option value="">All Brands</option>
          <?php foreach ($brands as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $brand_f == $b['id'] ? 'selected' : '' ?>><?= htmlspecialchars($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label>Status</label>
        <select name="status">
          <option value="">All Status</option>
          <option value="active" <?= $status_f === 'active' ? 'selected' : '' ?>>Active</option>
          <option value="out_of_stock" <?= $status_f === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
          <option value="discontinued" <?= $status_f === 'discontinued' ? 'selected' : '' ?>>Discontinued</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
      <a href="index.php" class="btn btn-outline"><i class="fas fa-times"></i> Clear</a>
    </form>

    <!-- TABLE -->
    <div class="table-wrap">
      <div class="table-header">
        <div>
          <span class="table-title">Inventory</span>
          <span class="table-count"> &mdash; <?= number_format($total) ?> record<?= $total != 1 ? 's' : '' ?></span>
        </div>
      </div>
      <?php if (empty($phones)): ?>
        <div class="empty-state">
          <i class="fas fa-mobile-alt"></i>
          <p>No phones found matching your criteria.</p>
          <a href="create.php" class="btn btn-primary" style="margin-top:1rem;display:inline-flex;">
            <i class="fas fa-plus"></i> Add First Phone
          </a>
        </div>
      <?php else: ?>
      <div style="overflow-x:auto;">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th><a href="?sort=model_name&order=<?= $order === 'ASC' ? 'DESC' : 'ASC' ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>">Model <i class="fas fa-sort fa-xs"></i></a></th>
            <th><a href="?sort=brand&order=<?= $order === 'ASC' ? 'DESC' : 'ASC' ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>">Brand <i class="fas fa-sort fa-xs"></i></a></th>
            <th>Category</th>
            <th>Storage/RAM</th>
            <th><a href="?sort=price&order=<?= $order === 'ASC' ? 'DESC' : 'ASC' ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>">Price <i class="fas fa-sort fa-xs"></i></a></th>
            <th><a href="?sort=quantity&order=<?= $order === 'ASC' ? 'DESC' : 'ASC' ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>">Qty <i class="fas fa-sort fa-xs"></i></a></th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($phones as $i => $p): ?>
          <tr>
            <td><?= $offset + $i + 1 ?></td>
            <td>
              <div class="model-name"><?= htmlspecialchars($p['model_name']) ?></div>
              <div class="sku"><?= htmlspecialchars($p['sku']) ?></div>
            </td>
            <td><?= htmlspecialchars($p['brand']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td><?= htmlspecialchars($p['storage']) ?> / <?= htmlspecialchars($p['ram']) ?></td>
            <td class="price">₱<?= number_format($p['price'], 2) ?></td>
            <td>
              <?php
                $qty = (int)$p['quantity'];
                $cls = $qty === 0 ? 'zero' : ($qty <= $p['low_stock_threshold'] ? 'low' : 'ok');
              ?>
              <span class="qty <?= $cls ?>"><?= $qty ?></span>
              <?php if ($qty > 0 && $qty <= $p['low_stock_threshold']): ?>
                <span class="badge badge-low" style="margin-left:0.25rem;">Low</span>
              <?php endif; ?>
            </td>
            <td>
              <?php
                $badges = [
                  'active'       => ['badge-active', 'Active'],
                  'discontinued' => ['badge-disc',   'Discontinued'],
                  'out_of_stock' => ['badge-oos',    'Out of Stock'],
                ];
                [$bc, $bl] = $badges[$p['status']] ?? ['badge-disc', $p['status']];
              ?>
              <span class="badge <?= $bc ?>"><?= $bl ?></span>
            </td>
            <td>
              <div class="actions">
                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-edit btn-sm"><i class="fas fa-edit"></i></a>
                <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete <?= htmlspecialchars(addslashes($p['model_name'])) ?>? This cannot be undone.')">
                   <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>

      <!-- PAGINATION -->
      <?php if ($pages > 1): ?>
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="page-link"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>
        <?php for ($i = max(1,$page-2); $i <= min($pages,$page+2); $i++): ?>
          <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
          <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&brand=<?= $brand_f ?>&status=<?= $status_f ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="page-link"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php endif; ?>
    </div>

  </div>
</main>
</body>
</html>