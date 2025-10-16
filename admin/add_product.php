<?php

require '../DbConnection.php';

if (!empty($_POST['submit'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];
    $product_category = $_POST['product_category'];
    $product_image = '';

    // File upload starts
    if (!empty($_FILES['product_image']['name'])) {

        $image_directory = "uploads/product_image/";

        $product_image_name = rand() . $_FILES['product_image']['name'];

        $img_directory_name = $image_directory . $product_image_name;

        move_uploaded_file($_FILES['product_image']['tmp_name'], $img_directory_name);

        $product_image = $product_image_name;
    }
    // File upload ends

    // $insertQuery = "INSERT INTO products (product_name, product_price, product_description, product_category, product_image) VALUES ('$product_name', '$product_price', '$product_description', '$product_category', '$product_image')";
    $insertQuery = "INSERT INTO products (product_name, product_price, product_description, product_category, product_image)
    VALUES ('$product_name', '$product_price', '$product_description', '$product_category', '$product_image')";

    $response = mysqli_query($conn, $insertQuery);
    if ($response) {
        header("location:product_list.php?msg=product-created");
    } else {
        return header("location:add_product.php?msg=product-creation-failed");
    }
}

?>


<!DOCTYPE html>
<!-- beautify ignore:sta rt -->
<html
    lang="en"
    class="light-style layout-menu-fixed"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Dashboard - Feasne | Account settings</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <script src="assets/js/config.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <?php include 'includes/sidebar.php'; ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <?php include "includes/navbar.php"; ?>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Product Create</span></h4>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <h5 class="card-header">Add Product</h5>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Product Name</label>
                                                <input
                                                    type="text"
                                                    name="product_name"
                                                    class="form-control"
                                                    placeholder="Product Name" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Product Price</label>
                                                <input
                                                    type="text"
                                                    name="product_price"
                                                    class="form-control"
                                                    placeholder="Product Price" />
                                            </div>
                                            <div>
                                                <label for="exampleFormControlTextarea1" class="form-label">Product Description</label>
                                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="product_description"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlSelect1" class="form-label">Product Category</label>
                                                <select class="form-select" name="product_category" id="exampleFormControlSelect1" aria-label="Default select example">
                                                    <option selected>Select Category</option>
                                                    <option value="burger">Burger</option>
                                                    <option value="pizza">Pizza</option>
                                                    <option value="pasta">Pasta</option>
                                                    <option value="fries">Fries</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">Product Image</label>
                                                <input
                                                    type="file"
                                                    name="product_image"
                                                    class="form-control" />
                                            </div>
                                            <div class="mb-3">
                                                <input type="submit" class="btn btn-success" name="submit" value="submit" />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- / Content -->

                <!-- Footer -->
                <?php include 'includes/footer.php'; ?>
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>