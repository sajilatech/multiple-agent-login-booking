
<?php  $titleArr = json_decode($key->title, true);
                                              $eng_title=$titleArr['english'];
                                              $arab_title=$titleArr['arabic'];

                                              $arrayDesc = json_decode($key->description, true);
                                                $eng_des=$arrayDesc['english'];
                                                $arab_des=$arrayDesc['arabic'];
                                              // $array = json_decode($key->guidelines, true);

                                    //           $terms_eng=$array['english'];
                                    //           $terms_arab=$array['arabic'];
                                    //            $cancellation_policy_details = json_decode($key->cancellation_policy); 
                                    //             $cance_eng =  $cancellation_policy_details->english;
                                    //             $cance_arab = $cancellation_policy_details->arabic; 

                                    // $Insurancepolicy = json_decode($key->Insurancepolicy);
                                    
                                    // $Insurancepolicy_eng =  $Insurancepolicy[0]->english;
                                    // $Insurancepolicy_arab = $Insurancepolicy[0]->arabic;

                                    // $Accessibility = json_decode($key->Accessibility);
                                    // $Accessibility_eng =  $Accessibility[0]->english;
                                    // $Accessibility_arab = $Accessibility[0]->arabic;

                                    // $Bookingpolicy = json_decode($key->Bookingpolicy);
                                    // $Bookingpolicy_eng =  $Bookingpolicy[0]->english;
                                    // $Bookingpolicy_arab = $Bookingpolicy[0]->arabic;
                              
                                              ?>
<main class="col-10 ">
<?=$this->load->view('holiday/top_menu')?>

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Holiday Packages</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=site_url('holiday_package');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					<div style="color:green"><?=$this->session->flashdata('success_msg');?></div><?php  } ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("holiday_package/alter");?>" class="form-horizontal">
              <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                      <label for="title1" class="form-label">Title </label>
                                      <div class="row">
                                          <div class="col">
                                              
                                              <input type="text" name="title_eng" id="title_eng" class="form-control" placeholder="English" value="<?=set_value('title_eng') ?  set_value('title_eng') : $eng_title ?>"  >
                                              <?php echo form_error('title_eng', '<div class="error">', '</div>'); ?>
                                          </div>
                                          <div class="col">
                                              <input type="title_arab" name="title_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('title_arab') ? set_value('title_arab') : $arab_title ?>"  >
                                          </div>
                                      </div>
                                    <?=form_error('title_arab', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                <label for="title1" class="form-label">Star Category </label>
                                <input type="text" name="hotel_star" id="hotel_star" class="form-control" placeholder="Hotel Stars" value="<?=set_value('hotel_star')?set_value('hotel_star') : $key->hotel_star?>"  >
               </div>
                                <div class="mb-3">
                                  <label for="select" class="form-label">Trip Themes</label><?php $theme=set_value('theme')?set_value('theme'): $key->theme ?>
                                  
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
                                        <select class="selectbox" name="pack_type">
                                        <option value="0"  >---Select---</option>
                                          <option value="1" <?php if (isset($key->pack_type) && $key->pack_type == 1) echo 'selected'; ?> >Solo</option>
                                          <option value="2" <?php if (isset($key->pack_type) && $key->pack_type == 2) echo 'selected'; ?> >Group</option>
                                        </select>          
												              <?=form_error('pack_type', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <div class="mb-3">
                                      <label for="name" class="form-label">Location</label>
                                      <input type="text" name="location" id="location" class="form-control" placeholder="<?=$this->lang->line('location') ?>"  value="<?=set_value('location') ?  set_value('location') : $key->location?>" data-validation="required" >

                                  </div>
                                  <div class="mb-3">
                                    <label for="title1" class="form-label"> Lattitude </label>
                       
                                        <input type="text" name="latti" id="latti" class="form-control" placeholder="English"value="<?=set_value('latti')? set_value('latti') :$key->lattitude  ?>" data-validation="required" >
                                        <?php echo form_error('latti', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Longitude </label>
                       
                                        <input type="text" name="longi" id="longi" class="form-control" placeholder="English"value="<?=set_value('longi')?  set_value('longi') : $key->longittude?>" data-validation="required">
                                        <?php echo form_error('longi', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Country</label>
                                    <select class="selectbox" name="country" onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City',)";>
                                        <?php foreach($country as $con){ ?>
                                          <option value="<?=$con->co_id;?>"  <?php if (isset($key->country_id) && $key->country_id == $con->co_id) echo 'selected'; ?>><?=$con->nicename;?></option>
                                        <?php   }?>
                                    </select>   
												              <?php echo form_error('day', '<div class="error">', '</div>'); ?>
                                  </div>   
                                  
                                  <div class="mb-3">
                                      <label for="name" class="form-label">City</label>
                                    
                                      <div id="divCity">
                                      <select name="city" class="selectbox" >
                                      <option value=" ">---Select---</option>
                                       <?php if(!empty($city_rows)){
                                      foreach($city_rows as $row){?>
                                           <option value=" <?=$row->ci_id?>" <?php if($row->ci_id == $key->city_id){ echo "selected";}?>><?=$row->name?></option>
                                     <?php }
                                      }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                               
                                  
                                  
								  <div class="mb-3">
                          <div class="row">
                              <div class="col">
                                    <label for="name" class="form-label">Featured Image(Small)</label>
                                  <input type="file" name="userfile" class="form-control"><?="Max 2 MB allowed"?>
                                  <img src="<?=base_url()?>../b2c/dev/uploads/holiday/featured/small/<?=$key->featured_image;?>" width="50px;" height="50px;">
                              </div>
                                <div class="col">
                                    <label for="name" class="form-label">Featured Image(Actual)</label>
                                    <input type="file" name="userfile2" class="form-control" id="userfile2">
                                    <img src="<?=base_url()?>../b2c/dev/uploads/holiday/featured/actual/<?=$key->featured_image;?>" width="50px;" height="50px;">
                                  
                                  </div>
                            </div>
                          </div>
                            
                            <div class="mb-3">
                                   
                                   <div class="row">
                                       <div class="col">
                                           <input type="text" name="package_date" class="form-control datepicker" id="datepick"  placeholder="Start Date" value="<?=$key->package_date ?>" >
                                           <?=form_error('fdate', '<div class="error">', '</div>'); ?>
                                       </div>
                                       <div class="col">
                                          <input type="text" name="expiry_date" class="form-control datepicker" placeholder="End Date" value="<?=$key->expiry_date?>" id="datepick1">
                                           <?=form_error('tdate', '<div class="error">', '</div>'); ?>
                                       </div>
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
                              
                               </div>  <!--col-6-->    
                            
                                  <div class="col-6">
                                  <div class="mb-3">
                                    <label for="name" class="form-label">No Of Activities</label>
                                    <input type="text" name="no_activities" id="no_activities" class="form-control" placeholder="Enter Days" value="<?=set_value('no_activities') ? set_value('no_activities') :$key->number_activities   ?>" data-validation="required" />
												<?=form_error('no_activities', '<div class="error">', '</div>'); ?>
                                  </div>
								<div class="mb-3">
                                    <label for="name" class="form-label">No Of Days</label>
                                    <input type="text" name="day" id="day" class="form-control" placeholder="Enter Days" value="<?=set_value('day') ? set_value('day') : $key->day_duration?>" onkeyup="add_days(this.value,'<?=base_url('holiday_package/update_days')?>','<?=$key->id?>');" />
												            <?=form_error('day', '<div class="error">', '</div>'); ?>
                                  </div>
					                  <div class="mb-3">
                                        <label for="name" class="form-label">No of Nights</label>
                                        <input type="text" name="night" id="night" class="form-control" placeholder="Enter Nights" value="<?=set_value('night') ? set_value('night') : $key->night_duration?>"  oninput="calc()"/>
									    <?=form_error('night', '<div class="error">', '</div>'); ?>
                                  </div>

                                  <div class="mb-3">
                                            <label for="name" class="form-label">Package Price</label>
									                  <input type="text" name="price" id="price" class="form-control" placeholder="Enter Price" value="<?=set_value('price') ? set_value('price') : $key->package_price?>"  />
												    <?=form_error('price', '<div class="error">', '</div>'); ?>
                                  </div>

                                  <div class="mb-3">
                                    <label for="name" class="form-label">Price Per Person</label>
									<input type="text" name="price_per_person" id="price_per_person" class="form-control" placeholder="Enter Price Per Person" value="<?=set_value('price_per_person') ? set_value('price_per_person') : $key->price_per_person ?>" data-validation="required"  />
												<?php echo form_error('price_per_person', '<div class="error">', '</div>'); ?>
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
                                  <div class="mb-3"> <?php $features_arr=json_decode($key->features_json,true);?>
                                      <label for="title1" class="form-label">Highlights </label>
                                 
                                      <div id="dynamic-form">  <button type="button" class="add-btn">+</button>
                                            
                                            <?php        if($features_arr){
                                         foreach($features_arr as $f){?>
                                           <div class="input-group" >
                                               <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" value="<?=$f['english']?>">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" value="<?=$f['arabic']?>">
                                               <button type="button" class="delete-btn">−</button>
                                                </div>
                                                
                                                  <?php } }
                                        else{?>
                                         <div class="input-group" >
                                         <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">
                                                <button type="button" class="delete-btn">−</button>
                                                </div>
                                        <?php }?>
                                            
                                        </div>
                                      </div>
                           
                                  <div class="mb-3">
                                  <label for="select" class="form-label">Select With/Without Flight</label><?php $with_flight=set_value('with_flight');?>
                                   
                                    <?php $selected_flight=set_value('with_flight') ? set_value('with_flight') : $key->with_flight ;?>
                                    
                                    <select name="with_flight" id="with_flight" class="form-control selectbox" data-validation="required" >
                                        <?php foreach($flight_array as $mod) { ?>
                                            <option value="<?=$mod['id']?>" <?php if($selected_flight==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                        <?php } ?>
                                    </select>
												              <?=form_error('with_flight', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <?php  $images=$key->image;
                                 $img_arr= json_decode($key->image, true); 
                                 $count=count($img_arr);?>
                          <div class="mb-3">
                         
                                    <label for="name" class="form-label">Multiple Images</label>
									                  <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                       
                                        <?php for($i=0;$i<$count;$i++){ ?>
                                          <img src="<?=base_url()?>../b2c/dev/uploads/holiday/multiple/<?=$img_arr[$i];?>" height="30px" width="30px">
                                          <a onClick="delete_image('<?=$key->id?>','<?=$img_arr[$i];?>')"> <i class="fa fa-trash" aria-hidden="true"></i></a>
                                          <input type="hidden" name="image[]" value="<?=$img_arr[$i] ;?>">
                                          <?php  }?>
                                        
												              <?=form_error('price', '<div class="error">', '</div>'); ?>
                                      
                                  </div>
                                  <div class="mb-3">
                                    <label for="rating" class="form-label"><?=$this->lang->line('rating') ?></label>
                                   
                                            <input type="text" name="hotel_rating" id="hotel_rating" class="form-control" placeholder="<?=$this->lang->line('rating') ?>" value="<?=set_value('hotel_rating')? set_value('hotel_rating'):$key->hotel_rating; ?>" data-validation="required" >
                                       
                                    <?php echo form_error('hotel_rating', '<div class="error">', '</div>'); ?>
                                </div>
                                  <div class="mb-3">
                                    <label for="price" class="form-label"><?=$this->lang->line('maximum_booking_count') ?></label>
                                       
                                            <input type="number" name="max_count" id="max_count" class="form-control" placeholder="<?=$this->lang->line('maximum_booking_count') ?>"   value="<?=set_value('max_count')? set_value('max_count'):$key->maximum_booking_count; ?>" data-validation="required" >
                                       
                                    <?=form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>
                                   </div>  
                                  <div class="mb-3">  
                                  <div class="row">
                                      <div class="col">
                                          <label for="name" class="form-label">Package Description English</label>
                                          <textarea  name="des_eng" class="form-control" ><?php echo set_value('des_eng', isset($eng_des) ? $eng_des : ''); ?></textarea>
    												              <?=form_error('des_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                      <div class="col">
                                          <label for="name" class="form-label">Package Description Arabic</label>
                                          <textarea  name="des_arab" class="form-control" ><?php echo set_value('des_arab', isset($arab_des) ? $arab_des : ''); ?></textarea>
    												              <?=form_error('des_arab', '<div class="error">', '</div>'); ?>
                                      </div>
                                </div>
                            
                                   
                            <div class="modal-footer">
                            <input type="hidden" name="row" class="form-control" value="<?=$key->id?>" />
                              <button type="submit" class="submit-primary">Save</button>
							            </div></div>
                                          
							</form>

              
              </div></div>
      </main>
    </div>
   
    <script>
        function delete_image(pri_id,image)
    { 
        $.ajax({

            url: "<?=site_url('holiday_package/delete_image');?>",
            type: "POST",
            data: {'pri_id': pri_id,'image': image},
            dataType: "json",
            success: function(response){
                $("#display_images").html(response);
            }
        });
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
function add_days(value,passUrl,id){
    $.ajax({
                type: 'post',
                url: passUrl,
                dataType:"json",
                data: {'value': value,'by_id' : id},
                success: function(data)
                {
                    $("#day").json(data);
                }
            });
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
           <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">
                                                <button type="button" class="delete-btn">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }
});</script>
