<?php

    class SubscribesController extends SystemController{

        private $subscribemodal;

        public function __construct(){
            
            if(!authcheck()){
                redirect("users/login");
            }else{
                $this->subscribemodal = $this->modal('Subscribe');
            }
            
        }

        public function index(){

            $subscribes = $this->subscribemodal->allsubscribes();

            $datas = [
                "subscribes"=>$subscribes
            ];

            return $this->view('subscribes/index',$datas);
        }

        public function create(){

            if($_SERVER['REQUEST_METHOD'] === "POST"){
            
                // to prevent Cross-Site Scripting (XSS) attacks by HTML and Javascript code. 
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                $datas = [
                    "name"=> textfilter($_POST["name"] ?? ""),
                    "email"=> textfilter($_POST["email"] ?? ""),
                    "status_id"=> textfilter($_POST["status_id"] ?? ""),
                    "nameerr"=>"",
                    "emailerr"=>"",
                ];

                if($this->subscribemodal->createsubscribe($datas)){
                    flash("subscribe_success","Subscribe Created");
                    redirect('welcomes/index');
                }else{
                    die("Error Found!!!");
                }

            }else{
                $datas = [
                    "name"=> "",
                    "email"=> "",
                    "nameerr"=>"",
                    "emailerr"=>"",
                ];

                // return $this->view('users/register',$datas);
            }

        }

    }

    // new ArticlesController();

?>