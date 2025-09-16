<?php
// A nav fájlban tároljuk a menürendszert.
// A $current_page változó segítségével dinamikusan állítjuk be az "active" osztályt.
$current_page = basename($_SERVER['PHP_SELF']);
$adminLevel = isset($_SESSION['adminLevel']) ? $_SESSION['adminLevel'] : 0;
?>

<nav class="main-nav">
    <ul>
        <li><a href="dashboard" class="<?= ($current_page == 'dashboard') ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="serialchange" class="<?= ($current_page == 'serialchange') ? 'active' : '' ?>">Serial váltás</a></li>
        <li><a href="namechange" class="<?= ($current_page == 'namechange') ? 'active' : '' ?>">Név váltás</a></li>
        <?php if ($adminLevel >= 5): ?>
        <li class="dropdown">
            <a href="#" class="<?= in_array($current_page, ['admin_panel']) ? 'active' : '' ?>">Admin</a>
            <ul class="dropdown-menu">
                <li><a href="admin_panel">Admin panel</a></li>
            </ul>
        </li>
        <?php endif; ?>
        <li><a href="logout">Kijelentkezés</a></li>
    </ul>
</nav>  