<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management System</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/iconly/bold.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.svg') ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.dataTables.css" />

</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="index.html"><img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="Logo" srcset=""></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item">
                            <a href="<?= base_url('Asseto') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?= base_url('/Dragers/Vendor'); ?>" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>Vendors</span>
                            </a>
                        </li>

                        <li class="sidebar-item has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-wallet2"></i>
                                <span>Categories</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Category'); ?>">Category</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Subcategory'); ?>">SubCategory</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Product'); ?>">Product</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?= base_url('/Dragers/Department'); ?>" class='sidebar-link'>
                                <i class="bi bi-basket-fill"></i>
                                <span>Departments</span>
                            </a>
                        </li>

                        <li class="sidebar-item active">
                            <a href="<?= base_url('/Dragers/Stock'); ?>" class='sidebar-link'>
                                <i class="bi bi-basket-fill"></i>
                                <span>Stock</span>
                            </a>
                        </li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-collection-fill"></i>
                                <span>Allocation</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Allocation'); ?>">Allocated List</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Allocation'); ?>">Non Allocated List</a>
                                </li>
                        
                            </ul>
                        </li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                            <i class="bi bi-cart-x-fill"></i>
                                <span>Scraps</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Scraped'); ?>">Scrap Allocated</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Scraped'); ?>">Scrap Not Allocated</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-stack"></i>
                                <span>Repair</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Repair'); ?>">Repaired List</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-bar-chart-fill"></i>
                                <span>History</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/History'); ?>">Show Asset History</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-graph-up"></i>
                                <span>Report</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item ">
                                    <a href="<?= base_url('/Dragers/Report'); ?>">Today Allocated List</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="ui-widgets-pricing.html">Today Scraped List</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="ui-widgets-todolist.html">Products List</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="ui-widgets-todolist.html">Department Vise Product List</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="ui-widgets-todolist.html">Repair List</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-title">Exit</li>

                        <li class="sidebar-item  ">
                            <a href="form-layout.html" class='sidebar-link'>
                                <i class="bi bi-power"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <h3>Add Asset Through Online Purchase</h3>
            </div>
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row p-2 mt-2">
                        <div class="col-md-8">
                            <form action="">
                                <fieldset>
                                    <legend>Vendor Details</legend>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="first-name-vertical">Source Type <span class="text-danger">*</span></label>
                                                <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Source Type">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="first-name-vertical">Source Name <span class="text-danger">*</span></label>
                                                <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Source Name">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="first-name-vertical">Product Name <span class="text-danger">*</span></label>
                                                <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Product Name">
                                            </div>
                                        </div>                                         
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="first-name-vertical">Date Of Purchase <span class="text-danger">*</span></label>
                                                <input type="date" id="first-name-vertical" class="form-control" >
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="first-name-vertical">Date Of Delivery <span class="text-danger">*</span></label>
                                                <input type="date" id="first-name-vertical" class="form-control">
                                            </div>
                                        </div>                                         
                                    </div>
                                </fieldset>
                                <fieldset class="mt-3">
                                    <legend>Product Details</legend>
                                    <div class="row mt-4">
                                        <div class="col">
                                            <h6>Company</h6>
                                            <div class="input-group mb-3">
                                            <!-- <label class="input-group-text" for="inputGroupSelect01">Options</label> -->
                                                <select class="form-select" id="inputGroupSelect01">
                                                    <option selected>Choose Company Name</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h6>Purchase Order</h6>
                                            <div class="input-group mb-3">
                                            <!-- <label class="input-group-text" for="inputGroupSelect01">Options</label> -->
                                                <select class="form-select" id="inputGroupSelect01">
                                                    <option selected>Choose Purchase Order</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h6>Product Name</h6>
                                            <div class="input-group mb-3">
                                            <!-- <label class="input-group-text" for="inputGroupSelect01">Options</label> -->
                                                <select class="form-select" id="inputGroupSelect01">
                                                    <option selected>Choose Product Name</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#productDetails"
                                                    role="tab" aria-controls="home" aria-selected="true">Product Details</a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#productDescription"
                                                    role="tab" aria-controls="profile" aria-selected="false">Product Description</a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="contact-tab" data-bs-toggle="tab" href="#allocatorDetails"
                                                    role="tab" aria-controls="contact" aria-selected="false">Verifier Details</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="productDetails" role="tabpanel" aria-labelledby="home-tab">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Brand Name<span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Brand Name">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Model Number <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Model Number">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Units <span class="text-danger">*</span></label>
                                                            <select class="form-select" id="inputGroupSelect01">
                                                                <option selected>Choose...</option>
                                                                <option value="1">One</option>
                                                                <option value="2">Two</option>
                                                                <option value="3">Three</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Size <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Size">
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Warranty <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Warranty">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Quantity <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Quantity">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Total Amount <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Total Amount">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Asset Description <span class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="1"></textarea>
                                                        </div>
                                                    </div> 
                                                </div>    
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Payment Method <span class="text-danger">*</span></label>
                                                            <select class="form-select" id="inputGroupSelect01">
                                                                <option selected>Choose...</option>
                                                                <option value="1">One</option>
                                                                <option value="2">Two</option>
                                                                <option value="3">Three</option>
                                                            </select>
                                                        </div>
                                                    </div>       
                                                </div>


                                            </div>
                                          
                                            <div class="tab-pane fade" id="productDescription" role="tabpanel" aria-labelledby="profile-tab">
                                                
                                            </div>

                                            <div class="tab-pane fade" id="allocatorDetails" role="tabpanel" aria-labelledby="contact-tab">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Asset Verifier Name <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Asset Verifier Name">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="first-name-vertical">Asset Verifier Number <span class="text-danger">*</span></label>
                                                            <input type="text" id="first-name-vertical" class="form-control" name="fname" placeholder="Asset Verifer Number">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                        <div class="col-md-4 border border-2">
                            <h5 class="mt-1 text-center p-2 bg-primary text-white">Products List</h5>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ProductName</th>
                                            <th>Quantity</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js')?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js')?>"></script>

    <script src="<?= base_url('assets/vendors/apexcharts/apexcharts.js')?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js')?>"></script>

    <script src="<?= base_url('assets/js/main.js')?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.1.5/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.1.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.colVis.min.js"></script>
    <script>
       
    </script>
</body>

</html>