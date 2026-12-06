<?php
    function getDB(){
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db_name = "inventory_management_v2";

        $conn = mysqli_connect($host, $user, $pass, $db_name);

        if(!$conn){
            echo "Connect to database failed";
        }else{
            echo "Connectt database success";
        }
    }

    getDB();
?>