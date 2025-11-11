<?php 
    function database_connect($db_name){
        $server="localhost";
        $user="root";
        $pass="";
        $db=$db_name;
        $conn=new mysqli($server, $user, $pass, $db);

        if($conn->connect_error){
            return"Database Connection Failed:".$conn->connect_error;
        }else{
            return $conn;
        }
    }
    $db_conn=database_connect("login_21_10_25");

    /*function select_sql($table_name, $colums="*", $whereCond="1"){
        global $db_conn;

        $sql="select $colums from $table_name where $whereCond";
        $data=$db_conn->query($sql);
        //$data=$result->fetch_assoc();
        foreach($data as $row){
            $data_arr[]=$row;
        }
        return $data_arr;
    }*/

    /*function delete_sql($tabale_name, $whereCond="1"){
        global $db_conn;

        $sql="delete from $tabale_name where $whereCond";
        $data=$db_conn->query($sql);

        if($db_conn->affected_rows>0){
            return"Data Delete Successfully.";
        }else{
            return $sql;
        }
    }*/

    function insert_sql($table_name, $data_arr){
        global $db_conn;

        foreach($data_arr as $key=>$val){
            $column[]=$key;
            $value[]="'" .$val ."'";
        }
        $col_str=implode(",",$column);
        $val_str=implode(",",$value);

        $sql="insert into $table_name($col_str) value($val_str)";
        if($db_conn->query($sql)==1){
            header("Location:profile.php");
        }else{
            return"Data Insert Failed. </br>".$db_conn->error;
        }
    }

    function select_sql($table_name, $colums="*", $whereCond="1"){
        global $db_conn;

        $sql="select $colums from $table_name where $whereCond";
        $data=$db_conn->query($sql);
        //$data=$result->fetch_assoc();
        foreach($data as $row){
            $data_arr[]=$row;
        }
        return $data_arr;
    }
    
    function update_sql($table_name, $data_arr, $whereCond="1"){
        global $db_conn;

        foreach($data_arr as $key=>$val){
           $data[]=$key ."='" .$val ."'";
        }
        $val_str=implode(",",$data);

        $sql="update $table_name set $val_str where $whereCond";
        
        if($db_conn->query($sql)==1){
            header("Location:profile.php");
        }else{
            return"Data Update Failed. </br>".$db_conn->error;
        }
    }

    function delete_sql($tabale_name, $whereCond="1"){
        global $db_conn;

        $sql="delete from $tabale_name where $whereCond";
        $data=$db_conn->query($sql);

        if($db_conn->affected_rows>0){
            header("Location:profile.php");
        }else{
            return $sql;
        }
    }
?>