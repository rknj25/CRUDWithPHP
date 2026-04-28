<?php
    include('dbconnect.php');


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
        <div class="w-50 bg-white rounded p-3">
            <h1 class="text-center">View Data</h1>
                <table class="table table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                    <?php
                        $data=mysqli_query($con,"select * from crudOperation");
                        $row=mysqli_num_rows($data);
                        if($row>0){
                            while($r=mysqli_fetch_array($data)){
                                ?>
                                <tr>
                                    <td><?php echo $r['ID'] ?></td>
                                    <td><?php echo $r['Name'] ?></td>
                                    <td><?php echo $r['Email'] ?></td>
                                    <td><?php echo $r['Address'] ?></td>
                                    <td>
                                        <a href="update.php?id=<?php echo $r['ID']?>" class="btn btn-primary">Update</a>
                                        <a href="delete.php?delid=<?php echo $r['ID']?>" class="btn btn-success">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        }

                    ?>


                </table>
        </div>
</div>



    
</body>
</html>