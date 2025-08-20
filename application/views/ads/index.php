 <link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start"><?=$title?></h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("ads/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
              </div>
              <?php if($this->session->flashdata('success_msg')){ ?>
				<div class="alert alert-success alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('success_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('warning_msg')){ ?>
				<div class="alert alert-warning alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('warning_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('error_msg')){ ?>
				<div class="alert alert-danger alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('error_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<div class="top-filter">
                 <div class="row">
                            <div class="col-lg-3 col-md-3 col-12">
                                <label><?=$this->lang->line('ads'); ?></label>
                                <input type="text" name="name" class="form-control" placeholder="<?=$this->lang->line('ads'); ?>" id="name">
                                </div>
                                <div class="col-lg-3 col-md-3 col-12">
                                <label><?=$this->lang->line('module_name'); ?></label>
                               <select name="module_name" id="module_name">
                                <option value="">--Module--</option>
                                <?php foreach($module_array as $name){?>
                                    <option value="<?=$name['type']?>"><?=$name['type']?></option>
                                    <?php }?>
                </select>
                                </div>
                 
                            <div class="col-lg-3 col-md-3 col-12">
                                <label><?=$this->lang->line('from'); ?></label>
                                <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="<?=$this->lang->line('from'); ?>" >

                            </div>
                                <div class="col-lg-3 col-md-3 col-12">
                                    <label><?=$this->lang->line('to'); ?></label>
                                    <input type="text" name="tdate" class="form-control datepicker" placeholder="<?=$this->lang->line('to'); ?>" id="datepick1">
                                        

                                </div>
                                <div class="col-lg-2 col-md-2 col-12">
                                    <label> </label><br>
                                            <div class="form-group">
                                                <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return myfunction4()"><?=$this->lang->line('search'); ?></button>
                                                <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?=$this->lang->line('refresh'); ?></a>
                                            </div>
                              </div>
                            
                              </div>
                </div>
							  <div id="transport_bk"><div id="divproritysms"></div>
                                            <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th><?=$this->lang->line('title'); ?></th>
                                                                                            <th><?=$this->lang->line('module_name'); ?></th>
                                                                                            <th><?=$this->lang->line('priority'); ?></th>
                                                                                            <th><?=$this->lang->line('image'); ?></th>
                                                                                            <th><?=$this->lang->line('link'); ?></th>
                                                                                          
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
															<td><?=$row->ad_title ?></td>
                                                            <td><?=$row->ad_module ?></td>
															<td><input type="text" value="<?=$row->ad_priority ?>" name="priority" id="priority" onkeyup="return checkPriority(this.value, '<?= htmlspecialchars($row->ad_module, ENT_QUOTES) ?>','<?=$row->ad_id?>')" width="50px" height="50px;"></td>
															<td>
                                                            
                                                            <img src="<?= base_url() ?><?=$image_path?><?=$row->ad_image?>" width="50" height="50" alt="" style="display: inline-block; margin-right: 5px;">
                                                            </div>
														</td>
                                                      
															<td><?=$row->ad_link ;?></td>
															
															<td><?php if($row->ad_status==1) { ?>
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
                                                                        	<?php if($row->ad_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("ads/status/".$row->ad_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("ads/status/".$row->ad_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('ads/edit')?>/<?=$row->ad_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('ads/drop')?>/<?=$row->ad_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
                                                        </div>
              </div>
      </main>
    </div>
	<script type="text/javascript">
     function myfunction4()
    {
        var name=$("#name").val();
        var mname=$("#module_name").val();
		
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();

        $.ajax({

            url: "<?php echo site_url('ads/search_list');?>",
            type: "POST",
            data: {'name': name, 'module_name':mname, from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ 
                $("#transport_bk").html(response);


            }
            
        });
    }
    function checkPriority(pri_value, module_name, primary_key) {
    $.ajax({
        url: "<?= site_url('ads/check_priority') ?>",
        type: "POST",
        data: { 
            'priority_value': pri_value, 
            'module_name': module_name, 
            'primary_key': primary_key 
        },
        dataType: "json",
        success: function (response) {
            if (response.status === 'success') {
                console.log("Success:", response.message);
                $("#divproritysms").html(`<span style="color:green;">${response.message}</span>`);
            } else {
                console.error("Error:", response.message);
                $("#divproritysms").html(`<span style="color:red;">${response.message}</span>`);
            }
            setTimeout(function () {
                location.reload(); 
            }, 2000); 
            
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            $("#divproritysms").html(`<span style="color:red;">An error occurred while processing your request.</span>`);
        }
    });
}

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

              
                    $("#transport_bk").html(data);
                }
            });
        });
    }


</script>