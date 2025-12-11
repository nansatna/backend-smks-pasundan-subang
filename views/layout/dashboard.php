<!-- Overlay Mobile -->
<div class="overlay-mobile" id="mobileOverlay"></div>
<!-- End Overlay Mobile -->

<!-- Navbar -->
<?php include __DIR__ . "/dashboard/navbar.php" ?>
<!-- End Navbar -->

<div class="main-content">
    <!-- Header -->
    <?php include __DIR__ . "/dashboard/header.php" ?>
    <!-- End Header -->

    <!-- Content -->
    <div class="p-4 p-md-5">
        <?php
            //$FileViews = __DIR__ . "/../pages";
            if($pages=="" and $files=="")
            {
                include __DIR__ . "/../pages/beranda/beranda.php";
            }
            else
            {
                include __DIR__ . "/../pages/$pages/$files.php";
            }
        ?>
       

    </div>
    <!-- End Content -->

    <!-- Footer -->
    <?php include __DIR__ . "/dashboard/footer.php" ?>
    <!-- End Footer -->

</div>
