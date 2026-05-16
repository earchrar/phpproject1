<?php

    class SystemController{

        public function view($blade,$datas=[]){
            // echo "I am View from libraires > Controller";

            // $this->view('articles/index');
            if(file_exists('../app/views/'.$blade.'.php')){
                // echo "View file exists";
                require_once '../app/views/'.$blade.'.php';
            }else{
                die("View file does not exists");
            }

        }

        public function modal($modal){
            // echo "I am Model from libraries > Controller";

            // $this->modal('Article');
            if(file_exists('../app/modals/'.$modal.'.php')){
                // echo "Model file exists";
                require_once '../app/modals/'.$modal.'.php';
                return new $modal();
            }else{
                die("Model file does not exists");
            }

        }

    }

?>