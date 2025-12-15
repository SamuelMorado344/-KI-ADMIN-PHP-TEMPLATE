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
                        <h4 class="main-title">Orders list</h4>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a class="f-s-14 f-w-500" href="#">
                      <span>
                        <i class="ph-duotone  ph-stack f-s-16"></i> Apps
                      </span>
                                </a>
                            </li>
                            <li>
                                <a class="f-s-14 f-w-500" href="#">E-shop</a>
                            </li>
                            <li class="active">
                                <a class="f-s-14 f-w-500" href="#">Orders list</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->

                <div class="row">
                    <div class="card">
                        <div class="card-body p-0">
                            <!-- table -->
                            <div class="order-list-datatable app-scroll table-responsive">
                                <table class="table table-bottom-border align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>
                                            <label class="check-box mb-0">
                                                <input id="select-all" type="checkbox">
                                                <span class="checkmark outline-secondary ms-2 "></span>
                                            </label>
                                        </th>
                                        <th>Order Id</th>
                                        <th class="text-start" scope="col">Customer</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Order Date</th>
                                        <th scope="col">Payment</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>#LA098</td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-primary">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/1.png">
                                            </div>
                                            <span class="title-text mb-0">Bette Hagenes</span>
                                        </td>
                                        <td>Mens Zen Walking Shoe</td>
                                        <td><span class="badge text-light-info">CANCELLED</span></td>
                                        <td>5 Apr,2024 6:05 PM</td>
                                        <td>Mastercard</td>
                                        <td>$590</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>#LA19</td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-secondary">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/2.png">
                                            </div>
                                            <span class="title-text mb-0">Mark Dev</span>
                                        </td>
                                        <td>Mens Zen Walking Shoe</td>
                                        <td><span class="badge text-light-danger"> DELIVERED</span></td>
                                        <td>8 july,2024 1:15 PM</td>
                                        <td>Visa</td>
                                        <td>$410</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>#LA025</td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-success">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/3.png">
                                            </div>
                                            <span class="title-text mb-0">Fleta Walsh</span>
                                        </td>
                                        <td>Mens ExquisiteFormal</td>
                                        <td><span class="badge text-light-primary"> INPROGRESS</span></td>
                                        <td>5 sep,2024 5:11PM</td>
                                        <td> Code</td>
                                        <td>$75</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>#LA050</td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-danger">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/4.png">
                                            </div>
                                            <span class="title-text mb-0">Bette Hagenes</span>
                                        </td>
                                        <td>Men's Sports Shoes</td>
                                        <td><span class="badge text-light-success"> PICKUPS</span></td>
                                        <td>9 jan,2024 2:41PM</td>
                                        <td>Paypal</td>
                                        <td>$111</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>
                                            #LA123
                                        </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-warning">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/5.png">
                                            </div>
                                            <span class="title-text mb-0">Emery McKenzie</span>
                                        </td>
                                        <td>Leather jacket for men</td>
                                        <td><span class="badge text-light-danger">DELIVERED</span></td>
                                        <td>1 jan,2024 4:00PM</td>
                                        <td>Mastercard</td>
                                        <td>$20</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>
                                            #LA044
                                        </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-info">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/6.png">
                                            </div>
                                            <span class="title-text mb-0">Fleta Walsh</span>
                                        </td>
                                        <td> Apple Watch Series 5</td>
                                        <td><span class="badge text-light-secondary"> RETURNS</span></td>
                                        <td>10 feb,2024 6:11PM</td>
                                        <td> Visa</td>
                                        <td>$75</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>
                                            #LA022
                                        </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-light">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/5.png">
                                            </div>
                                            <span class="title-text mb-0">Bette Hagenes</span>
                                        </td>
                                        <td>Amazon Brand - House</td>
                                        <td><span class="badge text-light-primary">INPROGRESS</span></td>
                                        <td>15 oct,2024 1:51PM</td>
                                        <td>Paypal</td>
                                        <td> $999</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>
                                            #LA033
                                        </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-dark">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/07.png">
                                            </div>
                                            <span class="title-text mb-0">Fleta Walsh</span>
                                        </td>
                                        <td>Iconic Smartwatch</td>
                                        <td><span class="badge text-light-success"> PICKUPS</span></td>
                                        <td>19 oct,2024 6:55PM</td>
                                        <td>Visa</td>
                                        <td> $165</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <label class="check-box mb-0">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td>
                                            #LA098
                                        </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <div class="h-25 w-25 d-flex-center b-r-50 overflow-hidden text-bg-primary">
                                                <img alt="" class="img-fluid" src="../assets/images/avatar/08.png">
                                            </div>
                                            <span class="title-text mb-0">Lenora Bogisich</span>
                                        </td>
                                        <td>Leather jacket for men</td>
                                        <td><span class="badge text-light-primary"> INPROGRESS</span></td>
                                        <td>21 nov,2024 7:00PM</td>
                                        <td>Paypal</td>
                                        <td> $70</td>
                                        <td>
                                            <a class="btn btn-light-primary icon-btn w-30 h-30 b-r-22 me-2"
                                               href="orders_details.php" role="button"
                                               target="_blank"> <i
                                                        class="ti ti-eye"></i></a>
                                            <button class="btn btn-light-success icon-btn w-30 h-30 b-r-22 me-2"
                                                    data-bs-target="#staticBackdrop"
                                                    data-bs-toggle="modal" type="button">
                                                <i class="ti ti-edit"></i></button>
                                            <button class="btn btn-light-danger icon-btn w-30 h-30 b-r-22 delete-btn"
                                                    type="button">
                                                <i
                                                        class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- table -->
                        </div>
                    </div>
                </div>
            </div>
        </main>


    </div>



    <!-- footer -->
    <?php
    include('../layout/footer.php');
    ?>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="app-form">
                        <div class="mb-3">
                            <label for="Customer" class="form-label">Customer</label>
                            <input type="text" class="form-control" placeholder="Bette Hagenes" id="Customer">
                        </div>
                        <div class="mb-3">
                            <label for="Product" class="form-label">Product</label>
                            <input type="text" class="form-control" placeholder="jacket" id="Product">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Order Date</label>
                            <input type="datetime-local" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="Payment" class="form-label">Payment Method</label>
                            <select class="form-select" id="Payment">
                                <option selected="">select Your Payment Method</option>
                                <option value="1">Mastercard</option>
                                <option value="2">Visa</option>
                                <option value="3">Paypal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" placeholder="Enter Amount">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Edit</button>
                </div>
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

</body>
</html>
