<nav class="sidebar" id="sidebar">

    <?php include("navbar/nama-apps.php");?>
    <ul class="nav flex-column">
         <li class="nav-item">
            <a class="nav-link <?= ($pages == "" and $files == "") ? 'active' : '' ?>" href="/">
                <i class="bi bi-house-door-fill"></i> Beranda
            </a>
        </li>
    </ul>
    <?php include("navbar/navbar-admin.php"); ?>
</nav>