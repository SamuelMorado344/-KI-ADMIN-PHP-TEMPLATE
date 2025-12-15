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
                        <h4 class="main-title">Radar</h4>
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
                                <a class="f-s-14 f-w-500" href="#">Radar</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->
                <div class="row">
                    <!-- Basic Radar Chart start -->
                    <div class="col-sm-12 col-md-6 col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Basic Radar Chart</h5>
                            </div>
                            <div class="card-body">
                                <div id="radar1"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Basic Radar Chart end -->
                    <!-- Radar Chart – Multiple Series start -->
                    <div class="col-sm-12 col-md-6 col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Radar Chart – Multiple Series</h5>
                            </div>
                            <div class="card-body">
                                <div id="radar2"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Radar Chart – Multiple Series end -->
                    <!-- Radar Chart – Polygon Fill start -->
                    <div class="col-sm-12 col-md-6 col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Radar Chart – Polygon Fill</h5>
                            </div>
                            <div class="card-body">
                                <div id="radar3"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Radar Chart – Polygon Fill end -->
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
<script src="../assets/js/radar_chart.js"></script>

</body>
</html>
