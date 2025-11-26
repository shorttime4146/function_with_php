<?php
    require("config.php");
    
    $id=$_GET["up_id"];
    $sql_data=select_sql('product_entry','*',"id=$id");

   // echo $sql_data;
   
     

    // echo "<pre>";
    // print_r($sql_data);


 
    
?>

<!DOCTYPE html>
    <head></head>
    <body>
        <form action="update_controller.php" method="post">
            <h2>Product Entry Form</h2>
            <input type="hidden" name="update_id" value="<?php echo $sql_data[0]["id"]; ?>"></br>
            <label>Product Title:</label></br>
                <input type="text" name="product_title" value="<?php echo $sql_data[0]["product_title"]; ?>"></br>
            <label>Description:</label></br>
                <input type="text" name="description" value="<?php echo $sql_data[0]["description"]; ?>"></br>
            <label>Price:</label></br>
                <input type="float" name="price" value="<?php echo $sql_data[0]["price"]; ?>"></br>
            <label>Quantity:</label></br>
                <input type="number" name="quantity" value="<?php echo $sql_data[0]["quantity"]; ?>"></br></br>
            <button value="submit">Save</button>
        </form>
    </body>
</html>