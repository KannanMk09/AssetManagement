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

                        
                        <li class="sidebar-item has-sub active">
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
                <h3>Product</h3>
            </div>
            <div class="page-content">
                <div class="row d-flex justify-content-end">
                    <button type="button" class="btn btn-outline-primary float-end" style="width:200px;" data-bs-toggle="modal" data-bs-target="#inlineForm">+ Add Product</button>
                    <!--Product form Modal -->
                    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Product Form </h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form id="productForm">
                                    <div class="modal-body">                                    
                                        <div class="form-group">
                                            <label>Category Name: </label>
                                            <select class="form-select" id="category" name="category">
                                                <option selected value="">Select</option>
                                                        
                                            </select>
                                            <p class="text-danger mx-1" id="categoryError"></p>
                                        </div>
                                        <div class="form-group">
                                            <label>SubCategory Name: </label>
                                            <select class="form-select" id="subcategory" name="subcategory">
                                                <option selected value="">Select</option>
                                                        
                                            </select>
                                            <p class="text-danger mx-1" id="subcategoryError"></p>
                                        </div>
                                        <div class="form-group">
                                            <label>Product Name: </label>
                                            <input type="text" placeholder="Product Name" class="form-control" name="product" id="product">
                                            <p class="text-danger mx-1" id="productError"></p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Close</span>
                                        </button>
                                        <button type="submit" class="btn btn-primary ml-1">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Submit</span>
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
                        Product Details
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>Product</th>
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

    
    <script>

        // Set the Category data in the Field
        $(document).ready(function(){

            var cat = 'category';

            setTimeout(() => {
                $.ajax({
                    url:'<?= base_url('VendorOperations/getCategoryList'); ?>',
                    type:'GET',
                    data:{id:cat},
                    success:function(data){
                        
                        $.each(data['status'],function(k,v){
                            $('#category').append('<option value='+v['category']+'>'+v['category']+'</option>');
                        });
                    }
                });
            }, 1000);

        });

        // Add Sub Category in the Field
        $(document).ready(function(){
            $('#category').change(function(e){

                var cat = $('#category').val();

                $.ajax({
                    url:'<?=  base_url('VendorOperations/accessSubCategory'); ?>',
                    type:'GET',
                    data:{id:cat},
                    success:function(data){

                        $('#subcategory').empty();
                        $('#subcategory').append('<option selected value="">Select</option>');
                        $.each(data['status'],function(k,v){
                            $('#subcategory').append(`<option value='${v['subcategory_name']}'>${v['subcategory_name']}</option>`);
                        });

                    }

                });
            })
        });

        // Product Insert in the Table
        $(document).ready(function(){
            $('#productForm').submit(function(e){
                e.preventDefault();
                var formData = new FormData($('#productForm')[0]);

                $.ajax({
                    url:'<?= base_url('VendorOperations/insertProducts'); ?>',
                    type:'POST',
                    data:formData,
                    contentType:false,
                    processData:false,
                    success:function(data){
                        if(data['status'] == 'error'){
                            $('#categoryError').html(data.error.category);
                            $('#subcategoryError').html(data.error.subcategory);
                            $('#productError').html(data.error.product);
                        }
                        else{

                            if(data['status'] == 'notaccess'){

                                Swal.fire({
                                    icon: "error",
                                    title: "Oops...",
                                    text: "Product Already Exists!",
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
                                $('#productForm')[0].reset();
                                $('#inlineForm').modal('hide');
                            }
                            else if(data['status'] == 'wrong'){

                                Swal.fire({
                                    icon: "error",
                                    title: "Oops...",
                                    text: "Something Went Wrong Please Try Again Later!",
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
                                $('#productForm')[0].reset();
                                $('#inlineForm').modal('hide');

                            }
                            else{

                                Swal.fire({
                                    title: "Success!",
                                    text: "Product Added Successfully!",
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
                                $('#productForm')[0].reset();
                                $('#inlineForm').modal('hide');
                            }
                        }
                    }
                });


            });
        });

        

        // Retrieve the Data from Product
        $(document).ready(function(){
            $('#table1').DataTable({
                "serverside":true,
                "processing":true,
                "pageLength":10,
                "ajax":{

                    url:"<?= site_url('VendorOperations/product_record_data')?>",

                    type:"GET"

                },
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend:'copy',
                        title:'Product Records',
                        className:'btn btn-primary-outline'
                    },
                    {
                        extend:'csv',
                        title:'Product Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'excel',
                        title:'Product Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'pdf',
                        title:'Product Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'print',
                        title:'Product Records',
                        className:'btn btn-primary'
                    },
                    {
                        extend:'colvis',
                        className:'btn btn-primary'
                    }
                ]
                
            });
       
        });

    </script>
</body>

</html>