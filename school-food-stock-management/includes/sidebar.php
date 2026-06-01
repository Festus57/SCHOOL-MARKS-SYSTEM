<?php
$current = basename($_SERVER['PHP_SELF']);
$dir = basename(dirname($_SERVER['PHP_SELF']));

function sidebarLink($href, $icon, $label, $dir, $folder) {
    $active = ($dir === $folder) ? 'active' : '';
    echo "<li><a href='$href' class='sidebar-link $active'><i class='fa $icon'></i> $label</a></li>";
}
?>

<!-- SIDEBAR -->
<div class="w-64 bg-green-900 text-white p-5 hidden md:flex flex-col min-h-screen">

    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-xl">🍽️</div>
            <div>
                <h1 class="text-sm font-bold leading-tight">School Food Stock</h1>
                <p class="text-green-300 text-xs">Management System</p>
            </div>
        </div>
    </div>

    <nav class="flex-1">
        <ul class="space-y-1">

            <li class="text-green-400 text-xs font-semibold uppercase px-3 py-2">Main</li>

            <li>
                <a href="../dashboard/index.php"
                   class="sidebar-link <?= $dir === 'dashboard' ? 'active' : '' ?>">
                    <i class="fa fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li class="text-green-400 text-xs font-semibold uppercase px-3 py-2 mt-3">Inventory</li>

            <li>
                <a href="../categories/view.php"
                   class="sidebar-link <?= $dir === 'categories' ? 'active' : '' ?>">
                    <i class="fa fa-tags"></i> Food Categories
                </a>
            </li>

            <li>
                <a href="../food_items/view.php"
                   class="sidebar-link <?= $dir === 'food_items' ? 'active' : '' ?>">
                    <i class="fa fa-box-open"></i> Food Items
                </a>
            </li>

            <li>
                <a href="../suppliers/view.php"
                   class="sidebar-link <?= $dir === 'suppliers' ? 'active' : '' ?>">
                    <i class="fa fa-truck"></i> Suppliers
                </a>
            </li>

            <li class="text-green-400 text-xs font-semibold uppercase px-3 py-2 mt-3">Stock</li>

            <li>
                <a href="../stock_in/view.php"
                   class="sidebar-link <?= $dir === 'stock_in' ? 'active' : '' ?>">
                    <i class="fa fa-arrow-circle-down"></i> Stock In
                </a>
            </li>

            <li>
                <a href="../stock_out/view.php"
                   class="sidebar-link <?= $dir === 'stock_out' ? 'active' : '' ?>">
                    <i class="fa fa-arrow-circle-up"></i> Stock Out
                </a>
            </li>

            <li>
                <a href="../purchases/view.php"
                   class="sidebar-link <?= $dir === 'purchases' ? 'active' : '' ?>">
                    <i class="fa fa-shopping-cart"></i> Purchases
                </a>
            </li>

            <li class="text-green-400 text-xs font-semibold uppercase px-3 py-2 mt-3">Reports</li>

            <li>
                <a href="../reports/stock_report.php"
                   class="sidebar-link <?= $dir === 'reports' ? 'active' : '' ?>">
                    <i class="fa fa-chart-bar"></i> Reports
                </a>
            </li>

            <?php if ($_SESSION['food_role'] === 'admin'): ?>
            <li class="text-green-400 text-xs font-semibold uppercase px-3 py-2 mt-3">Admin</li>
            <li>
                <a href="../users/view.php"
                   class="sidebar-link <?= $dir === 'users' ? 'active' : '' ?>">
                    <i class="fa fa-users-cog"></i> Users
                </a>
            </li>
            <?php endif; ?>

        </ul>
    </nav>

    <div class="mt-auto pt-4 border-t border-green-700">
        <div class="flex items-center gap-3 mb-3 px-2">
            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-sm">
                <?= strtoupper(substr($_SESSION['food_fullname'], 0, 1)) ?>
            </div>
            <div>
                <p class="text-sm font-semibold"><?= htmlspecialchars($_SESSION['food_fullname']) ?></p>
                <p class="text-green-400 text-xs capitalize"><?= str_replace('_', ' ', $_SESSION['food_role']) ?></p>
            </div>
        </div>
        <a href="../auth/logout.php"
           class="sidebar-link hover:bg-red-700/40">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>

</div>
<!-- END SIDEBAR -->

<!-- MAIN CONTENT WRAPPER -->
<div class="flex-1 flex flex-col">

    <!-- NAVBAR -->
    <div class="bg-white shadow-sm px-6 py-4 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center gap-3">
            <button class="md:hidden text-gray-600" onclick="document.querySelector('.sidebar').classList.toggle('hidden')">
                <i class="fa fa-bars text-xl"></i>
            </button>
            <h2 class="text-lg font-bold text-green-900">
                🍽️ School Food Stock Management
            </h2>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">
                <?= date('D, d M Y') ?>
            </span>
            <div class="w-9 h-9 bg-green-700 text-white rounded-full flex items-center justify-center font-bold">
                <?= strtoupper(substr($_SESSION['food_fullname'], 0, 1)) ?>
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="p-6 flex-1">
