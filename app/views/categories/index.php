<?php require_once APPURL.'/views/layout/header.php';?>

    <section class="col-md-12 mx-auto py-5">
        <div class="container">

            <?php flash("category_success");?>

            <div class="row">

                <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <h5>Categories</h5>
                    <a href="<?php echo ROOTURL; ?>/categories/create" class="btn btn-primary btn-sm rounded-0 mb-2">Add New</a>
                </div>

                <?php foreach($datas['categories'] as $category) :?>

                    <div class="card bg-light rounded-0">

                        <div class="card-body">

                            <h5 class="card-title"><?php echo $category->originalname; ?></h5>
                            <h5 class="small">created by: <span class="fw-bold"><?php echo $category->name; ?></span></h5>
                            <h5 class="small">created at: <span class="fw-bold"><?php echo $category->publicdate; ?></span></h5>

                        </div>

                        <div class="card-footer">
                            
                            <div class="d-flex float-end">

                                <?php if($category->user_id === $_SESSION["user_id"]): ?>

                                    <div>
                                        <form action="<?php echo ROOTURL; ?>/categories/destroy/<?php echo $category->categoryid; ?>" method="POST">
                                            <input type="submit" class="btn btn-danger btn-sm rounded-0" value="Delete" />
                                        </form>
                                    </div>

                                    <div>
                                        <a href="<?php echo ROOTURL; ?>/categories/edit/<?php echo $category->categoryid; ?>" class="btn btn-primary btn-sm rounded-0 mx-2"> Edit</a>
                                    </div>

                                <?php endif; ?>

                                <div>
                                    <a href="<?php echo ROOTURL; ?>/categories/show/<?php echo $category->categoryid; ?>" class="btn btn-success btn-sm rounded-0"> Show</a>
                                </div>

                            </div>
                            
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>
        </div>

    </section>

<?php require_once APPURL.'/views/layout/footer.php';?>