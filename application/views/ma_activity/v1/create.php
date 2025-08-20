<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
  <link href="css/dashboard.css?v=1.13" rel="stylesheet">
</head>

<body>
     <header>
    <nav class="navbar navbar-expand-lg p-0">
        <div class="topmenu-wrap">
            <div class="container">
                <ul class="social">
                    <li>
                        <a href="https://www.instagram.com/doryx.qa/" target="_blank">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/people/Doryx-Tourism/pfbid0XYofKHZWPNAsrrAGDSeR4WxJ9pfh5zoXKUqFmGLXXdp9MLMVG9F1weY12UjagaR1l/" target="_blank">
                            <i class="fa-brands fa-facebook"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://x.com/Doryx_qa" target="_blank">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </li>
                </ul>

                <ul class="top-menus">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">
                            <span><img src="media/User-b.svg" alt=""></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.html">John's Profile</a></li>
                            <li><a class="dropdown-item" href="logout.html">Logout</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">
                            <span><img src="media/Language.svg" alt=""></span>
                            ENG
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item text-uppercase" href="#">English</a></li>
                            <li><a class="dropdown-item text-uppercase" href="#">عربي</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link search-nav-link" href="#">
                            <i class="fa fa-search" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg p-0 main-nav">
        <div class="clearfix"></div>
        <div class="container">
            <a class="navbar-brand p-0" href="index.html">
                <div class="logo"><img src="media/logo.png" alt=""></div>
            </a>
            <button class="navbar-toggler" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="home.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="coming_soon.html">Flights</a></li>
                    <li class="nav-item"><a class="nav-link" href="coming_soon.html">Accommodation</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="activities.html">Activities</a>
                        <div class="mega-box">
                            <form action="activities_search.html" method="POST">
                                <div class="mega-img">
                                    <img src="media/list-b.png" alt="">
                                </div>
                                <div class="mega-btn">
                                    <a href="#">search now</a>
                                </div>
                                <div class="mega-close">
                                    <i class="fa-solid fa-xmark"></i>
                                </div>
                                <div class="sec">
                                    <h2>Categories</h2>
                                    <ul class="cat-links">
                                        <li>
                                            <label>
                                                <input type="checkbox" name="categories[]" value="1"> Adventure
                                            </label>
                                            <img src="uploads/activity_cateogy_featured/adventure.png" class="link-img" alt="">
                                        </li>
                                        <li>
                                            <label>
                                                <input type="checkbox" name="categories[]" value="2"> Culture
                                            </label>
                                            <img src="uploads/activity_cateogy_featured/culture.png" class="link-img" alt="">
                                        </li>
                                    </ul>
                                </div>
                                <div class="sec sec2">
                                    <h2>Destination</h2>
                                    <ul class="cat-links cat-links2">
                                        <li>
                                            <label>
                                                <input type="checkbox" name="cities[]" value="1"> Doha
                                            </label>
                                            <img src="media/ab-high.jpg" class="link-img" alt="">
                                        </li>
                                    </ul>
                                </div>
                                <div class="sec">
                                    <button class="vall">Search</button>
                                </div>
                                <div class="img-box">
                                    <img src="media/act-list.png" alt="" id="main-img">
                                </div>
                            </form>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="coming_soon.html">Transportation</a></li>
                    <li class="nav-item"><a class="nav-link" href="coming_soon.html">Qatar Calendar</a></li>
                    <li class="nav-item"><a class="nav-link" href="coming_soon.html">Packages</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">More</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="restaurant.html">Restaurants</a></li>
                            <li><a class="dropdown-item" href="#">Meetings</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link g-visa" href="visa.html">get your visa</a></li>
                </ul>
            </div>

            <div class="header-search">
                <i class="fa-solid fa-xmark the-close"></i>
                <i class="fa fa-search" aria-hidden="true"></i>
                <input type="text" placeholder="Search for activities or transport..." autocomplete="off" />
                <div id="search-results"></div>
            </div>
        </div>
    </nav>
</header>
<nav class="navbar navbar-expand-lg navbar2">
    
  <div class="container">
    <ul class="navbar-nav w-100 ">
      <li class="nav-item">
        <a class="nav-link " href="#">Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">Packages</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">Bookings</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">Reports</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">Payments</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">User Accounts</a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="#">Settings</a>
      </li>
    </ul>
  </div>
</nav>
   <div class="clearfix"></div>
  <div class="ox-dashboard">
    <!-- Main Content -->
  <div class="container ">
    <div class="row align-items-center mb-3">
  <div class="col-md-6 d-flex align-items-center">
    <div class="page-head mb-0">
      <h2 class="mb-0">Packages</h2>
    </div>
  </div>
  <div class="col-md-6 d-flex justify-content-end align-items-center">
    <button class="btn btn-outline">
      <i class="fa fa-chevron-left"></i>
    </button>
  </div>
</div>
      <div class="clearfix"></div>
  <!-- Nav Tabs -->

  <ul class="nav nav-tabs" id="packageTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="package-tab" data-bs-toggle="tab" data-bs-target="#package" type="button" role="tab">Package Details</button>
    </li>
    <li class="nav-item" role="presentation"><button class="nav-link" type="button">Cancellation Policy</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" type="button">Insurance Policy</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" type="button">Booking Policy</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" type="button">Accessibility</button></li>
    <li class="ms-auto d-flex align-items-center"><button class="btn btn-sm" id="prevTab" title="Previous Tab">
    <i class="fa fa-chevron-left"></i>
  </button>

  <button class="btn btn-sm" id="nextTab" title="Next Tab">
    <i class="fa fa-chevron-right"></i>
  </button></li>
  </ul>
   

  <!-- Tab Content -->
  <div class="tab-content " id="packageTabsContent">
    <div class="tab-pane fade show active" id="package" role="tabpanel" aria-labelledby="package-tab">
      <form>
     <div class="p-4 bg-white box-shadow  mb-3 br-bottom">
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="titleEn" class="form-label">Title in English</label>
            <input type="text" class="form-control" id="titleEn" placeholder="Title in English">
          </div>
          <div class="col-md-6">
            <label for="titleAr" class="form-label">Title in Arabic</label>
            <input type="text" class="form-control" id="titleAr" placeholder="Title in Arabic">
          </div>
        </div>

        <!-- Category -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category">
              <option selected>Select Category</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="subcategory" class="form-label">Sub Category</label>
            <select class="form-select" id="subcategory">
              <option selected>Select Sub Category</option>
            </select>
          </div>
        </div>

        <!-- Location -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="country" class="form-label">Country</label>
            <select class="form-select" id="country">
              <option selected>Select Country</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="state" class="form-label">State</label>
            <select class="form-select" id="state">
              <option selected>Select State</option>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="city" class="form-label">City</label>
            <select class="form-select" id="city">
              <option selected>Select City</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="locations" class="form-label">Location</label>
            <input type="text" class="form-control" id="locations" placeholder="Location">
          </div>
        </div>

        <!-- Price -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="regularPrice" class="form-label">Regular Price</label>
            <input type="text" class="form-control" id="regularPrice" placeholder="Regular Price">
          </div>
          <div class="col-md-6">
            <label for="childPrice" class="form-label">Child Price</label>
            <input type="text" class="form-control" id="childPrice" placeholder="Child Price">
          </div>
        </div>

        <!-- Accessible For -->
   
          <label class="form-label d-block">Accessible For</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="accessibleFor" id="adult" value="Adult">
            <label class="form-check-label" for="adult">Adult</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="accessibleFor" id="child" value="Child">
            <label class="form-check-label" for="child">Child</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="accessibleFor" id="both" value="Both" checked>
            <label class="form-check-label" for="both">Both Adult & Child</label>
          </div>
       
</div>
        <!-- Buttons -->
        <div class="d-flex justify-content-end gap-2  ">
          <button type="button" class="btn btn-outline-secondary">Cancel</button>
          <button type="submit" class="btn  btn-save oryx-primary">Save</button>
        </div>
      </form>
    </div>
  </div>

</div></div>


<footer>
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-3">
                    <h2 class="f-title">Discover With Us</h2>
                    <ul>
                        <li><a href="#">Bookings</a></li>
                        <li><a href="#">Destinations</a></li>
                        <li><a href="#">Events</a></li>
                        <li><a href="#">Shopping</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Business</h2>
                    <ul>
                        <li><a href="#">About Company</a></li>
                        <li><a href="#">About Qatar</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Help</h2>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy policy</a></li>
                        <li><a href="#">Terms and conditions</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Our Contact</h2>
                    <ul>
                        <li><a href="tel:+97430150800">+97430150800</a></li>
                        <li><a href="mailto:info@oryx.com">info@oryx.com</a></li>
                        <li><a href="#">Address lines floor 2 door 12, Doha, Qatar</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bot">
        <div class="container">
            <div class="f-b-area">
                <div>
                    <span>Let’s Stay Connected</span>
                    <a href="https://www.instagram.com/doryx.qa/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/people/Doryx-Tourism/" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://x.com/Doryx_qa" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
                <div>
                    <span>© 2025 Oryx. All Rights Reserved.</span>
                </div>
            </div>
        </div>
    </div>
</footer>

    <!-- Bootstrap 5 JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

</body>

</html>
