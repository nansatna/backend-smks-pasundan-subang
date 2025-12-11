<?php
    
    $Tombol=$_POST["Tombol"];
    $User=$_POST["User"];
    $Pwd=$_POST["Pwd"];

    if($Tombol=="Masuk")
    {
        $Auth = new Auth();
        $Auth->LogIn($User, $Pwd);
    }
?>