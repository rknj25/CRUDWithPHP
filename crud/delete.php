<?php
    include('dbconnect.php');
    if(isset($_GET['delid'])){
        $id=$_GET['delid'];
        $sql=mysqli_query($con,"DELETE from crudoperation where ID='$id'");
        if($sql)
            {
                   echo '<script> alert("data Deleted..");</script>';
        echo "<script> document.location = 'view.php';</script>";
            }
    }

?>