<?php
    require('config.php');
    
    $result=select_sql('resigter');
?>

<table border="1">
    <thead>
        <tr>
            <th width="50px">Id</th>
            <th width="200px">First Name</th>
            <th width="150px">User Name</th>
            <th width="250px">Email</th>
            <th width="50px">Password</th>
            <th width="200px" colspan="2">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            foreach($result as $row){
        ?>
        <tr>
            <td width="50px"><?php echo $row["id"]; ?></td>
            <td width="200px"><?php echo $row["first_name"]; ?></td>
            <td width="150px"><?php echo $row["user_name"]; ?></td>
            <td width="250px"><?php echo $row["email"]; ?></td>
            <td width="50px"><?php echo $row["password"]; ?></td>
            <td width="100px" align="center">                
                <a href="update_form.php?up_id=<?php echo $row['id']; ?>">Update</a>
            </td>
            <td width="100px" align="center">
                <a href="delete_controller.php?del_id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </tbody>
</table>