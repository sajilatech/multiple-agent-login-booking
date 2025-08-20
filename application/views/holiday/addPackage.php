

<main class="col-10 ">
<?=$this->load->view('holiday/top_menu')?>

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Holiday Packages</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('holiday_package');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("holiday_package/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                        <label for="title1" class="form-label">Title </label>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="title_eng" id="title_eng" class="form-control" placeholder="English"value=" <?=set_value('title_eng'); ?>" data-validation="required" >
                                <?php echo form_error('title_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="title_arab" name="title_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('title_arab'); ?>" data-validation="required" >
                                  <?php echo form_error('title_arab', '<div class="error">', '</div>'); ?>
                               
                            </div>
                        </div>
                       
							      
                    </div>
                    <div class="mb-3">
                                <label for="title1" class="form-label">Star Category </label>
                                <input type="text" name="hotel_star" id="hotel_star" class="form-control" placeholder="Stars" data-validation="required" value="<?=set_value('hotel_star'); ?>"  >
               </div>
               <div class="mb-3">
                                  <label for="select" class="form-label">Trip Themes</label><?php $theme=set_value('theme');?>
                                  
                                    <select class="selectbox" name="theme" data-validation="required">
                                         <option value="" >----Select-----</option>
                                      <?php foreach($theme_rows as $row){ ?>
                                      <option value="<?=$row->holiday_theme_id?>" <?php if (isset($theme) && $theme == $row->holiday_theme_id) echo 'selected'; ?> ><?=$row->holiday_theme_name?></option>
                                        <?php }?>
                                    </select>          
												              <?=form_error('theme', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <div class="mb-3">
                                        <label for="select" class="form-label">Package Type</label>
                                  
                                        <select name="pack_type" id="pack_type" class="form-control selectbox" data-validation="required" >
                                            <option value="">---Select---</option>
                                            <?php foreach($pack_type as $mod) { ?>
                                                <option value="<?=$mod['id']?>" <?php if(set_value('pack_type')==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                            <?php } ?>
                                        </select>
									    <?=form_error('pack_type', '<div class="error">', '</div>'); ?>
                                  </div>
                    <div class="mb-3">
                                      <label for="name" class="form-label">Location</label>
                                      <input type="text" name="location" id="location" class="form-control" placeholder="<?=$this->lang->line('location') ?>"  value="<?php echo set_value('location'); ?>" data-validation="required" >

                                  </div>
                                  <div class="mb-3">
                                    <label for="title1" class="form-label"> Lattitude </label>
                       
                                        <input type="text" name="latti" id="latti" class="form-control" placeholder="English"value=" <?=set_value('latti')  ?>" data-validation="required" >
                                        <?php echo form_error('latti', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Longitude </label>
                       
                                        <input type="text" name="longi" id="longi" class="form-control" placeholder="English"value=" <?=set_value('longi') ?>" data-validation="required">
                                        <?php echo form_error('longi', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Country</label>

                                    <select class="selectbox" name="country" data-validation="required" onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City',)";>
                                        <option value=" ">-----Select----</option> 
                                      <?php foreach($country as $con){ ?>
                                        <option value="<?=$con->co_id;?>" <?php $value=set_value('country'); if (isset($value) && $value == $con->co_id) echo 'selected'; ?>><?=$con->nicename;?></option>

                                    <?php   }?>
                                    
                                     
                                    </select>   
												              <?php echo form_error('country', '<div class="error">', '</div>'); ?>
                                  </div>  
                                  
                                  
                                   
                                  <div class="mb-3">
                                      <label for="name" class="form-label">City</label>
                                    
                                      <div id="divCity">
                                      <select name="scity" class="selectbox"  data-validation="required">
                                      <option value=" ">---Select---</option>
                                    </select>
                                    </div>

                                  </div>

                                 
								  
                                  
                                     <div class="mb-3">
                                        <div class="row">
                                          <div class="col">
                                            <label for="name" class="form-label">Featured Image(Small)</label>
        									                  <input type="file" name="userfile" class="form-control"><?="Max 2 MB allowed"?>
                                          </div>
                                          <div class="col">
                                            <label for="name" class="form-label">Featured Image(Actual)</label>
                                            <input type="file" name="userfile2" class="form-control" id="userfile2">
                                          </div>
                                        </div>
                                    </div>
								   
                                 
                          
                           
                            
                        
                          <div class="mb-3">
                                   
                                   <div class="row">
                                       <div class="col">
                                           <input type="text" name="package_date" class="form-control datepicker" id="datepick"  placeholder="Start Date" data-validation="required">
                                           <?php echo form_error('package_date', '<div class="error">', '</div>'); ?>
                                       </div>
                                       <div class="col">
                                          <input type="text" name="expiry_date" class="form-control datepicker" placeholder="End Date" data-validation="required">
                                           <?php echo form_error('expiry_date', '<div class="error">', '</div>'); ?>
                                       </div>
                                   </div>
                      
                                   
                               </div>
                              
                                      </div>
                                 
                                   <div class="col-6">
                                   
                                   <div class="mb-3">
                                    <label for="name" class="form-label">No Of Activities</label>
                                    <input type="text" name="no_activities" id="no_activities" class="form-control" placeholder="Enter Days" value="<?php echo set_value('no_activities'); ?>" data-validation="required" />
												<?php echo form_error('no_activities', '<div class="error">', '</div>'); ?>
                                  </div>
								  <div class="mb-3">
                                    <label for="name" class="form-label">No Of Days</label>
                                    <input type="text" name="day" id="day" class="form-control" placeholder="Enter Days" value="<?=set_value('day'); ?>" data-validation="required" />
												<?php echo form_error('day', '<div class="error">', '</div>'); ?>
                                  </div>
								  <div class="mb-3">
                                    <label for="name" class="form-label">No of Nights</label>
                                    <input type="text" name="night" id="night" class="form-control" placeholder="Enter Nights" value="<?=set_value('night');?>"  data-validation="required" oninput="calc()"/>
												<?php echo form_error('night', '<div class="error">', '</div>'); ?>
                                  </div>
                                   <div class="mb-3">
                                    <label for="name" class="form-label">Package Price</label>
									<input type="text" name="price" id="price" class="form-control" placeholder="Enter Price" value="<?=set_value('price');?>" data-validation="required"  />
												<?php echo form_error('price', '<div class="error">', '</div>'); ?>
                                  </div>
                                   <div class="mb-3">
                                    <label for="name" class="form-label">Price Per Person</label>
									<input type="text" name="price_per_person" id="price_per_person" class="form-control" placeholder="Enter Price Per Person" value="<?php echo set_value('price_per_person');?>" data-validation="required"  />
												<?=form_error('price_per_person', '<div class="error">', '</div>'); ?>
                                  </div>
                                 
                                
                                  <div class="mb-3">
                                        <label for="select" class="form-label">Fare Type</label>
                                  
                                        <select name="fair_type" id="fair_type" class="form-control selectbox" data-validation="required" >
                                            <?php foreach($fair_type_array as $mod) { ?>
                                                <option value="<?=$mod['id']?>" <?php if(set_value('fair_type')==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                            <?php } ?>
                                        </select>
									    <?php echo form_error('fair_type', '<div class="error">', '</div>'); ?>
                                  </div>
                             
                                   <div class="mb-3">
                                  <label for="select" class="form-label">Features/Highlights</label>
                                     <div class="input-group" id="dynamic-form">
                                         
                                    
                                             <input type="text" name="features_eng[]" placeholder="Enter text"  class="form-control" data-validation="required">
                                        <input type="text" name="features_arab[]" placeholder="Enter text"  class="form-control" data-validation="required">
                                        <button type="button" class="add-btn">+</button>
                                       
                                    </div>
                                    </div>
                                   <div class="mb-3">
                                  <label for="select" class="form-label">Select With/Without Flight</label><?php $with_flight=set_value('with_flight');?>
                                   
                                    
                                    
                                    <select name="with_flight" id="with_flight" class="form-control selectbox" data-validation="required" >
                                        <option value="">---Selection--</option>
                                        <?php foreach($flight_array as $mod) { ?>
                                            <option value="<?=$mod['id']?>" <?php if(set_value('with_flight')==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                        <?php } ?>
                                    </select>
												              <?php echo form_error('with_flight', '<div class="error">', '</div>'); ?>
                                  </div>
                                   <div class="mb-3">
                                            <label for="name" class="form-label">Multiple Images</label>
									           <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                   
                                    </div>
                                   <div class="mb-3">
                                    <label for="rating" class="form-label"><?=$this->lang->line('rating') ?></label>
                                   
                                            <input type="text" name="hotel_rating" id="hotel_rating" class="form-control" placeholder="<?=$this->lang->line('rating') ?>"  value="<?php echo set_value('max_count'); ?>" data-validation="required" >
                                       
                                    <?php echo form_error('hotel_rating', '<div class="error">', '</div>'); ?>
                                </div>

                               <div class="mb-3">
                                    <label for="price" class="form-label"><?=$this->lang->line('maximum_booking_count') ?></label>
                                   
                                            <input type="number" name="max_count" id="max_count" class="form-control" placeholder="<?=$this->lang->line('maximum_booking_count') ?>"  value="<?php echo set_value('max_count'); ?>" data-validation="required" >
                                       
                                    <?php echo form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>

                              
                                                </div>
                        
                                                <div class="mb-3" style="display: flex; align-items: center; gap: 15px;">
                                        <?php $cchecked = (set_value('free_cancellation') == '1') ? "checked" : "";
                                                $rchecked = (set_value('refundable') == '1') ? "checked" : "";
                                                $pchecked = (set_value('reservenow_paylater') == '1') ? "checked" : "";
                                                $ichecked = (set_value('have_instructor') == '1') ? "checked" : "";
                                                
                                        ?>
                                                <div>
                                                    
                                                    <input type="checkbox" value="1" <?=$cchecked?> name="free_cancellation" id="free_cancellation">
                                                    <label for="free_cancellation" class="form-label">Free Cancellation</label>
                                                </div>
                                                <div>
                                                    <input type="checkbox" value="1" <?=$rchecked?>  name="refundable" id="refundable">
                                                    <label for="refundable" class="form-label">Refundable</label>
                                                </div>
                                                <div>
                                                    <input type="checkbox" value="1" <?=$pchecked?>  name="reservenow_paylater" id="reservenow_paylater">
                                                    <label for="reservenow_paylater" class="form-label">Reserve Now & Paylater</label>
                                                </div>
                                                <div>
                                                    <input type="checkbox" value="1"  <?=$ichecked?> name="have_instructor" id="have_instructor ">
                                                    <label for="instructor " class="form-label">Have Instructor</label>
                                                </div>
                                            </div>
                    
                        
                       
                                                <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Package Description English</label>
                                      <textarea  name="des_eng" class="form-control" data-validation="required"><?=set_value('des_eng'); ?></textarea>
									 
												<?php echo form_error('des_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Package Description Arabic</label>
                                      <textarea  name="des_arab" class="form-control" data-validation="required"><?=set_value('des_arab'); ?></textarea>
									 
												<?php echo form_error('des_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                      </div>

                          </div>
                    
						 

             
              </div>
              <div class="modal-footer">
								<button type="submit" class="btn btn-block btn-outline-dark">Save</button>
							</div>
							</form>
            </div>
      </main>
    </div>
   
    <script>

function activity_button() {
    // Your JavaScript code here
    alert('Activity button clicked!');
}
    function calc(){
		
        var Daydu = $('#day').val();
        var Nightdu = $('#night').val();
		if(Nightdu>Daydu)
		{
			alert("No.of Nights should be less than no.of Days");
			$("#night").val("0");
		}
		
		
        
    }
	function dateVal(){
		var packdate = $('#datepick').val();
        var expdate = $('#datepick1').val();
		
		if(packdate>=expdate)
		{
			alert("Package expiry date should be greater than package date");
			$("#datepick1").val("");
		}
		
		
        
    }

    
</script>
<script >

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('dynamic-form');

    form.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-btn')) {
            addInput(e.target);
        } else if (e.target.classList.contains('delete-btn')) {
            deleteInput(e.target);
        }
    });

    function addInput(button) {
        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group';
        inputGroup.innerHTML = `
           <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" data-validation="required">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" data-validation="required">
                                                <button type="button" class="delete-btn">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }
});
function removeTinyMCE(selector) {
    if (tinymce.get(selector)) { 
        tinymce.get(selector).remove(); 
    }
}
function get_select(value,passUrl,temp) { 
   
          $.ajax({
                type: 'post',
                url: passUrl,
                dataType:"html",
                data: {'by_id': value,'temp':temp},
                success: function(data)
                {
                    $("#div"+temp).html('');
                    //alert('hello');
                    $("#div"+temp).html(data);
                }
            });
        }

</script>

