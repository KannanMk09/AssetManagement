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
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/easy-autocomplete/1.3.5/easy-autocomplete.themes.css">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/iconly/bold.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.svg') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/choices.js/choices.min.css') ?>" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.dataTables.css" />

    <style>
        .easy-autocomplete-container ul {
            max-height: 300px;
            /* Adjust height as needed */
            overflow-y: auto;
            /* Enables vertical scrolling */
            border: 1px solid #ccc;
            /* Optional for better visibility */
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
                            <a href="index.html"><img
                                    src="https://www.veltech.edu.in/wp-content/uploads/2022/05/Logo-337x109.png"
                                    alt="Logo" srcset="" width="230px" height="100px" style="height:100px;"></a></a>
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
                            <a href="<?= base_url('starters') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Department Stock</span>
                            </a>
                        </li>


                        <li class="sidebar-item active">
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
                <h3>Add Asset</h3>
            </div>
            <div class="page-content">

                <div class="container-fluid">
                    <div class="row p-2 mt-2 border">

                        <!-- Purchase Order Data -->

                        <div class="container col-md-10">
                            <form id="poOrderSubmit">

                                <fieldset>
                                    <legend class="fs-6"></legend>


                                    <!-- Product Details  -->
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                                    href="#productDetails" role="tab" aria-controls="home"
                                                    aria-selected="true">Asset Details</a>
                                            </li>
                                        </ul>
                                        <div class="row mt-4">
                                            <div class="col-md-3" id="prodContent">
                                                <input type="hidden" id="category" name="category">
                                                <input type="hidden" id="subcategory" name="subcategory">
                                                <input type="hidden" id="subcategoryId" name="subcategoryId">
                                                <input type="hidden" id="productdescid" name="productdescid">
                                                <input type="hidden" id="department" name="department"
                                                    value="<?php echo $this->session->userdata('department'); ?>">
                                                <div class="form-group">
                                                    <label for="productName">Asset Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="productName" class="form-control"
                                                        name="productName" placeholder="Asset Name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="modelNo">Asset Type</label>
                                                    <input type="text" id="productType" class="form-control"
                                                        name="productType" placeholder="Asset Type">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="modelNo">Old Asset Id <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="oldAsset" class="form-control"
                                                        name="oldAsset" placeholder="Old Asset Id" required>

                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="modelNo">Item-Code </label>
                                                    <select class="form-select choices" id="itemCode" name="itemCode"
                                                        required>
                                                        <option selected disabled>---Choose Status---</option>
                                                        <option value='A1'>A1 -A. STUDENT DESK Old Length (6' x 1 1/2')
                                                        </option>
                                                        <option value='A2'>A2 -A. STUDENT DESK Old Short (3' x 1 1/2')
                                                        </option>
                                                        <option value='A3'>A3 -A. STUDENT DESK Wooden(5' x 1 1/2')
                                                        </option>
                                                        <option value='A4'>A4 -A. STUDENT DESK Drawing Desk (2' x 2
                                                            1/2')</option>
                                                        <option value='A5'>A5 -A. STUDENT DESK Black Steel (6' x 1 1/2')
                                                        </option>
                                                        <option value='B1'>B1 -Executive Chair </option>
                                                        <option value='B2'>B2 -Push Back</option>
                                                        <option value='B3'>B3 -Metal Cushion</option>
                                                        <option value='B4'>B4 -Cushion</option>
                                                        <option value='B5'>B5 -Steel</option>
                                                        <option value='B6'>B6 -TABLE</option>
                                                        <option value='B7'>B7 -Plastic Chair</option>
                                                        <option value='B8'>B8 -MG Auditorium Chair</option>
                                                        <option value='B9'>B9 -3 Seater Metal</option>
                                                        <option value='B10'>B10 -Wood chair</option>
                                                        <option value='B11'>B11 -Chair with writing pad</option>
                                                        <option value='B12'>B12 -Black Cushion Chair</option>
                                                        <option value='B13'>B13 -3 Seater Cushion</option>
                                                        <option value='B14'>B14 -4 Seater Cushion</option>
                                                        <option value='B16'>B16 -Sofa set</option>
                                                        <option value='B17'>B17 -Corner sofa set</option>
                                                        <option value='B18'>B18 -Meeting chair</option>
                                                        <option value='B19'>B19 -Novella 07 SS (CHAIR) ( NS07)</option>
                                                        <option value='B20'>B20 -Cushion Chair With Writing Bad</option>
                                                        <option value='B15'>B15 -Walkie Talkie</option>
                                                        <option value='B15 A'>B15 A -Alcohol Breath Analyser</option>
                                                        <option value='B15 B'>B15 B -Metal Detector</option>
                                                        <option value='B21'>B21 -WHEEL CHAIR</option>
                                                        <option value='B22'>B22 -STAFF CHAIR ROLLING TYPE</option>
                                                        <option value='C1'>C1 -Conference</option>
                                                        <option value='C2'>C2 -Auditorium</option>
                                                        <option value='C3'>C3 -Meeting</option>
                                                        <option value='C4'>C4 -Executive</option>
                                                        <option value='C5'>C5 -Faculty table</option>
                                                        <option value='C6'>C6 -Steel</option>
                                                        <option value='C7'>C7 -Mirror</option>
                                                        <option value='C8'>C8 -Plastic</option>
                                                        <option value='C9'>C9 -Class Room Table</option>
                                                        <option value='C10'>C10 -Class Room Podium</option>
                                                        <option value='C11'>C11 -Lab Table</option>
                                                        <option value='C12'>C12 -Cubical Capacity</option>
                                                        <option value='C13'>C13 -RP Computer Table</option>
                                                        <option value='C14'>C14 -Wood Big Table</option>
                                                        <option value='C15'>C15 -Reception Table</option>
                                                        <option value='C16'>C16 -T - Pai</option>
                                                        <option value='C17'>C17 -Computer Table 3 in 1</option>
                                                        <option value='C19'>C19 -Dining Table</option>
                                                        <option value='C20'>C20 -Computer Table</option>
                                                        <option value='C21'>C21 -Engineering Hive Table</option>
                                                        <option value='C22'>C22 -Podium</option>
                                                        <option value='C23'>C23 -MS GRANITE DINNING TABLE</option>
                                                        <option value='C24'>C24 -HEXAGON TABLE</option>
                                                        <option value='C25'>C25 -2 IN 1 COMPUTER TABLE</option>
                                                        <option value='C26'>C26 -ROUND COMPUTER TABLE</option>
                                                        <option value='D2'>D2 -System Table</option>
                                                        <option value='D3'>D3 -Projector / Interactive Display</option>
                                                        <option value='D4'>D4 -Smart Board</option>
                                                        <option value='D5'>D5 -Projector Screen</option>
                                                        <option value='D6'>D6 -White Board</option>
                                                        <option value='D7'>D7 -Fixography Board</option>
                                                        <option value='D8'>D8 -Green Board</option>
                                                        <option value='D9'>D9 -Fortus 250 MC System (TBI)</option>
                                                        <option value='D10'>D10 -ARETEC EVA 3D SCANNER (TBI)</option>
                                                        <option value='D11'>D11 -PROJECTOR MOUNT</option>
                                                        <option value='D12'>D12 -FRANKING MACHINE</option>
                                                        <option value='D13'>D13 -EBIKE Motor for CEFIPRA</option>
                                                        <option value='D14'>D14 -Ultrasonic Flaw Detector</option>
                                                        <option value='D15'>D15 -Eddy Current Flaw Detector</option>
                                                        <option value='D1'>D1 -Bio Metric /Face Attend</option>
                                                        <option value='D16'>D16 -Cash Machine</option>
                                                        <option value='E1'>E1 -File Box</option>
                                                        <option value='E2'>E2 -Steel Rack</option>
                                                        <option value='E3'>E3 -Steel Fix</option>
                                                        <option value='E4'>E4 -Steel Close Box</option>
                                                        <option value='E5'>E5 -Wooden</option>
                                                        <option value='E6'>E6 -Open</option>
                                                        <option value='E7'>E7 -CD Rack </option>
                                                        <option value='E8'>E8 -CD Open Rack</option>
                                                        <option value='E9'>E9 -CD Close Rack</option>
                                                        <option value='E10'>E10 -CD Wood Rack</option>
                                                        <option value='E12'>E12 -Bureau (almirahs) BERO</option>
                                                        <option value='E13'>E13 -Audio Rack</option>
                                                        <option value='E14'>E14 -Closed</option>
                                                        <option value='E15'>E15 -Steel Cot (SINGLE COT)</option>
                                                        <option value='E16'>E16 -Rotational Magazine Shelf</option>
                                                        <option value='F1'>F1 -Single Use (offline ups)</option>
                                                        <option value='F2'>F2 -Multiple use</option>
                                                        <option value='F3'>F3 -GRAPHICS CARD</option>
                                                        <option value='G1'>G1 -Switch Rack</option>
                                                        <option value='G2'>G2 -Server</option>
                                                        <option value='G3'>G3 -Laptop</option>
                                                        <option value='G4'>G4 -Computer</option>
                                                        <option value='G4A'>G4A -Mouse</option>
                                                        <option value='G4B'>G4B -Monitor</option>
                                                        <option value='G4C'>G4C -KEYBOARD</option>
                                                        <option value='G5'>G5 -Dot Matrix Printer</option>
                                                        <option value='G6'>G6 -Colour Printer</option>
                                                        <option value='G7'>G7 -Laser Jet Printer</option>
                                                        <option value='G8'>G8 -Shifted from</option>
                                                        <option value='G11'>G11 -All in one Printer</option>
                                                        <option value='G12'>G12 -Online UPS </option>
                                                        <option value='G13'>G13 -Xerox Machine</option>
                                                        <option value='G14'>G14 -Paper Shredder</option>
                                                        <option value='G16'>G16 -Scanning Machine</option>
                                                        <option value='G18'>G18 -Mic/Collor Mic</option>
                                                        <option value='G19'>G19 -Camera & PO NO.</option>
                                                        <option value='G22'>G22 -WiFi Device</option>
                                                        <option value='G23'>G23 -Genee Pads-Rechargable Student Response
                                                            Systems</option>
                                                        <option value='G25'>G25 -Switches (Network)</option>
                                                        <option value='G26'>G26 -External Hard Disk</option>
                                                        <option value='G27'>G27 -Thumb Machine Adopter</option>
                                                        <option value='G28'>G28 -ID CARD PRINTER</option>
                                                        <option value='G29'>G29 -Shifted from</option>
                                                        <option value='G30'>G30 -3D PRINTER</option>
                                                        <option value='G31'>G31 -TAB WITH PROJECTOR</option>
                                                        <option value='G32'>G32 -PENDRIVE</option>
                                                        <option value='G33'>G33 -Multipurpose System with Projector &
                                                            Smart Board</option>
                                                        <option value='G34'>G34 -Tripod Projector Screen - Liberty
                                                        </option>
                                                        <option value='G35'>G35 -FAX MACHINE</option>
                                                        <option value='G36'>G36 -Keyboard</option>
                                                        <option value='G37'>G37 -BAR CODE SCANNER</option>
                                                        <option value='G38'>G38 -I Pad</option>
                                                        <option value='G39'>G39 -(NAS)NETWORK ATTACHED STORAGE (16 TB)
                                                        </option>
                                                        <option value='G40'>G40 -Head Phone H110</option>
                                                        <option value='G41'>G41 -Sewing Machine</option>
                                                        <option value='G42'>G42 -Printing machine</option>
                                                        <option value='G43'>G43 -Printograph Printing machine</option>
                                                        <option value='G44'>G44 -Fuser printing machine</option>
                                                        <option value='G45'>G45 -Cutting machine 42" inch</option>
                                                        <option value='G46'>G46 -Cutting machine 36" inch</option>
                                                        <option value='G47'>G47 -Sahil Graphic Offjet printing Machine
                                                        </option>
                                                        <option value='G48'>G48 -Fuser 1217 mini offjet Printing Machine
                                                        </option>
                                                        <option value='G49'>G49 -Canon</option>
                                                        <option value='G50'>G50 -Ricoh/Riso copier machine</option>
                                                        <option value='G51'>G51 -Photon Technology machine</option>
                                                        <option value='G52'>G52 -Cutting machine</option>
                                                        <option value='G53'>G53 -Parparation machine</option>
                                                        <option value='G54'>G54 -Spiral machine</option>
                                                        <option value='G55'>G55 -Hot Press</option>
                                                        <option value='G56'>G56 -Coffee Machine</option>
                                                        <option value='G57'>G57 -Wire Stitching Machine</option>
                                                        <option value='G58'>G58 -Hole Punch</option>
                                                        <option value='G59'>G59 -Machine Table</option>
                                                        <option value='G60'>G60 -Electronic Weighing Scale</option>
                                                        <option value='G60A'>G60A -NEW LAWN MOWER CUTTING MACHINE
                                                        </option>
                                                        <option value='G61'>G61 -SPRAY MACHINE</option>
                                                        <option value='G62'>G62 -CUB CADET GROSS CUTTING MACHINE(BRUSH
                                                            CUTTING)</option>
                                                        <option value='H1'>H1 -FLUKE MICROSCANNER CABLE VERIFIER MS2-100
                                                        </option>
                                                        <option value='H2'>H2 -BIG/SMALL-LADDER</option>
                                                        <option value='I2'>I2 -Portrait Light Kit</option>
                                                        <option value='I3'>I3 - Ceiling Fan</option>
                                                        <option value='I4'>I4 -Ex- fan</option>
                                                        <option value='I5'>I5 -wall mount -fan</option>
                                                        <option value='I6'>I6 -Pedestal Fan</option>
                                                        <option value='J1'>J1 -BARREL PUMP HAND</option>
                                                        <option value='J1A'>J1A -DOSING PUMP (WATER PLANT)</option>
                                                        <option value='J2'>J2 -Water Cooler</option>
                                                        <option value='J2A'>J2A -Shifted from</option>
                                                        <option value='J3'>J3 -UV Water Purifier</option>
                                                        <option value='K1'>K1 -Dispencer ( Hot & Cold)</option>
                                                        <option value='L1'>L1 -STABLIZER</option>
                                                        <option value='M1'>M1 -Block Notice Display</option>
                                                        <option value='M2'>M2 -Notice board</option>
                                                        <option value='M3'>M3 -20 W T/L 1X4</option>
                                                        <option value='M4'>M4 -40 W T/L</option>
                                                        <option value='M5'>M5 -40 W T/L (1x2)</option>
                                                        <option value='M6'>M6 -18 W CFL Essential</option>
                                                        <option value='M7'>M7 -18 W 2 Pin CFL</option>
                                                        <option value='M8'>M8 -18 W (1x2) CFL 2 Pin CFL</option>
                                                        <option value='M9'>M9 -18 W CFL 4 Pin CFL</option>
                                                        <option value='M10'>M10 -23 W CFL</option>
                                                        <option value='M11'>M11 -36W 4 Pin (1x2)</option>
                                                        <option value='M12'>M12 -70W MH</option>
                                                        <option value='M13'>M13 -0 Watts Bulb</option>
                                                        <option value='M14'>M14 -11 Watts</option>
                                                        <option value='M15'>M15 -LED 10 Watts (Surface Mounting)
                                                        </option>
                                                        <option value='M16'>M16 -LED 16 Watts (Surface Mounting)
                                                        </option>
                                                        <option value='M17'>M17 -LED 18 Watts (Fall Ceiling Light)
                                                        </option>
                                                        <option value='M18'>M18 -DOL Starter</option>
                                                        <option value='M19'>M19 -POLAR FLOOD LIGHT 2X50W, 200w LED WW
                                                        </option>
                                                        <option value='M20'>M20 -LED (42 W LED) Street Light Fitting
                                                        </option>
                                                        <option value='M21'>M21 -150 W MH & SV LAMP & 100 HIGH BAY LIGHT
                                                        </option>
                                                        <option value='M22'>M22 -16 W LED Fall Ceiling</option>
                                                        <option value='M23'>M23 -10 W LED Fall Ceiling</option>
                                                        <option value='M24'>M24 -18 W LED Surface Mounting</option>
                                                        <option value='M25'>M25 -6 W LED STRIP LIGHT</option>
                                                        <option value='M26'>M26 -18 W LED TUBE LIGHT (4 Feet)</option>
                                                        <option value='M27'>M27 -8 W LED TUBE LIGHT (2 Feet)</option>
                                                        <option value='M28'>M28 -3 W LED SPOT LIGHT</option>
                                                        <option value='M29'>M29 -LED Emergency Lamp</option>
                                                        <option value='M30'>M30 -30W LED</option>
                                                        <option value='M31'>M31 -3PHASE DB8</option>
                                                        <option value='M32'>M32 -NIGHT LAMP 0.5 Watts </option>
                                                        <option value='M33'>M33 -Fall Ceiling Light 2/2 Size</option>
                                                        <option value='M34'>M34 -DOOM LIGHT</option>
                                                        <option value='M35'>M35 -KALINGA POLE WITH FITTING</option>
                                                        <option value='M36'>M36 -PANEL</option>
                                                        <option value='M36A'>M36A -LDB</option>
                                                        <option value='N1'>N1 -LED 9405 DESIGN LIGHTS</option>
                                                        <option value='N1A'>N1A -LED TUBE 2*20W</option>
                                                        <option value='N1B'>N1B -Fire Extinguisher</option>
                                                        <option value='NIC'>NIC -Fire Extinguisher(ABC 4KG)</option>
                                                        <option value='NID'>NID -Fire Extiunusher(CO2-2KG)</option>
                                                        <option value='N1E'>N1E -first aid box(FAB)</option>
                                                        <option value='O1'>O1 -4 hook fire stand & bucket(FSB)</option>
                                                        <option value='P1'>P1 -FIRE HOSE REEL DRUM SWINGING </option>
                                                        <option value='Q1'>Q1 -Stool</option>
                                                        <option value='T1'>T1 -Speaker</option>
                                                        <option value='T2'>T2 -Amplifer</option>
                                                        <option value='U1'>U1 -Fridge (REFRIGERTATOR)</option>
                                                        <option value='V3'>V3 -Steam Heater Table</option>
                                                        <option value='V4'>V4 -IP Camera & Analog</option>
                                                        <option value='V5'>V5 -NVR (Network Video Recorder)</option>
                                                        <option value='V6'>V6 -AUDIO VISUAL</option>
                                                        <option value='V7'>V7 -CD Duplireader</option>
                                                        <option value='V8'>V8 -Silver Vel</option>
                                                        <option value='V9'>V9 -Video Camera Panasonic</option>
                                                        <option value='V10'>V10 -Still Camera Canon D300</option>
                                                        <option value='V11'>V11 -Still Camera Nikon D7500</option>
                                                        <option value='V12'>V12 -Sony Camera PXW 200</option>
                                                        <option value='V13'>V13 -SIMPEX PORTA VIDEO LIGHT</option>
                                                        <option value='W1'>W1 -CAMERA STAND</option>
                                                        <option value='X1'>X1 -Telepromter</option>
                                                        <option value='X2'>X2 -Parade Stage</option>
                                                        <option value='X3'>X3 -Wall Mounting Rack</option>
                                                        <option value='X4'>X4 -Television (LED)</option>
                                                        <option value='X5'>X5 -Shifted from</option>
                                                        <option value='X6'>X6 -Energy Meter</option>
                                                        <option value='X7'>X7 -ROOTS HAKOMATIC AUTOMATIC SCRUBBER
                                                        </option>
                                                        <option value='X8'>X8 -ROAD CLEANING MACHINE WIZARD</option>
                                                        <option value='Y1'>Y1 -WASHING MACHINE / WASHER EXTRACTOR
                                                        </option>
                                                        <option value='Y2'>Y2 -MOPPING MACHINE</option>
                                                        <option value='Y3'>Y3 -VACCUM CLEANER</option>
                                                        <option value='Z1'>Z1 -1.5 TON</option>
                                                        <option value='Z2'>Z2 -MOTOR</option>
                                                        <option value='Z3'>Z3 -2 TON</option>
                                                        <option value='Z4'>Z4 -1 TON </option>
                                                        <option value='Z5'>Z5 -1.5 TON</option>
                                                        <option value='Z6'>Z6 -Shifted from</option>
                                                        <option value='Z6A'>Z6A -2 TON</option>
                                                        <option value='Z7'>Z7 -Shifted from</option>
                                                        <option value='Z8'>Z8 -CASSTE.AC 2 TON</option>
                                                        <option value='A11'>A11 -Mono Block ? Treated Water Pump (1.0
                                                            Hp)</option>
                                                        <option value='A12'>A12 -Mono Block-feed Pump (2.0 Hp)</option>
                                                        <option value='A13'>A13 -Mono Block-attached With Blower (7.5
                                                            Hp)</option>
                                                        <option value='A14'>A14 -Mono Block- Filter Feed Pump (3.0 Hp)
                                                        </option>
                                                        <option value='AJ'>AJ -Mono Block ? Sludge Transfer Pump (1.0
                                                            Hp)</option>
                                                        <option value='AJ 1'>AJ 1 -Mono Block- Attached With Gear Box
                                                            (motor Attached 2 Hp)</option>
                                                        <option value='AJ 2'>AJ 2 -Pressure Sand Filter</option>
                                                        <option value='AJ 3'>AJ 3 -Carbon Filter</option>
                                                        <option value='AJ 4'>AJ 4 -Electrical Panel With Accessories
                                                        </option>
                                                        <option value='AJ 5'>AJ 5 -Mono Block-filter Feed Pump (7.5 Hp)
                                                        </option>
                                                        <option value='AJ 6'>AJ 6 -Monoblock Pump (10Hp)</option>
                                                        <option value='AJ 7'>AJ 7 -Feed Pump (1.5HP), Pressure Sand
                                                            Filter, Activated Carbon Filter, Micron Filters, Dosing
                                                            system, High Pressure pump, Membranes, Membrane Housing,
                                                            panel board, Interconnecting Pipe Lines, UV System, SS Tank
                                                            5000/1000 Ltr (4)</option>
                                                        <option value='AJ8'>AJ8 -Monoblock ? Raw Water In Pump (1.5 Hp)
                                                        </option>
                                                        <option value='AJ9'>AJ9 -High Pressure Pump ? To Membrane Filter
                                                            (2.0 Hp)</option>
                                                        <option value='AJ10'>AJ10 -Air Compressor (5.0 Hp)</option>
                                                        <option value='AJ11'>AJ11 -Monoblock ? Treated Water Pump (2.0
                                                            Hp)</option>
                                                        <option value='AJ12'>AJ12 -Monoblock ?trolly Pump (1.5 Hp)
                                                        </option>
                                                        <option value='AJ13'>AJ13 -Monoblock - Water Circulation (1 Hp)
                                                        </option>
                                                        <option value='AJ15A'>AJ15A -Jet Pressure Pump (2.0 Hp)</option>
                                                        <option value='AJ14'>AJ14 -5 HP (SUB MOTOR)</option>
                                                        <option value='AJ15'>AJ15 -2 HP (SUB MOTOR)</option>
                                                        <option value='AJ16'>AJ16 -OPEN MOTOR (SUBERCELL) 5 HP (SUMP
                                                            MOTOR)</option>
                                                        <option value='AJ17'>AJ17 -5 HP MONO BLOCK</option>
                                                        <option value='AK'>AK -5 HP JET MOTOR</option>
                                                        <option value='AL'>AL -Dosing System for Antiscalent</option>
                                                        <option value='AM 1'>AM 1 -OPEN WELL SUB MOTOR 7.5HP</option>
                                                        <option value='AM 2'>AM 2 -SINTEX TANK (5000 Ltr)</option>
                                                        <option value='AM 3'>AM 3 -SS TANK 5000 Litres </option>
                                                        <option value='AM 4'>AM 4 -SS TANK 3000 Litres</option>
                                                        <option value='AN 1'>AN 1 -SS TANK 2000 Litres</option>
                                                        <option value='AN 2'>AN 2 -Bio Gas (motor 1hp & 3hp)</option>
                                                        <option value='AN 3'>AN 3 -RFID (Library)</option>
                                                        <option value='AN 4'>AN 4 -Welding Machine Portable (G/B Kore
                                                            Arc Light Single Phase 250AMP)</option>
                                                        <option value='AN5'>AN5 -Cut off Machine (Bosch)</option>
                                                        <option value='AN6'>AN6 -Hand Drilling Machine (13MM)
                                                            (Bosch)-13RE-Portable</option>
                                                        <option value='AO'>AO -Hammering Machine Set</option>
                                                        <option value='AOA'>AOA -5HP SUB MOTOR</option>
                                                        <option value='AOB'>AOB -3HP SUB MOTOR</option>
                                                        <option value='AP1'>AP1 -2.5HP SUB MOTOR</option>
                                                        <option value='AP2'>AP2 -1.5HP SUB MOTOR</option>
                                                        <option value='AQ1'>AQ1 - SUB MOTOR 7.5HP</option>
                                                        <option value='AQ2'>AQ2 -1 HP</option>
                                                        <option value='AQ3'>AQ3 -5HP</option>
                                                        <option value='AR1'>AR1 -1.5 HP</option>
                                                        <option value='AR2'>AR2 -0.5HP</option>
                                                        <option value='AR3'>AR3 -Sewage Mono Block Motors</option>
                                                        <option value='AS1'>AS1 -5HP</option>
                                                        <option value='AS2'>AS2 -5HP</option>
                                                        <option value='AS3'>AS3 -2.5HP</option>
                                                        <option value='AS4'>AS4 -1.5HP</option>
                                                        <option value='AT1'>AT1 -5HP</option>
                                                        <option value='AT2'>AT2 -1.5HP</option>
                                                        <option value='AT3'>AT3 -2HP</option>
                                                        <option value='AT4'>AT4 -5HP</option>
                                                        <option value='AT5'>AT5 -2HP</option>
                                                        <option value='AT6'>AT6 -1.5HP</option>
                                                        <option value='AT7'>AT7 -7.5HP</option>
                                                        <option value='AT8'>AT8 -Cordless Drill/Driver (GSR 1800-LI)
                                                        </option>
                                                        <option value='AT9'>AT9 -Electrical Cord Drill Machine (GBM 10
                                                            RE)</option>
                                                        <option value='AT10'>AT10 -Cordless Impact Drill (GSB 18
                                                            VE-2-LI)</option>
                                                        <option value='AT11'>AT11 -Electrical Cord Drill Machine (GBM 10
                                                            RE)</option>
                                                        <option value='AT12'>AT12 -Cordless Universal Sheav GoP 10.8
                                                        </option>
                                                        <option value='AT13'>AT13 -Gluc Gun Dremel</option>
                                                        <option value='AT14'>AT14 -Heat Gun GHG-500-2</option>
                                                        <option value='AT15'>AT15 -All Purpose Dust Extractor Gas 15L
                                                        </option>
                                                        <option value='AT16'>AT16 -Metal Cut off Grinder G002000
                                                        </option>
                                                        <option value='AT17'>AT17 -Cordless Sabre Saw</option>
                                                        <option value='AT18'>AT18 -Electric Cord Sabre Saw GSA 1100E
                                                        </option>
                                                        <option value='AT19'>AT19 -Angle Grinder (GWS8-100C)</option>
                                                        <option value='AT19A'>AT19A -Double Wheeled Bench Grinder (GBG8)
                                                        </option>
                                                        <option value='AT19B'>AT19B -Arc welding genset 200 Amps
                                                        </option>
                                                        <option value='AT20'>AT20 -Tool Kit Set</option>
                                                        <option value='AT21'>AT21 -LXI Compliatn Precision 6 1/2 Digital
                                                            DMM with USB-LAN</option>
                                                        <option value='AT22'>AT22 -U8002A-0-30V/0-5A 150W DC POWER
                                                            SUPPLY</option>
                                                        <option value='AT23'>AT23 -U1401B-HANDHELD MULTI FUNCTION
                                                            CALIBRATOR/METER</option>
                                                        <option value='AT24'>AT24 -U1733C-20000 COUNTS HANDHELD LCR
                                                            METER WITH DUAL</option>
                                                        <option value='AT25'>AT25 -ROTARY DRILLING MACHINE</option>
                                                        <option value='AT26'>AT26 -CIRCULAR SAW</option>
                                                        <option value='AT27'>AT27 -University Software</option>
                                                        <option value='AT28'>AT28 -FLIR VUE PRO R 640 THERMAL IMAGER 9MM
                                                            LENS</option>
                                                        <option value='AT29'>AT29 -NEW EXTRODER WITH MOTOR</option>
                                                        <option value='AT30'>AT30 -BENCH TOP METER (RESEARCH PARK)
                                                        </option>
                                                        <option value='AT31'>AT31 -TCOE LAB</option>
                                                        <option value='AT32'>AT32 -IX TAROT GPORO T4-3D AXIS BRUSHLESS
                                                            CAMERA GIMBAL</option>
                                                        <option value='AT33'>AT33 -TATTU 6000 MAH 6S 22.2V 35 C LIPO
                                                            BATTERY PACK</option>
                                                        <option value='AT34'>AT34 -OCI F-HR PUSH-BROOM HYPERSPECTRAL
                                                            IMAGING CAMERA</option>
                                                        <option value='AT35'>AT35 -INDO KOREA PROJECT</option>
                                                        <option value='AT36'>AT36 -ELECTRIC OVERHEAD CRANE 3 TONNE
                                                        </option>
                                                        <option value='AT37'>AT37 -FLASH FORGE FINDER (NIDHI)</option>
                                                        <option value='AT38'>AT38 -SPECTROPHOTOMETER</option>
                                                        <option value='AT39'>AT39 -Multiparameter Photometer</option>
                                                        <option value='AT40'>AT40 -CNC VERTICAL MACHINING CENTER MODEL
                                                            XTRON 755</option>
                                                        <option value='AT41'>AT41 -Accurate 3-D Co-Ordinate Meas.
                                                        </option>
                                                        <option value='AT42'>AT42 -CNC MILLING CENTER MODEL "MCV350"
                                                        </option>
                                                        <option value='AT43'>AT43 -"HIMALAYA" THREE ROLL PINCH CUM
                                                            PYRAMID TYPE LINEAR GUIDE FULLY ELECTROMECHANICAL PLATE
                                                            BENDING MACHINE COMPLETE WITH CONE BENDING FACILITY. MODEL
                                                            PCE/25/0 </option>
                                                        <option value='AT44'>AT44 -NC HYDRAULIC SHEARING MACHINE-MODEL
                                                            HSL</option>
                                                        <option value='AT45'>AT45 -HYDRAULIC PIPE BENDING MACHIN
                                                        </option>
                                                        <option value='AT46'>AT46 -CNC HIGH SPEED MOVING COLUMN VERTICAL
                                                            MACHINING CENTRE MODEL NOVELL </option>
                                                        <option value='AT47'>AT47 -TOSHIBA INJECTION MOLDING MACHINE
                                                        </option>
                                                        <option value='AT48'>AT48 -CNC VERTICAL MACHINING CENTRE
                                                        </option>
                                                        <option value='AT49'>AT49 -CNC HORIZONTAL MACHINING CENTER
                                                        </option>
                                                        <option value='AT50'>AT50 -CNC PRECICUT PLASMA & OXYFUEL PROFILE
                                                            MC</option>
                                                        <option value='AT51'>AT51 -CNC TURNING CENTER-RHINO MODEL
                                                        </option>
                                                        <option value='AT52'>AT52 -CNC EDM MACHINE ECOCUT</option>
                                                        <option value='AT53'>AT53 -MECHANICAL STIRRED SHAFT; 8*250mm
                                                            Speed: 200-2000RPM, Remi RQ121D (Vel Tech Research Seed)
                                                        </option>
                                                        <option value='AT54'>AT54 -SUPPLY OF SEPCTROPHOTOMETER AND GLASS
                                                            CUVETTS</option>
                                                        <option value='AT55'>AT55 -4 AXIS WELDING ROBOT (TBI)</option>
                                                        <option value='AT56'>AT56 -VIDEO PROFILE PROJECTOR/TBI</option>
                                                        <option value='AT57'>AT57 -HYDRUALIC BUTT FUSION WELDING MACHINE
                                                        </option>
                                                        <option value='AT58'>AT58 -PULSE TIG </option>
                                                        <option value='AT59'>AT59 -SOLAR WIND HYBRID OFF GRID SYSTEM
                                                        </option>
                                                        <option value='AT60'>AT60 -PROTOMAT E34</option>
                                                        <option value='AT61'>AT61 -CNC MILL-PVC FRAME</option>
                                                        <option value='AT62'>AT62 -CNC ROURTER</option>
                                                        <option value='AT63'>AT63 -MISTRAL 6 SYSTEM</option>
                                                        <option value='AT64'>AT64 -OSCILLOSCOPE</option>
                                                        <option value='AT65'>AT65 -WORK BENCH </option>
                                                        <option value='AT66'>AT66 -WORK STATION</option>
                                                        <option value='AT67'>AT67 -XILINX ZYNQ</option>
                                                        <option value='AT68'>AT68 -TROLLY</option>
                                                        <option value='AT69'>AT69 -CO2 GAS CYLINDER</option>
                                                        <option value='AT70'>AT70 -WE1010 SOLDERING SET</option>
                                                        <option value='AT71'>AT71 -WHEEL BENCH FRAME</option>
                                                        <option value='AT72'>AT72 -SEMI AUTO PRINTER</option>
                                                        <option value='AT75'>AT75 -AIR COMPRESSOR</option>
                                                        <option value='AT76'>AT76 -REFLOW OVEN</option>
                                                        <option value='AT77'>AT77 -WAVE SOLDERING MACHINE</option>
                                                        <option value='AT78'>AT78 -UPS SYSTEM</option>
                                                        <option value='AT79'>AT79 -YAMAHA S10 SMD PICK & PLACE MACHINE
                                                        </option>
                                                        <option value='AT80'>AT80 -RESEARCH PARK (DRD)</option>
                                                        <option value='AU 1'>AU 1 -RESEARCH PARK(SERB)</option>
                                                        <option value='AU 2'>AU 2 -RESEARCH PARK(DBT PROJECT)</option>
                                                        <option value='AV 1'>AV 1 -(Vel Tech Research) Seed Fund
                                                        </option>
                                                        <option value='AV2'>AV2 -STEAM BOILER</option>
                                                        <option value='AV3'>AV3 -DST CERI-1 (PROJECT)</option>
                                                        <option value='AW1'>AW1 -CPRI-1(PROJECT)</option>
                                                        <option value='AW2'>AW2 -R&D (ISRO PROJECT -RESPOND) </option>
                                                        <option value='AW3'>AW3 -Easytest Wireless Voting Keypad Model
                                                            No ARS M52</option>
                                                        <option value='AW4'>AW4 -Easytest Wireless Voting Base
                                                            Stationmodel NoEA1000</option>
                                                        <option value='AW5'>AW5 -MOBILE</option>
                                                        <option value='AW6'>AW6 -Tablet</option>
                                                        <option value='AW7'>AW7 -POWER BANK</option>
                                                        <option value='AW9'>AW9 -Tread Mill</option>
                                                        <option value='AW8'>AW8 -Aqua Water Purifier</option>
                                                        <option value='AX'>AX -RISO Digital Duplicator (Machine Model -
                                                            DD4450)</option>
                                                        <option value='AX1'>AX1 -Mixer Machine</option>
                                                        <option value='AX2'>AX2 -Vibrator Machine</option>
                                                        <option value='AX3'>AX3 -REVERSE OSMOSIS PLANT 50LPH (RO WATER
                                                            PURIFIER)</option>
                                                        <option value='AX4'>AX4 -SOLAR WATER HEATER 500</option>
                                                        <option value='AY1'>AY1 -SOLAR WATER HEATER 250</option>
                                                        <option value='AY2'>AY2 -WATER HEATER (GEYSER) 6/25 LITRE
                                                        </option>
                                                        <option value='AY3'>AY3 -VSAT Equipments</option>
                                                        <option value='AY4'>AY4 -Concrete Block Making Machine</option>
                                                        <option value='AY5'>AY5 -Earth Rammer</option>
                                                        <option value='AY6'>AY6 -PLATEFORM TRALLY</option>
                                                        <option value='AY7'>AY7 -CIVIL INFRASTRUCTURE (EQUIPMENT)-CIVIL
                                                            STORE)</option>
                                                        <option value='AY8'>AY8 -20KVA</option>
                                                        <option value='AY9'>AY9 -25KVA</option>
                                                        <option value='AY10'>AY10 -45KVA</option>
                                                        <option value='AZ'>AZ -50KVA</option>
                                                        <option value='AI 56'>AI 56 -FHGFDHDFH</option>
                                                        <option value='AI 1'>AI 1 -STANDING A.C 4 TON</option>
                                                        <option value='AI 2'>AI 2 -Shifted from</option>
                                                        <option value='AI 3'>AI 3 -STANDING A.C 3 TON</option>
                                                        <option value='AI 4'>AI 4 -Shifted from</option>
                                                        <option value='AI 5'>AI 5 -STANDING A.C 2 TON (OUT DOOR)
                                                        </option>
                                                        <option value='AI 6'>AI 6 -CASSTE.AC 3 TON</option>
                                                        <option value='AI 7'>AI 7 -Hitachi 11.0TR Single Circuit Air
                                                            Conditioners R22 GAS</option>
                                                        <option value='AI 8'>AI 8 -Mono Block-feed Pump (2.5 Hp)
                                                        </option>
                                                        <option value='AI 9'>AI 9 -Mono Block-attached With Blower (7.5
                                                            Hp)</option>
                                                        <option value='AI 10'>AI 10 -Mono Block- Filter Feed Pump (2.0
                                                            Hp)</option>
                                                        <option value='AI'>AI -S&H</option>
                                                        <option value='TS17'>TS17 -WHITE CERAMIC BOARD</option>
                                                        <option value='TS18'>TS18 -WIRELESS POARTABLE SPEAKER</option>
                                                        <option value='G15'>G15 -DIGITAL VALUATION Scanning Machine
                                                        </option>
                                                        <option value='R1'>R1 -Speaker</option>
                                                        <option value='G21'>G21 -WiFi Device</option>
                                                        <option value='R1A'>R1A -SPEAKER MANAGEMENT </option>
                                                        <option value='V1'>V1 -IP Camera & Analog</option>
                                                        <option value='V3'>V3 -NVR (Network Video Recorder)</option>
                                                        <option value='G24'>G24 -Switches (Network)</option>
                                                        <option value='G9'>G9 -Scanner</option>
                                                        <option value='X2'>X2 -Television (LED)</option>
                                                        <option value='X2A'>X2A -STUDIO AUDIO/VIDEO SOUNDBAR</option>
                                                        <option value='V9A'>V9A -CANON EOS R6 /RF 24-105 LENS</option>
                                                        <option value='S1'>S1 -Amplifer</option>
                                                        <option value='G17'>G17 -Mic/Collor Mic</option>
                                                        <option value='G20'>G20 -Wireless Hand with Collar/Cordless Mike
                                                        </option>
                                                        <option value='AH'>AH -MECH</option>
                                                        <option value='G10'>G10 -All in one Printer</option>
                                                        <option value='I1'>I1 - Ceiling Fan</option>
                                                        <option value='AF'>AF -EEE </option>
                                                        <option value='AA1'>AA1 -BIO TECH</option>
                                                        <option value='AA2'>AA2 -BIO MEDICAL</option>
                                                        <option value='AD'>AD -CSE</option>
                                                        <option value='TS19'>TS19 -WEIGHT MACHINE</option>
                                                        <option value='TS20'>TS20 -STETHOSCOPE</option>
                                                        <option value='J4'>J4 -STABILIZER</option>
                                                        <option value='TS21'>TS21 -VC TROLLY FOR 65</option>
                                                        <option value='AT74'>AT74 -RESEARCH PARK(SERB)</option>
                                                        <option value='AT73'>AT73 -RESEARCH PARK (DRD)</option>
                                                        <option value='TR 15'>TR 15 -Two Wheeler Scooty</option>
                                                        <option value='J1'>J1 -Water Cooler</option>
                                                        <option value='TS22'>TS22 -RECIPROCATING AIR COMPRESSOR</option>
                                                        <option value='AX5A'>AX5A -SOKKIA AUTO LEVEL </option>
                                                        <option value='G11'>G11 -Online UPS </option>
                                                        <option value='TR20'>TR20 -Web Camera / Logitech Rally Plus
                                                            Camera</option>
                                                        <option value='TR5A'>TR5A -JEEP MERIDIAN</option>
                                                        <option value='IGH3'>IGH3 -CUPBOARD</option>
                                                        <option value='G38'>G38 -Logitech Head Phone H110</option>
                                                        <option value='O1'>O1 -Stool</option>
                                                        <option value='TR5'>TR5 -CAR</option>
                                                        <option value='BH6'>BH6 -NOVELLA CHAIR </option>
                                                        <option value='AV1'>AV1 -MOBILE</option>
                                                        <option value='QH90'>QH90 -CEILING FAN</option>
                                                        <option value='QH89'>QH89 -RAW WATER CUTTER PUMP(3HP)</option>
                                                        <option value='TS10'>TS10 -Laser Pointer</option>
                                                        <option value='AA'>AA -AERO</option>
                                                        <option value='AI1A'>AI1A -DISSOLVED OXYGEN METER</option>
                                                        <option value='G12'>G12 -Xerox Machine</option>
                                                        <option value='G16A'>G16A -Podium Stand</option>
                                                        <option value='PH119'>PH119 - Deep Freezer</option>
                                                        <option value='PH129'>PH129 - Deep Freezer</option>
                                                        <option value='G62'>G62 -LADDER-BIG/SMALL-</option>
                                                        <option value='G16'>G16 -Podium Mic</option>
                                                        <option value='X8'>X8 -VACUM CLEANER</option>
                                                        <option value='LEH60'>LEH60 -DEISEL PUMP(0.5HP)</option>
                                                        <option value='Z9-No Gcode'>Z9-No Gcode</option>


                                                    </select>
                                                    
                                                    <span class="text-danger mb-3 fw-bold" style="font-size:13px;"><a
                                                            href="<?= base_url('uploads/gcode.csv'); ?>" download>+ Click
                                                            here</a> to download the Item Code</span>
                                                </div>
                                            </div>
                                        </div>


                                    </div>



                                </fieldset>


                                <fieldset class="mt-2" id="productContent">

                                    <!-- Product Details -->
                                    <div class="row mt-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                                    href="#productDetails" role="tab" aria-controls="home"
                                                    aria-selected="true">Asset Description</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="productDetails" role="tabpanel"
                                                aria-labelledby="home-tab">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="brandName">Company Name</label>
                                                            <input type="text" id="brandName" class="form-control"
                                                                name="brandName" placeholder="Company Name">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="units">Units</label>
                                                            <input type="text" id="units" class="form-control"
                                                                name="units" placeholder="Units">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="size">Measurements <span class="text-danger"
                                                                    style="font-size:12px;"> </span></label>
                                                            <input type="text" id="size" class="form-control"
                                                                name="size" placeholder="Mention the Sizes">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="assetDesc">Asset Description </label>
                                                            <textarea class="form-control" id="assetDesc" rows="1"
                                                                name="assetDesc"></textarea>
                                                        </div>
                                                    </div>


                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="assetStatus">Asset Status </label>
                                                            <select class="form-select" id="assetStatus"
                                                                name="assetStatus">
                                                                <option selected disabled>---Choose Status---</option>
                                                                <option value="Avaliable">Avaliable</option>
                                                                <option value="Serviceable">Serviceable</option>
                                                                <option value="Scrap">Scrap</option>
                                                                <option value="Un Serviceable">Un Serviceable</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="poDate">Purchase Date </label>
                                                            <input type="text" id="poDate" class="form-control"
                                                                name="poDate" placeholder="Purchase Date">
                                                            <span class="text-danger mx-2 fw-bold"
                                                                style="font-size:13px;">Date Format: YYYY-MM-DD</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="comments">Comments </label>
                                                            <textarea class="form-control" id="comments" rows="1"
                                                                name="comments"></textarea>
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
                                                <a class="nav-link active" id="contact-tab" data-bs-toggle="tab"
                                                    href="#allocatorDetails" role="tab" aria-controls="contact"
                                                    aria-selected="false">Asset Location</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">

                                            <div class="tab-pane fade show active" id="allocatorDetails" role="tabpanel"
                                                aria-labelledby="contact-tab">
                                                <div class="row mt-4">

                                                    <!-- <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="allocateDepartment">Allocate Department <span class="text-danger">*</span></label>
                                                            <select class="form-select" id="allocateDepartment" name="allocateDepartment">
                                                                <option selected>Choose Department</option>
                                                              
                                                            </select>
                                                        </div>
                                                    </div> -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">Block No <span
                                                                    class="text-danger"
                                                                    style="font-size:12px;">*</span></label>
                                                            <select class="form-select choices" id="block" name="block" required>
                                                                <option selected disabled>---Choose Status---</option>
                                                                <option value="B1">B1</option>
                                                                <option value="B2">B2</option>
                                                                <option value="B3">B3</option>
                                                                <option value="B4">B4</option>
                                                                <option value="B5">B5</option>
                                                                <option value="B6">B6</option>
                                                                <option value="B7">B7</option>
                                                                <option value="B8">B8</option>
                                                                <option value="B9">B9</option>
                                                                <option value="B10">B10</option>
                                                                <option value="B11">B11</option>
                                                                <option value="B12">B12</option>
                                                                <option value="B13">B13</option>
                                                                <option value="B14">B14</option>
                                                                <option value="B15">B15</option>
                                                                <option value="B16">B16</option>
                                                                <option value="B17">B17</option>
                                                                <option value="B18">B18</option>
                                                                <option value="B19">B19</option>
                                                                <option value="B20">B20</option>
                                                                <option value="B21">B21</option>
                                                                <option value="B22">B22</option>
                                                                <option value="B23">B23</option>
                                                                <option value="B24">B24</option>
                                                                <option value="B25">B25</option>
                                                                <option value="B26">B26</option>
                                                                <option value="B27">B27</option>
                                                                <option value="B28">B28</option>
                                                                <option value="B29">B29</option>
                                                                <option value="B30">B30</option>
                                                               <option value="B31">B31</option>
                                                               <option value="B32">B32</option>
                                                               <option value="B33">B33</option>
                                                               <option value="B34">B34</option>
                                                               <option value="B35">B35</option>
                                                               <option value="B36">B36</option>
                                                               <option value="B37">B37</option>
                                                               <option value="B38">B38</option>
                                                               <option value="B39">B39</option>
                                                               <option value="B40">B40</option>
                                                             
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="individualAmt">Room No <span class="text-danger"
                                                                    style="font-size:12px;">*</span></label>
                                                            <input type="text" id="room" class="form-control"
                                                                name="room" placeholder="" required>
                                                        </div>
                                                    </div>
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


                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="<?= base_url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js') ?>"></script>
    <script src="<?= base_url('assets/js/pages/dashboard.js') ?>"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <script src="<?= base_url('assets/vendors/choices.js/choices.min.js') ?>"></script>
    <script src="<?= base_url('assets/sweetalert.js') ?>"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <script src="<?= base_url('assets/moment.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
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
    <script src="<?= base_url('assets/jquery.easy-autocomplete.js') ?>"></script>


    <script>

        // Easy Auto Complete for Products
        $(document).ready(function () {

            var options = {

                url: function ($query) {
                    return "<?= base_url('VendorOperations/getProductsData'); ?>?id= " + $query;
                },
                list: {
                    maxNumberOfElements: 30
                },

                getValue: "product",

                list: {
                    onSelectItemEvent: function () {
                        var productUnits = $('#productName').getSelectedItemData().productUnits;

                        if ($('#productName').val() == '') {

                            $('#units').val(' ');



                        } else {

                            // $('#units').val(productUnits);



                            var productId = $('#productName').getSelectedItemData().subcategory_id;

                            $('#subcategoryId').val(productId);

                            var descproid = $('#productName').getSelectedItemData().product_id;

                            $('#productdescid').val(descproid);


                            $.ajax({
                                url: '<?= base_url('VendorOperations/getCategoryandSubCategory'); ?>',
                                type: 'GET',
                                data: { id: productId },
                                contentType: false,
                                success: function (data) {

                                    var value = $.parseJSON(data);

                                    $('#subcategory').val(value['subCategoryName']);
                                    $('#category').val(value['category']);


                                }
                            })


                        }

                    }
                }
            };

            $('#productName').easyAutocomplete(options);

        });

        // Easy Auto Complete for units
        $(document).ready(function () {

            var options = {

                url: function ($query) {
                    return "<?= base_url('VendorOperations/getUnits'); ?>?id= " + $query;
                },

                getValue: "mesaurementName"
            };


            $('#units').easyAutocomplete(options);


        });

        $(document).ready(function () {

            setInterval(() => {

                var product = $('#productName').val();

                if (product == '') {
                    $('#units').val(' ');
                    $('#appendDesc').empty();
                    // $('#units').attr("placeholder",'Units');
                }


            }, 1500);

        });

        // Change State to City Selection
        $(document).ready(function () {
            $('#vendorState').change(function (e) {
                e.preventDefault();
                var value = this.value;

                $.ajax({
                    url: '<?= base_url('VendorOperations/dropCity'); ?>',
                    type: 'GET',
                    data: { id: value },
                    success: function (data) {

                        $('#vendorCity').html(data);

                    }

                });

            });
        });

        // Change State to City Selection
        $(document).ready(function () {
            $('#vendorStateUpdate').change(function (e) {
                e.preventDefault();
                var value = this.value;

                $.ajax({
                    url: '<?= base_url('VendorOperations/dropCity'); ?>',
                    type: 'GET',
                    data: { id: value },
                    success: function (data) {

                        $('#vendorCityUpdate').html(data);

                    }

                });

            });
        });

        // Get the Department Value
        $(document).ready(function () {
            // $('#allocateDepartment').click(function(e){

            $.ajax({
                url: '<?= base_url('VendorOperations/getDepartments'); ?>',
                type: 'GET',
                success: function (data) {

                    $('#allocateDepartment').html(data);

                }
            });

            // });

        });

        // Vendor GSTIN Check Selection
        $(document).ready(function () {

            let typingTimer;
            const typingDelay = 1000;

            $('#vendorGST').on('keyup', function (e) {
                e.preventDefault();
                clearTimeout(typingTimer);
                const inputData = $(this).val();
                typingTimer = setTimeout(function () {
                    $.ajax({
                        url: '<?= base_url('VendorOperations/checkGSTIN'); ?>',
                        type: 'GET',
                        data: { id: inputData },
                        success: function (data) {

                            // If GSTIN VALUE EXISTS IT WILL HIDE THE VENDOR DETAILS
                            if (data['status'] == 'success') {

                                $('#prodContent').removeClass('d-none');
                                $('#vendorContent').addClass('d-none');
                                $('#vendorDisplayContent').removeClass('d-none');
                                $('#vendorCompanyShow').val(data.data.company);
                                $('#vendorMobileShow').val(data.data.mobile);
                                $('#vendorEmailShow').val(data.data.email);
                                // console.log(data.data.name);

                            }
                            // OTHERWISE IT WILL SHOW THE VENDOR DETAILS
                            else {

                                $('#vendorContent').removeClass('d-none');
                                $('#prodContent').removeClass('d-none');
                                $('#vendorDisplayContent').addClass('d-none');


                            }

                        }

                    });
                }, typingDelay);
            });

        });

        // CHECK GSTIN IN EMPTY OR NOT
        $(document).ready(function () {

            setInterval(() => {
                var value = $('#vendorGST').val();

                if (value == '') {
                    $('#vendorContent').addClass('d-none');
                    $('#prodContent').addClass('d-none');
                    $('#vendorDisplayContent').addClass('d-none');
                }

            }, 1000);

        });

        // Final Submit of the Purchase Order
        $(document).ready(function () {
            $('#poOrderSubmit').submit(function (e) {

                e.preventDefault();

                var formData = new FormData($('#poOrderSubmit')[0]);

                $.ajax({
                    url: '<?= base_url('Starters/departmentEntry'); ?>',

                    type: 'POST',

                    data: formData,

                    contentType: false,

                    processData: false,

                    success: function (data) {

                        if (data['status'] == 'success') {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.onmouseenter = Swal.stopTimer;
                                    toast.onmouseleave = Swal.resumeTimer;
                                }
                            });
                            Toast.fire({
                                icon: "success",
                                title: "Added Successfully"
                            });
                            $('#poOrderSubmit')[0].reset();

                        }
                        else if (data['status'] == 'Already') {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.onmouseenter = Swal.stopTimer;
                                    toast.onmouseleave = Swal.resumeTimer;
                                }
                            });
                            Toast.fire({
                                icon: "warning",
                                title: "Asset Id Already Exists!"
                            });
                            $('#poOrderSubmit')[0].reset();
                        }
                        else {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.onmouseenter = Swal.stopTimer;
                                    toast.onmouseleave = Swal.resumeTimer;
                                }
                            });
                            Toast.fire({
                                icon: "danger",
                                title: "Something Went Wrong!"
                            });
                            $('#poOrderSubmit')[0].reset();

                        }

                    }


                });


            });
        });








    </script>
</body>

</html>