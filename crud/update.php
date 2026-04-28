<?php

    include('dbconnect.php');

    if(isset($_POST['submit'])){
        $id=$_GET['id'];
        $name=$_POST['name'];
        $email=$_POST['email'];
        $address=$_POST['address'];

    $sql=mysqli_query($con,"update crudOperation set Name='$name',Email='$email',Address='$address' where ID='$id'");
    if($sql){
        echo '<script> alert("data Updated..");</script>';
        echo "<script> document.location = 'view.php';</script>";
    }

    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</head>
<body>
        

        <div class="bg-dark d-flex justify-content-center align-items-center w-100 vh-100">
                <div class="w-25 bg-white rounded p-3">
                <h1 class="text-center">Update Data</h1>
                <?php
                    $id=$_GET['id'];
                    $query=mysqli_query($con,"select * from crudOperation where ID='$id'");
                    while($row=mysqli_fetch_array($query)){
                ?>
                <form action="" method="post">
                        <div class="mb-2">
                            <input type="text" name="name" value="<?php echo $row['Name'] ?>" placehoder="enter the name" class="form-control">
                        </div>
                        <div class="mb-2">
                            <input type="email" name="email" value="<?php echo $row['Email'] ?>" placehoder="enter the email" class="form-control">
                        </div>
                        <div class="mb-2">
                            <input type="text" name="address" value="<?php echo $row['Address'] ?>" placehoder="enter the address" class="form-control">
                        </div>
                        <?php } ?>
                        <button type="submit" name="submit" class="form-control btn btn-danger">Submit</button>
                    </form>
                </div>
        </div>

</body>
</html>