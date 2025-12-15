<!DOCTYPE html>
<html lang="en">

<head>
<?php include('../layout/meta.php') ?>

    <!-- apexcharts css-->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/apexcharts.css">

    <!-- css -->
   <?php
    include('../layout/css.php');
    ?>
</head>

<body>

<div class="app-wrapper">
<!-- app loader -->
<?php include('../layout/app-loader.php') ?>

    <?php
    include('../layout/sidebar.php');
    ?>

    <div class="app-content">
        <!-- header -->
        <?php
        include('../layout/header.php');
        ?>

        <!-- main section -->
        <main>
            <div class="container-fluid">
                <!-- Breadcrumb start -->
                <div class="row m-1">
                    <div class="col-12 ">
                        <h4 class="main-title">Scatter</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a class="f-s-14 f-w-500" href="#">
                      <span>
                        <i class="ph-duotone  ph-chart-pie-slice f-s-16"></i> Chart
                      </span>
                                </a>
                            </li>
                            <li class="">
                                <a class="f-s-14 f-w-500" href="#">
                      <span>
                        Apexcharts
                      </span>
                                </a>
                            </li>
                            <li class="active">
                                <a class="f-s-14 f-w-500" href="#">Scatter</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->
                <div class="row">
                    <!-- Scatter (XY) Chart start -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5> Scatter (XY) Chart</h5>
                            </div>
                            <div class="card-body">
                                <div id="scatter1"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Scatter (XY) Chart end -->

                    <!-- Scatter – Image fill start -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5> Scatter – Image fill</h5>
                            </div>
                            <div class="card-body">
                                <div id="scatter3"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Scatter – Image fill end -->
                </div>
            </div>
        </main>
    </div>



    <!-- footer -->
    <?php
    include('../layout/footer.php');
    ?>
</div>

<!--customizer-->
<div id="customizer"></div>



<!-- Javascript -->
<?php
include('../layout/script.php');
?>

<!-- apexcharts-->
<script src="../assets/vendor/apexcharts/apexcharts.min.js"></script>

<!-- js-->
<script src="../assets/js/scatter.js"></script>

</body>
</html>
