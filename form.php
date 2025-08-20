<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jawalati</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
 <!-- DataTables CSS -->
  <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <!-- Custom styles -->
      <link href="assets/css/style.css" rel="stylesheet">
      <link href="assets/css/icon.css" rel="stylesheet">

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><img src="assets/img/logo.png" alt="Jawlati"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
        aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown my-acc">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user"></i> Username
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <li><a class="dropdown-item" href="#">Profile</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><a class="dropdown-item" href="#">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->

    <div class="row">
        <div class="col-2">
        <nav id="sidebar" class=" d-md-block  sidebar">
     
        <ul class="nav flex-column">
    
          <li class="nav-item">
            <a  class="active" href="#submenu1" data-bs-toggle="collapse" aria-expanded="false">
             <i class="icons dashboard"></i>Dashboard  <i class="lni lni-chevron-right"></i>
            </a>
            <ul class="collapse list-unstyled" id="submenu1">
              <li class="nav-item">
                <a class="nav-link" href="#">
                  Subitem 1
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">
                  Subitem 2
                </a>
              </li>
            </ul>
          </li>
            
            <li><a href="#"> <i class="icons administration"></i> Administration</a></li>
  <li><a href="#">  <i class="icons bookings"></i>Bookings</a></li>
  <li><a href="#">  <i class="icons callcentre"></i>Call Centre</a></li>
  <li><a href="#"> <i class="icons clientmanagement"></i>Client Management</a></li>
  <li><a href="#"> <i class="icons subagent"></i>Sub-Agent</a></li>
  <li><a href="#"> <i class="icons hotelsales"></i>Hotel Sales</a></li>
  <li><a href="#"> <i class="icons supppayment"></i>Supp Payment</a></li>
  <li><a href="#"> <i class="icons reports"></i>Reports</a></li>
  <li><a href="#"> <i class="icons voucher"></i>Voucher</a></li>
  <li><a href="#"> <i class="icons visaportal"></i>Visa Portal</a></li>
  <li><a href="#"> <i class="icons discount"></i>Discount</a></li>
  <li><a href="#"> <i class="icons offlineentries"></i>Offline Entries</a></li>
  <li><a href="#"> <i class="icons currency"></i>Currency</a></li>
  <li><a href="#"> <i class="icons flightinventory"></i>Flight Inventory</a></li>
  <li><a href="#"> <i class="icons contactform"></i>Contact Form</a></li>
  <li><a href="#"> <i class="icons subclassblocking"></i>Subclass Blocking</a></li>
  <li><a href="#"> <i class="icons contractmanagement"></i>Contract Management</a></li>
<li><a href="#"> <i class="icons holidaypackage"></i>Holiday Package</a></li>
         
        </ul>

    </nav>
     
</div>
      <!-- Main content area -->
      <main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">offline entries/ Add</h2>
                  <div class="float-end"><a class="btns back-btn" href=""><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              
              
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                  <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" placeholder="Enter your name">
                                  </div>
                                  <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" placeholder="name@example.com">
                                  </div>
                    
                                  <div class="mb-3">
                                    <label for="select" class="form-label">Select</label>
                                    <select class="selectbox">
                                      <option value="Option 1">Option 1</option>
                                      <option value="Option 2">Option 2</option>
                                      <option value="Option 3">Option 3</option>
                                      <!-- Add more options as needed -->
                                    </select>          
                                    
                                  </div>
                    
                                  <div class="mb-3">
                                    <label class="form-label">Radio Buttons</label>
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="radios" id="radio1" value="option1" checked>
                                      <label class="form-check-label" for="radio1">
                                        Option 1
                                      </label>
                                  </div>
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="radios" id="radio2" value="option2">
                                    <label class="form-check-label" for="radio2">
                                      Option 2
                                    </label>
                                  </div>
                                </div>

                                  <div class="mb-3">
                                        <label class="form-label">Checkboxes</label>
                                        <div class="form-check">
                                          <input class="form-check-input" type="checkbox" value="" id="checkbox1">
                                          <label class="form-check-label" for="checkbox1">
                                            Checkbox 1
                                          </label>
                                  </div>
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" value="" id="checkbox2">
                                  <label class="form-check-label" for="checkbox2">
                                    Checkbox 2
                                  </label>
                                </div>
                              </div>
                                <div class="mb-3">
                                    <label class="form-label">Calendar</label>
                                      <div class="input-group">
                                          <input type="text" class="form-control" id="datepicker" placeholder="Select date">
                                          <span class="input-group-text">
                                              <i class="fas fa-calendar-alt"></i>
                                          </span>
                                      </div>
                                </div>
      
                            </div>
                      
                            <div class="col-6">
                        
                                <div class="mb-3">
                                      <label for="name" class="form-label">Textarea</label>
                                    <textarea class="form-control" ></textarea>
                  
                                  </div>
                            </div>
                          </div>

              </div>
              </div></div>
      </main>
    </div>
 

  <!--New design Bootstrap Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>


  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var sidebarMenu = document.getElementById("sidebarMenu");
      var navbarToggler = document.querySelector(".navbar-toggler");

      navbarToggler.addEventListener("click", function() {
        sidebarMenu.classList.toggle("active");
      });
    });

  $(document).ready(function() {
    $('.selectbox').select2();
  });

      $(document).ready(function() {
    $('#data-tables').DataTable();
  });
      
      
      $(document).ready(function() {
    $('#datepicker').datepicker({
      format: 'yyyy-mm-dd',
      todayHighlight: true,
      autoclose: true
    });
  });
     
  </script>
</body>
</html>
