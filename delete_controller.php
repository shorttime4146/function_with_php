<?php
    require('config.php');

    $id=$_GET["del_id"];
    $result=delete_sql("resigter","id=$id");
    echo $result;
    
?>