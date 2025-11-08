<?php 
    function db_connect($db_name){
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
    $database_conn=db_connect('login_21_10_25');

    /*function select_sql($table_name, $colum="*", $where_condition="1"){
        global $database_conn;

        $sql="$table_name $colum where $where_condition";
        $data_obj=$conn->query($sql);
        //$data_arr=$data_obj->fetch_assoc();
        foreach($data_obj as $row){
            $data_arr[]=$row;
        }
        return $data_arr;

    }*/

    function sql_select($tabaleName){
        global $database_conn;

        $sql="select * from $tabaleName";
        $data_obj=$database_conn->query($sql);
        //$data_arr=$data_obj->fetch_assoc();
        foreach($data_obj as $row){
            $data_arr[]=$row;
        }
        return $data_arr;
    }

    function sql_delete($tabaleName, $where_cond="1"){
        global $database_conn;

        $sql="delete * from $tabaleName where $where_cond";
        $data_obj=$database_conn->query($sql);

        return $data_obj;
    }
?>