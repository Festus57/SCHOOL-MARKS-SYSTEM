<?php $d = basename(dirname($_SERVER['PHP_SELF'])); ?>

<!-- ═══ FIXED SIDEBAR ═══ -->
<nav id="food-sb">

  <!-- Logo -->
  <div style="padding:18px 14px 14px;border-bottom:1px solid rgba(255,255,255,.12);flex-shrink:0">
    <div style="display:flex;align-items:center;gap:10px">
      <div style="width:40px;height:40px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">🍽️</div>
      <div>
        <p style="font-weight:800;color:white;font-size:13px;line-height:1.1;margin:0">Food Stock</p>
        <p style="color:rgba(255,255,255,.5);font-size:11px;margin:0">Management System</p>
      </div>
    </div>
  </div>

  <!-- Nav links -->
  <div style="flex:1;padding:10px 8px">
    <p class="sl-sec">Main</p>
    <a href="../dashboard/index.php" class="sl <?= $d==='dashboard'?'active':'' ?>">
      <i class="fa fa-tachometer-alt"></i> Dashboard
    </a>

    <p class="sl-sec" style="margin-top:8px">Inventory</p>
    <a href="../categories/view.php" class="sl <?= $d==='categories'?'active':'' ?>">
      <i class="fa fa-tags"></i> Categories
    </a>
    <a href="../food_items/view.php" class="sl <?= $d==='food_items'?'active':'' ?>">
      <i class="fa fa-box-open"></i> Food Items
    </a>
    <a href="../suppliers/view.php" class="sl <?= $d==='suppliers'?'active':'' ?>">
      <i class="fa fa-truck"></i> Suppliers
    </a>

    <p class="sl-sec" style="margin-top:8px">Stock Movement</p>
    <a href="../stock_in/view.php" class="sl <?= $d==='stock_in'?'active':'' ?>">
      <i class="fa fa-arrow-circle-down"></i> Stock In
    </a>
    <a href="../stock_out/view.php" class="sl <?= $d==='stock_out'?'active':'' ?>">
      <i class="fa fa-arrow-circle-up"></i> Stock Out
    </a>
    <a href="../purchases/view.php" class="sl <?= $d==='purchases'?'active':'' ?>">
      <i class="fa fa-shopping-cart"></i> Purchases
    </a>

    <p class="sl-sec" style="margin-top:8px">Analytics</p>
    <a href="../reports/stock_report.php" class="sl <?= $d==='reports'?'active':'' ?>">
      <i class="fa fa-chart-bar"></i> Reports
    </a>

    <?php if (($_SESSION['food_role'] ?? '') === 'admin'): ?>
    <p class="sl-sec" style="margin-top:8px">Administration</p>
    <a href="../users/view.php" class="sl <?= $d==='users'?'active':'' ?>">
      <i class="fa fa-users-cog"></i> User Management
    </a>
    <a href="../auth/register.php" class="sl <?= basename($_SERVER['PHP_SELF'])==='register.php'?'active':'' ?>">
      <i class="fa fa-user-plus"></i> Register User
    </a>
    <a href="../profile.php" class="sl <?= basename($_SERVER['PHP_SELF'])==='profile.php'?'active':'' ?>">
      <i class="fa fa-user-edit"></i> My Profile
    </a>
    <?php endif; ?>
  </div>

  <!-- User footer -->
  <div style="padding:12px 8px;border-top:1px solid rgba(255,255,255,.12);flex-shrink:0">
    <div style="display:flex;align-items:center;gap:10px;padding:8px;margin-bottom:4px">
      <div style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;color:white;flex-shrink:0">
        <?= strtoupper(substr($_SESSION['food_fullname']??'U',0,1)) ?>
      </div>
      <div style="min-width:0">
        <p style="font-weight:600;color:white;font-size:12.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin:0">
          <?= htmlspecialchars($_SESSION['food_fullname']??'') ?>
        </p>
        <p style="color:rgba(255,255,255,.45);font-size:11px;text-transform:capitalize;margin:0">
          <?= str_replace('_',' ',$_SESSION['food_role']??'') ?>
        </p>
      </div>
    </div>
    <a href="../auth/logout.php" class="sl" style="color:#fca5a5">
      <i class="fa fa-sign-out-alt"></i> Logout
    </a>
  </div>

</nav>
<!-- ═══ END SIDEBAR ═══ -->

<!-- ═══ MAIN CONTENT ═══ -->
<div id="food-main">

  <!-- Topbar -->
  <div id="food-topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <!-- Hamburger — visible on mobile -->
      <button class="mob-menu"
              onclick="var sb=document.getElementById('food-sb'); var ov=document.getElementById('food-overlay'); sb.classList.toggle('open'); ov.style.display=sb.classList.contains('open')?'block':'none';"
              style="background:none;border:none;cursor:pointer;color:#14532d;font-size:18px;display:none;padding:2px">
        <i class="fa fa-bars"></i>
      </button>
      <span style="font-weight:800;color:#14532d;font-size:15px">🍽️ School Food Stock</span>
    </div>
    <div style="display:flex;align-items:center;gap:12px">
      <span style="color:#64748b;font-size:12px;display:none" id="food-date"><?= date('D, d M Y') ?></span>
      <a href="../profile.php" title="My Profile"
         style="width:34px;height:34px;background:#14532d;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;text-decoration:none;flex-shrink:0">
        <?= strtoupper(substr($_SESSION['food_fullname']??'U',0,1)) ?>
      </a>
    </div>
  </div>

  <!-- Page content -->
  <div class="food-content">
