<?php
// ============================================
// delete.php — Delete Cellphone
// ============================================
session_start();
require_once 'db.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("
    SELECT c.*, b.name AS brand, cat.name AS category
    FROM cellphones c
    JOIN brands b ON c.brand_id = b.id
    JOIN categories cat ON c.category_id = cat.id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$phone = $stmt->fetch();

if (!$phone) {
    setFlash('danger', 'Phone not found.');
    header('Location: index.php');
    exit;
}

// Handle confirmed deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        // Transactions are CASCADE deleted due to FK
        $del = $pdo->prepare("DELETE FROM cellphones WHERE id = ?");
        $del->execute([$id]);
        setFlash('success', "🗑️ '{$phone['model_name']}' has been deleted.");
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Could not delete: ' . $e->getMessage();
    }
}

// Transaction count
$txCount = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE cellphone_id = ?");
$txCount->execute([$id]);
$txCount = $txCount->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Phone — CellTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --bg:#0a0f1e; --surface:#111827; --surface2:#1a2236;
  --accent:#00e5ff; --accent2:#7c3aed; --text:#e2e8f0; --muted:#64748b;
  --border:#1e293b; --danger:#ef4444; --success:#10b981; --warning:#f59e0b;
  --radius:12px;
}
* { margin:0; padding:0; box-sizing:border-box; }
body {
  font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text);
  min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem;
}
.card {
  background:var(--surface); border:1px solid var(--border); border-radius:20px;
  max-width:520px; width:100%; overflow:hidden;
  animation:slideUp 0.3s ease;
}
@keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:none} }
.card-danger-header {
  background:linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05));
  border-bottom:1px solid rgba(239,68,68,0.2);
  padding:2rem;
  text-align:center;
}
.danger-icon {
  width:64px; height:64px;
  background:rgba(239,68,68,0.15); border:2px solid rgba(239,68,68,0.3);
  border-radius:50%; display:inline-flex; align-items:center; justify-content:center;
  font-size:1.75rem; color:#f87171; margin-bottom:1rem;
  animation:pulse 2s ease infinite;
}
@keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,0.3)} 50%{box-shadow:0 0 0 12px rgba(239,68,68,0)} }
.card-danger-header h2 { font-family:'Syne',sans-serif; font-size:1.3rem; font-weight:800; color:#f87171; }
.card-danger-header p { color:var(--muted); margin-top:0.25rem; font-size:0.9rem; }
.card-body { padding:1.5rem 2rem; }
.phone-info {
  background:var(--surface2); border:1px solid var(--border); border-radius:10px;
  padding:1.25rem; margin-bottom:1.25rem;
}
.phone-info-row { display:flex; justify-content:space-between; padding:0.35rem 0; font-size:0.875rem; }
.phone-info-row + .phone-info-row { border-top:1px solid var(--border); }
.info-label { color:var(--muted); }
.info-val { font-weight:600; }
.warning-box {
  background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.2);
  border-radius:10px; padding:1rem; margin-bottom:1.5rem; font-size:0.875rem;
  color:#fca5a5;
}
.warning-box strong { color:#f87171; }
.warning-box ul { margin-top:0.5rem; padding-left:1.25rem; }
.warning-box li { margin-bottom:0.25rem; }
.actions { display:flex; gap:0.75rem; }
.btn {
  flex:1; display:inline-flex; align-items:center; justify-content:center; gap:0.4rem;
  padding:0.75rem; border-radius:10px; font-size:0.9rem; font-family:'DM Sans',sans-serif;
  font-weight:600; border:none; cursor:pointer; text-decoration:none; transition:all 0.15s;
}
.btn-cancel { background:var(--surface2); border:1px solid var(--border); color:var(--text); }
.btn-cancel:hover { border-color:var(--accent); color:var(--accent); }
.btn-delete { background:linear-gradient(135deg,#b91c1c,#ef4444); color:#fff; }
.btn-delete:hover { opacity:0.9; transform:translateY(-1px); }
.alert-error { background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; padding:0.8rem 1rem; border-radius:10px; margin-bottom:1rem; font-size:0.9rem; }
</style>
</head>
<body>
<div class="card">
  <div class="card-danger-header">
    <div class="danger-icon"><i class="fas fa-trash-alt"></i></div>
    <h2>Delete Phone</h2>
    <p>This action cannot be undone</p>
  </div>

  <div class="card-body">
    <?php if (isset($error)): ?>
      <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="phone-info">
      <div class="phone-info-row">
        <span class="info-label">Model</span>
        <span class="info-val"><?= htmlspecialchars($phone['model_name']) ?></span>
      </div>
      <div class="phone-info-row">
        <span class="info-label">Brand</span>
        <span class="info-val"><?= htmlspecialchars($phone['brand']) ?></span>
      </div>
      <div class="phone-info-row">
        <span class="info-label">SKU</span>
        <span class="info-val" style="font-family:monospace;font-size:0.85rem;"><?= htmlspecialchars($phone['sku']) ?></span>
      </div>
      <div class="phone-info-row">
        <span class="info-label">Stock</span>
        <span class="info-val" style="color:<?= (int)$phone['quantity'] === 0 ? 'var(--danger)' : 'var(--success)' ?>">
          <?= (int)$phone['quantity'] ?> unit<?= $phone['quantity'] != 1 ? 's' : '' ?>
        </span>
      </div>
      <div class="phone-info-row">
        <span class="info-label">Value</span>
        <span class="info-val">₱<?= number_format($phone['quantity'] * $phone['price'], 2) ?></span>
      </div>
    </div>

    <div class="warning-box">
      <strong><i class="fas fa-exclamation-triangle"></i> Warning — Permanent Deletion</strong>
      <ul>
        <li>All inventory data for this phone will be removed</li>
        <li><?= $txCount ?> transaction record<?= $txCount != 1 ? 's' : '' ?> will also be deleted</li>
        <?php if ((int)$phone['quantity'] > 0): ?>
          <li style="color:#fbbf24;">⚠ This phone has <?= (int)$phone['quantity'] ?> units worth ₱<?= number_format($phone['quantity'] * $phone['price'], 2) ?> still in stock</li>
        <?php endif; ?>
      </ul>
    </div>

    <form method="POST">
      <div class="actions">
        <a href="<?= isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'index.php' ?>" class="btn btn-cancel">
          <i class="fas fa-times"></i> Cancel
        </a>
        <button type="submit" name="confirm_delete" class="btn btn-delete">
          <i class="fas fa-trash-alt"></i> Yes, Delete
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>