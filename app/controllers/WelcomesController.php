<?php

    // require_once '../libraries/SystemController.php';

    class WelcomesController extends SystemController{

        private $mainmodal;
        private $articlemodal;

        public function __construct(){
            $this->mainmodal = $this->modal('Welcome');
            $this->articlemodal = $this->modal('Article');
        }

        public function index(){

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

            return $this->view('welcomes/index',$datas);
        }

        public function about(){

            $datas = [
                "title"=>"About"
            ];

            return $this->view('welcomes/about',$datas);
        }

        public function property(){
            echo "I am Welcome Create Page <br/>";
        }

        public function service(){
            echo "I am Welcome Show Page = ID is  <br/>";
        }

        public function customer(){
            echo "I am Welcome Edit Page = ID is  <br/>";
        }

        public function furniture(){
            echo "I am Welcome Update Page = ID is  <br/>";
        }

        public function contact(){
            echo "I am Welcome Destory Page = ID is  <br/>";
        }

    }

    // new WelcomesController();

?>