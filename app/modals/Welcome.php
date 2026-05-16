<?php 

    class Welcome{

        private $db;

        public function __construct(){
            // echo "I am Welcome Model <br/>";

            $this->db = new SystemDatabase();
        }

    }

    // new Welcome();

?>