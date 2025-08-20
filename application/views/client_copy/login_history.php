
<div class="content-wrapper">
	<section class="content">
		<div class="row">
		<div class="col-md-2">
		</div>
		<div class="col-md-8">
		<div class="nav-tabs-custom">
		
              <?php 
                      $cid=$this->uri->segment(3);

                      
                    ?>
            		<ul class="nav nav-tabs" style="background: #9CB9E1;">
              			<li><a href="<?php echo site_url('maclient/search_client');?>">Search Client</a></li>
              			<li><a href="<?php echo site_url('maclient/edit_client')."/".$cid;?>" >Modify Profile</a></li>
                        <li class="active"><a href="<?php echo site_url('maclient/client_login')."/".$cid;?>">Login History</a></li>
                        <li><a href="<?php echo site_url('maclient/view_cenquiry');?>">Client Enquiry</a></li>
            		</ul>
			
				
      	<div class="box box-primary">
	      	<div class="box-header">
	            <h3 class="box-title">Login Details</h3>
	         </div>
	         <?php 
			if($this->session->flashdata('success_msg')){?>
			<div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

			<form role="form" action="<?php echo site_url('maclient/client_login')."/".$cid;?>" method="post">
			
<div class="box-body">
<?php foreach($clt ->result() as $raw) {?>

 <div class="form-group">
<label for="exampleInputEmail1">User Name/Email</label>
<input type="text" name="cusername" class="form-control" value="<?php echo $raw->client_username;?>" disabled="disabled">
<?php } ?>
</div>




 <div class="form-group">
<label for="exampleInputEmail1">New Password</label>
<input type="text" name="npassword" class="form-control" data-validation="required">
<?php if(form_error('npassword') != ""){?> 
 <div style="color:red"><?php echo "Enter New Password.";?></div>
<?php } ?> 
 
 </div>


 <div class="form-group">
<label for="exampleInputEmail1">Confirm Password</label>
<input type="text" name="cpassword" class="form-control" data-validation="required">
<?php if(form_error('cpassword') != ""){?> 
 <div style="color:red"><?php echo "Enter Password.";?></div>
 <?php } ?> 

 </div>




 
 <div class="box-footer">
        <button type="submit" class="btn btn-primary">Save</button>
   </div>
   
 
</div>
 </form>
 
 </div>
 </div>
 </div>
 </div>
 </section>
 </div>




													 	