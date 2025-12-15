<!DOCTYPE html>
<html lang="en">

<head>
<?php include('../layout/meta.php') ?>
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
                        <h4 class="main-title">Google Maps</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a href="#" class="f-s-14 f-w-500">
                      <span>
                        <i class="ph-duotone  ph-map-pin-line f-s-16"></i> Map
                      </span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#" class="f-s-14 f-w-500">Google Maps</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->

                <div class="row">
                    <!-- Terrain Type Map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Terrain Type Map</h5>
                            </div>

                            <div class="card-body">
                                <div class="w-100 h-400" id="mapTypes"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Terrain Type Map start  -->

                    <!-- satellite Type Map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>satellite Type Map</h5>
                            </div>

                            <div class="card-body">
                                <div class="w-100 h-400" id="mapTypes1"></div>
                            </div>
                        </div>
                    </div>
                    <!-- satellite Type Map end  -->



                    <!-- Polygons map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Polygons</h5>
                            </div>

                            <div class="card-body">
                                <div class="w-100 h-400" id="map-types"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Polygons map end  -->





                    <!-- Google Map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Google Map</h5>
                            </div>

                            <div class="card-body">
                                <div class="w-100 h-400" id="g-map"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Google Map end  -->
                    <!-- Markers Map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Markers Map</h5>
                            </div>

                            <div class="card-body">
                                <div class="w-100 h-400" id="mapMarkers"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Markers Map end  -->



                    <!-- Overlays Map start  -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Overlays Map</h5>
                            </div>
                            <div class="card-body">
                                <div class="w-100 h-400" id="mapOverlays"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Overlays Map end  -->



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


<!-- google maps api -->
<script src="https://maps.google.com/maps/api/js"></script>

<!--  gmaps plugins -->
<script src="../assets/vendor/googlemap/gmaps.js"></script>

<!-- google-map js -->
<script src="../assets/js/google-map.js"></script>

</body>
</html>
