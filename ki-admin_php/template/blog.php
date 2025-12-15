<!DOCTYPE html>
<html lang="en">

<head>
<?php include('../layout/meta.php') ?>

    <!-- glight css -->
    <link rel="stylesheet" href="../assets/vendor/glightbox/glightbox.min.css">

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
                        <h4 class="main-title">Blog</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a class="f-s-14 f-w-500" href="#">
                      <span>
                        <i class="ph-duotone  ph-stack f-s-16"></i> Apps
                      </span>
                                </a>
                            </li>
                            <li>
                                <a class="f-s-14 f-w-500" href="#">Blog Page</a>
                            </li>
                            <li class="active">
                                <a class="f-s-14 f-w-500" href="#">Blog</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->

                <!-- blog start -->
                <div class="row blog-section">
                    <!-- Technology start -->
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/01.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/01.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Technology</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 02.01.2021</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Web Development</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    Web development is the work involved in developing a website for the Internet or
                                    an intranet
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-primary position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/1.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0"> Bette Hagenes</h6>
                                        <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Technology end -->
                    <!-- Lifestyle start -->
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/02.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/02.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge">Lifestyle</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Photographs</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    “Photography is a way of feeling, of touching, of loving. What you have caught
                                    on film…”
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-dark position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/2.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0"> James Parker</h6>
                                        <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Lifestyle end -->
                    <!-- Travel start -->
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/04.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/04.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Travel</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Travel</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    Travel is the movement of people between distant geographical locations.To
                                    travel ...
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-danger position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/4.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0"> Emma Bennett</h6>
                                        <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Travel end -->
                    <!-- Sports start -->
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/06.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/06.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Sports</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Sports Blog</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    Sports have taught me so many valuable life lessons, from teamwork.
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-warning position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/3.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0">William Foster</h6>
                                        <p class="text-secondary f-s-12 mb-0">10day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Sports end -->

                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/05.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/05.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Travel</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 08.04.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Living in the Moment</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    “I believe the happiness we feel in relation to animals is immensely...
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-secondary position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/5.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0">Evelyn Morgan</h6>
                                        <p class="text-secondary f-s-12 mb-0">7day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/07.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/07.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Lifestyle</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Every sunset has a story.</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    You may not get to enjoy the beautiful foliage marked by the color-changing
                                    leaves...
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-success position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/11.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0"> Isabella Davis</h6>
                                        <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;"
                               href="../assets/images/blog-app/08.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/08.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Depot</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 1.08.2022</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2"> Webdesigner Depot</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    “With a name like "Webdesigner Depot," it's no wonder that this design news
                                    site...</p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-info position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/14.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0"> Oliver Brooks</h6>
                                        <p class="text-secondary f-s-12 mb-0">9day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card blog-card overflow-hidden">
                            <a class="glightbox img-hover-zoom" data-glightbox="type: image; zoomable: true;" href="../assets/images/blog-app/09.jpg">
                                <img alt="..." class="card-img-top" src="../assets/images/blog-app/09.jpg">
                            </a>
                            <div class="tag-container">
                                <span class="badge text-light-secondary">Life</span>
                            </div>
                            <div class="card-body">
                                <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 11.2.2019</p>
                                <a class="bloglink" href="./blog_read_more.php">
                                    <h5 class="title-text mb-2">Life As We Explore .</h5>
                                </a>
                                <p class="card-text text-secondary">
                                    Belgium has some of the most beautiful cities in this world and renowned with...
                                </p>
                                <div class="app-divider-v dashed py-3"></div>
                                <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                    <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-dark position-absolute">
                                        <img alt="avatar" class="img-fluid" src="../assets/images/avatar/12.png">
                                    </div>
                                    <div class="ps-5">
                                        <h6 class="text-dark f-w-500 mb-0">Liam Walker</h6>
                                        <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                    </div>
                                    <div>
                                        <div class="btn-group dropdown-icon-none">
                                            <button aria-expanded="false"
                                                    class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                    data-bs-auto-close="true"
                                                    data-bs-toggle="dropdown" type="button">
                                                <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                            class="dropdown-item text-success" href="#"><i
                                                                class="ti ti-archive"></i> Edit </a></li>
                                                <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                          href="#"><i class="ti ti-trash"></i>
                                                        Delete </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Collect Moments start -->
                    <div class="col-md-12 col-lg-6">
                        <div class="card vertical-blog mb-3 hover-effect overflow-hidden">
                            <div class="row g-0">
                                <div class="col-sm-4">
                                    <a class="glightbox img-hover-zoom"
                                       data-glightbox="type: image; zoomable: true;"
                                       href="../assets/images/blog-app/10.jpg">
                                        <img alt="..." class="card-img-top" src="../assets/images/blog-app/10.jpg">
                                    </a>

                                </div>
                                <div class="col-sm-8">
                                    <div class="card-body">
                                        <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2024
                                        </p>
                                        <a href="./blog_read_more.php">
                                            <h5 class="title-text mb-3 bloglink">Collect Moments</h5>
                                        </a>
                                        <p class="card-text text-secondary">
                                            "This is what holidays, travels, vacations are about. It is not really
                                            rest or even leisure we
                                            chase.
                                        </p>
                                        <p class="card-text text-secondary">
                                            "We tend to put values on what we buy such as a new car, which we may
                                            value at $30,000. However when it comes to experiences."
                                        </p>
                                        <div class="app-divider-v mb-2"></div>
                                        <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                            <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-dark position-absolute">
                                                <img alt="avatar" class="img-fluid"
                                                     src="../assets/images/avatar/11.png">
                                            </div>
                                            <div class="ps-5">
                                                <h6 class="text-dark f-w-500 mb-0"> Sophia Mitchell</h6>
                                                <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                            </div>
                                            <div>
                                                <div class="btn-group dropdown-icon-none">
                                                    <button aria-expanded="false"
                                                            class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                            data-bs-auto-close="true"
                                                            data-bs-toggle="dropdown" type="button">
                                                        <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                                    class="dropdown-item text-success" href="#"><i
                                                                        class="ti ti-archive"></i> Edit </a></li>
                                                        <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                                  href="#"><i
                                                                        class="ti ti-trash"></i> Delete </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Collect Moments end -->

                    <!-- just me self start -->
                    <div class="col-md-12 col-lg-6">
                        <div class="card vertical-blog mb-3 hover-effect overflow-hidden">
                            <div class="row g-0">
                                <div class="col-sm-4">
                                    <a class="glightbox img-hover-zoom"
                                       data-glightbox="type: image; zoomable: true;"
                                       href="../assets/images/blog-app/11.jpg">
                                        <img alt="..." class="card-img-top" src="../assets/images/blog-app/11.jpg">
                                    </a>
                                </div>
                                <div class="col-sm-8">
                                    <div class="card-body">
                                        <p class="text-body-secondary"><i class="ti ti-calendar-due"></i> 25.03.2024
                                        </p>
                                        <a href="./blog_read_more.php">
                                            <h5 class="title-text mb-2 bloglink">Just Me, Myslef & Coffee</h5>
                                        </a>
                                        <p class="card-text text-secondary">
                                            Coffee is the fuel that keeps our designers and engineers, movers and
                                            shakers going all day
                                            long.
                                        </p>
                                        <p class="card-text text-secondary">
                                            "Coffee is the best thing to douse the sunrise with."
                                            "Coffee is always a good idea."
                                        </p>

                                        <div class="app-divider-v mb-2"></div>
                                        <div class="d-flex justify-content-between align-items-center gap-2 position-relative">
                                            <div class="h-40 w-40 d-flex-center b-r-10 overflow-hidden bg-dark position-absolute">
                                                <img alt="avatar" class="img-fluid"
                                                     src="../assets/images/avatar/12.png">
                                            </div>
                                            <div class="ps-5">
                                                <h6 class="text-dark f-w-500 mb-0"> Henry Powell</h6>
                                                <p class="text-secondary f-s-12 mb-0">1day ago</p>
                                            </div>
                                            <div>
                                                <div class="btn-group dropdown-icon-none">
                                                    <button aria-expanded="false"
                                                            class="btn border-0 icon-btn b-r-4 dropdown-toggle"
                                                            data-bs-auto-close="true"
                                                            data-bs-toggle="dropdown" type="button">
                                                        <i class="ti ti-dots-vertical f-s-18 text-dark"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li data-bs-target="#exampleModal" data-bs-toggle="modal"><a
                                                                    class="dropdown-item text-success" href="#"><i
                                                                        class="ti ti-archive"></i> Edit </a></li>
                                                        <li class="delete-btn"><a class="dropdown-item text-danger"
                                                                                  href="#"><i
                                                                        class="ti ti-trash"></i> Delete </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- just me self end -->
                </div>
                <!-- blog end -->
            </div>
        </main>
    </div>



    <!-- footer -->
    <?php
    include('../layout/footer.php');
    ?>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="app-form">
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" class="form-control">
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="floatingInput1"
                               placeholder="Blog Title" value="Web Development">
                        <label for="floatingInput1">Blog Title</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control"
                                  placeholder="Type a comment here"></textarea>
                        <label>Blog Discription</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="floatingInput2">
                        <label for="floatingInput2">Blog Date</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!--customizer-->
<div id="customizer"></div>



<!-- Javascript -->
<?php
include('../layout/script.php');
?>

<!-- Glight js -->
<script src="../assets/vendor/glightbox/glightbox.min.js"></script>

<!--js-->
<script src="../assets/js/blog.js"></script>

</body>
</html>
