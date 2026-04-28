<?php
    $con=mysqli_connect("localhost","root","","crud");

    if($con){
        echo '<script>
        alert("database connected..")
        </script>';

    }
?>