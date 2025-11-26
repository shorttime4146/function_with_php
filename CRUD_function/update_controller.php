<?php
    require("config.php");
    
    $pt=""; $des=""; $pri=""; $quan=""; $up_id="";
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
        if($_POST["update_id"]!=""){
            $up_id=$_POST["update_id"];  
        }
    }

    $data_arr=[
        'product_title'=>$pt,
        'description'=>$des,
        'price'=>$pri,
        'quantity'=>$quan,
    ];

    $result=update_sql("product_entry", $data_arr, "id=$up_id");
        echo $result;
?>