<?php
 session_start();

 require "../classes/user.php";

 $users = new user;
 $all_users = $users->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 
     <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php
 include "main-nav.php";
?>

<main class="container my-5 px-0">
    <div class="row">
           <h2 class="fw-bold">Product List</h2>
           <a href="add-product.php" class="text-info" style="text-align: right;" title="add">
            <i class="fa-solid fa-plus"></i>
           </a> 
           
    </div>    

        <table class="table table-hover align-middle">
          <thead class="table-dark text-white">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th></th>
                <th></th>
            </tr>
          </thead>
          <tbody>
            <?php
            while ($user = $all_users->fetch_assoc())
                {
            ?>
                <tr>
                    <td><?= $user['id']?></td>
                    <td><?= $user['product_name']?></td>
                    <td><?= $user['price']?></td>
                    <td><?= $user['quantity']?></td>
                    <div class="row">
                    <td>
                        <?php
                         if($_SESSION['id'] == $user['id'])
                            {
                         ?>
                         <a href="edit-product.php" class="btn btn-warning" title="Edit">
                            <i class="fa-regular fa-pen-to-square"></i>
                         </a>
                         <a href="delete-product.php" class="btn btn-danger" title="Delete">
                            <i class="fa-regular fa-trash-can"></i>
                         </a>
                         <?php
                            }
                        ?>
                    </td>
                    </div>
                    <td>
                        <?php
                         if($_SESSION['id'] == $user['id'])
                            {
                         ?>
                         <a href="buy-product.php" class="btn btn-success" title="buy">
                            <i class="fa-regular fa-pen-to-square"></i>
                             <?php
                            }
                        ?>
                         </a>
                    </td>
                </tr>
            <?php
                }
            ?>
          </tbody>
        </table>
    
</main>
    
</body>
</html>