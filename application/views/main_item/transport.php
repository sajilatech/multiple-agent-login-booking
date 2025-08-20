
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

              <form role="form" method="post" enctype="multipart/form-data"  class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
        <h3 class="form-heading mb-4"> <?=$this->lang->line('add_new'); ?></h3>
            <div class="row">
                <div class="col-md-6">
                   
                <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('type_name'); ?> </label>
                       
                                <input type="text" name="category_name" id="category_name" class="form-control" placeholder="English"value=" <?=set_value('category_name'); ?>" >
                                <?php echo form_error('category_name', '<div class="error">', '</div>'); ?>
                          
                       
							       <div id="message" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Save Button -->
                    <div class="mb-3">
                    <button type="button" class="submit-primary"  onclick="my_submit('transport')"><?=$this->lang->line('save'); ?></button>
                    
                      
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
															<th><?=$this->lang->line('type_name'); ?></th>
														
															<th><?=$this->lang->line('created_date'); ?></th>
															<th><?=$this->lang->line('status'); ?></th>
															<th><?=$this->lang->line('actions'); ?></th>
      </tr>
    </thead>
    <tbody>
        
         
	 <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
														?>
															<tr>
															<td><?=$i;?></td>
															
														
															<td id="transport_<?=$row->transport_type_id?>"><?=$row->transport_type_name?></td>
														
															<td><?=$row->transport_type_created_at  ;?></td>
															
															<td><?php if($row->transport_type_status ==1) { ?>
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
                                                <?php if($row->transport_type_status==1) { ?>
                                            <li><a class="dropdown-item" href="<?php echo site_url("main_item/status/".$row->transport_type_id."/1/transport");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item" href="<?php echo site_url("main_item/status/".$row->transport_type_id."/0/transport");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" href="<?=site_url('main_item/edit')?>/transport/<?=$row->transport_type_id?>" ><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop')?>/<?=$row->transport_type_id?>/transport"><?=$this->lang->line('drop'); ?></a></li>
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
        var category=$("#category_name").val();
        var messageDiv = $("#message");
         if ($("#category_name").val() ==" ") {
             messageDiv.html("Please enter a Transport Type.");
            messageDiv.css("color", "red"); 
            return;
        }
        $.ajax({

            url: "<?php echo site_url('main_item/insert_transport');?>",
            type: "POST",
            data: {'category_name': category, 'type': type},
            dataType: "json",
            success: function(response){ 
                $("#filter-table").html(response);


            }
            
        });
    }
       function ajax_edit(url, id, type){
     
     $.ajax({

         url: url,
         type: "POST",
         data: {'pri_id': id, 'type': type},
         dataType: "html",
         success: function(response){ 
             $("#"+type+"_"+id).html(response);

         }

         });

   }
   
   function updateRow(rowId) {
   var categoryName = $("#transport_name" + rowId).val();  
   var categoryId = $("#pri_id_" + rowId).val(); 
   var type= $("#type_" + rowId).val();   
   $.ajax({
       url: "<?= site_url('main_item/update') ?>",  
       type: "POST",
       data: {
             'type': type,
           'transport_name': categoryName,  
           'pri_id': categoryId      
       },
       dataType: "json",  
       success: function(response) {
           if (response.success) {
               $("#updateResult").html(`<p>Row ${rowId} updated successfully!</p>`);  
               $("#"+type+"_"+rowId).html(response.name);
               
           } else {
               $("#updateResult").html(`<p>Failed to update row ${rowId}: ${response.message}</p>`);  
           }
       },
       error: function(xhr, status, error) {
         
           console.error("Row update failed: " + error);
           $("#updateResult").html(`<p>An error occurred while updating row ${rowId}. Please try again.</p>`);
       }
   });
}
   </script>
   
 

