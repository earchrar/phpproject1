<?php require_once APPURL.'/views/layout/header.php';?>

    <section class="col-md-4 mx-auto py-5">

        <div class="row">
            <div class="col-md-12">
                <div class="card bg-light rounded-0">
                    <div class="card-body">
                        <h5 class="text-center">Register Form</h5>
                        <form action="<?php echo ROOTURL; ?>/users/register" method="POST">

                            <div class="col-md-12 mb-3">
                                <label for="fullname" class="form-label mb-2">Full Name</label>
                                <input type="text" name="fullname" id="fullname" class="form-control form-control-sm rounded-0 <?php echo !empty($datas['fullnameerr']) ? 'is-invalid' : ''; ?>" placeholder="Enter Full Name" value="<?php echo $datas['fullname'] ?>" />
                                <span class="invalid-feedback"><?php echo $datas['fullnameerr']; ?></span>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="email" class="form-label mb-2">Email</label>
                                <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0 <?php echo !empty($datas['emailerr']) ? 'is-invalid' : ''; ?>" placeholder="Enter Email" value="<?php echo $datas['email'] ?>" />
                                <span class="invalid-feedback"><?php echo $datas['emailerr']; ?></span>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="password" class="form-label mb-2">Password</label>
                                <input type="password" name="password" id="password" class="form-control form-control-sm rounded-0 <?php echo !empty($datas['passworderr']) ? 'is-invalid' : ''; ?>" placeholder="Enter Password" value="<?php echo $datas['password'] ?>" />
                                <span class="invalid-feedback"><?php echo $datas['passworderr'];   ?></span>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="cfnpassword" class="form-label mb-2">Confirm Password</label>
                                <input type="password" name="cfnpassword" id="cfnpassword" class="form-control form-control-sm rounded-0 <?php echo !empty($datas['cfnpassworderr']) ? 'is-invalid' : ''; ?>" placeholder="Enter Conform Password" value="<?php echo $datas['cfnpassword'] ?>" />
                                <span class="invalid-feedback"><?php echo $datas['cfnpassworderr'];  ?></span>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <a href="<?php echo ROOTURL; ?>/users/login" class="text-decoration-none">Have an account ? Login here</a>
                                </div>
                                <div class="col text-end">
                                    <button type="submit" class="btn btn-primary btn-md rounded-0">Register</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </section>

<?php require_once APPURL.'/views/layout/footer.php';?>