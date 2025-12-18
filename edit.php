<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<?php


// getting id values from url code starts here
include 'database.php';
$id = $_GET['id'];
// print_r($id);

$sql="SELECT * FROM basic_crud WHERE id=$id";

$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
// print_r($row);
// getting id values from url code ends here




// update record code starts here
if (isset($_POST['update_record'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
  
    $update_sql = "UPDATE basic_crud SET name='$name', email='$email', phone='$phone', address='$address' WHERE id=$id";
  
    $update_result = mysqli_query($conn, $update_sql);
  
    if ($update_result) {
       header('Location: show.php');
       echo "Record updated successfully";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
  }

?>


   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Add Edit Record</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="name" class="form-label">Name</label>
                           <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="email" class="form-label">Email</label>
                           <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="phone" class="form-label">Phone</label>
                           <input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="address" class="form-label">Address</label>
                           <input type="text" name="address" value="<?php echo $row['address']; ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                           <button type="submit" name="update_record" class="btn btn-primary">Update Record</button>
                        </div>
                        
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>