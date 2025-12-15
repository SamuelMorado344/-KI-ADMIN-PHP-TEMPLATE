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
                        <h4 class="main-title">Heatmap</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a href="#" class="f-s-14 f-w-500">
                      <span>
                        <i class="ph-duotone  ph-chart-pie-slice f-s-16"></i> Chart
                      </span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#" class="f-s-14 f-w-500">
                      <span>
                        Apexcharts
                      </span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#" class="f-s-14 f-w-500">Heatmap</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->
                <div class="row">
                    <!-- Basic Heatmap – Single Series start  -->
                    <div class="col-xl-6">
                        <div class="card equal-card">
                            <div class="card-header">
                                <h5> Basic Heatmap – Single Series </h5>
                            </div>
                            <div class="card-body">
                                <div id="heatmap1"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Basic Heatmap – Single Series start  -->
                    <!-- Heatmap – Multiple Series start  -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Heatmap – Multiple Series </h5>
                            </div>
                            <div class="card-body">
                                <div id="heatma2"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Heatmap – Multiple Series end  -->
                    <!-- Heatmap – Color Range start  -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Heatmap – Color Range</h5>
                            </div>
                            <div class="card-body">
                                <div id="heatma3"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Heatmap – Color Range start  -->
                    <!-- Heatmap – Range without Shades start  -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5> Heatmap – Range without Shades</h5>
                            </div>
                            <div class="card-body">
                                <div id="heatma4"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Heatmap – Range without Shades end  -->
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
<script src="../assets/js/heatmap.js"></script>

</body>
</html>
