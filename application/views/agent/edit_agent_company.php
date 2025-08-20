
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Company</h2>
                  <!--<div class="float-end"><a class="btns back-btn" href="<?=site_url('agent_company');?>"><i class="lni lni-arrow-left"></i>Back</a></div>-->
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?=$this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("agent_company/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="comp_name" id="comp_name" class="form-control" placeholder="Name" value=" <?=set_value('comp_name') ? set_value('comp_name') : $row->agent_comp_name ?>" data-validation="required" >
                                        <?=form_error('comp_name', '<div class="error">', '</div>'); ?>
                                </div>
                              
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="comp_phone1" id="comp_phone1" class="form-control" data-validation="required" placeholder="Phone"value=" <?=set_value('comp_phone1') ? set_value('comp_phone1') : $row->agent_comp_phone1 ; ?>" >
                                        <?=form_error('comp_phone1', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> phone Secondary </label>
                       
                                        <input type="text" name="comp_phone2" id="comp_phone2" class="form-control" placeholder="Phone"value=" <?=set_value('comp_phone2') ? set_value('comp_phone2') : $row->agent_comp_phone2 ?>" data-validation="required" >
                                        <?=form_error('comp_phone2', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                          
                          <label for="name" class="form-label">Address </label>
                          <textarea  name="comp_add" class="form-control" ><?=set_value('comp_add') ? set_value('comp_add') : $row->agent_comp_add ?></textarea>
                         
                                    <?=form_error('comp_add', '<div class="error">', '</div>'); ?>
                          </div>
                          <div class="mb-3">
                                    <label for="title1" class="form-label"> Postcode </label>
                       
                                        <input type="text" name="comp_postcode" id="comp_postcode" class="form-control" data-validation="required" placeholder="Postcode"value=" <?=set_value('comp_postcode') ? set_value('comp_postcode') : $row->agent_comp_postcode ?>" >
                                        <?=form_error('comp_postcode', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
							      <label for="select" class="form-label">Country</label>
                                    <select name="scountry" class="selectbox" data-validation="required"  onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City',)";>
                                            <option value="">Select Country</option>
                                            <?php foreach($country as $raw){?>
                                            <option value="<?=$raw->co_id;?>" <?php if($raw->co_id ==$selected_country){ echo 'selected';}?>>
                                            <?=$raw->nicename?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
					  
							
                              <div class="mb-3">
									<label for="select" class="form-label">City</label>
							  
									 <div id="divCity">
									 <select name="city" class="selectbox" data-validation="required">
								  <option value="0">Select City</option>
                                  <?php foreach($city as $raw){?>
                                            <option value="<?=$raw->ci_id;?>" <?php if($raw->ci_id ==$selected_city){ echo 'selected';}?>>
                                             <?=$raw->name?></option>
                                                <?php } ?>

								 </select>
							  </div>
							
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Fax </label>
                       
                                        <input type="text" name="comp_fax" id="comp_fax" data-validation="required" class="form-control" placeholder="Fax"value=" <?=set_value('comp_fax') ? set_value('comp_fax') : $row->agent_comp_fax ?>" >
                                        <?=form_error('comp_fax', '<div class="error">', '</div>'); ?>
							           
                                </div>
                          
                                    </div>
                          </div>

                                      </div>
                                    
						  <div class="modal-footer">
                           
                             <input type="hidden" name="pri_id" value="<?=$row->agent_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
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


