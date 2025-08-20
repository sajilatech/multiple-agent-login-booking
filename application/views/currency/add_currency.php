<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                    <?php $id=$this->uri->segment("3"); 
                   ?>
                        <li class="active"><a href="<?php echo site_url('ma_currency/view_add_currency')?>">Add Currency</a></li> 
						<div class="pull-right"><a href="<?php echo site_url('ma_currency/index')?>"><button type="button" class="btn btn-primary">Close</button></a></div>
						                 
                    </ul>
                        
                    
                         <?php 
                          if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>
                        <?php 
                          if($this->session->flashdata('error_msg')){?>
                        <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  } ?>
						<form role="form" action="<?php echo site_url('ma_currency/add_currency')?>" enctype="multipart/form-data"  method="post">
                        <div class="box-body table-responsive">
                       
                        
              <div class="box box-primary">
                <br>
                
                <div class="box-body">

                  
                
                   <div class="col-md-3">
                    <label style="size: 20%;">Country:</label>
                  </div>
                  <div class="col-md-9">
                   <select name="scountry" class="form-control" data-validation="required" onChange="active1(this);">
						<option value="">Select Country</option>
						<?php foreach($cou ->result() as $raw2){?>
						 <option value="<?php echo $raw2->id;?>">
						<?php echo $raw2->nicename;?></option><?php } ?>
					   
						</select>
                    </div>
                  <div class="clearfix"></div>
                  <br>
				  <input type="hidden" name="ct" id="ct">
				  
				   <div class="col-md-3">
                    <label style="size: 20%;">Iso:</label>
                  </div>
                  <div class="col-md-9">
				  <div id="txtmsg1">
				  <input type="text" name="iso" class="form-control" disabled>
				  <input type="hidden" name="is" class="form-control">
				  </div>
                  </div>
                  <div class="clearfix"></div>
                  <br>
                 <div class="col-md-3">
                    <label style="size: 20%;">Currency :</label>
                  </div>
                   <div class="col-md-9">
                    <input type="text" name="cr" class="form-control" data-validation="required">
				   </div>
					<div class="clearfix"></div>
                  <br>

                   <div class="col-md-3">
                    <label>Currency Code:</label>
                    </div>
                    <div class="col-md-9">
					  <input type="text" name="cod" class="form-control">
					</div>
                   <div class="clearfix"></div>
                  <br>
				   <div class="col-md-3">
                    <label style="size: 20%;">Location :</label>
                  </div>
                  <div class="col-md-9">
                   <select name="loc" class="form-control">
					   <option value="">Select Location</option>
					   <option value="gcc">GCC</option>
					   <option value="others">Others</option>
				   </select>
					</div>
					<div class="clearfix"></div>
                  <br>
                   <div class="col-md-3">
                    <label>Flag:</label>
                    </div>
                    <input type="file" name="userfile" data-validation="required">
				<div class="clearfix"></div>
                  <br>
				  <button type="submit" name="save" class="btn-primary" style="height: 30px; width:75px">Save</button>

                  <div class="clearfix"></div>
                  <br>
               
             
               </div>
              
              </div>
            </div>
            </form>
            <!-- /.tab-content -->
          </div>
          <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    </div>

 <script>
function active1(str1)
{
 //alert(str1);
$( "input[name='ct']" ).val($(str1).find(":selected").text());
var c= $("#ct").val();
var country_id = $(str1).val();
if (country_id=="")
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
xmlhttp.open("GET","<?php echo site_url('ma_currency/iso_select');?>/"+country_id,true);
xmlhttp.send();
}


</script>

       