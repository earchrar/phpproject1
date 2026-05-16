<?php require_once APPURL.'/views/layout/header.php';?>

    <section class="col-md-12 mx-auto py-5">
        <div class="container">

            <?php flash("article_success");?>

            <div class="row">

                <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <h5>Articles</h5>
                    <a href="<?php echo ROOTURL; ?>/articles/create" class="btn btn-primary btn-sm rounded-0 mb-2">Add New</a>
                </div>

                <?php foreach($datas['articles'] as $article) :?>

                    <div class="card bg-light rounded-0">

                        <div class="card-body">

                            <h5 class="card-title"><?php echo substr($article['title'],0,50); ?></h5>
                            <h5 class="small">created by: <span class="fw-bold"><?php echo $article['title']; ?></span></h5>
                            <h5 class="small">created at: <span class="fw-bold"><?php echo $article['created_at']; ?></span></h5>

                        </div>

                        <div class="card-footer">
                            
                            <div class="d-flex float-end">

                                <?php if($article['user_id'] === $_SESSION["user_id"]): ?>

                                    <div>
                                        <form action="<?php echo ROOTURL; ?>/articles/destroy/<?php echo $article['id']; ?>" method="POST">
                                            <input type="submit" class="btn btn-danger btn-sm rounded-0" value="Delete" />
                                        </form>
                                    </div>

                                    <div>
                                        <a href="<?php echo ROOTURL; ?>/articles/edit/<?php echo $article['id']; ?>" class="btn btn-primary btn-sm rounded-0 mx-2"> Edit</a>
                                    </div>

                                <?php endif; ?>

                                <div>
                                    <a href="<?php echo ROOTURL; ?>/articles/show/<?php echo $article['id']; ?>" class="btn btn-success btn-sm rounded-0"> Show</a>
                                </div>

                            </div>
                            
                        </div>

                    </div>

                <?php endforeach; ?>

                <!-- start pagination  -->
                    <nav class="d-flex justify-content-end mt-3">
                        <ul class="pagination">

                        <?php if($datas["page"] > 1): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $datas["page"]-1; ?>" class="page-link">Previous</a>
                            </li>
                        <?php endif; ?>
                            
                        <?php for($x = 1; $x <= $datas['totalpages']; $x++): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $x; ?>" class="page-link">
                                    <?php echo $x; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if($datas["page"] < $datas["totalpages"]): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $datas["page"]+1; ?>" class="page-link">Next</a>
                            </li>
                        <?php endif; ?>

                        </ul>
                    </nav>
                <!-- end pagination  -->

            </div>

        </div>

    </section>

<?php require_once APPURL.'/views/layout/footer.php';?>