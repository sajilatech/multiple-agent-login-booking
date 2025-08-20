<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<section class="content">
		<div class="row">
      <div class="col-md-1">
      </div>
      <div class="col-md-10">
        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs" style="background: #9CB9E1;">
          <?php 
                      $cid=$this->uri->segment(3);
          ?>
          <li><a href="<?php echo site_url('maclient/search_client');?>">Search Client</a></li>
            <li class="active"><a href="<?php echo site_url('maclient/edit_client');?>" >Modify Profile</a></li>
            <li><a href="<?php echo site_url('maclient/client_login')."/".$cid;?>">Login History</a></li>
            <li><a href="<?php echo site_url('maclient/view_cenquiry');?>">Client Enquiry</a></li>
          </ul>
          <div class="tab-content">
          	<div class="nav-tabs-custom" style="background: #C7D5E8;">
              <?php 
                $cid=$this->uri->segment(3);
                /*if ($cid=="")
                {
                  $ci=$cl;
                }
                else
                {
                  $ci=$cid;
                }**/
              ?>
            	<ul class="nav nav-tabs">
              	<li class="active"><a href="<?php echo site_url('maclient/edit_client')."/".$cid;?>" >Client Details</a></li>
              	<li><a href="<?php echo site_url('maclient/edit_cpref')."/".$cid;?>" >Preference</a></li>
              	<li><a href="<?php echo site_url('maclient/edit_cdoc')."/".$cid;?>" >Document</a></li>
            	</ul>
            	<div class="tab-content">
                <div class="box-header">
                	<h3 class="box-title">Client Details</h3>
                </div>
                <?php if($this->session->flashdata('success_msg')){?>
                    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div>
                <?php  } ?>
                <form role="form" action="<?php echo site_url('maclient/edit_client')."/".$cid;?>" method="post">
                  <div class="box-body">
                    <?php 
                      foreach($clt ->result() as $raw) {
                        $p=$raw->c_pref_time_contact ?>

                        <div class="form-group">
                          <label for="exampleInputEmail1">First Name</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <input type="text" name="cfname" class="form-control"  value="<?php echo $raw->client_fname;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Last Name</label>
                          <input type="text" name="clname" class="form-control" value="<?php echo $raw->client_lname;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Date Of Birth</label>
                          <div class="input-group">                                   
                            <div class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </div>
                            <input type="text" name="cdob" class="form-control pull-right" placeholder="yyyy-mm-dd" value="<?php echo $raw->client_dob;?>" id="datepick">
                          </div>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Nationality</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <select name="cnationality" class="form-control" data-validation="required">
                            <option value="">Select Nationality</option>
                            <?php foreach($nat->result() as $raw1){?>
                            <option value="<?php echo $raw1->nationality_id;?>"<?php if($raw->nationality_id==$raw1->nationality_id){ ?> selected="selected"<?php } ?>><?php echo $raw1->nationality;?></option>
                            <?php } ?>
                          </select>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">User Name/Email</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <input type="text" name="cusername" class="form-control" value="<?php echo $raw->client_username;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Staff Identity</label>
                          <input type="text" name="cstaffid" class="form-control" value="<?php echo $raw->client_staff_id;?>"> 
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">CPF No</label>
                          <input type="text" name="cpf" class="form-control" value="<?php echo $raw->client_cpf_no;?>"> 
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Vat No</label>
                          <input type="text" name="vat" class="form-control" value="<?php echo $raw->client_vat_no;?>"> 
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Affilate</label>
                          <input type="text" name="affilate" class="form-control" value="<?php echo $raw->client_affiliate;?>" > 
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Address1</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <textarea name="cadd1" class="form-control"><?php echo $raw->client_add1;?></textarea>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Address2</label>
                          <textarea name="cadd2" class="form-control"><?php echo $raw->client_add2;?></textarea>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Post Code</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <input type="text" name="cpostcode" class="form-control" value="<?php echo $raw->client_postcode;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Country</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <select name="ccountry" class="form-control" onChange="active1(this.value);" >
                            <option value="">Select Country</option>
                            <?php foreach($cou->result() as $raw2){?> 
                            <option value="<?php echo $raw2->id;?>"<?php if($raw->country_id==$raw2->id){ ?> selected="selected"<?php } ?>><?php echo $raw2->nicename;?></option>
                            <?php } ?>
                          </select>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">State</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <div id="txtmsg1">
                            <select name="cstate" class="form-control" onChange="active2(this.value);">
                              <option value="0">Select State</option>
                              <?php foreach($sta ->result() as $raw3){?> 
                              <option value="<?php echo $raw3->id;?>"<?php if($raw->state_id==$raw3->id){ ?> selected="selected"<?php } ?>><?php echo $raw3->name;?></option>
                              <?php } ?>
                            </select>
                          </div>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">City</label><span style="color:#FF0000; font-size:12px;">*</span>
                          <div id="txtmsg2">
                            <select name="ccity" class="form-control">
                              <option value="0">Select City</option>
                              <?php foreach($cit ->result() as $raw3){?> 
                              <option value="<?php echo $raw3->id;?>"<?php if($raw->city_id==$raw3->id){ ?> selected="selected"<?php } ?>><?php echo $raw3->name;?></option>
                              <?php } ?>
                            </select>
                          </div>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Remarks</label>
                          <textarea name="cremarks" class="form-control"><?php echo $raw->client_remarks;?></textarea>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Passport No</label>
                          <input type="text" name="cpassport" class="form-control" value="<?php echo $raw->client_passport_no;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Passport Expiry</label>
                          <div class="input-group">                                   
                            <div class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </div>
                            <input type="text" name="cpport_expdate" class="form-control pull-right" placeholder="yyyy-mm-dd" value="<?php echo $raw->client_passport_exp;?>" id="datepick1">
                          </div>
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Passport Issue Country</label>
                          <select name="cpport_country" class="form-control">
                            <option value="">Select Country</option>
                            <?php foreach($cou ->result() as $raw4){?> 
                            <option value="<?php echo $raw4->id;?>"<?php if($raw->country_id==$raw4->id){ ?> selected="selected"<?php } ?>><?php echo $raw4->nicename;?></option>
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
													<?php foreach($cod ->result() as $raws){?>
													<option value="<?php echo $raws->phonecode;?>"<?php if($raw->client_mobile_prefix==$raws->phonecode){ ?> selected="selected"<?php } ?>>+<?php echo $raws->phonecode;?></option>
													<?php } ?>
												</select>
											</div>
											<div class="col-sm-1 text-center">
												<label class="control-label">-</label>
											</div>
											<div class="col-sm-9">
												<input type="number" name="cmobile" class="form-control" value="<?php echo $raw->client_mobile;?>" data-validation="required">
												<span style="color: #ff8080; font-size: 12px;"><?php echo form_error('cmobile') ?></span>
											</div>
										</div>
									</div>
								</div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Fax</label>
                          <input type="text" name="cfax" class="form-control" value="<?php echo $raw->client_fax;?>">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Preferred Time Of Contact</label>
                          <select name="ccontact_time" class="form-control">
                            <option value="">Select Time</option>
                            <option value="00-03 Hrs"<?php if ($p == "00-03 Hrs") { echo 'selected'; } ?> >00-03 Hrs</option>
                            <option value="03-06 Hrs"<?php if ($p == "03-06 Hrs") { echo 'selected'; } ?> >03-06 Hrs</option>
                            <option value="06-09 Hrs"<?php if ($p == "06-09 Hrs") { echo 'selected'; } ?> >06-09 Hrs</option>
                            <option value="09-12 Hrs"<?php if ($p == "09-12 Hrs") { echo 'selected'; } ?> >09-12 Hrs</option>
                            <option value="12-15 Hrs"<?php if ($p == "12-15 Hrs") { echo 'selected'; } ?> >12-15 Hrs</option>
                            <option value="15-18 Hrs"<?php if ($p == "15-18 Hrs") { echo 'selected'; } ?> >15-18 Hrs</option>
                            <option value="18-21 Hrs"<?php if ($p == "18-21 Hrs") { echo 'selected'; } ?> >18-21 Hrs</option>
                            <option value="21-24 Hrs"<?php if ($p == "21-24 Hrs") { echo 'selected'; } ?> >21-24 Hrs</option>
                          </select>
                        </div>
                      </div>
                      <!--box body -->

                      <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>
                      <!--box footer -->
                    <?php } ?>
                  </form>
                </div>
                <!-- /.tab-content -->
              </div>
              <!-- /.nav-tabs-custom -->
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
















