<?php

    class ArticlesController extends SystemController{

        private $articlemodal;
        private $categorymodal;
        private $statusmodal;
        private $usermodal;

        public function __construct(){
            
            if(!authcheck()){
                redirect("users/login");
            }else{
                $this->articlemodal = $this->modal('Article');
                $this->categorymodal = $this->modal('Category');
                $this->statusmodal = $this->modal('Status');
                $this->usermodal = $this->modal('User');
            }
            
        }

        public function index(){

            // Without Pagination 

            // $articles = $this->articlemodal->allarticles();

            // $datas = [
            //     "articles"=>$articles
            // ];

            // return $this->view('articles/index',$datas);

            // With Pagination (https://localhost/phpbatch7/part5/article=?page=2)

            $limit = 3;// number of articles per page 
            $page = isset($_GET['page']) ? $_GET['page'] : 1;// page=1 article123 , page=2 article123456 // (1-1)*3 = 0 // (2-1)*3 = 3 // (3-1)*3 = 6
            $offset = ($page - 1) * $limit;
            $totalcounts = $this->articlemodal->gettotalarticles();
            $totalpages = ceil($totalcounts/$limit);
            // var_dump($totalcounts);// array(1) { ["total"]=> int(4) }

            $articles = $this->articlemodal->getpagination($limit,$offset);

            $datas = [
                "articles"=>$articles,
                'page'=>$page,
                'totalpages'=>$totalpages
            ];

            return $this->view('articles/index',$datas);

        }

        public function create(){

            if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $categories = $this->categorymodal->allcategories();
                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "image"=>$_FILES['image']['name'],
                    "title"=>textfilter($_POST['title'] ?? ''),
                    "content"=>textfilter($_POST['content'] ?? ''),
                    "category_id"=>textfilter($_POST['category_id'] ?? ''),
                    "status_id"=>textfilter($_POST['status_id'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "imageerr"=>"",
                    "titleerr"=>"",
                    "contenterr"=>"",
                    "categories"=>$categories,
                    "category_iderr"=>"",
                    "statuses"=>$statuses,
                    "status_iderr"=>"",
                ];

                // validate data
                if(empty($datas["image"])){
                    $datas["imageerr"] = "Please insert image.";
                }

                if(empty($datas["title"])){
                    $datas["titleerr"] = "Please enter title.";
                }

                if(empty($datas["content"])){
                    $datas["contenterr"] = "Please enter content.";
                }

                if(empty($datas["category_id"])){
                    $datas["category_iderr"] = "Please choose category.";
                }

                if(empty($datas["status_id"])){
                    $datas["status_iderr"] = "Please choose status.";
                }

                // no errors 
                if(empty($datas["imageerr"]) && empty($datas["titleerr"]) && empty($datas["contenterr"]) && empty($datas["category_iderr"])  && empty($datas["status_iderr"])){
 
                    // upload single image 

                    $getroot = dirname(dirname(dirname(__FILE__)));// C:\xampp\htdocs\phpbatch7\part5
                    $uploaddir = $getroot."/public/assets/images/"; // C:\xampp\htdocs\phpbatch7\part5\public\assets\images\"
                    $newfilename = $datas['user_id'].time().basename($_FILES['image']['name']);
                    $uploadfile = $uploaddir.$newfilename;

                    if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadfile)){
                        $datas["image"] = $newfilename;
                    }else{
                        die("Uploading Failed !!!.");
                    }

                    if($this->articlemodal->createarticle($datas)){
                        flash("article_success","New Article Created!");
                        redirect("articles");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{

                    // Error Sending 
                    return $this->view('articles/create',$datas);
                }

            }else{

                $categories = $this->categorymodal->allcategories();
                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "image"=>"",
                    "title"=>"",
                    "content"=>"",
                    "categories"=>$categories,
                    "statuses"=>$statuses
                ];

                return $this->view('articles/create',$datas);
            }

        }

        public function show($id){

            $article = $this->articlemodal->getarticlebyid($id);
            $user = $this->usermodal->getuserbyid($article["user_id"]);
            $category = $this->categorymodal->getcategorybyid($article["category_id"]);
            $status = $this->statusmodal->getstatusbyid($article["status_id"]);

            $datas = [
                "article"=>$article,
                "category"=>$category,
                "status"=>$status,
                "user"=>$user 
            ];

            return $this->view('articles/show',$datas);
        }

        public function edit($id){
            // echo "I am Article Edit Page = ID is $id <br/>";

            if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $categories = $this->categorymodal->allcategories();
                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "id"=>$id,
                    "image"=>$_POST['old_image'],
                    "title"=>textfilter($_POST['title'] ?? ''),
                    "content"=>textfilter($_POST['content'] ?? ''),
                    "category_id"=>textfilter($_POST['category_id'] ?? ''),
                    "status_id"=>textfilter($_POST['status_id'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "imageerr"=>"",
                    "titleerr"=>"",
                    "contenterr"=>"",
                    "categories"=>$categories,
                    "category_iderr"=>"",
                    "statuses"=>$statuses,
                    "status_iderr"=>"",
                ];

                // validate data

                if(empty($datas["title"])){
                    $datas["titleerr"] = "Please enter title.";
                }

                if(empty($datas["content"])){
                    $datas["contenterr"] = "Please enter content.";
                }

                if(empty($datas["category_id"])){
                    $datas["category_iderr"] = "Please choose category.";
                }

                if(empty($datas["status_id"])){
                    $datas["status_iderr"] = "Please choose status.";
                }

                // no errors 
                if(empty($datas["titleerr"]) && empty($datas["contenterr"]) && empty($datas["category_iderr"])  && empty($datas["status_iderr"])){
 
                    // upload single image 

                    if(!empty($_FILES['image']['name'])){

                        $getroot = dirname(dirname(dirname(__FILE__)));// C:\xampp\htdocs\phpbatch7\part5
                        $uploaddir = $getroot."/public/assets/images/"; // C:\xampp\htdocs\phpbatch7\part5\public\assets\images\"
                        $newfilename = $datas['user_id'].time().basename($_FILES['image']['name']);
                        $uploadfile = $uploaddir.$newfilename;

                        // remove old image 
                        $getoldimage = $uploaddir.$datas["image"];

                        if(file_exists($getoldimage)){
                            unlink($getoldimage);
                        }

                        // upload new image
                        if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadfile)){
                            $datas["image"] = $newfilename;
                        }else{
                            die("Uploading Failed !!!.");
                        }

                    }else{
                        // get old image
                        $datas["image"] = $_POST["old_image"];
                        // $datas["image"] = $datas["image"];
                    }

                    if($this->articlemodal->updatearticle($datas)){
                        flash("article_success","Article Updated!");
                        redirect("articles");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{
                    // Error Sending 
                    return $this->view('articles/edit',$datas);
                }

            }else{

                $article = $this->articlemodal->getarticlebyid($id);
                $categories = $this->categorymodal->allcategories();
                $statuses = $this->statusmodal->allstatuses();

                // check article owner
                if($article["user_id"] != $_SESSION['user_id']){
                    redirect("articles");
                }

                $datas = [
                    "id"=>$id,
                    "image"=>$article["image"],
                    "title"=>$article["title"],
                    "content"=>$article["content"],
                    "category_id"=>$article["category_id"],
                    "status_id"=>$article["status_id"],
                    "categories"=>$categories,
                    "statuses"=>$statuses
                ];

                return $this->view('articles/edit',$datas);
            }

        }

        public function update($id){
            echo "I am Article Update Page = ID is $id <br/>";
        }

        public function destroy($id){

            if($_SERVER["REQUEST_METHOD"] == "POST"){

                $article = $this->articlemodal->getarticlebyid($id);

                if($article["user_id"] != $_SESSION['user_id']){
                    redirect("articles");
                }

                // check status owner 
                // if(!$status["user_id"] != $_SESSION['user_id']){
                //     redirect("statuses");
                // }

                // remove old image 
                $getroot = dirname(dirname(dirname(__FILE__)));// C:\xampp\htdocs\phpbatch7\part5
                $uploaddir = $getroot."/public/assets/images/"; // C:\xampp\htdocs\phpbatch7\part5\public\assets\image\"
                $getoldimage = $uploaddir.$article["image"];

                if(file_exists($getoldimage)){
                    unlink($getoldimage);
                }

                if($this->articlemodal->deletearticle($id)){
                    flash("article_success","Deleted Successfully!");
                    redirect("articles");
                }else{
                    die("Something went wrong !!!.");
                }

            }else{
                redirect("articles");
            }

        }

    }

    // new ArticlesController();

?>



