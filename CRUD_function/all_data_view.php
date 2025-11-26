<?php 
    require("config.php");

    $result=select_sql('product_entry');
?>

<table border="1">
    <thead>
        <tr>
            <th width="50px">Id</th>
            <th width="200px">Product Title</th>
            <th width="500px">Description</th>
            <th width="50px">Price</th>
            <th width="50px">Quantity</th>
            <th width="200px" colspan="2">Action</th>
        </tr>
    </thead>
    <body>
        <?php 
            foreach($result as $row){
        ?>
        <tr>
            <td width="50px"><?php echo $row["id"]; ?></td>
            <td width="200px"><?php echo $row["product_title"]; ?></td>
            <td width="500px"><?php echo $row["description"]; ?></td>
            <td width="50px"><?php echo $row["price"]; ?></td>
            <td width="50px"><?php echo $row["quantity"]; ?></td>
            <td width="100px" align="center">
                <a href="update_form.php?up_id=<?php echo $row['id'] ?>;">Update</a>
            </td>
            <td width="100px" align="center">
                <a href="delete.php?up_id=<?php echo $row['id'] ?>;">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </body>
</table>