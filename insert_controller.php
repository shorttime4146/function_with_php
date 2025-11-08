<?php
    require('config.php');

    $fname=""; $uname=""; $eml=""; $pass="";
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
    }
     
    $dataArr=[
        'first_name'=>$fname,
        'user_name'=>$uname,
        'email'=>$eml,
        'password'=>$pass,
    ];
    $result=insert_sql('resigter', $dataArr);
        echo $result;
?>