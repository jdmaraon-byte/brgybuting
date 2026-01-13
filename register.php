<?php
//index.php
include_once 'connection.php';
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['user_type']) {


  $user_id = $_SESSION['user_id'];
  $sql = "SELECT * FROM users WHERE id = '$user_id'";
  $query = $con->query($sql) or die($con->error);
  $row = $query->fetch_assoc();
  $account_type = $row['user_type'];
  if ($account_type == 'admin') {
    echo '<script>
          window.location.href="admin/dashboard.php";
      </script>';
  } elseif ($account_type == 'secretary') {
    echo '<script>
          window.location.href="secretary/dashboard.php";
      </script>';
  } else {
    echo '<script>
      window.location.href="resident/dashboard.php";
  </script>';
  }
}

$sql = "SELECT * FROM barangay_information";
$query = $con->prepare($sql) or die($con->error);
$query->execute();
$result = $query->get_result();
while ($row = $result->fetch_assoc()) {
  $barangay = $row['barangay'];
  $zone = $row['zone'];
  $district = $row['district'];
  $image = $row['image'];
  $image_path = $row['image_path'];
  $id = $row['id'];
  $postal_address = $row['postal_address'];
}



?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="assets/plugins/bs-stepper/css/bs-stepper.min.css">
  <link rel="stylesheet" href="assets/plugins/phone code/intlTelInput.min.css">
  <link rel="stylesheet" href="assets/plugins/sweetalert2/css/sweetalert2.min.css">
  <link rel="stylesheet" href="assets/plugins/step-wizard/css/smart_wizard_all.min.css">

  <style>
    body {
      margin: 0;
      min-height: 100vh;
      background: url("ButingBG.jpg") no-repeat center center fixed;
      background-size: cover;
    }


    .rightBar:hover {
      border-bottom: 3px solid white;

    }




    .barangay_logo {
      height: 150px;
      width: auto;
      max-width: 500px;
    }

    .logo {
      height: 150px;
      width: auto;
      max-width: 500px;
    }

    body {
      margin: 0;
      min-height: 100vh;
      background: url("ButingBG.jpg") no-repeat center center fixed;
      background-size: cover;
    }

    /* White background container */
    .white-container {
      background-color: rgba(255, 255, 255, 0.51);
      border-radius: 12px;
    }

    /* Hover for nav links */
    .rightBar:hover {
      border-bottom: 3px solid white;
    }

    .modal-content {
      border-radius: 15px;
    }

    .modal-header {
      border-bottom: none;
    }

    
  </style>


</head>



<body class="hold-transition layout-top-nav dark-mode">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md" style="background-color: #ce8e15">
      <div class="container">
        <a href="" class="navbar-brand">
          <img src="ButingLOGO.png" alt="logo" class="brand-image img-circle">
          <span class="brand-text text-white" style="font-weight: 700">BARANGAY BUTING</span>
        </a>
        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse order-3" id="navbarCollapse"></div>
        <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
          <li class="nav-item"><a href="index.php" class="nav-link text-white rightBar"><i class="fas fa-home"></i> <b> HOME </b></a></li>
          <li class="nav-item"><a href="register.php" class="nav-link text-white rightBar" style="border-bottom:3px solid white;"><i class="fas fa-user-plus"></i> <b> REGISTER </b></a></li>
          <li class="nav-item"><a href="login.php" class="nav-link text-white rightBar"><i class="fas fa-user-alt"></i> <b>  LOGIN </b> </a></li>
        </ul>
      </div>
    </nav>

    <br> <br> <br>
    <!-- /.navbar -->
    <!-- Privacy Policy Modal -->


    <!-- MAIN CONTENT -->
    <!-- Fullscreen Form Section -->
    <section class="register-section d-flex justify-content-center align-items-center">
      <div class="white-container p-2 shadow-lg rounded w-50">
        <form id="registerResidentForm" method="POST" enctype="multipart/form-data" autocomplete="off">
          <div class="row g-4 h-50">

            <!-- LEFT FORM -->
            <div class="col-lg-4 col-md-12">
              <div class="card h-100 border-warning" style="border: 8px solid #ce8d15; border-radius: 0;">
                <div class="card-body bg-blue">
                  <div class="text-center">
                    <img class="profile-user-img img-fluid img-thumbnail" src="assets/dist/img/blank_image.png" alt="User profile picture" style="cursor: pointer;" id="image_residence">
                    <input type="file" name="add_image_residence" id="add_image_residence" style="display: none;">
                  </div>
                  <h3 class="profile-username text-center mt-2"><span id="keyup_first_name"></span> <span id="keyup_last_name"></span></h3>
                  <div class="form-group">
                    <label>Voters</label>
                    <select name="add_voters" id="add_voters" class="form-control">
                      <option value=""></option>
                      <option value="NO">NO</option>
                      <option value="YES">YES</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Gender</label>
                    <select name="add_gender" id="add_gender" class="form-control">
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                      <option value="LGBTQ+">LGBTQ+</option>


                    </select>
                  </div>
                  <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" class="form-control" id="add_birth_date" name="add_birth_date">
                  </div>
                  <div class="form-group">
                    <label>Place of Birth</label>
                    <input type="text" class="form-control" id="add_birth_place" name="add_birth_place">
                  </div>
                  <div class="form-group">
                    <label>PWD</label>
                    <select name="add_pwd" id="add_pwd" class="form-control">
                      <option value=""></option>
                      <option value="NO">NO</option>
                      <option value="YES">YES</option>
                    </select>
                  </div>
                  <div class="form-group" id="pwd_check" style="display: none;">
                    <label>Type of PWD</label>
                    <input type="text" class="form-control" id="add_pwd_info" name="add_pwd_info">
                  </div>
                  <div class="form-group">
                    <label>Single Parent</label>
                    <select name="add_single_parent" id="add_single_parent" class="form-control">
                      <option value=""></option>
                      <option value="NO">NO</option>
                      <option value="YES">YES</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- RIGHT FORM -->
            <div class="col-lg-8 col-md-12">
              <div class="card-100 h border-warning" style="border: 8px solid #ce8d15; border-radius: 0;">
                <div class="card-body bg-blue">
                  <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                      <li class="nav-item"><a class="nav-link active text-white" id="basic-info-tab" data-toggle="pill" href="#basic-info" role="tab">Profile</a></li>
                      <li class="nav-item"><a class="nav-link text-white" id="other-info-tab " data-toggle="pill" href="#other-info" role="tab">Other Info</a></li>
                      <li class="nav-item"><a class="nav-link text-white" id="guardian-tab " data-toggle="pill" href="#guardian" role="tab">Guardian</a></li>
                      <li class="nav-item"><a class="nav-link text-white" id="account-tab " data-toggle="pill" href="#account" role="tab">Account</a></li>
                    </ul>
                  </div>

                  <div class="card-body">
                    <div class="tab-content" id="custom-tabs-one-tabContent">
                      <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                        <p class="lead text-center">Personal Details</p>
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control" id="add_first_name" name="add_first_name">
                        </div>
                        <div class="form-group">
                          <label>Middle Name</label>
                          <input type="text" class="form-control" id="add_middle_name" name="add_middle_name">
                        </div>
                        <div class="form-group">
                          <label>Last Name</label>
                          <input type="text" class="form-control" id="add_last_name" name="add_last_name">
                        </div>
                        <div class="form-group">
                          <label>Suffix</label>
                          <input type="text" class="form-control" id="add_suffix" name="add_suffix">
                        </div>
                        <div class="form-group">
                          <label>Civil Status</label>
                          <select name="add_civil_status" id="add_civil_status" class="form-control">
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                          </select>
                        </div>
                        <div class="form-group">
                          <label>Religion</label>
                          <input type="text" class="form-control" id="add_religion" name="add_religion">
                        </div>
                        <div class="form-group">
                          <label>Nationality</label>
                          <input type="text" class="form-control" id="add_nationality" name="add_nationality">
                        </div>
                      </div>

                      <div class="tab-pane fade" id="other-info" role="tabpanel">
                        <p class="lead text-center">Address</p>
                        <div class="form-group">
                          <label>House Number</label>
                          <input type="text" class="form-control" id="add_house_number" name="add_house_number">
                        </div>
                        <div class="form-group">
                          <label>Street</label>
                          <input type="text" class="form-control" id="add_street" name="add_street">
                        </div>
                        <div class="form-group">
                          <label>Address</label>
                          <input type="text" class="form-control" id="add_address" name="add_address">
                        </div>
                        <div class="form-group">
                          <label>Contact Number</label>
                          <input type="text" maxlength="11" class="form-control" id="add_contact_number" name="add_contact_number">
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="text" class="form-control" id="add_email_address" name="add_email_address">
                        </div>
                      </div>

                      <div class="tab-pane fade" id="guardian" role="tabpanel">
                        <p class="lead text-center">Guardian</p>
                        <div class="form-group"><label>Father's Name</label><input type="text" class="form-control" id="add_fathers_name" name="add_fathers_name"></div>
                        <div class="form-group"><label>Mother's Name</label><input type="text" class="form-control" id="add_mothers_name" name="add_mothers_name"></div>
                        <div class="form-group"><label>Guardian</label><input type="text" class="form-control" id="add_guardian" name="add_guardian"></div>
                        <div class="form-group"><label>Guardian Contact</label><input type="text" class="form-control" maxlength="11" id="add_guardian_contact" name="add_guardian_contact"></div>
                      </div>

                      <div class="tab-pane fade" id="account" role="tabpanel">
                        <p class="lead text-center">Account</p>
                        <div class="form-group">
                          <div class="input-group mb-3">
                            <div class="input-group-prepend"><span class="input-group-text bg-transparent"><i class="fas fa-user"></i></span></div>
                            <input type="text" id="add_username" name="add_username" class="form-control" placeholder="USERNAME">
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="input-group mb-3" id="show_hide_password">
                            <div class="input-group-prepend"><span class="input-group-text bg-transparent"><i class="fas fa-key"></i></span></div>
                            <input type="password" id="add_password" name="add_password" class="form-control" placeholder="PASSWORD" style="border-right:none;">
                            <div class="input-group-append"><span class="input-group-text bg-transparent"><a href="#"><i class="fas fa-eye-slash"></i></a></span></div>
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="input-group mb-3" id="show_hide_password_confirm">
                            <div class="input-group-prepend"><span class="input-group-text bg-transparent"><i class="fas fa-key"></i></span></div>
                            <input type="password" id="add_confirm_password" name="add_confirm_password" class="form-control" placeholder="CONFIRM PASSWORD" style="border-right:none;">
                            <div class="input-group-append"><span class="input-group-text bg-transparent"><a href="#"><i class="fas fa-eye-slash"></i></a></span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card-footer text-right">

                    <!-- Data Privacy Checkbox -->
                    <!-- Data Privacy Section -->
                    <div class="card mt-3" style="background-color:#1e1e1e; color:white; border-radius:10px;">
                      <div class="card-body" style="max-height:180px; overflow-y:auto; font-size:14px; line-height:1.5;">
                        <h6 class="text-warning">Data Privacy Policy</h6>
                        <p>
                          We value your privacy and are committed to protecting your personal data. By filling out this form, you
                          agree to the collection, use, and processing of the information you provide for the purposes stated
                          below.
                        </p>
                        <p>
                          <strong>Purpose of Collection:</strong> The information collected through this form will be used solely for [state the purpose, e.g., event
                          registration, feedback gathering, survey analysis].
                        </p>
                        <p>
                          <strong>Information We Collect:</strong> We collect your name, address, contact number, and other details
                          to maintain accurate barangay records and provide services.
                        </p>
                        <p>
                          <strong>Data Sharing:</strong> Your information will be kept confidential and will not be shared with third parties, except as required
                          by law or with your consent.
                        </p>
                        <p>
                          <strong>Your Rights:</strong> You have the right to access, correct, and request deletion of your personal
                          information upon request.
                        </p>
                        <p> To exercise your rights or for any privacy concerns, you may contact:

                          <b> dpo@paterostechnologicalcollege.edu.ph </b>
                        </p>

                        <p> <b> By submitting this form, you acknowledge that you have read and understood this Privacy Notice. </b> </p>

                      </div>

                      <!-- Checkbox -->
                      <div class="form-check mt-2 mb-2 ml-2">
                        <input class="form-check-input" type="checkbox" id="privacyCheck" name="privacy_agree" required>
                        <label class="form-check-label text-light" for="privacyCheck">
                          I have read and agree to the Data Privacy Policy.
                        </label>
                      </div>
                    </div>

                    <div class="card mt-3" style="background-color:#1e1e1e; color:white; border:2px solid #CE8E15; border-radius:10px;">

                      <!-- Register button -->
                      <button type="submit" class="btn text-white" style="background-color: #CE8E15; border-radius:10px;">
                        <i class="fas fa-user-plus"></i> REGISTER
                      </button>

                    </div>


                  </div>
                </div>
              </div>
            </div>
          </div> <!-- /row -->
        </form>
      </div>
  </div>
  </div>
  </section>
  <br> <br> 


  <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left; width: fixed;">
        <strong> 2025 Barangay Buting Portal | All Rights Reserved </strong>

        <div class="float-right d-none d-sm-inline-block">
        </div>
      </footer>
      </div> 





    <!-- jQuery -->
  <script src="assets/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap -->
  <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="assets/dist/js/adminlte.js"></script>
  <script src="assets/plugins/bs-stepper/js/bs-stepper.min.js"></script>
  <script src="assets/plugins/jquery-validation/jquery.validate.min.js"></script>
  <script src="assets/plugins/jquery-validation/additional-methods.min.js"></script>
  <script src="assets/plugins/phone code/intlTelInput.js"></script>
  <script src="assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>
  <script src="assets/plugins/step-wizard/js/jquery.smartWizard.min.js"></script>
  <script>
    $(document).ready(function() {

      $("#add_pwd").change(function() {
        var pwd_check = $(this).val();

        if (pwd_check == 'YES') {
          $("#pwd_check").css('display', 'block');
          $("#add_pwd_info").prop('disabled', false);
        } else {
          $("#pwd_check").css('display', 'none');
          $("#add_pwd_info").prop('disabled', true);
        }

      })
      $(function() {
        $.validator.setDefaults({
          submitHandler: function(form) {

            $.ajax({
              url: 'signup/newResidence.php',
              type: 'POST',
              data: new FormData(form),
              processData: false,
              contentType: false,
              cache: false,
              success: function(data) {

                if (data == 'errorPassword') {
                  Swal.fire({
                    title: '<strong class="text-danger">ERROR</strong>',
                    type: 'error',
                    html: '<b>Password do not match<b>',
                    width: '400px',
                    confirmButtonColor: '#ce8e15',
                  })
                } else if (data == 'errorUsername') {

                  Swal.fire({
                    title: '<strong class="text-danger">ERROR</strong>',
                    type: 'error',
                    html: '<b>Username already in use<b>',
                    width: '400px',
                    confirmButtonColor: '#3f5d81',
                  })

                } else {

                  Swal.fire({
                    title: '<strong class="text-success">SUCCESS</strong>',
                    type: 'success',
                    html: '<b>Residence has been successfully registered<b>',
                    width: '400px',
                    confirmButtonColor: '#3f5d81',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    timer: 2000,
                  }).then(() => {
                    window.location.reload();
                  })
                }


              }
            }).fail(function() {
              Swal.fire({
                title: '<strong class="text-danger">Ooppss..</strong>',
                type: 'error',
                html: '<b>Something went wrong with AJAX !<b>',
                width: '400px',
                confirmButtonColor: '#ce8e15',
              })
            })


          }
        });
        $('#registerResidentForm').validate({
          ignore: '',
          rules: {
            add_first_name: {
              required: true,
              minlength: 2
            },

            add_last_name: {
              required: true,
              minlength: 2
            },
            add_birth_date: {
              required: true,
            },
            add_gender: {
              required: true,
            },
            add_contact_number: {
              required: true,
              minlength: 11
            },
            add_voters: {
              required: true,
            },
            add_pwd: {
              required: true,
            },

            add_username: {
              required: true,
              minlength: 8
            },
            add_password: {
              required: true,
              minlength: 8
            },
            add_confirm_password: {
              required: true,
              minlength: 8
            },
            add_pwd: {
              required: true,
            },
            add_voters: {
              required: true,
            },
            add_single_parent: {
              required: true,
            },
            add_pwd_info: {
              required: true,
            },
            add_address: {
              required: true,
            },

            privacy_agree: {
              required: true
            },

            privacy_agree: {
              required: "You must agree to the Data Privacy Policy"
            },


          },
          messages: {
            add_first_name: {
              required: "This field is required",
              minlength: "First Name must be at least 2 characters long"
            },
            add_last_name: {
              required: "This field is required",
              minlength: "Last Name must be at least 2 characters long"
            },

            add_contact_number: {
              required: "This field is required",
              minlength: "Input exact Contact Number"
            },
            add_birth_date: {
              required: "This field is required",
            },
            add_gender: {
              required: "This field is required",
            },
            add_voters: {
              required: "This field is required",
            },

            add_pwd: {
              required: "This field is required",
            },



            add_username: {
              required: "This field is required",
              minlength: "Username must be at least 8 characters long"
            },
            add_password: {
              required: "This field is required",
              minlength: "Password must be at least 8 characters long"
            },
            add_password: {
              required: "This field is required",
              minlength: "Confirm Password must be at least 8 characters long"
            },

          },


          errorElement: 'span',
          errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);

          },
          highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
          },
          unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
          },

        });

      })







      $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        if ($('#show_hide_password input').attr("type") == "text") {
          $('#show_hide_password input').attr('type', 'password');
          $('#show_hide_password i').addClass("fa-eye-slash");
          $('#show_hide_password i').removeClass("fa-eye");
        } else if ($('#show_hide_password input').attr("type") == "password") {
          $('#show_hide_password input').attr('type', 'text');
          $('#show_hide_password i').removeClass("fa-eye-slash");
          $('#show_hide_password i').addClass("fa-eye");
        }
      });
      $("#show_hide_password_confirm a").on('click', function(event) {
        event.preventDefault();
        if ($('#show_hide_password_confirm input').attr("type") == "text") {
          $('#show_hide_password_confirm input').attr('type', 'password');
          $('#show_hide_password_confirm i').addClass("fa-eye-slash");
          $('#show_hide_password_confirm i').removeClass("fa-eye");
        } else if ($('#show_hide_password_confirm input').attr("type") == "password") {
          $('#show_hide_password_confirm input').attr('type', 'text');
          $('#show_hide_password_confirm i').removeClass("fa-eye-slash");
          $('#show_hide_password_confirm i').addClass("fa-eye");
        }
      });

      $("#image_residence").click(function() {
        $("#add_image_residence").click();
      });


      function displayImge(input) {
        if (input.files && input.files[0]) {
          var reader = new FileReader();
          var add_image = $("#add_image_residence").val().split('.').pop().toLowerCase();

          if (add_image != '') {
            if (jQuery.inArray(add_image, ['gif', 'png', 'jpg', 'jpeg']) == -1) {
              Swal.fire({
                title: '<strong class="text-danger">ERROR</strong>',
                type: 'error',
                html: '<b>Invalid Image File<b>',
                width: '400px',
                confirmButtonColor: '#ce8e15',
              })
              $("#add_image_residence").val('');
              $("#image_residence").attr('src', 'assets/dist/img/blank_image.png');
              return false;
            }
          }

          reader.onload = function(e) {
            $("#image_residence").attr('src', e.target.result);
            $("#image_residence").hide();
            $("#image_residence").fadeIn(650);
          }

          reader.readAsDataURL(input.files[0]);

        }
      }

      $("#add_image_residence").change(function() {
        displayImge(this);
      })




    });
  </script>

  <script>
    // Restricts input for each element in the set of matched elements to the given inputFilter.
    (function($) {
      $.fn.inputFilter = function(inputFilter) {
        return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function() {
          if (inputFilter(this.value)) {
            this.oldValue = this.value;
            this.oldSelectionStart = this.selectionStart;
            this.oldSelectionEnd = this.selectionEnd;
          } else if (this.hasOwnProperty("oldValue")) {
            this.value = this.oldValue;
            this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
          } else {
            this.value = "";
          }
        });
      };
    }(jQuery));


    $("#add_contact_number,#add_zip, #add_guardian_contact, #add_age").inputFilter(function(value) {
      return /^-?\d*$/.test(value);

    });


    $("#add_first_name, #add_middle_name, #add_last_name, #add_suffix, #add_religion, #add_nationality, #add_municipality, #add_fathers_name, #add_mothers_name, #add_guardian").inputFilter(function(value) {
      return /^[a-z, ]*$/i.test(value);
    });

    $("#add_street, #add_birth_place, #add_house_number").inputFilter(function(value) {
      return /^[0-9a-z, ,-]*$/i.test(value);
    });
  </script>

</body>

</html>