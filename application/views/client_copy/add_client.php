<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<section class="content">
		<div class="row">
        	<div class="col-md-1">
        	</div>
        	<div class="col-md-10">
          		<div class="nav-tabs-custom">
            		<ul class="nav nav-tabs">
              			<li class="active"><a href="<?php echo site_url('maclient/add_client');?>" >Client Details</a></li>
              			<li><a href="<?php echo site_url('maclient/add_cpref');?>" >Preference</a></li>
              			<li><a href="<?php echo site_url('maclient/add_cdoc');?>" >Document</a></li>
            		</ul>
            		<div class="tab-content">
                			<div class="box-header">
                    		<h3 class="box-title">Client Details</h3>
                			</div>
                
						         	<?php 
								 			if($this->session->flashdata('success_msg')){?>
						 					<div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>
						 					<form role="form" action="<?php echo site_url('maclient/add_client');?>" method="post">
						 						<div class="box-body">
						 							<div class="form-group">
		 												<label for="exampleInputEmail1">First Name</label><span style="color:#FF0000; font-size:12px;">*</span>
														<input type="text" name="cfname" class="form-control" data-validation="required" value="<?php echo set_value('cfname');?>">
														 
		 											</div>
													<div class="form-group">
														<label for="exampleInputEmail1">Last Name</label>
														<input type="text" name="clname" class="form-control"> 
													</div>
													<div class="form-group">
														<label for="exampleInputEmail1">Date Of Birth</label>
														<div class="input-group">                                   
											         		<div class="input-group-addon">
											         			<i class="fa fa-calendar"></i>
											         		</div>
											         		<input type="text" name="cdob" class="form-control pull-right" placeholder="yyyy-mm-dd" id="datepick">
											         	</div>
											        </div>
											        <div class="form-group">
													 	<label for="exampleInputEmail1">Nationality</label><span style="color:#FF0000; font-size:12px;">*</span>
													 	<select name="cnationality" class="form-control" data-validation="required">
													 		<option value="">Select Nationality</option>
													 		<?php foreach($nat ->result() as $raw){?>
													 		<option value="<?php echo $raw->nationality_id;?>"><?php echo $raw->nationality;?></option>
													 		<?php } ?>
													 	</select>
														
											       	</div>
											        <div class="form-group">
													 	<label for="exampleInputEmail1">User Name/Email</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <input type="text" name="cusername" class="form-control" data-validation="required email" value="<?php echo set_value('cusername');?>">
														 <span style="color: #ff8080; font-size: 12px;"><?php echo form_error('cusername') ?></span>
														 
													</div>
													<div class="form-group">
														 <label for="exampleInputEmail1">Staff Identity</label>
														 <input type="text" name="cstaffid" class="form-control"> 
													</div>
													<div class="form-group">
														 <label for="exampleInputEmail1">CPF No</label>
														 <input type="text" name="cpf" class="form-control"> 
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">Vat No</label>
														 <input type="text" name="vat" class="form-control"> 
													 </div>
													  <div class="form-group">
														 <label for="exampleInputEmail1">Affilate</label>
														 <input type="text" name="affilate" class="form-control"> 
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">Address1</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <textarea name="cadd1" class="form-control" data-validation="required" value="<?php echo set_value('cadd1');?>"></textarea>
														 
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">Address2</label>
														 <textarea name="cadd2" class="form-control"></textarea>
													 </div>
													 
														
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">Post Code</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <input type="text" name="cpostcode" class="form-control" data-validation="required" value="<?php echo set_value('cpostcode');?>">
													 	
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">Country</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <select name="ccountry" class="form-control" data-validation="required" onChange="active1(this.value);">
														 <option value="">Select Country</option>
														 <?php foreach($cou ->result() as $raw){?>
														 <option value="<?php echo $raw->id;?>">
														 <?php echo $raw->nicename;?></option>
														 <?php } ?>
														 </select>
														 
											         </div>

											         <div class="form-group">
														 <label for="exampleInputEmail1">State</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <div id="txtmsg1">
														 <select name="cstate" class="form-control" data-validation="required" onChange="active2(this.value);">
														 <option value="0">Select State</option>
														
														 </select>
														 </div>
													 </div>
													 <div class="form-group">
														 <label for="exampleInputEmail1">City</label><span style="color:#FF0000; font-size:12px;">*</span>
														 <div id="txtmsg2">
														 <select name="ccity" class="form-control" data-validation="required">
														 <option value="0">Select City</option>
														
														 </select>
														 </div>
													</div>

								         <div class="form-group">
											 <label for="exampleInputEmail1">Remarks</label>
											 <textarea name="cremarks" class="form-control"></textarea>
										 </div>
										 <div class="form-group">
											 <label for="exampleInputEmail1">Passport No</label>
											 <input type="text" name="cpassport" class="form-control">
										 </div>
										 <div class="form-group">
											 <label for="exampleInputEmail1">Passport Expiry</label>
											 <div class="input-group">                                   
											  <div class="input-group-addon">
											    <i class="fa fa-calendar"></i>
											  </div>
											 <input type="text" name="cpport_expdate" class="form-control" placeholder="yyyy-mm-dd" id="datepick1">
										 </div>
										</div>
										 <div class="form-group">
											 <label for="exampleInputEmail1">Passport Issue Country</label>
											 <select name="cpport_country" class="form-control">
											 <option value="">Select Country</option>
											 <?php foreach($cou ->result() as $raw){?>
											 <option value="<?php echo $raw->id;?>"><?php echo $raw->nicename;?></option>
											 <?php } ?>
											 </select>
										 </div>
										 <?php
									$cod=$this->booking_model->select("m_country");
								?>
								
								<div class="form-group">
									<div class="col-sm-2 control-label">
										<label for="exampleInputEmail1">Mobile + Extn </label><span style="color:#FF0000; font-size:12px;">*</span>
									</div>

									<div class="col-sm-10">
										<div class="row">
											<div class="col-sm-2">
												<select name="txtextension" id="txtextension" class="form-control select2-hidden-accessible" tabindex="-1" aria-hidden="true">
													<?php foreach($cod ->result() as $raw1){?>
													<option value="<?php echo $raw1->phonecode;?>">+<?php echo $raw1->phonecode;?></option>
													<?php } ?>
												</select>
											</div>
											<div class="col-sm-1 text-center">
												<label class="control-label">-</label>
											</div>
											<div class="col-sm-9">
												<input type="number" name="cmobile" id="cmobile" class="form-control" data-validation="required" value="<?php echo set_value('cmobile');?>">
												<span style="color: #ff8080; font-size: 12px;"><?php echo form_error('cmobile') ?></span>
											</div>
										</div>
									</div>
								</div>
								         <div class="form-group">
											 <label for="exampleInputEmail1">Fax</label>
											 <input type="text" name="cfax" class="form-control">
										 </div>
										 <div class="form-group">
											 <label for="exampleInputEmail1">Preferred Time Of Contact</label>
											 <select name="ccontact_time" class="form-control">
											    <option value="">Select Time</option>
											 	<option value="00-03 Hrs">00-03 Hrs</option>
											 	<option value="03-06 Hrs">03-06 Hrs</option>
											 	<option value="06-09 Hrs">06-09 Hrs</option>
											 	<option value="09-12 Hrs">09-12 Hrs</option>
											 	<option value="12-15 Hrs">12-15 Hrs</option>
											 	<option value="15-18 Hrs">15-18 Hrs</option>
											 	<option value="18-21 Hrs">18-21 Hrs</option>
											 	<option value="21-24 Hrs">21-24 Hrs</option>
											 </select>
								         </div>
		 								
		  							<div class="box-footer">
         							<button type="submit" class="btn btn-primary">Submit</button>
         						</div>
		 							</form>
            	</div>
            <!-- /.tab-content -->
          </div>
          <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    </div>

    <script >
 function active1(str1)
{
  //alert(str1);
if (str1=="")
  {
  document.getElementById("txtmsg1").innerHTML="";
  return;
  } 
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtmsg1").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","<?php echo site_url('maclient/cstateselection');?>/"+str1,true);
xmlhttp.send();
}
</script>

<script >
 function active2(str1)
{
  //alert(str1);
if (str1=="")
  {
  document.getElementById("txtmsg2").innerHTML="";
  return;
  } 
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtmsg2").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","<?php echo site_url('maclient/ccityselection');?>/"+str1,true);
xmlhttp.send();
}
</script>