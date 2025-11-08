<?php
    require('config.php');

    $fname=""; $uname=""; $eml=""; $pass=""; $up_id="";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if($_POST["first_name"]!=""){
           $fname=$_POST["first_name"]; 
        }
        if($_POST["user_name"]!=""){
           $uname=$_POST["user_name"]; 
        }
        if($_POST["email"]!=""){
           $eml=$_POST["email"]; 
        }
        if($_POST["password"]!=""){
           $pass=$_POST["password"]; 
        }
        if($_POST["update_id"]!=""){
            $up_id=$_POST["update_id"];
        }
    }
     
    $dataArr=[
        'first_name'=>$fname,
        'user_name'=>$uname,
        'email'=>$eml,
        'password'=>$pass
    ];
    $result=update_sql("resigter", $dataArr, "id=$up_id");
        echo $result;
?>