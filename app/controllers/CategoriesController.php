<?php

    class CategoriesController extends SystemController{

        private $categorymodal;
        private $statusmodal;
        private $usermodal;

        public function __construct(){
            
            if(!authcheck()){
                redirect("users/login");
            }else{
                $this->categorymodal = $this->modal('Category');
                $this->statusmodal = $this->modal('Status');
                $this->usermodal = $this->modal('User');
            }
            
        }

        public function index(){

            $categories = $this->categorymodal->allcategories();

            $datas = [
                "categories"=>$categories
            ];

            return $this->view('categories/index',$datas);
        }

        public function create(){
            // echo "I am Article Create Page <br/>";

            if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "name"=>textfilter($_POST['name'] ?? ''),
                    "status_id"=>textfilter($_POST['status_id'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "nameerr"=>"",
                    "status_iderr"=>"",
                    "statuses"=>$statuses
                ];

                // validate name
                if(empty($datas["name"])){
                    $datas["nameerr"] = "Please enter name.";
                }

                if(empty($datas["status_id"])){
                    $datas["status_iderr"] = "Please choose status.";
                }

                // no errors 
                if(empty($datas["nameerr"]) && empty($datas["status_iderr"])){
 
                    if($this->categorymodal->createcategory($datas)){
                        flash("category_success","New Category Created!");
                        redirect("categories");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{

                    // Error Sending 
                    return $this->view('categories/create',$datas);
                }

            }else{

                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "name"=>"",
                    "statuses"=>$statuses
                ];

                return $this->view('categories/create',$datas);
            }

        }

        public function show($id){
            echo "I am Article Show Page = ID is $id <br/>";
        }

        public function edit($id){
            // echo "I am Article Edit Page = ID is $id <br/>";

             if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $statuses = $this->statusmodal->allstatuses();

                $datas = [
                    "id"=>$id,
                    "name"=>textfilter($_POST['name'] ?? ''),
                    "status_id"=>textfilter($_POST['status_id'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "nameerr"=>"",
                    "status_iderr"=>"",
                    "statuses"=>$statuses
                ];

                // validate name
                if(empty($datas["name"])){
                    $datas["nameerr"] = "Please enter name.";
                }

                if(empty($datas["status_id"])){
                    $datas["status_iderr"] = "Please choose status.";
                }

                // no errors 
                if(empty($datas["nameerr"]) && empty($datas["status_iderr"])){
 
                    if($this->categorymodal->updatecategory($datas)){
                        flash("category_success","Category Updated!");
                        redirect("categories");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{

                    // Error Sending 
                    return $this->view('categories/edit',$datas);
                }

            }else{

                $category = $this->categorymodal->getcategorybyid($id);
                $statuses = $this->statusmodal->allstatuses();

                // check category owner 
                if($category["user_id"] != $_SESSION['user_id']){
                    redirect("categories");
                }

                $datas = [
                    "id"=>$id,
                    "name"=>$category["name"],
                    "status_id"=>$category["status_id"],
                    "statuses"=>$statuses
                ];

                return $this->view('categories/edit',$datas);
            }

        }

        public function update($id){
            echo "I am Article Update Page = ID is $id <br/>";
        }

        public function destroy($id){
            // echo "I am Article Destory Page = ID is $id <br/>";

            if($_SERVER["REQUEST_METHOD"] == "POST"){

                $status = $this->categorymodal->getcategorybyid($id);

                if($status["user_id"] != $_SESSION['user_id']){
                    redirect("categories");
                }

                // check status owner 
                // if(!$status["user_id"] != $_SESSION['user_id']){
                //     redirect("statuses");
                // }

                if($this->categorymodal->deletecategory($id)){
                    flash("category_success","Deleted Successfully!");
                    redirect("categories");
                }else{
                    die("Something went wrong !!!.");
                }

            }else{
                redirect("categories");
            }

        }

    }

    // new ArticlesController();

?>

