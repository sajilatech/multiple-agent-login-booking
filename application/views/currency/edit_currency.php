<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Currency</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('ma_currency/index')?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div> <?php $id=$this->uri->segment("3"); 
                   ?>
              
              <?php 
                          if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>
                        <?php 
                          if($this->session->flashdata('error_msg')){?>
                        <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  } ?>
						<form role="form" action="<?php echo site_url('ma_currency/edit_currency')."/".$id;?>" enctype="multipart/form-data"  method="post">
                        <div class="page-content">
                            <div class="form-box">
                            <?php $l=0;
                            foreach ($cur ->result() as $raw) {
					                    $l=$raw->location;
                            ?>
                              <div class="row">
                                <div class="col-6">
                                  <div class="mb-3">
                                    <label for="name" class="form-label">Country:</label>
                                    <select name="scountry" class="selectbox" onChange="active1(this);">
                                    <?php foreach($cou ->result() as $raw2){?>
                                    <option  value="<?php echo $raw2->id;?>"<?php if(ltrim($raw->country)==$raw2->nicename){ ?> selected="selected"<?php } ?>><?php echo ltrim($raw2->nicename);?></option>
                                                <?php } ?>
                                    
                                    </select>
                                  </div>
                                  <input type="hidden" name="ct" id="ct" value="<?=ltrim($raw->country);?>">
                                  <div class="mb-3">
                                    <label for="email" class="form-label">Iso:</label>
                                    <div id="txtmsg1">
                                    <input type="text" name="iso" class="form-control" value="<?php echo $raw->iso;?>" disabled>
                                    <input type="hidden" name="is" class="form-control" value="<?php echo $raw->iso;?>">
                                    </div>
                                  </div>
                    
                                  <div class="mb-3">
                                    <label for="select" class="form-label">Currency :</label>
                                    <input type="text" name="cry" class="form-control" value="<?php echo ltrim($raw->currency);?>">         
                                    
                                  </div>
                    
                                 
                                  <div class="mb-3">
                                    <label for="name" class="form-label">Currency Code:</label>
                                    <input type="text" name="cod" class="form-control" value="<?php echo $raw->code;?>">
                                  </div>

                                  <div class="mb-3">
                                    <label for="name" class="form-label">Location :</label>
                                    <select name="loc" class="form-control">
                                      <option value="gcc"<?php if ($l == "gcc") { echo 'selected'; } ?> >GCC</option>
                                        <option value="others"<?php if ($l == "others") { echo 'selected'; } ?> >Others</option>
                                    </select>
                                  </div>
                                  <input type="hidden" name="cr" id="cr" value="<?=$raw->currency?>">

                                  <div class="mb-3">
                                    <label for="name" class="form-label">Flag:</label>
                                    <?php $path=base_url();
                                      $path1=str_replace("/ma_currency","","$path"); 
                                      ?>
                                      <img src="<?php echo $path1; ?><?php echo $raw->flag;?>" width="100" height="100" alt="">
                                                        <input type="file" name="userfile">
                                      <input type="hidden" name="image" value="<?php echo $raw->flag;?>">
                                  </div>
                                   <button type="submit" name="save" class="btn btn-primary" style="height: 30px; width:75px">Save</button>
                            </div>
                           
                            
                          </div>

              </div>
              </div></div>
              <?php } ?>
      </main>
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