<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Vel Tech Rangarajan Dr.Sagunthala R&D Institute of Science and Technology
    </title>
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/assets/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/assets/css/fontawesome-all.min.css') ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/assets/css/iofrm-style.css') ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/assets/css/iofrm-theme32.css') ?>" />
  </head>
  <body>
    <div class="form-body without-side">
      <div class="website-logo">
        <a href="">
          <div class="logo">
            <!-- <img class="logo-size" src="images/logo.png" alt="" /> -->
          </div>
        </a>
      </div>
      <div class="iofrm-layout">
        <div class="img-holder">
          <div class="bg"></div>
          <div class="info-holder">
            <img src="<?= base_url('assets/assets/images/graphic3.svg') ?>" alt="" />
          </div>
        </div>
        <div class="form-holder">
          <div class="form-content">
            <div class="form-items">
              <img
                class="logo-size"
                src="<?= base_url('assets/assets/images/logo.png') ?>"
                width="90%"
                alt=""
              />
              <h3 style="margin-top: 18px;color:#000;text-align:center;">Asset Management </h3>
              <p style="text-align:center"></p>
              <form id="login-form">
                <input
                  class="form-control"
                  type="text"
                  name="username"
                  placeholder="Username"
                  style="color: black"
                  required
                />
                <p style="color: red" id="usernameError"></p>
                <input
                  class="form-control"
                  type="text"
                  name="password"
                  placeholder="Password"
                  style="color: black"
                  required
                />
                <p style="color: red" id="passwordError"></p>

                
                <div class="form-button">
                  <button id="submit" type="submit" class="ibtn">Login</button>
                </div>
              </form>
              <div class="other-links social-with-title">
               
               
              </div>
              <div class="page-links">
              
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="<?= base_url('assets/assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/assets/js/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/assets/js/main.js') ?>"></script>
    <script src="<?= base_url('assets/sweetalert.js')?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <script>

      $(document).ready(function(){
        $('#login-form').on('submit',function(e){
          
          e.preventDefault();

          var formData = new FormData($('#login-form')[0]);

          $.ajax({

            url:'<?= base_url('Asseto/SubmitData') ?>',

            type:'POST',

            data:formData,

            contentType:false,

            processData:false,

            success:function(data){

              if(data['status'] == 'success'){

                window.location = "http://localhost/asseto/starters";

              }
              else if(data['status'] == 'invalid'){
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
                      title: "Invalid Login Credentials!"
                  });
                  $('#login-form')[0].reset();
              }
              else if(data['status'] == 'error'){

                $('#usernameError').html(data.error.username);

                $('#passwordError').html(data.error.password);
              }
              else{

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
                      title: "Something Went Wrong!"
                  });
                  $('#login-form')[0].reset();

              }

            }


          })




        })
      })
    
   
    
    </script>
    
    
    
  </body>
</html>
