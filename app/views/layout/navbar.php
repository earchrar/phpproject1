        <!-- Start Header Section  -->
            <header>

                <!-- Start Nav Bar  -->
                    <nav class="navbar navbar-expand-md fixed-top">

                        <a href="index.html" class="navbar-brand text-light mx-4">
                            <img src="<?php echo ROOTURL; ?>/public/assets/img/fav/favicon.png" width="50" alt="favicon" />
                            <span class="text-uppercase fw-bold h4 d-none d-md-inline">Plannco <span class="h5"> Home Decoration</span></span>
                        </a>

                        <button class="navbar-toggler navbuttons" data-bs-toggle="collapse" data-bs-target="#nav">
                            <div class="bg-light lines1"></div>
                            <div class="bg-light lines2"></div>
                            <div class="bg-light lines3"></div>
                        </button>

                        <div id="nav" class="navbar-collapse collapse justify-content-end text-uppercase fw-bold">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes" class="nav-link mx-2 menuitems">home</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/about" class="nav-link mx-2 menuitems">about us</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/property" class="nav-link mx-2 menuitems">properties</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/service" class="nav-link mx-2 menuitems">services</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/customer" class="nav-link mx-2 menuitems">customers</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/furniture" class="nav-link mx-2 menuitems">furniture</a></li>
                                <li class="nav-item"><a href="<?php echo ROOTURL; ?>/welcomes/contact" class="nav-link mx-2 menuitems">contact</a></li>

                                <?php if(isset($_SESSION["user_id"])): ?>
                                    
                                    <li class="nav-item dropdown">

                                        <a href="javascript:void(0);" class="nav-link mx-2 menuitems drowdown-toggle" data-bs-toggle="dropdown"><?php echo $_SESSION["user_name"] ?></a>

                                        <ul class="dropdown-menu">
                                            <li><a href="<?php echo ROOTURL; ?>/articles" class="dropdown-item">Articles</a></li>
                                            <li><a href="<?php echo ROOTURL; ?>/categories" class="dropdown-item">Category</a></li>
                                            <li><a href="<?php echo ROOTURL; ?>/statuses" class="dropdown-item">Status</a></li>
                                            <li><a href="<?php echo ROOTURL; ?>/users/whoisonline" class="dropdown-item">Online Users</a></li>
                                            <li><a href="<?php echo ROOTURL; ?>/users/logout" class="dropdown-item">logout</a></li>
                                        </ul>

                                    </li>
                                <?php else: ?>
                                    <li class="nav-item"><a href="<?php echo ROOTURL; ?>/users/login" class="nav-link mx-2 menuitems">login</a></li>
                                    <li class="nav-item"><a href="<?php echo ROOTURL; ?>/users/register" class="nav-link mx-2 menuitems">register</a></li>
                                <?php endif; ?>
                            
                            </ul>
                        </div>

                    </nav>
                <!-- End Nav Bar  -->

                <!-- Start Banner  -->
                    <div class="container">

                        <div class="text-center text-md-end text-light banners">
                            <h3 class="display-6 bannerheaders">Welcome to <span class="display-5 fw-bold">Plannco</span> Home Decoration Co.,Ltd</h3>
                            <p class="lead bannerparagraphs">Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                        </div>

                    </div>
                <!-- End Banner -->

            </header>
        <!-- End Header Section  -->