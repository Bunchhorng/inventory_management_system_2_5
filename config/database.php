<?php
    function getDB(){
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db_name = "inventory_management_v2";
        $port = "3307";

        $conn = mysqli_connect($host, $user, $pass, $db_name,$port);

        if(!$conn){
            echo "Connect to database failed";
        }
        $conn->set_charset("utf8mb4");

        return $conn;
    }
