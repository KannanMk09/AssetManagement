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
    <link rel="stylesheet" href="<?= base_url('assets/vendors/choices.js/choices.min.css')?>"/>
    <link rel="stylesheet" href="<?= base_url('assets/dataTables.jqueryui.css')?>"/>
    <link rel="stylesheet" href="<?= base_url('assets/jquery-ui.css')?>"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.dataTables.css"/>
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

                        <li class="sidebar-item active">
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

                        <li class="sidebar-item  ">
                            <a href="<?= base_url('/Dragers/Department'); ?>" class='sidebar-link'>
                                <i class="bi bi-basket-fill"></i>
                                <span>Departments</span>
                            </a>
                        </li>

                        <li class="sidebar-item  ">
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
                <h3>Vendor</h3>
            </div>
            <div class="page-content">
                <div class="row d-flex justify-content-end">
                    <button type="button" class="btn btn-outline-primary float-end" style="width:200px;" data-bs-toggle="modal" data-bs-target="#inlineForm">+ Add Vendor</button>
                    <button type="button" class="btn btn-outline-primary float-end mx-3" style="width:300px;" data-bs-toggle="modal" data-bs-target="#vendorExcel">+ Upload Excel</button>
                    <!-- <button type="button" class="btn btn-outline-primary float-end" style="width:200px;" data-bs-toggle="modal" data-bs-target="#DeleteForm">- Delete All</button> -->

                    <!--login form Modal -->
                    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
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
                                                    <select class="choices form-select" id="vendorState" name="vendorState"> 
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
                                                <!-- <label>Date of Agreement: </label>
                                                <div class="form-group">
                                                    <input type="date" id="dateOfPurchase" name="dateOfPurchase" class="form-control">
                                                    <p class="text-danger mx-1" id="dopError"></p>
                                                </div> -->
                                                <label>GST IN : <span class="text-danger fs-8"> (Mention the GSTIN Number) </span> </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="GST IN" id="gstValue" name="gstValue" class="form-control">
                                                    <p class="text-danger mx-1" id="gstError"></p>
                                                </div>
                                            </div>
                                       </div>
                                       <!-- <div class="row">
                                            <label>GST IN : <span class="text-danger"> Mention the GSTIN Number</span> </label>
                                            <div class="form-group">
                                                <input type="text" placeholder="GST IN" id="gstValue" name="gstValue" class="form-control">
                                                <p class="text-danger mx-1" id="gstError"></p>
                                            </div>
                                       </div> -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Close</span>
                                        </button>
                                        <button type="submit" id="vendorSubmit" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Submit</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- All delete records modal -->
                    <div class="modal fade text-left" id="DeleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Delete</h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                    <div class="modal-body">
                                        <h3 class="text-center">Are you sure ?</h3>
                                        <h5 class="text-center">You want to delete all the vendor records</h5>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">No</span>
                                        </button>
                                        <button type="submit" id="deleteAll" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Yes</span>
                                        </button>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <!-- Single delete records modal -->
                    <div class="modal fade text-left" id="singledeleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Delete</h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form id="deleteRecord" method="post">
                                    <div class="modal-body">
                                        <h3 class="text-center">Are you sure ?</h3>
                                        <h5 class="text-center">You want to delete this record.</h5>
                                        <h3 class="text-center" id="showDeleteData"></h3>
                                        <input type="hidden" name="deleteValue" id="deleteValue" value="" />
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">No</span>
                                        </button>
                                        <button type="submit" id="deleteBtn" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Yes</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Uploads Vendors in Excel -->
                    <div class="modal fade text-left" id="vendorExcel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Upload</h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form id="data-excel" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <h4 class="text-center">Upload your excel File !</h4>
                                        <p class="text-center">(As per Current table Format)</p>
                                        <a href="<?= base_url('uploads/SampleVendorCopy.xlsx') ?>" class="d-flex justify-content-center text-danger fw-bold" download> <i
                                        class="bi bi-download align-self-center mx-2"></i> Sample Excel File Format For Vendor Records</a>
                                        <div class="mt-3 d-flex flex-column justify-content-center">
                                            <div class="d-flex">
                                                <label class="input-group-text" for="file"><i
                                                        class="bi bi-upload"></i></label>
                                                <input type="file" name="file" class="form-control" id="file">
                                            </div>
                                            <p class="text-danger text-center pt-2" id="fileUpload"></p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">No</span>
                                        </button>
                                        <button type="submit" id="vendorExe" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Yes</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Vendors in Excel -->
                    <div class="modal fade text-left" id="EditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Edit Details</h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form id="editLogin" method="post">
                                    <input type="hidden" name="hiddenValue" id="hiddenValue">
                                    <div class="modal-body">
                                       <div class="row gap-4">
                                            <div class="col">
                                                <label>Vendor Name: </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="Vendor Name" id="vendorNameUpdate" name="vendorNameUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="vendorErrorUpdate"></p>
                                                </div>
                                                <label>Company Name: </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="Company Name" id="vendorCompanyUpdate" name="vendorCompanyUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="companyErrorUpdate"></p>
                                                </div>
                                                <label>Mobile: </label>
                                                <div class="form-group">
                                                    <input type="number" placeholder="Mobile" id="vendorMobileUpdate" name="vendorMobileUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="mobileErrorUpdate"></p>
                                                </div>
                                                <label>Email: </label>
                                                <div class="form-group">
                                                    <input type="email" placeholder="email" id="vendorEmailUpdate" name="vendorEmailUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="emailErrorUpdate"></p>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <label>State: </label>
                                                <div class="form-group">
                                                    <select class="form-select" id="vendorStateUpdate" name="vendorStateUpdate" >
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
                                                    <p class="text-danger mx-1" id="stateErrorUpdate"></p>
                                                </div>
                                                <label>City: </label>
                                                <div class="form-group">
                                                    <select class="form-select" id="vendorCityUpdate" name="vendorCityUpdate">
                                                        <option selected value="">Select</option>
                                                        
                                                    </select>
                                                    <p class="text-danger mx-1" id="cityErrorUpdate"></p>
                                                </div>
                                                <label>Address: </label>
                                                <div class="form-group">
                                                    <textarea class="form-control" id="vendorAddressUpdate" name="vendorAddressUpdate" rows="1"></textarea>
                                                    <p class="text-danger mx-1" id="addressErrorUpdate"></p>
                                                </div>
                                                <!-- <label>Date of Agreement: </label>
                                                <div class="form-group">
                                                    <input type="date" placeholder="address" id="dateOfPurchaseUpdate" name="dateOfPurchaseUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="dopErrorUpdate"></p>
                                                </div> -->
                                                <label>GST IN: <span class="text-danger fs-8"> (Mention the GSTIN Number) </span> </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="GST Value" id="gstValueUpdate" name="gstValueUpdate" class="form-control">
                                                    <p class="text-danger mx-1" id="gstErrorUpdate"></p>
                                                </div>
                                            </div>
                                       </div>
                                       <!-- <div class="row">
                                            <label>GST IN: <span class="text-danger"> Mention the GSTIN Number</span> </label>
                                            <div class="form-group">
                                                <input type="text" placeholder="GST Value" id="gstValueUpdate" name="gstValueUpdate" class="form-control">
                                                <p class="text-danger mx-1" id="gstErrorUpdate"></p>
                                            </div>
                                       </div> -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Close</span>
                                        </button>
                                        <button type="submit" id="editSubmit" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Update</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- View Vendors in Excel -->
                    <div class="modal fade text-left" id="ViewForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">View Details</h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form>
                                    <div class="modal-body">
                                       <div class="row gap-4">
                                            <div class="col">
                                                <label>Vendor Name: </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="Vendor Name" id="vendorNameView" name="vendorNameView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="vendorErrorView"></p>
                                                </div>
                                                <label>Company Name: </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="Company Name" id="vendorCompanyView" name="vendorCompanyView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="companyErrorView"></p>
                                                </div>
                                                <label>Mobile: </label>
                                                <div class="form-group">
                                                    <input type="number" placeholder="Mobile" id="vendorMobileView" name="vendorMobileView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="mobileErrorView"></p>
                                                </div>
                                                <label>Email: </label>
                                                <div class="form-group">
                                                    <input type="email" placeholder="email" id="vendorEmailView" name="vendorEmailView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="emailErrorView"></p>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <label>State: </label>
                                                <div class="form-group">
                                                    <select class="form-select" id="vendorStateView" name="vendorStateView" disabled>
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
                                                    <p class="text-danger mx-1" id="stateErrorView"></p>
                                                </div>
                                                <label>City: </label>
                                                <div class="form-group">
                                                    <select class="form-select" id="vendorCityView" name="vendorCityView" disabled>
                                                        <option selected value="">Select</option>
                                                        
                                                    </select>
                                                    <p class="text-danger mx-1" id="cityErrorView"></p>
                                                </div>
                                                <label>Address: </label>
                                                <div class="form-group">
                                                    <textarea class="form-control" id="vendorAddressView" name="vendorAddressView" rows="1" disabled></textarea>
                                                    <p class="text-danger mx-1" id="addressErrorView"></p>
                                                </div>
                                                <!-- <label>Date of Agreement: </label>
                                                <div class="form-group">
                                                    <input type="date" placeholder="address" id="dateOfPurchaseView" name="dateOfPurchaseView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="dopErrorView"></p>
                                                </div> -->
                                                <label>GST IN: <span class="text-danger fs-8"> (Mention the GSTIN Number) </span> </label>
                                                <div class="form-group">
                                                    <input type="text" placeholder="GST Value" id="gstValueView" name="gstValueView" class="form-control" disabled>
                                                    <p class="text-danger mx-1" id="gstErrorView"></p>
                                                </div>
                                            </div>
                                       </div>
                                       <!-- <div class="row">
                                            <label>GST IN: <span class="text-danger"> Mention the GSTIN Number</span> </label>
                                            <div class="form-group">
                                                <input type="text" placeholder="GST Value" id="gstValueView" name="gstValueView" class="form-control" disabled>
                                                <p class="text-danger mx-1" id="gstErrorView"></p>
                                            </div>
                                       </div> -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Close</span>
                                        </button>
                                        <button type="button" class="btn btn-primary ml-1" data-bs-dismiss="modal">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">OK</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row mt-3">
                    <div class="card">
                        <div class="card-header">
                            Vendor Details
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>View</th>
                                        <th>Reference Id</th>
                                        <th>Name</th>
                                        <th>Company</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Address</th>
                                        <th>GSTIN</th>
                                        <th>Time</th>
                                        <th>Actions</th>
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


    <script src="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js')?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js')?>"></script>
    <script src="<?= base_url('assets/vendors/apexcharts/apexcharts.js')?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js')?>"></script>
    <script src="<?= base_url('assets/js/main.js')?>"></script>
    <script src="<?= base_url('assets/vendors/choices.js/choices.min.js')?>"></script>
    <script src="<?= base_url('assets/sweetalert.js')?>"></script>
    <script src="<?= base_url('assets/responsive.bootstrap.js')?>"></script>
    <script src="<?= base_url('assets/dataTables.responsive.js')?>"></script>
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
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
    <script>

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

                            // $('#dopError').html(data.error.dateOfPurchase);

                            $('#gstError').html(data.error.gstIn);
                            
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

        // Vendor Details Upload in Excel Formats
        $(document).ready(function(){
            $('#data-excel').submit(function(e){

                e.preventDefault();

                var formData = new FormData($('#data-excel')[0]);

                $.ajax({
                    
                    url:'<?= base_url('VendorOperations/addVendorExcel'); ?>',

                    type:'POST',

                    data:formData,

                    contentType:false,

                    processData:false,

                    success:function(data){

                        if(data['status'] == 'error'){

                            $('#fileUpload').html(data['error']);
                            $('#file').reset();
                        }
                        else{

                            if(data['status'] == 'success'){

                                Swal.fire({
                                    title: "Success!",
                                    text: "Excel Uploaded Successfully!",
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
                                $('#data-excel')[0].reset();
                                $('#vendorExcel').modal('hide');

                            }
                            else{

                                Swal.fire({
                                    icon: "error",
                                    title: "Oops...",
                                    text: "No Excel Data Exists !",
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
                                $('#data-excel')[0].reset();
                                $('#vendorExcel').modal('hide');

                            }

                        }   

                    }

                });

            });
        });

        // Retrieve the Data from vendor
        $(document).ready(function(){
            $('#table1').DataTable({
                "serverside":true,
                "processing":true,
                "pageLength":10,
                "ajax":{

                    url:"<?= site_url('VendorOperations/record_data')?>",

                    type:"GET"

                },
                "responsive": {
                    details: {
                        display: DataTable.Responsive.display.modal({
                            header: function (row) {
                                var data = row.data();
                                return 'Details for ' + data[0] + ' ' + data[1];
                            }
                        }),
                        renderer: DataTable.Responsive.renderer.tableAll()
                    }
                },
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend:'copy',
                        title:'Vendor Records',
                        className:'btn btn-primary-outline'
                    },
                    {
                        extend:'csv',
                        title:'Vendor Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'excel',
                        title:'Vendor Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'pdf',
                        title:'Vendor Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'print',
                        title:'Vendor Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'colvis',
                        className:'btn btn-primary'
                    }
                ],
                columnDefs: 
                [
                    {"className": "dt-center", "targets": "_all"},
                    {

                        targets: -1,  // Target the last before column for buttons

                        data: null,

                        render: function(data, type, row) {

                            return '<div class="d-flex gap-2"><button class="btn btn-sm btn-primary" data-bs-whatever="'+row[2]+'" data-bs-toggle="modal" data-bs-target="#EditForm"><i class="bi bi-pen"></i> Edit</button> <button class="btn btn-sm btn-danger" data-bs-whatever="'+row[2]+'" data-bs-toggle="modal" data-bs-target="#singledeleteForm"><i class="bi bi-trash"></i> Delete</button></div>';
                                             
                        }

                    }
                    
                ],
              
              
            });

            $('#singledeleteForm').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); 
                var data = button.data('bs-whatever'); 

                var modalBody = $(this).find('#showDeleteData');
                modalBody.text(data);
                $('#deleteValue').val(data);
            });

            $('#EditForm').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); 
                var roll = button.data('bs-whatever'); 

                $.ajax({

                    url:'<?= base_url('VendorOperations/updateShowing'); ?>',

                    type:'POST',

                    data:{id:roll},  

                    success:function(data){
                    
                      if(data['status'] == 'success'){

                            $('#hiddenValue').val(roll);

                            $('#vendorNameUpdate').val(data.user.name);

                            $('#vendorCompanyUpdate').val(data.user.company);

                            $('#vendorMobileUpdate').val(data.user.mobile);

                            $('#vendorEmailUpdate').val(data.user.email);

                            $('#vendorStateUpdate').val(data.user.state);

                            $('#vendorCityUpdate').empty();

                            $('#vendorCityUpdate').append('<option value="'+data.user.city+'" selected>'+data.user.city+'</option>');

                            $('#vendorAddressUpdate').val(data.user.address);

                            $('#dateOfPurchaseUpdate').val(moment(data.user.dateOfPurchase).format('YYYY-MM-DD'));

                            $('#gstValueUpdate').val(data.user.gstIn);
                      }
                      else{
                        Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Date Couldn't be Retreive!",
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
                            $('#EditForm').modal('hide');
                      }

                    }

                });
            });

            $('#ViewForm').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); 
                var roll = button.data('bs-whatever'); 

                $.ajax({

                    url:'<?= base_url('VendorOperations/updateShowing'); ?>',

                    type:'POST',

                    data:{id:roll},  

                    success:function(data){
                    
                      if(data['status'] == 'success'){

                            $('#vendorNameView').val(data.user.name);

                            $('#vendorCompanyView').val(data.user.company);

                            $('#vendorMobileView').val(data.user.mobile);

                            $('#vendorEmailView').val(data.user.email);

                            $('#vendorStateView').val(data.user.state);

                            $('#vendorCityView').empty();

                            $('#vendorCityView').append('<option value="'+data.user.city+'" selected>'+data.user.city+'</option>');

                            $('#vendorAddressView').val(data.user.address);

                            // $('#dateOfPurchaseView').val(moment(data.user.dateOfPurchase).format('YYYY-MM-DD'));

                            $('#gstValueView').val(data.user.gstIn);
                      }
                      else{
                        Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Date Couldn't be Retreive!",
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
                            $('#EditForm').modal('hide');
                      }

                    }

                });
            });
          
        });

        // Delete the Single Record in the Table
        $(document).ready(function(){
            $('#deleteRecord').submit(function(e){
                e.preventDefault();

                var formData = new FormData($('#deleteRecord')[0]);

                $.ajax({

                    url:'<?= base_url('VendorOperations/deleteVendor'); ?>',

                    type:'POST',

                    data:formData,

                    contentType:false,

                    processData:false,

                    success:function(data){

                        if(data['status'] == 'success'){

                            Swal.fire({
                                title: "Success!",
                                text: "Vendor Deleted Successfully!",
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
                            $('#singledeleteForm').modal('hide');
                          
                        }
                        else{
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something Went Wrong,Please Try Again Later!",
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
                            $('#singledeleteForm').modal('hide');
                        }

                    }

                });
                
            });
        });

        // Delete All the Records
        $(document).ready(function(){
            $('#deleteAll').click(function(e){
                e.preventDefault();
                
                $.ajax({

                    url:'<?= base_url('VendorOperations/deleteAllRecords'); ?>',

                    type:'GET',

                    data:{id : 'ALL'},

                    contentType:false,

                    processData:false,

                    success:function(data){
                        if(data['status'] == 'success'){

                            Swal.fire({
                                title: "Success!",
                                text: "All Datas Deleted Successfully!",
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
                            $('#DeleteForm').modal('hide');

                            }
                            else{
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something Went Wrong,Please Try Again Later!",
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
                            $('#DeleteForm').modal('hide');
                        }
                    }
                });
            });
        });

        // Update the Records in the Vendor Tables
        $(document).ready(function(){
            $('#editLogin').submit(function(e){
                e.preventDefault();

                var formData = new FormData($('#editLogin')[0]);

                $.ajax({

                    url:'<?= base_url('VendorOperations/updateVendor'); ?>',

                    type:'POST',

                    data:formData,

                    contentType:false,

                    processData:false,

                    success:function(data){

                        if(data['status'] == 'error'){

                            $('#vendorErrorUpdate').html(data.error.vendorNameUpdate);

                            $('#companyErrorUpdate').html(data.error.vendorCompanyUpdate);

                            $('#mobileErrorUpdate').html(data.error.vendorMobileUpdate);

                            $('#emailErrorUpdate').html(data.error.vendorEmailUpdate);

                            $('#stateErrorUpdate').html(data.error.vendorStateUpdate);

                            $('#cityErrorUpdate').html(data.error.vendorCityUpdate);

                            $('#addressErrorUpdate').html(data.error.vendorAddressUpdate);

                            // $('#dopErrorUpdate').html(data.error.dateOfPurchaseUpdate);

                            $('#gstErrorUpdate').html(data.error.gstValueUpdate);

                        }
                        else if(data['status'] == 'manual'){

                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something Went Wrong ,Please Try Again Later!",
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
                            $('#editLogin')[0].reset();
                            $('#EditForm').modal('hide');

                        }
                        else if(data['status'] == 'update'){

                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Vendor Details Already Exists!",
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
                            $('#editLogin')[0].reset();
                            $('#EditForm').modal('hide');

                        }
                        else{
                            Swal.fire({
                                title: "Success!",
                                text: "Vendor Updated Successfully!",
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
                            $('#editLogin')[0].reset();
                            $('#EditForm').modal('hide');

                        }
                    }

                });

            });
        });


    </script>
</body>

</html>