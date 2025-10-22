<?php
session_start();

require "../classes/Product.php";

$product_obj = new Product;

$product = $product_obj->getProduct($_GET['id']); //return an array. //これでURLのIDを取得。
//print_r($user)
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <!-- boostrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fontawsome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- customize css -->
    <link rel="stylesheet" href="../assets/CSS/style.css">

</head>

<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom:80px">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                <h1 class="h3">Products</h1>
            </a>
            <div class="navbar-nav">
                <span class="navbar-text"><?= $_SESSION['username'] ?></span>
                <form action="../actions/logout.php" method="post" class="d-flex ms-2">
                    <button type="submit" class="text-danger bg-transparent border-0">Log Out</button>
                </form>
            </div>
        </div>
    </nav>

      <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-warning"><i class="fa-solid fa-pencil text-warning"></i>Edit Product</h1>
                </div>

                <form action="../actions/edit-product.php?id=<?= $_GET['id'] ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="" value="<?= $product['product_name'] ?>" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>"  required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                        </div>
                    </div>

                    <button type="submit" name="button_add" class="btn btn-warning w-100 fw-semibold">EDIT</button>
                </form>
            </div>
        </div>
    </main>

</body>

</html>