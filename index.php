<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>School Management Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{font-family:'Outfit',sans-serif;box-sizing:border-box;margin:0;padding:0;}
body{background:linear-gradient(135deg,#060614 0%,#0d1332 50%,#080e22 100%);min-height:100vh;color:white;}

/* Stars */
.stars{position:fixed;inset:0;pointer-events:none;z-index:0;}
.s{position:absolute;background:white;border-radius:50%;animation:tw 3s infinite alternate;}
@keyframes tw{0%{opacity:.15;}100%{opacity:.7;}}

/* Layout */
.wrap{position:relative;z-index:1;max-width:1200px;margin:0 auto;padding:40px 20px;}

/* Page header */
.page-header{text-align:center;margin-bottom:50px;}
.header-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);border-radius:30px;padding:8px 20px;
  color:rgba(255,255,255,.6);font-size:12px;font-weight:600;letter-spacing:1px;
  text-transform:uppercase;margin-bottom:18px;}
.page-title{font-size:clamp(30px,5vw,52px);font-weight:900;line-height:1.15;margin-bottom:12px;}
.grad-text{background:linear-gradient(135deg,#6366f1,#a78bfa,#60a5fa);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.page-sub{color:rgba(255,255,255,.45);font-size:15px;}

/* System cards (large) */
.sys-card{border-radius:28px;padding:28px;margin-bottom:28px;
  border:1px solid rgba(255,255,255,.08);position:relative;overflow:hidden;
  transition:.3s;}

/* System header row */
.sys-header{display:flex;align-items:center;gap:16px;margin-bottom:8px;}
.sys-icon{width:56px;height:56px;border-radius:16px;display:flex;align-items:center;
  justify-content:center;font-size:26px;flex-shrink:0;}
.sys-name{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;
  opacity:.6;margin-bottom:2px;}
.sys-title{font-size:22px;font-weight:900;}
.sys-desc{color:rgba(255,255,255,.5);font-size:13px;line-height:1.6;
  margin-bottom:20px;max-width:700px;}

/* Divider */
.sys-divider{height:1px;background:rgba(255,255,255,.08);margin:0 0 20px;}

/* Role sub-cards grid */
.roles-grid{display:grid;gap:12px;}
.roles-grid.cols-2{grid-template-columns:1fr 1fr;}
.roles-grid.cols-3{grid-template-columns:1fr 1fr 1fr;}
.roles-grid.cols-4{grid-template-columns:1fr 1fr 1fr 1fr;}

/* Role card */
.role-card{display:flex;align-items:center;gap:14px;padding:16px 18px;
  border-radius:16px;text-decoration:none;border:1px solid rgba(255,255,255,.08);
  background:rgba(255,255,255,.04);transition:all .25s;cursor:pointer;}
.role-card:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);
  transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.3);}
.role-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;
  justify-content:center;font-size:20px;flex-shrink:0;}
.role-name{font-size:13px;font-weight:700;color:white;margin-bottom:2px;}
.role-desc{font-size:11px;color:rgba(255,255,255,.45);}
.role-arrow{margin-left:auto;color:rgba(255,255,255,.25);font-size:12px;flex-shrink:0;
  transition:.2s;}
.role-card:hover .role-arrow{color:rgba(255,255,255,.7);transform:translateX(3px);}

/* Glow orb */
.orb{position:absolute;border-radius:50%;filter:blur(60px);opacity:.12;pointer-events:none;}

/* Footer */
.footer{text-align:center;color:rgba(255,255,255,.2);font-size:12px;
  margin-top:20px;padding-bottom:30px;}

@media(max-width:640px){
  .roles-grid.cols-2,.roles-grid.cols-3,.roles-grid.cols-4{grid-template-columns:1fr;}
}
@media(min-width:641px) and (max-width:900px){
  .roles-grid.cols-3,.roles-grid.cols-4{grid-template-columns:1fr 1fr;}
}
</style>
</head>
<body>

<!-- STARS -->
<div class="stars" id="stars"></div>

<div class="wrap">

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="header-tag">🏫 School Management Suite</div>
    <h1 class="page-title">
      Welcome to the<br>
      <span class="grad-text">School Portal</span>
    </h1>
    <p class="page-sub">Three integrated systems. One database. Select your system and role to get started.</p>
  </div>

  <!-- ═══════════════════════════════════════
       SYSTEM 1 — SCHOOL MARKS MANAGEMENT
  ═══════════════════════════════════════ -->
  <div class="sys-card" style="background:linear-gradient(145deg,#0c1628,#111e36)">
    <div class="orb" style="width:300px;height:300px;top:-80px;right:-60px;background:#2563eb"></div>

    <div class="sys-header">
      <div class="sys-icon" style="background:linear-gradient(135deg,#1e3a8a,#2563eb)">📚</div>
      <div>
        <div class="sys-name" style="color:#93c5fd">System 1</div>
        <div class="sys-title">School Marks Management</div>
      </div>
    </div>

    <p class="sys-desc">
      Manage students, teachers, classes, subjects and academic marks. Generate report cards, class results, promote students and track performance.
    </p>

    <div class="sys-divider"></div>

    <div class="roles-grid cols-2">
      <!-- Admin -->
      <a href="login.php" class="role-card">
        <div class="role-icon" style="background:rgba(37,99,235,.2)">👨‍💼</div>
        <div>
          <div class="role-name">Administrator</div>
          <div class="role-desc">Manage students, teachers, classes & subjects</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Teacher -->
      <a href="teacher/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(37,99,235,.2)">👨‍🏫</div>
        <div>
          <div class="role-name">Teacher</div>
          <div class="role-desc">Enter marks, generate reports & promote students</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
    </div>
  </div>

  <!-- ═══════════════════════════════════════
       SYSTEM 2 — SCHOOL PARENT MANAGEMENT
  ═══════════════════════════════════════ -->
  <div class="sys-card" style="background:linear-gradient(145deg,#0d0d24,#141430)">
    <div class="orb" style="width:300px;height:300px;top:-80px;right:-60px;background:#6366f1"></div>

    <div class="sys-header">
      <div class="sys-icon" style="background:linear-gradient(135deg,#312e81,#6366f1)">👨‍👩‍👧</div>
      <div>
        <div class="sys-name" style="color:#a78bfa">System 2</div>
        <div class="sys-title">School Parent Management (SPMS)</div>
      </div>
    </div>

    <p class="sys-desc">
      Connect parents with the school. Parents register, read announcements, submit requests, view their child's report cards and communicate with teachers and admin.
    </p>

    <div class="sys-divider"></div>

    <div class="roles-grid cols-3">
      <!-- Admin -->
      <a href="spms/admin/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(99,102,241,.2)">🛡️</div>
        <div>
          <div class="role-name">Admin</div>
          <div class="role-desc">Manage parents, announcements & requests</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Parent Login -->
      <a href="spms/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(99,102,241,.2)">👨‍👩‍👧</div>
        <div>
          <div class="role-name">Parent Login</div>
          <div class="role-desc">View announcements, reports & send messages</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Parent Register -->
      <a href="spms/register.php" class="role-card">
        <div class="role-icon" style="background:rgba(99,102,241,.2)">✍️</div>
        <div>
          <div class="role-name">Parent Register</div>
          <div class="role-desc">New parent? Verify your child & create account</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
    </div>
  </div>

  <!-- ═══════════════════════════════════════
       SYSTEM 3 — SCHOOL FOOD STOCK
  ═══════════════════════════════════════ -->
  <div class="sys-card" style="background:linear-gradient(145deg,#061410,#0a1f14)">
    <div class="orb" style="width:300px;height:300px;top:-80px;right:-60px;background:#16a34a"></div>

    <div class="sys-header">
      <div class="sys-icon" style="background:linear-gradient(135deg,#14532d,#16a34a)">🍽️</div>
      <div>
        <div class="sys-name" style="color:#4ade80">System 3</div>
        <div class="sys-title">School Food Stock Management</div>
      </div>
    </div>

    <p class="sys-desc">
      Track kitchen food inventory, manage suppliers, record stock in/out movements, handle purchase orders and generate consumption reports with low stock alerts.
    </p>

    <div class="sys-divider"></div>

    <div class="roles-grid cols-4">
      <!-- Admin -->
      <a href="school-food-stock-management/auth/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(22,163,74,.2)">👨‍💼</div>
        <div>
          <div class="role-name">Admin</div>
          <div class="role-desc">Full system control</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Store Keeper -->
      <a href="school-food-stock-management/auth/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(22,163,74,.2)">📦</div>
        <div>
          <div class="role-name">Store Keeper</div>
          <div class="role-desc">Manage stock in & out</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Kitchen Manager -->
      <a href="school-food-stock-management/auth/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(22,163,74,.2)">🍳</div>
        <div>
          <div class="role-name">Kitchen Manager</div>
          <div class="role-desc">Track food usage</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
      <!-- Accountant -->
      <a href="school-food-stock-management/auth/login.php" class="role-card">
        <div class="role-icon" style="background:rgba(22,163,74,.2)">💰</div>
        <div>
          <div class="role-name">Accountant</div>
          <div class="role-desc">Purchases & reports</div>
        </div>
        <i class="fa fa-arrow-right role-arrow"></i>
      </a>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="footer">
    <p>© <?= date('Y') ?> School Management Suite &nbsp;·&nbsp; All systems share one database &nbsp;·&nbsp; PHP · MySQL · Tailwind CSS</p>
  </div>

</div><!-- end wrap -->

<script>
(function(){
  const c=document.getElementById('stars');
  for(let i=0;i<120;i++){
    const s=document.createElement('div');
    s.className='s';
    const z=Math.random()*2+0.5;
    s.style.cssText=`width:${z}px;height:${z}px;top:${Math.random()*100}%;left:${Math.random()*100}%;animation-delay:${Math.random()*4}s;animation-duration:${2+Math.random()*3}s`;
    c.appendChild(s);
  }
})();
</script>
</body>
</html>
