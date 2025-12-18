<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Add New Record</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="name" class="form-label">Name</label>
                           <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="email" class="form-label">Email</label>
                           <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="phone" class="form-label">Phone</label>
                           <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="address" class="form-label">Address</label>
                           <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="mb-3">
                           <button type="submit" name="save_record" class="btn btn-primary">Save Record</button>
                        </div>
                        
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>



   


<?php


  include 'database.php';


if (isset($_POST['save_record'])) {

   $nameValue = $_POST['name'];
   $emailValue = $_POST['email'];
   $phoneValue = $_POST['phone'];
   $addressValue = $_POST['address'];


   $sql = "INSERT INTO basic_crud (name, email, phone, address) VALUES ('$nameValue', '$emailValue', '$phoneValue', '$addressValue')";

   $result = mysqli_query($conn, $sql);

   if ($result) {

      header('Location: show.php');
      echo "Record added successfully.";

   } else {

      echo "Error adding record: " . mysqli_error($conn);
   }

   // echo $nameValue;
   // echo $emailValue;
   // echo $phoneValue;
   // echo $addressValue;

}
   




?>










   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>