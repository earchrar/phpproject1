<?php 

    class Subscribe{

        private $db;

        public function __construct(){
            // echo "I am Article Model <br/>";

            $this->db = new SystemDatabase();
        }

        public function allsubscribes(){
            $this->db->dbquery("SELECT * FROM subscribes");
            return $this->db->getmultdataobj();
        }

        // create subscribe 
        public function createsubscribe($data){

            $this->db->dbquery("INSERT INTO subscribes(name,email,status_id) VALUE (:name,:email,:status_id)");

            $this->db->dbbind(":name",$data["name"]);
            $this->db->dbbind(":email",$data["email"]);
            $this->db->dbbind(":status_id",$data["status_id"]);

            if($this->db->dbexecute()){
                return true;
            }else{
                return false;
            }

        }

    }

?>

<!-- 

    CREATE TABLE IF NOT EXISTS subscribes(
        id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50),
        email VARCHAR(100),
        status_id INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT NOW()
    );

    DESC subscribes; 

-->

