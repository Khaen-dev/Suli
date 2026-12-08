<?php
    require "required/config.php";

    
    if(isset($_GET['userid'])){
        $userid = $_GET['userid'];
        $conn->query("UPDATE users SET deleted = 1 WHERE id=$userid");
        header("Location: logout.php");
    }
    else{
        header("Location: index.php");
    }

?>