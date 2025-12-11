<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $SiteName ?> ?></title>
    
    <!-- CSS -->
    <?php include("assets/config-css.php"); ?>
    <!-- End CSS -->

</head>
<body>
    <div id="preloader">
        <div class="spinner"></div>
    </div>
    
    <?php
        if($_SESSION['IdPengguna']=="")
        {
           include("login.php");
        }
        else
        {
        
            //Logout
            if($pages=="aksi" and $files=="logout")
            {
                $Auth = new Auth();
                $Auth->LogOut();
            }

            include("dashboard.php");
        }
    ?>

    <!-- Javascript -->
    <?php include("assets/config-js.php") ?>
    <!-- End Javascript -->
    <?php Alert::show(); ?>
</body>
</html>