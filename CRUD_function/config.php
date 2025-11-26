<?php
    function database_connection($db_name){
        $server="localhost";
        $user="root";
        $pass="";
        $database=$db_name;
        $conn=new mysqli($server, $user, $pass, $database);
        if($conn->connect_error){
            return"Database Connection Failed.".$conn->connect_error;
        }else{
            return $conn;
        }
    }
    $db_conn=database_connection("ecommerce_functions");

    function insert_sql($table_name, $dataArr){
        global $db_conn;
        
        foreach($dataArr as $key=>$val){
            $column[]=$key;
            $value[]="'".$val."'";
        }
        $col_str=implode(",",$column);
        $val_str=implode(",",$value);

        $sql="insert into $table_name($col_str) value($val_str)";
        if($db_conn->query($sql)==1){
            header("Location:all_data_view.php");
        }else{
            return"Error.</br>".$db_conn->error;
        }
    }

    function select_sql($table_name, $column="*", $wherecon="1"){
        global $db_conn;

        $sql="select $column from $table_name where $wherecon";
        $data=$db_conn->query($sql);

        foreach($data as $row){
            $dataArr[]=$row;
        }
        return $dataArr;
    }

    function update_sql($table_name, $data_arr, $wherecon="1"){
        global $db_conn;

        foreach($data_arr as $key=>$val){
            $data[]=$key ."='" .$val ."'";
        }
        $val_str=implode(",",$data);
        $sql="update $table_name set $val_str where $wherecon";

        if($db_conn->query($sql)==1){
            header("Location:all_data_view.php");
        }else{
            return"Update Data Failed.</br>".$db_conn->error;
        }
    }
?>