<?php
 session_start();

 require "../classes/user.php";

 $users = new User();

 if(isset($_POST['add_product'])){
    $users->addProducts($_POST);
 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 

</head>
<body class="bg-light min-vh-100 d-flex align-items-center justify-content-center">

<div class="bg-white p-5 rounded-3 shadow-sm w-100" style="max-width: 700px;">
    
    <div class="d-flex align-items-center justify-content-center text-info mb-4">
        <h1 class="fw-bold fs-1 m-0"><i class="fa-solid fa-shop"></i> Add Product</h1>
    </div>

    <form action="" method="POST">
        
        <div class="mb-4">
            <label for="product_name" class="form-label text-secondary small fw-medium">Product Name</label>
            <input type="text" id="product_name" name="product_name" class="form-control form-control-lg">
        </div>

        <div class="row mb-5">
            <div class="col-6">
                <label for="price" class="form-label text-secondary small fw-medium">Price</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-light text-dark fw-normal" id="basic-addon1">$</span>
                    <input type="number" id="price" name="price" class="form-control" aria-describedby="basic-addon1">
                </div>
            </div>

            <div class="col-6">
                <label for="quantity" class="form-label text-secondary small fw-medium">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="form-control form-control-lg">
            </div>
        </div>

        <button type="submit" name="add_product" class="btn btn-info btn-lg w-100 text-dark fw-medium py-3 shadow-sm">Add</button>
    </form>
</div>

    
</body>
</html>