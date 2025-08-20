<link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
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
</style><main class="col-10 ">
<?php echo $this->load->view('main_item/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$menu_name?></h2>
                  <!-- <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard');?>"><i class="lni lni-arrow-left"></i>Back</a></div> -->
       
              </div>
             
              <form role="form" method="post" enctype="multipart/form-data" action="<?=base_url('main_item/add/category/');?>" class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
        <h3 class="form-heading mb-4"> <?=$this->lang->line('add_new'); ?></h3>
            <div class="row">
                <div class="col-md-6">
                   
                <div class="mb-3">
                                  <label for="title1" class="form-label"><?=$this->lang->line('category'); ?> </label>
                        
                                <input type="text" name="category_name" id="category_name" class="form-control" placeholder="English"value=" <?=set_value('category_name'); ?>" >
                               <div id="message" style="margin-bottom: 10px;"></div>
                            </div>
                            <div class="mb-3">
                    <label for="userfile_feature" class="form-label">Image</label>
                    <input type="file" class="form-control" id="userfile_banner" name="userfile_banner" data-validation-allowing="<?= $allowed_types ?>">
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
<div id="updateResult"></div>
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
															<th><?=$this->lang->line('category'); ?></th>
														
															<th><?=$this->lang->line('Image'); ?></th>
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
															
														
															<td id="category_<?=$row->tv_category_id?>"><?=$row->tv_category_name?></td>
														
															<td><img src="<?=base_url()?><?=$image_path?><?=$row->tv_category_image?>" width="50px;" height="50px;"></td>
															
															<td><?php if($row->tv_category_status==1) { ?>
																<div class="btn btn-sm btn-success"><?=$this->lang->line('activate'); ?></div>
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
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/1/category");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/0/category");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" href="<?=site_url('main_item/edit')?>/category/<?=$row->tv_category_id?>" ><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/category')?>" ><?=$this->lang->line('drop'); ?></a></li>
                                          </ul>
                                        </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
    </tbody>
  </table> <div class="bottom-container">
                    <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
													
              </div>
      </main>
    </div>
    <script>
   
    $( document ).ready(function() {
        paginate();
        
    });

    function paginate() { 
        $(document).on('click', '#ajax_pg a', function(event) {
          
            event.preventDefault();
            var url = $(this).attr('href'); 
            $.ajax({
                type: 'get',
                url: url,
                dataType:"html",
                success: function(data)
                { 
                
                    $("#filter-table").html(data);
                }
            });
        });
    }
    </script>
   
 

