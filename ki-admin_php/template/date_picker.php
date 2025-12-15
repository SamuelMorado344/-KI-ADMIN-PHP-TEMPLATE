<!DOCTYPE html>
<html lang="en">

<head>
<?php include('../layout/meta.php') ?>
    <!--    flatpickr css-->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/datepikar/flatpickr.min.css">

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
                        <h4 class="main-title">Date Picker</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a class="f-s-14 f-w-500" href="#">
                      <span>
                        <i class="ph-duotone  ph-cardholder f-s-16"></i>  Forms elements
                      </span>
                                </a>
                            </li>
                            <li class="active">
                                <a class="f-s-14 f-w-500" href="#">Date Picker</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->

                <div class="row app-form">
                    <!-- Basic start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Basic</h5>
                            </div>
                            <div class="card-body">
                                <div class="dates">
                                    <form>
                                        <input class="form-control basic-date" placeholder="YYYY-MM-DD" type="text">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Basic end -->
                    <!-- Time Picker start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Time Picker</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control date-time-picker" placeholder="12:00" type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Time Picker end -->
                    <!-- Datetime Picker start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Datetime Picker</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control time-picker" placeholder="YYYY-MM-DD" type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Datetime Picker end -->
                    <!-- Range Picker start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Range Picker</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control picker-range" placeholder="YYYY-MM-DD to YYYY-MM-DD"
                                           type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Range Picker end -->

                    <!-- Human-friendly Dates start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Human-friendly Dates</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control human-friendly-dates" placeholder="MM-DD-YYYY"
                                           type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Human-friendly Dates end -->
                    <!-- Multiple Dates start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Multiple Dates</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control multiple-dates" placeholder="YYYY-MM-DD" type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Multiple Dates end -->
                    <!-- Week Numbers start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Week Numbers</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control week-numbers" placeholder="YYYY-MM-DD" type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Week Numbers end -->

                    <!-- Time Picker w/ Limits start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Time Picker with Limits</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control time-picker-limits" placeholder="YYYY-MM-DD"
                                           type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Time Picker w/ Limits end -->
                    <!-- 24-hour Time Picker start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>24 hour Time Picker</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control hour-time-picker mb-2" placeholder="YYYY-MM-DD"
                                           type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- 24-hour Time Picker end -->
                    <!-- Inline start -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Inline</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <input class="form-control inline mb-2" placeholder="YYYY-MM-DD" type="text">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Inline end -->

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

<script src="../assets/vendor/datepikar/flatpickr.js"></script>

<!--js-->
<script src="../assets/js/date_picker.js"></script>

</body>
</html>
