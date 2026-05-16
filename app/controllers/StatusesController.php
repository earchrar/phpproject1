<?php

    class StatusesController extends SystemController{

        private $statusmodal;
        private $usermodal;

        public function __construct(){
            
            if(!authcheck()){
                redirect("users/login");
            }else{
                $this->statusmodal = $this->modal('Status');
                $this->usermodal = $this->modal('User');
            }
            
        }

        public function index(){

            $statuses = $this->statusmodal->allstatuses();

            $datas = [
                "statuses"=>$statuses
            ];

            return $this->view('statuses/index',$datas);
        }

        public function create(){

            if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $datas = [
                    "name"=>textfilter($_POST['name'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "nameerr"=>""
                ];

                // validate name
                if(empty($datas["name"])){
                    $datas["nameerr"] = "Please enter name.";
                }

                // no errors 
                if(empty($datas["nameerr"])){
 
                    if($this->statusmodal->createstatus($datas)){
                        flash("status_success","New Status Created!");
                        redirect("statuses");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{

                    // Error Sending 
                    return $this->view('statuses/create',$datas);
                }

            }else{

                $datas = [
                    "name"=>""
                ];

                return $this->view('statuses/create',$datas);
            }

        }

        public function show($id){
            echo "I am Article Show Page = ID is $id <br/>";
        }

        public function edit($id){

            if($_SERVER['REQUEST_METHOD'] == "POST"){

                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);// FILTER_SANITIZE_FULL_STRING

                $datas = [
                    "id"=>$id,
                    "name"=>textfilter($_POST['name'] ?? ''),
                    "user_id"=>$_SESSION["user_id"],
                    "nameerr"=>""
                ];

                // validate name
                if(empty($datas["name"])){
                    $datas["nameerr"] = "Please enter name.";
                }

                // no errors 
                if(empty($datas["nameerr"])){
 
                    if($this->statusmodal->updatestatus($datas)){
                        flash("status_success","Status Updated!");
                        redirect("statuses");
                    }else{
                        die("Something went wrong !!!.");
                    }

                }else{
                    // load the view with validation errors
                    return $this->view('statuses/edit',$datas);
                }

            }else{

                $status = $this->statusmodal->getstatusbyid($id);

                // check status owner 
                if($status["user_id"] != $_SESSION['user_id']){
                    redirect("statuses");
                }

                $datas = [
                    "id"=>$id,
                    "name"=>$status["name"]
                ];

                return $this->view('statuses/edit',$datas);
            }

        }

        public function update($id){
            echo "I am Article Update Page = ID is $id <br/>";
        }

        public function destroy($id){

            // echo "I am Article Update Page = ID is $id <br/>";

            if($_SERVER["REQUEST_METHOD"] == "POST"){

                $status = $this->statusmodal->getstatusbyid($id);

                if($status["user_id"] != $_SESSION['user_id']){
                    redirect("statuses");
                }

                // check status owner 
                // if(!$status["user_id"] != $_SESSION['user_id']){
                //     redirect("statuses");
                // }

                if($this->statusmodal->deletestatus($id)){
                    flash("status_success","Deleted Successfully!");
                    redirect("statuses");
                }else{
                    die("Something went wrong !!!.");
                }

            }else{
                redirect("statuses");
            }

        }

    }

    // new ArticlesController();

?>



