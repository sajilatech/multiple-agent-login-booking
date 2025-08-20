<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Oryx  Admin</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?=base_url();?>bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url();?>dist/font/font-awesome_4_5_0.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?=base_url();?>dist/font/font-awesome_4_5_0.min.css">
  <link href="<?=base_url('assets/css/style.css?v=1')?>" rel="stylesheet">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?=base_url();?>plugins/iCheck/square/blue.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<body class="hold-transition login-page" style="overflow:hidden;">
<div class="login-box">
  <div class="login-logo">
    <a href=""><img src="<?=base_url('assets/img/logo.png')?>" alt="Oryx"> </a>
    <h2><?=$this->lang->line('agent_company_login') ?></h2>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>
    <?php  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
    <form action="<?php echo site_url("agent/login");?>" method="post">
   
										<!-- <div style="color:red"><?php if(isset($msg)){ echo $msg;}?> </div> -->
										
      <div class="form-group has-feedback">
        <input type="text" class="form-control" name="name" placeholder="Username" data-validation="required">
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
       <?php if(form_error('name') != ""){?>     
                             <div style="color:red"><?php echo "Enter your username.";?></div>
                               <?php } ?>
      <div class="form-group has-feedback">
        <input type="password" class="form-control" name="password" placeholder="Password" data-validation="required">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <?php if(form_error('password') != ""){?>     
                             <div style="color:red"><?php echo "Enter your password.";?></div>
                               <?php } ?>
      <div class="row">
        <div class="col-xs-8">
              <!--<div class="checkbox icheck">-->
              <!--  <a href="<?php echo site_url("madmin/forget_mail");?>"><label>Forget Password</label></a>-->
              <!--</div>-->
            </div><!-- /.col -->
        <!-- /.col -->
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
    </form>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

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
</body>
</html>
