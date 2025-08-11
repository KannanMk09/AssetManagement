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
                            <a href="index.html"><img src="https://www.veltech.edu.in/wp-content/uploads/2022/05/Logo-337x109.png" alt="Logo" srcset="" width="230px" height="100px" style="height:100px;"></a></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item active">
                            <a href="<?= base_url('starters') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Department Stock</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?= base_url('/starters/Stock'); ?>" class='sidebar-link'>
                                <i class="bi bi-basket-fill"></i>
                                <span>Add Asset Entry</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Exit</li>

                        <li class="sidebar-item  ">
                            <a href="<?= base_url('Asseto/Logout') ?>" class='sidebar-link'>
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
                <h3>Total Stock</h3>
            </div>
            <div class="page-content">
            <div class="row d-flex justify-content-end">
                    
                    <div class="dropdown">
                        <!-- <button type="button" class="btn btn-outline-primary float-end" style="width:200px;" data-bs-toggle="modal" data-bs-target="#inlineForm">+ Add Asset</button> -->
                        
                    </div>
                    <!--login form Modal -->
                    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel33">Login Form </h4>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-feather="x"></i>
                                        </button>                        
                                </div>
                                <form action="#">
                                    <div class="modal-body">
                                        <label>Email: </label>
                                        <div class="form-group">
                                            <input type="text" placeholder="Email Address" class="form-control">
                                        </div>
                                        <label>Password: </label>
                                        <div class="form-group">
                                            <input type="password" placeholder="Password" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                            <i class="bx bx-x d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Close</span>
                                        </button>
                                        <button type="button" class="btn btn-primary ml-1" data-bs-dismiss="modal">
                                            <i class="bx bx-check d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">login</span>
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
                            Stocks Details
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>New AssetId</th>
                                        <th>Asset Name</th>
                                        <th>Company Name</th>
                                        <th>Asset Type</th>
                                        <th>Unit</th>
                                        <th>Size</th>
                                        <th>Gcode</th>
                                        <th>PO Date</th>
                                        <th>Block</th>
                                        <th>Room</th>
                                        <th>Department</th>
                                        <th>Old Asset Id</th>
                                        <th>Old Item Code</th>
                                        <th>Old Item Name</th>
                                        <th>Old Item Type</th>
                                        <th>Old Room</th>
                                        <th>Old Block</th>
                                        <th>Allocated Time</th>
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
       
        $(document).ready(function(){

            $('#table1').DataTable({

                "serverside":true,

                "processing":true,

                "pageLength":10,

                "ajax":{



                    url:"<?= site_url('Starters/record_data')?>",



                    type:"GET"



                },

                "dom": 'Bfrtip',

                "buttons": [

                    {

                        extend:'copy',

                        title:'Asset Records',

                        className:'btn btn-primary-outline'

                    },

                    {

                        extend:'csv',

                        title:'Asset Records',

                        className:'btn btn-primary'

                    },

                    {

                        extend:'excel',

                        title:'Asset Records',

                        className:'btn btn-primary'

                    },

                    {

                        extend:'pdf',

                        title:'Asset Records',

                        className:'btn btn-primary'

                    },

                    {

                        extend:'print',

                        title:'Asset Records',

                        className:'btn btn-primary'

                    },

                    {

                        extend:'colvis',

                        className:'btn btn-primary'

                    }

                ],

                

              

            });




        });


       

    </script>
</body>

</html>