<style>

.form-box {
    background-color: #adb5bd;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.page-content {
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}



  </style>
<main class="col-10 ">
<?php echo $this->load->view('main_item/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$menu_name?></h2>
                  <!-- <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard');?>"><i class="lni lni-arrow-left"></i>Back</a></div> -->
       
              </div>
             
              <form role="form" method="post" action="<?=base_url('main_item/add/model/');?>"enctype="multipart/form-data" class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
        <h3 class="form-heading mb-4"><?=$this->lang->line('add_new'); ?></h3>
            <div class="row">
                <div class="col-md-6">
                    <!-- Category Selection -->
                    <div class="mb-3">
                        <label for="category" class="form-label">inactive</label>
                        <select name="category" id="category" class="form-select" data-validation="required" 
                                onchange="get_select_options('<?php echo site_url('main_item/get_options')?>', this.value, 'divSubcategory', 'subcategory');">
                            <option value=""><?=$this->lang->line('category'); ?></option>
                            <?php foreach($category_rows as $raw){ ?>
                                <option value="<?php echo $raw->tv_category_id; ?>">
                                    <?php echo $raw->tv_category_name; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <?php echo form_error('category', '<div class="error">', '</div>'); ?>
                    </div>
                    
                    <!-- Subcategory Selection -->
                    <div class="mb-3">
                        <label for="subcategory" class="form-label"><?=$this->lang->line('sub_category'); ?></label>
                        <div id="divSubcategory">
                            <select name="subcategory" id="subcategory" class="form-select" data-validation="required">
                                <option value=""><?=$this->lang->line('sub_category'); ?></option>
                            </select>
                        </div>
                        <div id="message_subc" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Vehicle Model Input -->
                    <div class="mb-3">
                        <label for="model_name" class="form-label"><?=$this->lang->line('model_name'); ?></label>
                        <input type="text" name="model_name" id="model_name" class="form-control" placeholder="Enter model name" 
                               value="<?= set_value('model_name'); ?>">
                        <div id="message_model" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Save Button -->
                    <div class="mb-3">
                        <button type="submit" class="submit-primary" ><?=$this->lang->line('save'); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>

              <div class="page-content" id="filter-table">
              <table  class="table table-striped table-bordered" >
                <thead>
                  <tr>
                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                          
                                            <th><?=$this->lang->line('model_name'); ?></th>
                                          <th><?=$this->lang->line('category'); ?></th>
                                          <th><?=$this->lang->line('sub_category'); ?></th>
                                          
                                          <th><?=$this->lang->line('created_date'); ?></th>
                                          <th><?=$this->lang->line('status'); ?></th>
                                          <th><?=$this->lang->line('actions'); ?></th>
                  </tr>
                </thead>
              <tbody>
        
         
    <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                $condi=array('tv_category_id'=>$row->tv_category_parent_id);// sub sub category parent id
                                $subcategory_row=get_row_by_id('tv_category', $condi,array('tv_category_name','tv_category_parent_id'));
                             
                                $condi2=array('tv_category_id'=>$subcategory_row->tv_category_parent_id);
                                $category_row=get_row_by_id('tv_category', $condi2,array('tv_category_name'));
                            ?>
															<tr id="v_model_<?=$row->tv_category_id?>">
															<td><?=$i;?></td>
															
														
															
                                <td ><?=$row->tv_category_name?></td>
                              <td ><?=$category_row->tv_category_name?></td>
															<td ><?=$subcategory_row->tv_category_name?></td>
                             
															<td><?=$row->tv_category_created_at ;?></td>
															
															<td><?php if($row->tv_category_status==1) { ?>
																<div class="btn btn-sm btn-success"><?=$this->lang->line('active'); ?></div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger"><?=$this->lang->line('inactive'); ?></div>
																<?php } ?>
															</td>
															<td>
                              <div class="dropdown">
                                          <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                          <?=$this->lang->line('actions'); ?>
                                          </button>
                                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php if($row->tv_category_status==1) { ?>
                                            <li><a class="dropdown-item" href="<?php echo site_url("main_item/status/".$row->tv_category_id."/1/vehicle_model");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/0/vehicle_model");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" href="<?=site_url('main_item/edit')?>/model/<?=$row->tv_category_id?>" ><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/vehicle_model')?>"><?=$this->lang->line('drop'); ?></a></li>
                                           
                                          </ul>
                                        </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
                              
                                
    </tbody>
  </table>
													
              </div>
      </main>
    </div>
   
 <script>
      function my_submit(type)
    { 
        var subcategory=$("#subcategory").val();
          model_name=$("#model_name").val();
            var messageDiv = $("#message_model");
            var messageSubDiv = $("#message_subc");
         if ($("#model_name").val() ==" ") {
             messageDiv.html("Please enter a Model name.");
                messageDiv.css("color", "red"); 
            return;
        }
         if ($("#subcategory").val() ==" ") {
             messageSubDiv.html("Please enter a Sub Category.");
                messageSubDiv.css("color", "red"); 
            return;
        }
         
        $.ajax({

            url: "<?php echo site_url('main_item/add');?>",
            type: "POST",
            data: {'subcategory': subcategory,'model_name': model_name, 'type': type},
            dataType: "json",
            success: function(response){ 
                $("#filter-table").html(response);

            }
            
        });
    }
    

    function get_select_options(url, id, div, type){
   
      $.ajax({

        url: url,
        type: "POST",
        data: {'pri_id': id, 'type': type},
        dataType: "html",
        success: function(response){ 
          $("#" + div).html(response);


        }

      });
    }
   
    
    </script>

