<?php
// ============================================
// edit.php — Edit Cellphone
// ============================================
session_start();
require_once 'db.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$phone = $pdo->prepare("SELECT * FROM cellphones WHERE id = ?");
$phone->execute([$id]);
$phone = $phone->fetch();
if (!$phone) { setFlash('danger', 'Phone not found.'); header('Location: index.php'); exit; }

$brands     = $pdo->query("SELECT * FROM brands ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$suppliers  = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model_name  = sanitize($_POST['model_name'] ?? '');
    $brand_id    = (int)($_POST['brand_id'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $supplier_id = (int)($_POST['supplier_id'] ?? 0) ?: null;
    $sku         = strtoupper(sanitize($_POST['sku'] ?? ''));
    $color       = sanitize($_POST['color'] ?? '');
    $storage     = sanitize($_POST['storage'] ?? '');
    $ram         = sanitize($_POST['ram'] ?? '');
    $battery     = sanitize($_POST['battery'] ?? '');
    $display     = sanitize($_POST['display'] ?? '');
    $os          = sanitize($_POST['os'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $cost_price  = (float)($_POST['cost_price'] ?? 0);
    $new_qty     = (int)($_POST['quantity'] ?? 0);
    $threshold   = (int)($_POST['low_stock_threshold'] ?? 5);
    $status      = sanitize($_POST['status'] ?? 'active');
    $description = sanitize($_POST['description'] ?? '');
    $qty_note    = sanitize($_POST['qty_note'] ?? '');

    if (empty($model_name)) $errors[] = 'Model name is required.';
    if (!$brand_id)         $errors[] = 'Please select a brand.';
    if (!$category_id)      $errors[] = 'Please select a category.';
    if (empty($sku))        $errors[] = 'SKU is required.';
    if ($price <= 0)        $errors[] = 'Price must be greater than 0.';
    if ($new_qty < 0)       $errors[] = 'Quantity cannot be negative.';

    if (empty($errors)) {
        try {
            // Check SKU conflict (exclude self)
            $chk = $pdo->prepare("SELECT id FROM cellphones WHERE sku = ? AND id != ?");
            $chk->execute([$sku, $id]);
            if ($chk->fetch()) {
                $errors[] = "SKU '$sku' already exists on another record.";
            } else {
                $old_qty = (int)$phone['quantity'];
                $diff = $new_qty - $old_qty;

                $pdo->prepare("
                    UPDATE cellphones SET
                    model_name=?, brand_id=?, category_id=?, supplier_id=?, sku=?, color=?,
                    storage=?, ram=?, battery=?, display=?, os=?, price=?, cost_price=?,
                    quantity=?, low_stock_threshold=?, status=?, description=?
                    WHERE id=?
                ")->execute([
                    $model_name, $brand_id, $category_id, $supplier_id, $sku, $color,
                    $storage, $ram, $battery, $display, $os, $price, $cost_price,
                    $new_qty, $threshold, $status, $description, $id
                ]);

                // Log quantity change
                if ($diff !== 0) {
                    $type = $diff > 0 ? 'restock' : 'adjustment';
                    $log = $pdo->prepare("INSERT INTO transactions (cellphone_id, user_id, type, quantity, unit_price, total_amount, notes) VALUES (?,?,?,?,?,?,?)");
                    $log->execute([$id, $_SESSION['user_id'], $type, abs($diff), $cost_price, abs($diff) * $cost_price, $qty_note ?: 'Edit update']);
                }

                setFlash('success', "✅ '$model_name' updated successfully!");
                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    // Fill phone with POST values for re-display
    $phone = array_merge($phone, $_POST);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Phone — CellTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --bg:#0a0f1e; --surface:#111827; --surface2:#1a2236; --surface3:#243049;
  --accent:#00e5ff; --accent2:#7c3aed; --text:#e2e8f0; --muted:#64748b;
  --border:#1e293b; --danger:#ef4444; --success:#10b981; --warning:#f59e0b;
  --radius:12px;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }
.topbar {
  background:var(--surface); border-bottom:1px solid var(--border);
  padding:1rem 1.5rem; display:flex; align-items:center; justify-content:space-between;
  position:sticky; top:0; z-index:100;
}
.topbar-left { display:flex; align-items:center; gap:1rem; }
.back-btn {
  display:inline-flex; align-items:center; gap:0.4rem;
  padding:0.45rem 0.9rem; border-radius:8px;
  background:var(--surface2); border:1px solid var(--border);
  color:var(--muted); text-decoration:none; font-size:0.875rem; transition:all 0.15s;
}
.back-btn:hover { color:var(--text); border-color:var(--accent); }
.topbar-title { font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:700; }
.phone-badge {
  background:rgba(0,229,255,0.1); color:var(--accent); border:1px solid rgba(0,229,255,0.2);
  border-radius:20px; padding:0.25rem 0.75rem; font-size:0.8rem; font-weight:600;
}
.page-content { max-width:900px; margin:0 auto; padding:2rem 1.5rem; }
.section-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); margin-bottom:1.25rem; overflow:hidden; }
.section-head { padding:1rem 1.25rem; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:0.75rem; }
.section-icon { width:34px; height:34px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:0.9rem; }
.section-icon.blue  { background:rgba(0,229,255,0.1); color:var(--accent); }
.section-icon.purple{ background:rgba(124,58,237,0.1); color:#a78bfa; }
.section-icon.amber { background:rgba(245,158,11,0.1); color:var(--warning); }
.section-icon.green { background:rgba(16,185,129,0.1); color:var(--success); }
.section-title { font-family:'Syne',sans-serif; font-weight:700; font-size:0.95rem; }
.section-body { padding:1.25rem; }
.form-grid  { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
.form-grid-3{ display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; }
.form-group { display:flex; flex-direction:column; gap:0.35rem; }
.form-group.full { grid-column:1/-1; }
label { font-size:0.8rem; color:var(--muted); font-weight:500; }
.required { color:var(--danger); }
input, select, textarea {
  background:var(--surface2); border:1px solid var(--border);
  border-radius:8px; padding:0.65rem 0.85rem;
  color:var(--text); font-size:0.9rem; font-family:'DM Sans',sans-serif;
  outline:none; transition:border-color 0.2s, box-shadow 0.2s; width:100%;
}
input:focus, select:focus, textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(0,229,255,0.08); }
textarea { resize:vertical; min-height:90px; }
.input-prefix { position:relative; }
.input-prefix span { position:absolute; left:10px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:0.85rem; }
.input-prefix input { padding-left:1.75rem; }
.qty-diff {
  background:var(--surface2); border:1px solid var(--border); border-radius:8px;
  padding:0.75rem 1rem; margin-top:0.75rem; font-size:0.875rem;
}
.qty-diff strong { color:var(--accent); font-family:'Syne',sans-serif; }
.alert { padding:0.8rem 1rem; border-radius:10px; margin-bottom:1rem; font-size:0.9rem; display:flex; align-items:flex-start; gap:0.5rem; }
.alert-danger { background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; }
.form-actions { display:flex; gap:0.75rem; justify-content:space-between; padding:1.25rem; border-top:1px solid var(--border); }
.form-actions-right { display:flex; gap:0.75rem; }
.btn { display:inline-flex; align-items:center; gap:0.4rem; padding:0.65rem 1.25rem; border-radius:8px; font-size:0.9rem; font-family:'DM Sans',sans-serif; font-weight:500; border:none; cursor:pointer; text-decoration:none; transition:all 0.15s; }
.btn-primary { background:linear-gradient(135deg,var(--accent2),var(--accent)); color:#fff; }
.btn-primary:hover { opacity:0.9; transform:translateY(-1px); }
.btn-danger { background:rgba(239,68,68,0.15); color:#fca5a5; border:1px solid rgba(239,68,68,0.3); }
.btn-danger:hover { background:rgba(239,68,68,0.25); }
.btn-outline { background:transparent; border:1px solid var(--border); color:var(--text); }
.btn-outline:hover { border-color:var(--accent); color:var(--accent); }
@media(max-width:640px) { .form-grid, .form-grid-3 { grid-template-columns:1fr; } }
</style>
</head>
<body>
<div class="topbar">
  <div class="topbar-left">
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    <span class="topbar-title">Edit Phone</span>
    <span class="phone-badge"><?= htmlspecialchars($phone['model_name']) ?></span>
  </div>
  <span style="font-size:0.8rem;color:var(--muted);">ID #<?= $id ?></span>
</div>

<div class="page-content">

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle" style="margin-top:2px;"></i>
      <div><?php foreach ($errors as $e) echo "<div>$e</div>"; ?></div>
    </div>
  <?php endif; ?>

  <form method="POST">

    <!-- Basic Info -->
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon blue"><i class="fas fa-mobile-alt"></i></div>
        <span class="section-title">Basic Information</span>
      </div>
      <div class="section-body">
        <div class="form-grid">
          <div class="form-group full">
            <label>Model Name <span class="required">*</span></label>
            <input type="text" name="model_name" value="<?= htmlspecialchars($phone['model_name']) ?>" required>
          </div>
          <div class="form-group">
            <label>Brand <span class="required">*</span></label>
            <select name="brand_id" required>
              <option value="">— Select Brand —</option>
              <?php foreach ($brands as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $phone['brand_id'] == $b['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($b['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Category <span class="required">*</span></label>
            <select name="category_id" required>
              <option value="">— Select Category —</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $phone['category_id'] == $c['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Supplier</label>
            <select name="supplier_id">
              <option value="">— None —</option>
              <?php foreach ($suppliers as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $phone['supplier_id'] == $s['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($s['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>SKU <span class="required">*</span></label>
            <input type="text" name="sku" value="<?= htmlspecialchars($phone['sku']) ?>" required style="text-transform:uppercase;">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status">
              <option value="active"       <?= $phone['status'] === 'active'       ? 'selected' : '' ?>>Active</option>
              <option value="discontinued" <?= $phone['status'] === 'discontinued' ? 'selected' : '' ?>>Discontinued</option>
              <option value="out_of_stock" <?= $phone['status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Specs -->
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon purple"><i class="fas fa-microchip"></i></div>
        <span class="section-title">Specifications</span>
      </div>
      <div class="section-body">
        <div class="form-grid-3">
          <div class="form-group">
            <label>Color</label>
            <input type="text" name="color" value="<?= htmlspecialchars($phone['color']) ?>">
          </div>
          <div class="form-group">
            <label>Storage</label>
            <input type="text" name="storage" value="<?= htmlspecialchars($phone['storage']) ?>">
          </div>
          <div class="form-group">
            <label>RAM</label>
            <input type="text" name="ram" value="<?= htmlspecialchars($phone['ram']) ?>">
          </div>
          <div class="form-group">
            <label>Battery</label>
            <input type="text" name="battery" value="<?= htmlspecialchars($phone['battery']) ?>">
          </div>
          <div class="form-group">
            <label>Display</label>
            <input type="text" name="display" value="<?= htmlspecialchars($phone['display']) ?>">
          </div>
          <div class="form-group">
            <label>Operating System</label>
            <input type="text" name="os" value="<?= htmlspecialchars($phone['os']) ?>">
          </div>
          <div class="form-group full">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($phone['description']) ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- Pricing & Stock -->
    <div class="section-card">
      <div class="section-head">
        <div class="section-icon green"><i class="fas fa-tags"></i></div>
        <span class="section-title">Pricing & Stock</span>
      </div>
      <div class="section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Selling Price (₱) <span class="required">*</span></label>
            <div class="input-prefix">
              <span>₱</span>
              <input type="number" name="price" step="0.01" min="0" value="<?= $phone['price'] ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label>Cost Price (₱)</label>
            <div class="input-prefix">
              <span>₱</span>
              <input type="number" name="cost_price" step="0.01" min="0" value="<?= $phone['cost_price'] ?>">
            </div>
          </div>
          <div class="form-group">
            <label>Current Quantity (was <?= (int)$phone['quantity'] ?>)</label>
            <input type="number" name="quantity" min="0" value="<?= (int)$phone['quantity'] ?>" id="qtyInput" data-original="<?= (int)$phone['quantity'] ?>">
          </div>
          <div class="form-group">
            <label>Low Stock Threshold</label>
            <input type="number" name="low_stock_threshold" min="0" value="<?= (int)$phone['low_stock_threshold'] ?>">
          </div>
        </div>
        <div class="qty-diff" id="qtyDiff" style="display:none;">
          Quantity change: <strong id="qtyDiffVal"></strong> &nbsp;—&nbsp;
          <label style="display:inline;font-size:0.85rem;color:var(--muted);">Note: </label>
          <input type="text" name="qty_note" placeholder="Reason for change (optional)" style="display:inline;width:auto;padding:0.3rem 0.6rem;margin-left:0.5rem;">
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a href="delete.php?id=<?= $id ?>" class="btn btn-danger"
         onclick="return confirm('Delete this phone permanently?')">
        <i class="fas fa-trash"></i> Delete
      </a>
      <div class="form-actions-right">
        <a href="index.php" class="btn btn-outline"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
      </div>
    </div>

  </form>
</div>

<script>
const qtyInput = document.getElementById('qtyInput');
const qtyDiff  = document.getElementById('qtyDiff');
const qtyDiffV = document.getElementById('qtyDiffVal');
const original = parseInt(qtyInput.getAttribute('data-original'));

qtyInput.addEventListener('input', function() {
  const cur  = parseInt(this.value) || 0;
  const diff = cur - original;
  if (diff !== 0) {
    qtyDiff.style.display = 'block';
    qtyDiffV.textContent  = (diff > 0 ? '+' : '') + diff + ' units';
    qtyDiffV.style.color  = diff > 0 ? 'var(--success)' : 'var(--warning)';
  } else {
    qtyDiff.style.display = 'none';
  }
});
</script>
</body>
</html>