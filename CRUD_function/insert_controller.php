<?php
    require("config.php");
    
    $pt=""; $des=""; $pri=""; $quan="";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if($_POST["product_title"]!=""){
            $pt=$_POST["product_title"];  
        }
        if($_POST["description"]!=""){
            $des=$_POST["description"];  
        }
        if($_POST["price"]!=""){
            $pri=$_POST["price"];  
        }
        if($_POST["quantity"]!=""){
            $quan=$_POST["quantity"];  
        }
    }

    $data_arr=[
        'product_title'=>$pt,
        'description'=>$des,
        'price'=>$pri,
        'quantity'=>$quan,
    ];

    $result=insert_sql('product_entry',$data_arr);
        echo $result;
?>