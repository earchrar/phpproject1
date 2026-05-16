<!DOCTYPE html>
<html>
    <head>
        <title><?php echo APPNAME; ?></title>

        <!-- Fav icon  -->
        <link href="<?php echo ROOTURL ?>/public/assets/img/fav/favicon.png" rel="icon" type="image/png" sizes="32x32" />

        <!-- Google Font  -->
        <link href="https://fonts.googleapis.com" rel="preconnect" />
        <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@200&family=Source+Serif+4:ital,opsz,wght@0,8..60,200..900;1,8..60,200..900&display=swap" rel="stylesheet" />

        <!-- Font Awesome cdn css1  -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- bootstrap css1 js1  -->
        <link href="<?php echo ROOTURL ?>/public//assets/libs/bootstrap-5.3.6-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

        <!-- jquery ui css1 js1  -->
        <link href="<?php echo ROOTURL ?>/public//assets/libs/jquery-ui-1.14.1/jquery-ui.min.css" rel="stylesheet" type="text/css" />

        <!-- lightbox2 css1 js1  -->
        <link href="<?php echo ROOTURL ?>/public//assets/libs/lightbox2-2.11.5/dist/css/lightbox.min.css" rel="stylesheet" type="text/css" />

        <!-- custom css  -->
        <link href="<?php echo ROOTURL ?>/public/css/style.css" rel="stylesheet" type="text/css" />

    </head>
    <body>

        <!-- Start Back to Tops  -->
            <div class="fixed-tops">
                <a href="#" class="back-to-tops"><i class="fas fa-arrow-up"></i></a>
            </div>
        <!-- End Back to Tops  -->

        <?php require_once APPURL."/views/layout/navbar.php"; ?>