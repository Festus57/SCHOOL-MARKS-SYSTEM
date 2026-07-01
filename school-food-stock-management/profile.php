<?php
// ── ALL PHP LOGIC FIRST — before header.php outputs HTML ─────
session_start();
include 'config/db.php';

// Auth check
if (!isset($_SESSION['food_user_id'])) {
    header("Location: auth/login.php"); exit();
}
$uid     = (int)$_SESSION['food_user_id'];
$success = $error = '';

// ── UPDATE PROFILE ────────────────────────────────────────────
if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);

    if (empty($fullname) || empty($email)) {
        $error = "Full name and email are required.";
    } else {
        $fn  = mysqli_real_escape_string($conn, $fullname);
        $em  = mysqli_real_escape_string($conn, $email);
        $ph  = mysqli_real_escape_string($conn, $phone);
        $chk = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM food_users WHERE email='$em' AND id!='$uid'"));
        if ($chk) {
            $error = "Email '$email' is already used by another account.";
        } else {
            mysqli_query($conn,
                "UPDATE food_users SET fullname='$fn', email='$em', phone='$ph' WHERE id='$uid'");
            $_SESSION['food_fullname'] = $fullname;
            $success = "Profile updated successfully.";
        }
    }
}

// ── CHANGE PASSWORD ───────────────────────────────────────────
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new_pw  = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    $row     = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM food_users WHERE id='$uid'"));

    if (!password_verify($current, $row['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new_pw) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new_pw !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $hash = password_hash($new_pw, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE food_users SET password='$hash' WHERE id='$uid'");
        $success = "Password changed successfully.";
    }
}

// Reload fresh user data
$user = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM food_users WHERE id='$uid'"));

// ── NOW load header (outputs HTML) ───────────────────────────
include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
    <div>
        <h1 class="text-2xl font-bold text-green-900">⚙️ My Profile</h1>
        <p class="text-gray-500 text-sm mt-1">Update your login credentials and personal information</p>
    </div>
    <a href="dashboard/index.php" class="view-btn flex items-center gap-2">
        <i class="fa fa-home"></i> Dashboard
    </a>
</div>

<?php if ($success): ?>
<div class="bg-green-50 border border-green-300 text-green-800 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-check-circle text-green-500 text-lg"></i> <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-times-circle text-red-400 text-lg"></i> <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<!-- CURRENT INFO -->
<div class="card mb-6" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
    <div style="width:64px;height:64px;background:#14532d;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:26px;flex-shrink:0">
        <?= strtoupper(substr($user['fullname'],0,1)) ?>
    </div>
    <div style="flex:1;min-width:0">
        <p style="font-weight:800;font-size:16px;color:#0f172a;margin:0 0 3px"><?= htmlspecialchars($user['fullname']) ?></p>
        <p style="color:#64748b;font-size:13px;margin:0 0 5px"><?= htmlspecialchars($user['email']) ?></p>
        <div style="display:flex;gap:6px;flex-wrap:wrap">
            <span class="badge-green"><?= ucwords(str_replace('_',' ',$user['role'])) ?></span>
            <span class="<?= $user['status']==='active'?'badge-green':'badge-red' ?>"><?= $user['status'] ?></span>
        </div>
    </div>
    <div style="text-align:right;color:#94a3b8;font-size:12px;flex-shrink:0">
        <p>Joined</p>
        <p style="font-weight:600;color:#64748b"><?= date('d M Y', strtotime($user['created_at'])) ?></p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

<!-- UPDATE PROFILE -->
<div class="card">
    <h2 style="font-weight:800;color:#14532d;font-size:15px;margin:0 0 16px;display:flex;align-items:center;gap:8px">
        <i class="fa fa-user-edit" style="color:#16a34a"></i> Update Login Information
    </h2>
    <form method="POST" style="display:flex;flex-direction:column;gap:14px">
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">
                Full Name <span style="color:#dc2626">*</span>
            </label>
            <input type="text" name="fullname"
                   value="<?= htmlspecialchars($user['fullname']) ?>"
                   placeholder="Your full name" required>
        </div>
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">
                Email <span style="color:#dc2626">*</span>
                <span style="font-weight:400;text-transform:none;letter-spacing:0;color:#94a3b8">(used to log in)</span>
            </label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($user['email']) ?>"
                   placeholder="your@email.com" required>
        </div>
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">Phone</label>
            <input type="text" name="phone"
                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                   placeholder="+255 700 000 000">
        </div>
        <button type="submit" name="update_profile"
            style="width:100%;background:#15803d;color:white;padding:12px;border-radius:12px;font-weight:700;font-size:13px;border:none;cursor:pointer;transition:.2s"
            onmouseover="this.style.background='#14532d'" onmouseout="this.style.background='#15803d'">
            <i class="fa fa-save" style="margin-right:6px"></i> Save Changes
        </button>
    </form>
</div>

<!-- CHANGE PASSWORD -->
<div class="card">
    <h2 style="font-weight:800;color:#14532d;font-size:15px;margin:0 0 16px;display:flex;align-items:center;gap:8px">
        <i class="fa fa-lock" style="color:#ea580c"></i> Change Password
    </h2>
    <form method="POST" style="display:flex;flex-direction:column;gap:14px">
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">
                Current Password <span style="color:#dc2626">*</span>
            </label>
            <input type="password" name="current_password"
                   placeholder="Enter your current password" required>
        </div>
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">
                New Password <span style="color:#dc2626">*</span>
            </label>
            <input type="password" name="new_password"
                   placeholder="Minimum 6 characters" required>
        </div>
        <div>
            <label style="display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px">
                Confirm New Password <span style="color:#dc2626">*</span>
            </label>
            <input type="password" name="confirm_password"
                   placeholder="Repeat new password" required>
        </div>
        <button type="submit" name="change_password"
            style="width:100%;background:linear-gradient(135deg,#c2410c,#ea580c);color:white;padding:12px;border-radius:12px;font-weight:700;font-size:13px;border:none;cursor:pointer;transition:.2s">
            <i class="fa fa-key" style="margin-right:6px"></i> Change Password
        </button>
    </form>
</div>

</div>

<?php include 'includes/footer.php'; ?>
