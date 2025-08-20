
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$this->lang->line('add'); ?> <?=$this->lang->line('events'); ?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("events");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("events/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <?php 
                            $name_arr=json_decode($row->event_name,true);
                            $name_english=$name_arr[0]['english'];
                            $name_arab=$name_arr[0]['arabic'];

                            $desc_arr=json_decode($row->event_description,true);
                            $desc_english=$desc_arr[0]['english'];
                            $desc_arab=$desc_arr[0]['arabic'];
                            
                             
                              
                            $latti=$row->event_location_lattitude;
                            $longi=$row->event_location_longittude;

                            $selected=$row->event_category_id;
                             ?>
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                        <label for="title1" class="form-label"> Name </label>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="name_eng" id="name_eng" class="form-control" placeholder="English"value="<?=set_value('name_eng') ? set_value('name_eng') :$name_english ?>" >
                                <?php echo form_error('name_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="name_arab" name="name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('name_arab') ? set_value('name_arab') : $name_arab; ?>"  >
                                <?php echo form_error('name_arab', '<div class="error">', '</div>'); ?>
                            </div>
                        </div>
                       
							        
                    </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Location </label>
                       
                                        <input type="text" name="location" id="location" class="form-control" placeholder="Location"value=" <?=set_value('location') ? set_value('location') : $row->event_location ?>" >
                                        <?php echo form_error('location', '<div class="error">', '</div>'); ?>
                                </div>
                                
                                 <div class="mb-3">
                                    <label for="title1" class="form-label"> Coordinates </label>
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="latti" id="latti" class="form-control" placeholder="Lattitude" value="<?=set_value('latti') ? set_value('latti') :$latti ?>">
                                            <?php echo form_error('latti', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <input type="longi" name="longi" id="longi" class="form-control" placeholder="Longittude" value="<?=set_value('longi') ? set_value('longi') :$longi ?>"  >
                                            <?php echo form_error('longi', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
                                <div class="mb-3">
                                   
							      <label for="select" class="form-label">Category</label>
                                    <select name="category" class="selectbox" data-validation="required">
                                            <option value="">Select Type</option>
                                            <?php foreach($event_category as $raw){?>
                                            <option value=" <?=$raw->event_category_id?>" <?php if($row->event_category_id==$raw->event_category_id){ echo 'selected';}?>>
                                            <?=$raw->event_category_name;?></option>
                                                <?php } ?>
            						</select>    
                                    <?php echo form_error('date', '<div class="error">', '</div>'); ?>
						    </div>
                             
                          
 <div class="mb-3">
                                    <?php $categories_array = explode(", ", $row->event_type);
                                   
                                   ?>
                                   
							      <label for="select" class="form-label">Type</label>
							     
                                            <?php foreach($event_type as $type){?>
                                            <input type="checkbox"  name="type[]" value="<?php echo $type->event_type_name;?>"  <?php if (in_array($type->event_type_name, $categories_array)) echo 'checked'; ?> ><?php echo $type->event_type_name?>
                                                <?php } ?>
                                  
						    </div>

                           
                      
                                <div class="mb-3">
                                    <label for="name" class="form-label"><?=$this->lang->line('image') ?></label>
									                  <input type="file" name="userfile" class="form-control">
                                                      <img src="<?=base_url()?>../b2c/dev/uploads/events/<?=$row->event_image?>" width="50px;" height="50px;">
                                  </div>
                                    <div class="mb-3">
                                
                                
                                 
                                        <label for="name" class="form-label">Web Link</label>
                                        <input type="text" id="weblink" name="weblink" value="<?=set_value('weblink') ? set_value('weblink') : $row->eventlink ?>" class="form-control">
                                        <?php echo form_error('weblink', '<div class="error">', '</div>'); ?>
                                    
                                </div>
                                  
                                  <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Description English</label>
                                      <textarea  name="description_eng" class="form-control" ><?=set_value('description_eng') ? set_value('description_eng') : $desc_english ?></textarea>
									 
												<?php echo form_error('description_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Description Arabic</label>
                                      <textarea  name="description_arab" class="form-control" ><?=set_value('description_arab') ? set_value('description_arab') : $desc_arab; ?></textarea>
									 
												<?php echo form_error('description_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                      </div>

                          </div>
                            <div class="mb-3">
                                   
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="Start Date" value="<?=$row->event_date?>" >
                                            <?php echo form_error('fdate', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                           <input type="text" name="tdate" class="form-control datepicker" placeholder="End Date" value="<?=$row->event_enddate?>">
                                            <?php echo form_error('tdate', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
							        
                                </div>
                          <div class="row mb-3">
                                  
                                
                                    <div class="col-md-6 d-flex align-items-center">
                                        <label for="time" class="form-label me-3">Time</label>
                                        <input type="time" id="time" name="time" required value="<?=set_value('time') ? set_value('time') :$row->event_time?>">
                                        <?php echo form_error('time', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>
                               
                                <div class="mb-3">
                                    <label for="title1" class="form-label">  </label>
                                    <?php if($row->event_weekend =='1'){?>
                                        <input type="radio" name="day_type" value="weekend" required checked>
                                        Weekend &nbsp; <input type="radio" name="day_type" value="not_weekend">
                                        Weekdays
                                   <?php }
                                   else{?>
                                    <input type="radio" name="day_type" value="weekend" required >
                                        Weekend &nbsp; <input type="radio" name="day_type" checked value="not_weekend">
                                        Weekdays
                                   <?php }?>
                                        <?php echo form_error('day_type', '<div class="error">', '</div>'); ?>
                           
                                </div>
                          </div>

                          <div class="modal-footer">
                          <input type="hidden" name="pri_id" value="<?=$row->event_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
                                      </div>
                                     
                                    
						
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
  
document.getElementById('timeForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        // Get the time value
        let timeValue = document.getElementById('time').value;

        // Append ":00" for seconds
        timeValue += ":00";
        
        console.log("Selected Time (HH:MM:SS):", timeValue);
        // You can use `timeValue` to send it to a server or display on the page
    });
</script>


