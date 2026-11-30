<?php
    require "required/config.php";

    
    if(isset($_GET['userid'])){
        $userid = $_GET['userid'];
        // $conn->query("DELETE * FROM users WHERE id=$userid");
        echo $userid;
        // header("login.php");
    }
    else{
        header("index.php");
    }

?>