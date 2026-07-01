<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();
$a   = spms_admin();
$aid = $a['id'];

$success = $error = '';

// ── UPDATE PROFILE ────────────────────────────────────────────
if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);

    if (empty($fullname) || empty($username)) {
        $error = "Full name and username are required.";
    } else {
        // Check username not taken by another admin
        $fn = mysqli_real_escape_string($conn,$fullname);
        $un = mysqli_real_escape_string($conn,$username);
        $chk = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM spms_admins WHERE username='$un' AND id!='$aid'"));
        if ($chk) {
            $error = "Username '$username' is already taken by another admin.";
        } else {
            mysqli_query($conn,
                "UPDATE spms_admins SET fullname='$fn', username='$un' WHERE id='$aid'");
            // Update session
            $_SESSION['spms_admin']['fullname'] = $fullname;
            $_SESSION['spms_admin']['username'] = $username;
            $a = spms_admin(); // refresh
            $success = "Profile updated successfully.";
        }
    }
}

// ── CHANGE PASSWORD ───────────────────────────────────────────
if (isset($_POST['change_password'])) {
    $current  = $_POST['current_password'];
    $new_pw   = $_POST['new_password'];
    $confirm  = $_POST['confirm_password'];

    $admin_row = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM spms_admins WHERE id='$aid'"));

    if (!password_verify($current, $admin_row['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new_pw) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new_pw !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $hash = password_hash($new_pw, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE spms_admins SET password='$hash' WHERE id='$aid'");
        $success = "Password changed successfully.";
    }
}

// Reload fresh admin data
$admin_row = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM spms_admins WHERE id='$aid'"));
$cur_page = 'profile.php';

require_once '_layout.php';
?>

<div style="max-width:700px">

  <div style="margin-bottom:24px">
    <h1 style="font-size:22px;font-weight:900;margin:0">⚙️ Admin Profile & Settings</h1>
    <p style="color:rgba(255,255,255,.4);font-size:13px;margin:5px 0 0">Update your login credentials and personal information</p>
  </div>

  <?php if ($success): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:14px 18px;border-radius:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
    <i class="fa fa-check-circle" style="font-size:16px"></i> <?= htmlspecialchars($success) ?>
  </div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:#f87171;padding:14px 18px;border-radius:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
    <i class="fa fa-times-circle" style="font-size:16px"></i> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <!-- CURRENT INFO CARD -->
  <div class="dcard" style="margin-bottom:20px;display:flex;align-items:center;gap:16px">
    <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:26px;color:white;flex-shrink:0">
      <?= strtoupper(substr($admin_row['fullname'],0,1)) ?>
    </div>
    <div>
      <p style="font-weight:800;color:white;font-size:16px;margin:0 0 3px"><?= htmlspecialchars($admin_row['fullname']) ?></p>
      <p style="color:rgba(255,255,255,.45);font-size:13px;margin:0">@<?= htmlspecialchars($admin_row['username']) ?></p>
      <span style="background:rgba(139,92,246,.2);color:#a78bfa;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;margin-top:5px;display:inline-block">Administrator</span>
    </div>
    <div style="margin-left:auto;text-align:right">
      <p style="color:rgba(255,255,255,.3);font-size:11px">Account created</p>
      <p style="color:rgba(255,255,255,.5);font-size:12px"><?= date('d M Y',strtotime($admin_row['created_at'])) ?></p>
    </div>
  </div>

  <!-- UPDATE PROFILE FORM -->
  <div class="dcard" style="margin-bottom:20px">
    <h2 style="font-weight:800;font-size:15px;margin:0 0 16px;color:white;display:flex;align-items:center;gap:8px">
      <i class="fa fa-user-edit" style="color:#a78bfa"></i> Update Login Information
    </h2>
    <form method="POST" style="display:flex;flex-direction:column;gap:14px">
      <div>
        <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
          Full Name <span style="color:#f87171">*</span>
        </label>
        <input type="text" name="fullname" class="inp" required
               value="<?= htmlspecialchars($admin_row['fullname']) ?>"
               placeholder="Your full name">
      </div>
      <div>
        <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
          Username <span style="color:#f87171">*</span>
          <span style="font-weight:400;text-transform:none;letter-spacing:0;color:rgba(255,255,255,.3);font-size:11px;margin-left:6px">Used to log in</span>
        </label>
        <input type="text" name="username" class="inp" required
               value="<?= htmlspecialchars($admin_row['username']) ?>"
               placeholder="Your login username">
      </div>
      <div>
        <button type="submit" name="update_profile" class="btn-p" style="display:inline-flex;align-items:center;gap:8px">
          <i class="fa fa-save"></i> Save Changes
        </button>
      </div>
    </form>
  </div>

  <!-- CHANGE PASSWORD FORM -->
  <div class="dcard">
    <h2 style="font-weight:800;font-size:15px;margin:0 0 16px;color:white;display:flex;align-items:center;gap:8px">
      <i class="fa fa-lock" style="color:#fb923c"></i> Change Password
    </h2>
    <form method="POST" style="display:flex;flex-direction:column;gap:14px">
      <div>
        <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
          Current Password <span style="color:#f87171">*</span>
        </label>
        <input type="password" name="current_password" class="inp" required
               placeholder="Enter your current password">
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div>
          <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
            New Password <span style="color:#f87171">*</span>
          </label>
          <input type="password" name="new_password" class="inp" required
                 placeholder="Min 6 characters">
        </div>
        <div>
          <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
            Confirm Password <span style="color:#f87171">*</span>
          </label>
          <input type="password" name="confirm_password" class="inp" required
                 placeholder="Repeat new password">
        </div>
      </div>
      <div>
        <button type="submit" name="change_password"
                style="background:linear-gradient(135deg,#c2410c,#ea580c);color:white;padding:10px 20px;border-radius:12px;font-weight:700;font-size:13px;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px">
          <i class="fa fa-key"></i> Change Password
        </button>
      </div>
    </form>
  </div>

</div>

<?php require_once '_layout_end.php'; ?>
