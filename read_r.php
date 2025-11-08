<?php
    require('config.php');
    
    $result=select_sql('resigter', 'user_name,email,password', 'id=1');
    echo"<pre>";
    print_r($result);
?>