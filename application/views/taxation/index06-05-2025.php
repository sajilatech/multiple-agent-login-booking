 <link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
 <style>
     .image-container img {
    display: inline-block;
    margin-right: 5px;
}
 </style>
<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start"><?=$this->lang->line('taxation') ?></h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("taxation/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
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

                               <label><?=$this->lang->line('module'); ?></label>

                               <select name="modules" id="modules" class="form-control" >
                                  <option value="">---Select--</option>         
                                  <?php foreach($modules_listing_array as $mod){?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>

                                </div>
                                 <?php if($admin['admin_type']=='admin'){?>
 <div class="col-lg-3 col-md-3 col-12">
                         <label>Agent/Company</label>
                        <select name="agent_id" id="agent_id" class="form-control" >
                                  <option value="">---Select--</option>  
                                  <option value="0">Oryx Admin</option>   
                                  <?php foreach($agent_rows as $a_row){?>
                                            <option value="<?=$a_row->agent_id?>"><?=$a_row->agent_name?></option>
                                          <?php } ?>
                                           </select>
							

					</div>
					<?php }?>
                            <div class="col-lg-2 col-md-2 col-12">

                                    <label> </label><br>

                                            <div class="form-group">
                                     <input type="hidden" name="fdate" class="form-control" id="datepick"  value="<?=date('Y-m-d')?>" >
                                                <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return mysearch()"><?=$this->lang->line('search'); ?></button>

                                                <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?=$this->lang->line('refresh'); ?></a>

                                            </div>

                              </div>
                            
                              </div>
                </div>
							  <div id="transport_bk">
                                            <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th>Percentage</th>
                                                                                           <th><?=$this->lang->line('module_name'); ?></th>
                                                                                            <th><?=$this->lang->line('agent'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                                                $condi=array('agent_id'=>$row->agent_id);
                                                                $row_agent=get_row_by_id('m_agent', $condi, array('agent_name'));
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?php echo $row->percentage."%" ;?></td>
															<td><?php 
                                                                foreach($modules_listing_array as $module){
                                                                    if($module['id']==$row->modules){
                                                                        echo $module['type'];
                                                                    }
                                                                }?></td>
                                                            <td><?=$row_agent->agent_name?></td>
															
															
															<td><?php if($row->status==1) { ?>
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
                                                                        	<?php if($row->status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("taxation/status/".$row->taxation_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("taxation/status/".$row->taxation_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('taxation/edit')?>/<?=$row->taxation_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('taxation/drop')?>/<?=$row->taxation_id?>"><?=$this->lang->line('drop'); ?></a></li>
                                                                    </ul>
                                                                  </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
                                                </tbody>
                                            </table>   <div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?=$links; ?></div></div>
                                                                                                    </div>
                                                        </div>
              </div>
      </main>
    </div>
	<script type="text/javascript">
    function mysearch()
    {
        var modules=$("#modules").val();
        var agent_id=$("#agent_id").val();
      

        $.ajax({

            url: "<?php echo site_url('taxation/search_list');?>",
            type: "POST",
            data: {'modules': modules, 'agent_id': agent_id},
            dataType: "html",
            success: function(response){ 
                $("#transport_bk").html(response);


            }
            
        });
    }
</script>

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

                
                    $("#transport_bk").html(data);
                }
            });
        });
    }


</script>