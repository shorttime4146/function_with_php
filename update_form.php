<?php 
    $server="localhost";
    $user="root";
    $pass="";
    $db="login_21_10_25";
    $conn=new mysqli($server, $user, $pass, $db);

    if($conn->connect_error){
        die("Database Connection Failed:".$conn->connect_error);
    }else{
        //echo"Database Connection Successfully.";
    }

    $id=$_GET["up_id"];

    $sql="select * from resigter where id=$id";
    $update=$conn->query($sql);
    $data=$update->fetch_assoc();
?>

<!DOCTYPE html>
    <head></head>
    <body>
        <form action="update_controller.php" method="post">
            <input type="hidden" name="update_id" value="<?php echo $data["id"]; ?>"></br>
            First Name:
                <input type="taxt" name="first_name" value=""></br>
            User Name:
                <input type="taxt" name="user_name" value=""></br>
            Email:
                <input type="email" name="email" value=""></br>
            Password:
                <input type="password" name="password" value=""></br></br>
            <input type="submit">
        </form>
    </body>
</html>