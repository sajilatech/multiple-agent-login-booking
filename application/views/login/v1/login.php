<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oryx Agent</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/v1/css/style.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/v1/css/dashboard.css?v=1.1" rel="stylesheet">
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
                            <a href="https://www.facebook.com/people/Doryx-Tourism/pfbid0XYofKHZWPNAsrrAGDSeR4WxJ9pfh5zoXKUqFmGLXXdp9MLMVG9F1weY12UjagaR1l/"
                                target="_blank">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://x.com/Doryx_qa" target="_blank">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <nav class="navbar navbar-expand-lg p-0 main-nav">
            <div class="clearfix"></div>
            <div class="container">
                <a class="navbar-brand p-0" href="<?=base_url()?>">
                    <div class="logo"><img src="<?= base_url() ?>assets/v1/media/logo.png" alt=""></div>
                </a>
                <button class="navbar-toggler" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </header>
    <div class="clearfix"></div>
    <div class="ox-dashboard login-page">
        <!-- Main Content -->
        <div class="login-box text-center">
            <h3 class="fw-bold">Sign In</h3>
            <p class="mb-4">Sign In to your Account</p>
            <?php
            if ($this->session->flashdata('success_msg') != '') { ?>
                <div style="color:green; font-size:20px;"><?php echo $this->session->flashdata('success_msg'); ?></div>
                <?php } ?>
            <form action="<?= base_url('agent/login') ?>" method="post">
                <?php
                if ($value == 1) { ?>
                    <div style="color:red"><?php echo $msg; ?> </div>
                <?php } ?>
                <?php
               if ($this->session->flashdata('error_msg') != '') {?>
                    <div style="color:red"><?php echo $this->session->flashdata('error_msg'); ?> </div>
                <?php } ?>
                <div class="form-group mb-3">
                    <i class="fas fa-user form-icon"></i>
                    <input type="text" class="form-control" name="name" placeholder="Email or Username"
                        data-validation="required">
                    <?php if (form_error('name') != "") { ?>
                        <div style="color:red"><?php echo "Enter your username."; ?></div>
                    <?php } ?>
                </div>
                <div class="form-group mb-3">
                    <i class="fas fa-lock form-icon"></i>
                    <input type="password" class="form-control" name="password" placeholder="Password"
                        data-validation="required">
                    <?php if (form_error('password') != "") { ?>
                        <div style="color:red"><?php echo "Enter your password."; ?></div>
                    <?php } ?>
                </div>
                <!-- <div class="text-end mb-3">
                    <a href="#" class="text-decoration-none small">Forgot password?</a>
                </div> -->

                <button type="submit" class="btn btn-maroon w-100 mb-3">Sign In</button>

                <!-- <p class="small">New User? <a href="#" class="text-decoration-none">Sign Up</a></p> -->
            </form>
        </div>

    </div>
    </div>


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
                        <a href="https://www.instagram.com/doryx.qa/" target="_blank"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.facebook.com/people/Doryx-Tourism/" target="_blank"><i
                                class="fa-brands fa-facebook"></i></a>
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
<!-- jQuery 2.2.3 -->
<script src="<?php echo base_url();?>plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?php echo base_url();?>bootstrap/js/bootstrap.min.js"></script>
<!-- form validator -->
<script src="<?php echo base_url();?>dist/js/jquery.form-validator.min.js"></script>
<script>
  $.validate({
    validateOnBlur : false, // disable validation when input looses focus
    //errorMessagePosition : 'top' ,// Instead of 'inline' which is default
    scrollToTopOnError : false // Set this property to true on longer forms
  });
</script>
</html>