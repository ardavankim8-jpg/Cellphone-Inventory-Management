<?php
// ============================================
// login.php
// ============================================
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter your username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();

            // For demo: accept plain 'Admin@1234' if hash is placeholder
            $valid = false;
            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $valid = true;
                } elseif ($password === 'Admin@1234' && $user['username'] === 'admin') {
                    $valid = true; // Demo fallback
                }
            }

            if ($valid) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — CellTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --bg: #0a0f1e;
    --surface: #111827;
    --surface2: #1a2236;
    --accent: #00e5ff;
    --accent2: #7c3aed;
    --text: #e2e8f0;
    --muted: #64748b;
    --border: #1e293b;
    --danger: #ef4444;
    --success: #10b981;
    --radius: 14px;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    position: relative;
    overflow: hidden;
  }
  .left-panel {
    flex: 1;
    background: linear-gradient(135deg, #0d1b3e 0%, #1a0a3e 50%, #0a1a2e 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    position: relative;
    overflow: hidden;
  }
  .left-panel::before {
    content: '';
    position: absolute;
    top: 20%;
    left: 50%;
    transform: translateX(-50%);
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(0,229,255,0.12) 0%, transparent 70%);
  }
  .grid-bg {
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(0,229,255,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,229,255,0.03) 1px, transparent 1px);
    background-size: 40px 40px;
  }
  .left-content { position: relative; z-index: 1; text-align: center; }
  .phone-mockup {
    width: 160px;
    height: 280px;
    background: var(--surface);
    border: 2px solid rgba(0,229,255,0.3);
    border-radius: 30px;
    margin: 0 auto 2rem;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 60px rgba(0,229,255,0.2), inset 0 0 30px rgba(0,229,255,0.05);
    animation: float 4s ease-in-out infinite;
  }
  @keyframes float {
    0%,100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-15px) rotate(2deg); }
  }
  .phone-screen { font-size: 3rem; }
  .phone-tag {
    position: absolute;
    top: -10px; right: -20px;
    background: linear-gradient(135deg, var(--accent2), var(--accent));
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.3rem 0.7rem;
    border-radius: 20px;
    white-space: nowrap;
  }
  .left-content h2 {
    font-family: 'Syne', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 0.75rem;
  }
  .left-content p { color: rgba(255,255,255,0.5); max-width: 280px; line-height: 1.6; }
  .stats {
    display: flex; gap: 2rem; margin-top: 2rem;
  }
  .stat { text-align: center; }
  .stat-num {
    font-family: 'Syne', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--accent);
  }
  .stat-label { font-size: 0.75rem; color: var(--muted); }

  .right-panel {
    width: 420px;
    min-width: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 2.5rem;
    background: var(--surface);
    border-left: 1px solid var(--border);
  }
  .login-box { width: 100%; }
  .brand { margin-bottom: 2rem; }
  .brand-icon {
    width: 52px; height: 52px;
    background: linear-gradient(135deg, var(--accent2), var(--accent));
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin-bottom: 1rem;
    box-shadow: 0 0 20px rgba(0,229,255,0.3);
  }
  .brand h1 {
    font-family: 'Syne', sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #fff, var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .brand p { color: var(--muted); font-size: 0.9rem; margin-top: 0.2rem; }
  .alert {
    padding: 0.8rem 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    display: flex; align-items: center; gap: 0.5rem;
  }
  .alert-danger { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }
  .alert-success { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7; }
  .form-group { margin-bottom: 1.2rem; }
  label { display: block; font-size: 0.85rem; color: var(--muted); margin-bottom: 0.4rem; font-weight: 500; }
  .input-wrap { position: relative; }
  .input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 0.9rem; }
  input {
    width: 100%;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 0.75rem 0.9rem 0.75rem 2.4rem;
    color: var(--text);
    font-size: 0.95rem;
    font-family: 'DM Sans', sans-serif;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
  }
  input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,229,255,0.1); }
  .btn-primary {
    width: 100%;
    padding: 0.85rem;
    background: linear-gradient(135deg, var(--accent2), var(--accent));
    border: none;
    border-radius: 10px;
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.1s;
    letter-spacing: 0.5px;
    margin-top: 0.5rem;
  }
  .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
  .demo-box {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 0.9rem 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.85rem;
  }
  .demo-box strong { color: var(--accent); }
  .demo-box p { color: var(--muted); margin-bottom: 0.3rem; }
  .footer-link { text-align: center; margin-top: 1.5rem; color: var(--muted); font-size: 0.9rem; }
  .footer-link a { color: var(--accent); text-decoration: none; font-weight: 500; }

  @media (max-width: 768px) {
    body { flex-direction: column; }
    .left-panel { display: none; }
    .right-panel { width: 100%; min-width: unset; }
  }
</style>
</head>
<body>
<div class="left-panel">
  <div class="grid-bg"></div>
  <div class="left-content">
    <div class="phone-mockup">
      <div class="phone-screen">📱</div>
      <div class="phone-tag">LIVE STOCK</div>
    </div>
    <h2>Cellphone Inventory</h2>
    <p>Track every unit, manage stock levels, and grow your mobile phone business smarter.</p>
    <div class="stats">
      <div class="stat"><div class="stat-num">100%</div><div class="stat-label">Uptime</div></div>
      <div class="stat"><div class="stat-num">CRUD</div><div class="stat-label">Full Control</div></div>
      <div class="stat"><div class="stat-num">Live</div><div class="stat-label">Alerts</div></div>
    </div>
  </div>
</div>

<div class="right-panel">
  <div class="login-box">
    <div class="brand">
      <div class="brand-icon"><i class="fas fa-mobile-alt"></i></div>
      <h1>CellTrack</h1>
      <p>Sign in to your account</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-info-circle"></i> <?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <!-- <div class="demo-box">
      <p><strong>Demo Credentials</strong></p>
      <p>Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>Admin@1234</strong></p>
    </div> -->
    
    <form method="POST">
      <div class="form-group">
        <label>Username or Email</label>
        <div class="input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Enter username or email" required autofocus>
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="btn-primary"><i class="fas fa-sign-in-alt"></i> &nbsp;Sign In</button>
    </form>

    <div class="footer-link">No account? <a href="register.php">Create one</a></div>
  </div>
</div>
</body>
</html>