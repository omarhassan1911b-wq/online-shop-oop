<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body class="d-flex flex-column min-vh-100">


<nav class="navbar navbar-expand-lg navbar-dark shop-nav">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">Online Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
    <li class="nav-item">
            <a class="nav-link" href="index.php">All Products</a>
            </li>
                
                <li class="nav-item">
                <a class="btn btn-light btn-sm fw-semibold ms-lg-3" href="add.php">+ Add Product</a>
                </li>

        
    </ul>

    </div>
</div>
</nav>

<div class="container mt-3">
<?php if($success=$session->flash("success")){?>
    <div class="alert alert-success shadow-sm mt-4 mb-0"><?php echo $success;?></div>
<?php }?>
<?php if($errors=$session->flash("errors")){?>
    <div class="alert alert-danger shadow-sm mt-4 mb-0">
    <?php foreach($errors as $error){?>
        <p class="mb-0"><?php echo $error;?></p>
    <?php }?>
    </div>
<?php }?>
</div>
