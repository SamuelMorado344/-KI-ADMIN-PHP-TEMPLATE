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

    <!-- Body main section starts -->
    <div class="w-100">
        <div class="container-fluid">
            <!-- ki-admin Comming Soon start -->
            <div class="row">
                <div class="col-12 p-0">
                    <div class="coming-soon">
                        <div class="coundown-timmer p-5">
                            <div class="content">
                                <h2 class="text-dark">ki-admin Comming Soon</h2>
                                <p class="font-coming-p">
                                    Our Website Under Construction, We Are Working on it, We Will Ready to Lunch it
                                    After
                                </p>
                            </div>
                            <div class="timmer-content">
                                <div class="time">
                                    <span class="numbers" id="days">00</span>
                                    <span>Days</span>
                                </div>
                                <div class="time">
                                    <span class="numbers" id="hours">00</span>
                                    <span>Hours</span>
                                </div>
                                <div class="time">
                                    <span class="numbers" id="minutes">00</span>
                                    <span>Minutes</span>
                                </div>
                                <div class="time">
                                    <span class="numbers" id="seconds">00</span>
                                    <span>Second</span>
                                </div>
                            </div>

                            <!-- <h3 class="text-secondary mb-4">Subscribe Now to Get Updates</h3> -->
                            <div class="app-form mb-3 mt-4">
                                <input class="form-control form-control-lg m-auto text-center coming-soon-input"
                                       id="username"
                                       placeholder="Enter an Email" type="email">

                            </div>
                            <a class="btn btn-primary btn-xl" href="coming_soon.php">Subscribe Now</a>

                        </div>
                    </div>
                </div>
            </div>
            <!-- ki-admin Comming Soon end -->
        </div>
    </div>
    <!-- Body main section ends -->

</div>


<!-- Javascript -->

<!-- latest jquery-->
<script src="../assets/js/jquery-3.6.3.min.js"></script>

<!-- Bootstrap js-->
<script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>

<!--js-->
<script src="../assets/js/coming_soon.js"></script>
</body>
</html>
