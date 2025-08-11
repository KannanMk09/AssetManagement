<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management System</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/easy-autocomplete/1.3.5/easy-autocomplete.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/easy-autocomplete/1.3.5/easy-autocomplete.themes.css">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/iconly/bold.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.svg') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/choices.js/choices.min.css')?>"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.dataTables.css" />

    <style>
        .easy-autocomplete-container ul {
            max-height: 300px; /* Adjust height as needed */
            overflow-y: auto;  /* Enables vertical scrolling */
            border: 1px solid #ccc; /* Optional for better visibility */
        }
    </style>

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
                <h3>Add Asset Through Purchase Order</h3>
            </div>
            <div class="page-content">
                <!-- <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel33">Vendor Details</h4>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>                        
                            </div>
                            <form id="vendorLogin" method="post">
                                <div class="modal-body">
                                    <div class="row gap-4">
                                        <div class="col">
                                            <label>Vendor Name: </label>
                                            <div class="form-group">
                                                <input type="text" placeholder="Vendor Name" id="vendorName" name="vendorName" class="form-control">
                                                <p class="text-danger mx-1" id="vendorError"></p>
                                            </div>
                                            <label>Company Name: </label>
                                            <div class="form-group">
                                                <input type="text" placeholder="Company Name" id="vendorCompany" name="vendorCompany" class="form-control">
                                                <p class="text-danger mx-1" id="companyError"></p>
                                            </div>
                                            <label>Mobile: </label>
                                            <div class="form-group">
                                                <input type="number" placeholder="Mobile" id="vendorMobile" name="vendorMobile" class="form-control">
                                                <p class="text-danger mx-1" id="mobileError"></p>
                                            </div>
                                            <label>Email: </label>
                                            <div class="form-group">
                                                <input type="email" placeholder="email" id="vendorEmail" name="vendorEmail" class="form-control">
                                                <p class="text-danger mx-1" id="emailError"></p>
                                            </div>
                                            </div>
                                            <div class="col">
                                            <label>State: </label>
                                            <div class="form-group">
                                                <select class="choices form-select" id="vendorState" name="vendorState" >
                                                        <option value="" >Select State</option>
                                                        <option value="AndraPradesh">Andra Pradesh</option>
                                                        <option value="ArunachalPradesh">Arunachal Pradesh</option>
                                                        <option value="Assam">Assam</option>
                                                        <option value="Bihar">Bihar</option>
                                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                                        <option value="Goa">Goa</option>
                                                        <option value="Gujarat">Gujarat</option>
                                                        <option value="Haryana">Haryana</option>
                                                        <option value="HimachalPradesh">Himachal Pradesh</option>
                                                        <option value="JammuKashmir">Jammu and Kashmir</option>
                                                        <option value="Jharkhand">Jharkhand</option>
                                                        <option value="Karnataka">Karnataka</option>
                                                        <option value="Kerala">Kerala</option>
                                                        <option value="MadhyaPradesh">Madhya Pradesh</option>
                                                        <option value="Maharashtra">Maharashtra</option>
                                                        <option value="Manipur">Manipur</option>
                                                        <option value="Meghalaya">Meghalaya</option>
                                                        <option value="Mizoram">Mizoram</option>
                                                        <option value="Nagaland">Nagaland</option>
                                                        <option value="Odisha">Odisha</option>
                                                        <option value="Punjab">Punjab</option>
                                                        <option value="Rajasthan">Rajasthan</option>
                                                        <option value="Sikkim">Sikkim</option>
                                                        <option value="TamilNadu">Tamil Nadu</option>
                                                        <option value="Telangana">Telangana</option>
                                                        <option value="Tripura">Tripura</option>
                                                        <option value="Uttarakhand">Uttarakhand</option>
                                                        <option value="UttarPradesh">Uttar Pradesh</option>
                                                        <option value="WestBengal">West Bengal</option>
                                                        <option disabled style="background-color:#aaa; color:#fff">UNION Territories</option>
                                                        <option value="AndamanNicobar">Andaman and Nicobar Islands</option>
                                                        <option value="Chandigarh">Chandigarh</option>
                                                        <option value="DadraHaveli">Dadar and Nagar Haveli</option>
                                                        <option value="DamanDiu">Daman and Diu</option>
                                                        <option value="Delhi">Delhi</option>
                                                        <option value="Lakshadweep">Lakshadweep</option>
                                                        <option value="Puducherry">Pondicherry</option>
                                                </select>
                                                <p class="text-danger mx-1" id="stateError"></p>
                                            </div>
                                            <label>City: </label>
                                            <div class="form-group">
                                                <select class="form-select" id="vendorCity" name="vendorCity">
                                                        <option selected value="">Select</option>
                                                        
                                                </select>
                                                <p class="text-danger mx-1" id="cityError"></p>
                                            </div>
                                            <label>Address: </label>
                                            <div class="form-group">
                                                <textarea class="form-control" id="vendorAddress" name="vendorAddress" rows="1"></textarea>
                                                <p class="text-danger mx-1" id="addressError"></p>
                                            </div>
                                            <label>Date of Purchase: </label>
                                            <div class="form-group">
                                                <input type="date" placeholder="address" id="dateOfPurchase" name="dateOfPurchase" class="form-control">
                                                <p class="text-danger mx-1" id="dopError"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label>GSTIN (%): <span class="text-danger"> Mention the GSTIN Number</span> </label>
                                        <div class="form-group">
                                            <input type="text" placeholder="GST Value" id="gstValue" name="gstValue" class="form-control">
                                            <p class="text-danger mx-1" id="gstError"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a type="button" class="btn btn-light-secondary" href="<?= base_url('Dragers/Stock'); ?>">
                                        <i class="bx bx-x d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Close</span>
                                    </a>
                                    <button type="submit" id="vendorSubmit" class="btn btn-primary ml-1">
                                        <i class="bx bx-check d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Submit</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> -->
                <div class="container-fluid">
                    <div class="row p-2 mt-2">

                        <!-- Purchase Order Data -->

                        <div class="col-md-12">
                            <form id="poOrderSubmit">
                                
                                <fieldset>
                                    <legend class="fs-6">Purchase Details</legend>

                                    <div class="row">
                                        <input type="hidden" id="category" name="category">
                                        <input type="hidden" id="subcategory" name="subcategory">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="vendorGST">GST IN <span class="text-danger">*</span></label>
                                                <input type="text" id="vendorGST" class="form-control" name="vendorGST" placeholder="Vendor GST IN" required>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Pop Up Vendor Details -->
                                    <div class="border p-3 d-none" id="vendorContent">
                                        <legend class="fs-6">Vendor Details</legend>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorName">Vendor Name <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorName" class="form-control" name="vendorName" placeholder="Vendor Name">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorCompany">Company Name <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorCompany" class="form-control" name="vendorCompany" placeholder="Company Name">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorMobile">Mobile No <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorMobile" class="form-control" name="vendorMobile" placeholder="Mobile No">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorEmail">Email <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorEmail" class="form-control" name="vendorEmail" placeholder="Email">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label >State <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="vendorState" name="vendorState" >
                                                        <option value="" >Select State</option>
                                                        <option value="AndraPradesh">Andra Pradesh</option>
                                                        <option value="ArunachalPradesh">Arunachal Pradesh</option>
                                                        <option value="Assam">Assam</option>
                                                        <option value="Bihar">Bihar</option>
                                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                                        <option value="Goa">Goa</option>
                                                        <option value="Gujarat">Gujarat</option>
                                                        <option value="Haryana">Haryana</option>
                                                        <option value="HimachalPradesh">Himachal Pradesh</option>
                                                        <option value="JammuKashmir">Jammu and Kashmir</option>
                                                        <option value="Jharkhand">Jharkhand</option>
                                                        <option value="Karnataka">Karnataka</option>
                                                        <option value="Kerala">Kerala</option>
                                                        <option value="MadhyaPradesh">Madhya Pradesh</option>
                                                        <option value="Maharashtra">Maharashtra</option>
                                                        <option value="Manipur">Manipur</option>
                                                        <option value="Meghalaya">Meghalaya</option>
                                                        <option value="Mizoram">Mizoram</option>
                                                        <option value="Nagaland">Nagaland</option>
                                                        <option value="Odisha">Odisha</option>
                                                        <option value="Punjab">Punjab</option>
                                                        <option value="Rajasthan">Rajasthan</option>
                                                        <option value="Sikkim">Sikkim</option>
                                                        <option value="TamilNadu">Tamil Nadu</option>
                                                        <option value="Telangana">Telangana</option>
                                                        <option value="Tripura">Tripura</option>
                                                        <option value="Uttarakhand">Uttarakhand</option>
                                                        <option value="UttarPradesh">Uttar Pradesh</option>
                                                        <option value="WestBengal">West Bengal</option>
                                                        <option disabled style="background-color:#aaa; color:#fff">UNION Territories</option>
                                                        <option value="AndamanNicobar">Andaman and Nicobar Islands</option>
                                                        <option value="Chandigarh">Chandigarh</option>
                                                        <option value="DadraHaveli">Dadar and Nagar Haveli</option>
                                                        <option value="DamanDiu">Daman and Diu</option>
                                                        <option value="Delhi">Delhi</option>
                                                        <option value="Lakshadweep">Lakshadweep</option>
                                                        <option value="Puducherry">Pondicherry</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label >City <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="vendorCity" name="vendorCity">
                                                        <option selected value="">Select</option>
                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorAddress">Address <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorAddress" class="form-control" name="vendorAddress" placeholder="Address">
                                                </div>
                                            </div>
                                            <!-- <div class="col">
                                                <div class="form-group">
                                                    <label for="poOrder">Date of Agreement <span class="text-danger">*</span></label>
                                                    <input type="text" id="poOrder" class="form-control" name="poOrder" placeholder="Purchase Order">
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>

                                    <!-- Pop Up Vendor Details -->
                                    <div class="border p-3 d-none" id="vendorDisplayContent">
                                        <legend class="fs-6">Vendor Details</legend>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorCompanyShow">Company Name <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorCompanyShow" class="form-control" name="vendorCompanyShow" placeholder="Company Name" readonly>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorMobileShow">Mobile No <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorMobileShow" class="form-control" name="vendorMobileShow" placeholder="Mobile No" readonly>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="vendorEmailShow">Email <span class="text-danger">*</span></label>
                                                    <input type="text" id="vendorEmailShow" class="form-control" name="vendorEmailShow" placeholder="Email" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Product Details  -->
                                    <div class="row mt-3">
                                        
                                        <div class="col d-none" id="prodContent">
                                            <div class="form-group">
                                                <label for="productName">Product Name <span class="text-danger">*</span></label>
                                                <input type="text" id="productName" style="width:300px;" class="form-control" name="productName" placeholder="Product Name">
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Pop Up Product Details -->
                                    <div class="border p-3 mt-1 d-none" id="productAddedDetails">
                                        <legend class="fs-6">Add Product Details</legend>
                                        <div class="row">
                                            <!-- <div class="col">
                                                <div class="form-group">
                                                    <label for="productName">Product Name <span class="text-danger">*</span></label>
                                                    <input type="text" id="productName" class="form-control" name="productName" placeholder="Product Name">
                                                </div>
                                            </div> -->
                                            <div class="col">
                                                <h6>Category</h6>
                                                <div class="input-group mb-3">
                                                    <select class="form-select" id="cartProduct" name="cartProduct">
                                                        <option selected>Choose Product</option>
                                                        <option value="1">One</option>
                                                        <option value="2">Two</option>
                                                        <option value="3">Three</option>
                                                    </select>
                                                </div>
                                            </div> 
                                            <div class="col">
                                                <h6 class="fw-semibold">Sub Category</h6>
                                                <div class="input-group mb-3">
                                                    <select class="form-select" id="cartProduct" name="cartProduct">
                                                        <option selected>Choose Product</option>
                                                        <option value="1">One</option>
                                                        <option value="2">Two</option>
                                                        <option value="3">Three</option>
                                                    </select>
                                                </div>
                                            </div> 
                                            <div class="col">
                                                <h6 class="fw-semibold">Measurements Units</h6>
                                                <div class="form-group">
                                                    <select class="choices form-select multiple-remove" multiple="multiple">
                                                        <optgroup label="Figures">
                                                            <option >Choose Units</option>
                                                            <option value="romboid">Romboid</option>
                                                            <option value="trapeze" >Trapeze</option>
                                                            <option value="triangle">Triangle</option>
                                                            <option value="polygon">Polygon</option>
                                                        </optgroup>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3 d-none" id="OtherContent">
                                        <!-- <div class="col">
                                            <div class="form-group">
                                                <label for="poDate">Date Of Purchase <span class="text-danger">*</span></label>
                                                <input type="date" id="poDate" class="form-control" name="poDate" >
                                            </div>
                                        </div> -->
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="poDelivery">Date Of Delivery <span class="text-danger">*</span></label>
                                                <input type="date" id="poDelivery" class="form-control" name="poDelivery">
                                            </div>
                                        </div>                                         
                                    </div>


                                </fieldset>


                                <fieldset class="mt-2" id="productContent">

                                    <!-- Product Details -->
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#productDetails"
                                                    role="tab" aria-controls="home" aria-selected="true">Product Details</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="productDetails" role="tabpanel" aria-labelledby="home-tab">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="brandName">Brand Name<span class="text-danger">*</span></label>
                                                            <input type="text" id="brandName" class="form-control" name="brandName" placeholder="Brand Name">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="modelNo">Model Number <span class="text-danger">*</span></label>
                                                            <input type="text" id="modelNo" class="form-control" name="modelNo" placeholder="Model Number">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="units">Units <span class="text-danger">*</span></label>
                                                            <input type="text" id="units" style="width:350px;" class="form-control" name="units" placeholder="Units">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="size">Measurements <span class="text-danger" style="font-size:12px;">* (Mention the Sizes) </span></label>
                                                            <input type="text" id="size" class="form-control" name="size" placeholder="Size">
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="warranty">Warranty <span class="text-danger">*</span></label>
                                                            <input type="text" id="warranty" class="form-control" name="warranty" placeholder="Warranty">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                                            <input type="text" id="quantity" class="form-control" name="quantity" placeholder="Quantity">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="totalAmount">Amount <span class="text-danger" style="font-size:12px;">* (Exclude GST Price)</span></label>
                                                            <input type="number" id="totalAmount" class="form-control" name="totalAmount" placeholder="Total Amount">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="GST">GST <span class="text-danger" style="font-size:12px;">* (Mention Percentage Value Only) </span></label>
                                                            <input type="number" id="GST" class="form-control" name="GST" placeholder="GST">
                                                        </div>
                                                    </div> 
                                                </div>    
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="assetDesc">Asset Description <span class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="assetDesc" rows="1" name="assetDesc"></textarea>
                                                        </div>
                                                    </div>  
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="totalAmountGST">Total Amount <span class="text-danger" style="font-size:12px;">* (Include GST Price)</span></label>
                                                            <input type="number" id="totalAmountGST" class="form-control" name="totalAmountGST" placeholder="" value="0" readonly>
                                                        </div>
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">Per Product Amount <span class="text-danger" style="font-size:12px;">*</span></label>
                                                            <input type="number" id="ppAmount" class="form-control" name="ppAmount" placeholder="" value="0" readonly>
                                                        </div>
                                                    </div>  
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">HSN No <span class="text-danger" style="font-size:12px;">*</span></label>
                                                            <input type="number" id="hsn" class="form-control" name="hsn" placeholder="">
                                                        </div>
                                                    </div>       
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    <!-- Department Allocate -->
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                           
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="contact-tab" data-bs-toggle="tab" href="#allocatorDetails"
                                                    role="tab" aria-controls="contact" aria-selected="false">Department Allocate</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="allocatorDetails" role="tabpanel" aria-labelledby="contact-tab">
                                                <div class="row mt-4">
                                                    
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="allocateDepartment">Allocate Department <span class="text-danger">*</span></label>
                                                            <select class="form-select" id="allocateDepartment" name="allocateDepartment">
                                                                <option selected>Choose Department</option>
                                                              
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">Block No <span class="text-danger" style="font-size:12px;">*</span></label>
                                                            <input type="text" id="block" class="form-control" name="block" placeholder="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">Room No <span class="text-danger" style="font-size:12px;">*</span></label>
                                                            <input type="text" id="room" class="form-control" name="room" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div> 

                                    <!-- Product Description -->
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                          
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="profile-tab" data-bs-toggle="tab" href="#productDescription"
                                                    role="tab" aria-controls="profile" aria-selected="false">Product Description</a>
                                            </li>
                                       
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="productDescription" role="tabpanel" aria-labelledby="profile-tab">
                                                <div class="row mt-4" id="appendDesc">
                                                  
                                                    
                                                    
                                                </div>
                                            </div>

                                          
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-center mt-3">
                                       
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <a href="<?= base_url('/') ?>" class="btn btn-danger mx-4">Cancel</a>
                                       
                                    </div>

                                </fieldset>
                            </form>
                        </div>

                        <!-- Products Carts List Data -->

                        <!-- <div class="col-md-4 border-2">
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
                                        <tr>
                                            <td>Tv</td>
                                            <td>1</td>
                                            <td>Sony</td>
                                          
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js')?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js')?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js')?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js')?>"></script>
    <script src="<?= base_url('assets/js/main.js')?>"></script>
    <script src="<?= base_url('assets/vendors/choices.js/choices.min.js')?>"></script>
    <script src="<?= base_url('assets/sweetalert.js')?>"></script>
    <script src="<?= base_url('assets/js/main.js')?>"></script>
    <script src="<?= base_url('assets/moment.js')?>"></script>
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
    <script src="<?= base_url('assets/jquery.easy-autocomplete.js')?>"></script>


    <script>

        // Easy Auto Complete for Products
        $(document).ready(function(){
            
            var options = {
                
                url:function($query){
                    return "<?= base_url('VendorOperations/getProductsData'); ?>?id= " + $query;
                },
                list: {
                    maxNumberOfElements: 30 
                },

                getValue:"product",

                list:{
                    onSelectItemEvent:function(){
                        var productUnits = $('#productName').getSelectedItemData().productUnits;
                      
                        if($('#productName').val() == ''){

                            $('#units').val(' ');

                        }else{

                            $('#units').val(productUnits);

                            var productId = $('#productName').getSelectedItemData().subcategory_id;

                            $.ajax({

                                url:'<?= base_url('VendorOperations/getproductDiscription'); ?>',
                                type:'GET',
                                data:{id:productId},
                                contentType:false,
                                success:function(data){
                                    var value = $.parseJSON(data);

                                    $('#appendDesc').empty();
                                    
                                    for(var i=0; i< value.length; i++){

                                        $('#appendDesc').append('<div class="col-md-3"><div class="form-group"><label for="'+ value[i] +'">'+ value[i] +'</label><input type="text" id="'+ value[i] +'" class="form-control" name="'+ value[i] +'" placeholder="'+ value[i] +'"></div></div>');

                                    }

                                        
                                  
                                    
                                 
                                }


                            });




                        }
                       
                    }
                }
            };
            
            $('#productName').easyAutocomplete(options);

        });

        // Easy Auto Complete for units
        $(document).ready(function(){
           
            var options = {
                
                url:function($query){
                    return "<?= base_url('VendorOperations/getUnits'); ?>?id= " + $query;
                },

                getValue:"mesaurementName"
            };
                 

            $('#units').easyAutocomplete(options);
         

        });

        $(document).ready(function(){

            setInterval(() => {
                
                var product = $('#productName').val();

                if(product == ''){
                    $('#units').val(' ');
                    $('#appendDesc').empty();
                    // $('#units').attr("placeholder",'Units');
                }
               

            }, 1500);

        });

        // Change State to City Selection
        $(document).ready(function(){
            $('#vendorState').change(function(e){
                e.preventDefault();
                var value = this.value;

                $.ajax({
                    url:'<?= base_url('VendorOperations/dropCity'); ?>',
                    type:'GET',
                    data:{id:value},
                    success:function(data){
                          
                        $('#vendorCity').html(data);
                            
                    }

                });

            });
        });

        // Change State to City Selection
        $(document).ready(function(){
            $('#vendorStateUpdate').change(function(e){
                e.preventDefault();
                var value = this.value;

                $.ajax({
                    url:'<?= base_url('VendorOperations/dropCity'); ?>',
                    type:'GET',
                    data:{id:value},
                    success:function(data){
                          
                        $('#vendorCityUpdate').html(data);
                            
                    }

                });

            });
        });

        // Get the Department Value
        $(document).ready(function(){
            // $('#allocateDepartment').click(function(e){
                
                $.ajax({
                    url:'<?= base_url('VendorOperations/getDepartments'); ?>',
                    type:'GET',
                    success:function(data){

                        $('#allocateDepartment').html(data);

                    }
                });

            // });

        });

        // Vendor GSTIN Check Selection
        $(document).ready(function(){
        
            let typingTimer; 
            const typingDelay = 1000;

            $('#vendorGST').on('keyup', function (e) {
                e.preventDefault();
                clearTimeout(typingTimer); 
                const inputData = $(this).val();
                typingTimer = setTimeout(function () {
                    $.ajax({
                        url:'<?= base_url('VendorOperations/checkGSTIN'); ?>',
                        type:'GET',
                        data:{id:inputData},
                        success:function(data){
                            
                            // If GSTIN VALUE EXISTS IT WILL HIDE THE VENDOR DETAILS
                            if(data['status'] == 'success'){
                               
                                $('#prodContent').removeClass('d-none');
                                $('#vendorContent').addClass('d-none');
                                $('#vendorDisplayContent').removeClass('d-none');
                                $('#vendorCompanyShow').val(data.data.company);
                                $('#vendorMobileShow').val(data.data.mobile);
                                $('#vendorEmailShow').val(data.data.email);
                                // console.log(data.data.name);

                            }
                            // OTHERWISE IT WILL SHOW THE VENDOR DETAILS
                            else{

                                $('#vendorContent').removeClass('d-none');
                                $('#prodContent').removeClass('d-none');
                                $('#vendorDisplayContent').addClass('d-none');
                             

                            }
                                
                        }

                    }); 
                },typingDelay);
            });

        });

        // CHECK GSTIN IN EMPTY OR NOT
        $(document).ready(function(){

            setInterval(() => {
                var value = $('#vendorGST').val();

                if(value == ''){
                    $('#vendorContent').addClass('d-none');
                    $('#prodContent').addClass('d-none');
                    $('#vendorDisplayContent').addClass('d-none');
                }

            }, 1000);

        });

        // Vendor Details Store Functions
        $(document).ready(function(){

            $('#vendorLogin').submit(function(e){
            
                e.preventDefault();

                var formData = new FormData($('#vendorLogin')[0]);

                $.ajax({

                    url:'<?= base_url('VendorOperations/addVendor'); ?>',

                    type:'POST',

                    data:formData,

                    contentType:false,

                    processData:false,

                    success:function(data){

                        if(data['status'] == 'error'){

                            $('#vendorError').html(data.error.vendorName);

                            $('#companyError').html(data.error.vendorCompany);

                            $('#mobileError').html(data.error.vendorMobile);

                            $('#emailError').html(data.error.vendorEmail);

                            $('#stateError').html(data.error.vendorState);

                            $('#cityError').html(data.error.vendorCity);

                            $('#addressError').html(data.error.vendorAddress);

                            $('#dopError').html(data.error.dateOfPurchase);

                            $('#gstError').html(data.error.gstValue);
                            
                        }
                        else if(data['status'] == 'manual'){

                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Vendor Already Exits!",
                                showClass: {
                                    popup: `
                                    animate__animated
                                    animate__fadeInUp
                                    animate__faster
                                    `
                                },
                                hideClass: {
                                    popup: `
                                    animate__animated
                                    animate__fadeOutDown
                                    animate__faster
                                    `
                                }
                            });
                            $('#vendorLogin')[0].reset();
                            $('#inlineForm').modal('hide');

                        }
                        else{

                            Swal.fire({
                                title: "Success!",
                                text: "Vendor Added Successfully!",
                                icon: "success",
                                showClass: {
                                    popup: `
                                    animate__animated
                                    animate__fadeInUp
                                    animate__faster
                                    `
                                },
                                hideClass: {
                                    popup: `
                                    animate__animated
                                    animate__fadeOutDown
                                    animate__faster
                                    `
                                }
                            });
                            var table = new DataTable('#table1');
                            table.ajax.reload();
                            $('#vendorLogin')[0].reset();
                            $('#inlineForm').modal('hide');
                            
                        }
                    }

                });
               
            });
        });

        // Product GST Calculation Selection
        $(document).ready(function(){

            $('#totalAmount').on('keyup', function (e) {
                e.preventDefault();
                const amount = $(this).val();
                const gst = $('#GST').val();
                const quants = $('#quantity').val();

                

                if(gst == ''){
                    $('#GST').val(0);
                    $('#totalAmountGST').val(0);
                }
               else{

                    const gstValue = (amount * gst) / 100;
                    const total = parseInt(amount)  + parseInt(gstValue);
                    $('#totalAmountGST').val(total);

               }

                if(quants == ''){
                        $('#ppAmount').val(0);
                }
                else{

                    const ppAmount = amount / quants;
                    $('#ppAmount').val(parseInt(ppAmount));

               }
             
          
            });

        });

        // Product GST Calculation Selection
        $(document).ready(function(){

            $('#GST').on('keyup', function (e) {
                e.preventDefault();
                const gst = $(this).val();
                const amount = $('#totalAmount').val();

                if(amount == ''){
                    $('#totalAmount').val(0);
                    $('#totalAmountGST').val(0);
                }
                else{

                    const gstValue = (amount * gst) / 100;
                    const total = parseInt(amount)  + parseInt(gstValue);
                    $('#totalAmountGST').val(total);

                }
            

            });

        });

        // Quantity based Amount Calculation
        $(document).ready(function(){

            $('#quantity').on('keyup',function(e){
                e.preventDefault();
                const quantity = $(this).val();
                const amount = $('#totalAmount').val();


                if(amount == ''){

                    $('#totalAmount').val(0);
                    $('#ppAmount').val(0);

                }
                else{

                    if(quantity == ''){
                        $('#ppAmount').val(0);
                    
                    }
                    else{

                        const ppAmount = amount / quantity;
                        $('#ppAmount').val(parseFloat(ppAmount));
                    }


                }

            });


        });

        // Final Submit of the Purchase Order
        $(document).ready(function(){
            $('#poOrderSubmit').submit(function(e){
               
                e.preventDefault();
                var formData = new FormData($('#poOrderSubmit')[0]);

                $.ajax({
                    url:'<?= base_url('VendorOperations/addPurchaseOrder'); ?>',

                    type:'POST',

                    data:formData,

                    contentType:false,

                    processData:false,

                    success:function(data){

                        alert(data);

                    }


                });


            });
        });




        
     


    </script>
</body>

</html>