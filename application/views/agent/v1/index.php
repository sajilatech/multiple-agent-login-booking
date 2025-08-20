 <link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
 <div class="ox-dashboard">
 <div class="container">
<main class="col-12 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start"><?=$heading?></h2>
        <?php if($user_type=='admin'){?>
            <div class="float-end"><a class="btns oryx-primary" href="<?=site_url("agent/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
     <?php   }
        else{ ?>
        <div class="float-end"><a class="btns oryx-primary" href="<?=site_url("agent_users/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
    <?php    }?>                 
       
              </div>
              <?php if($this->session->flashdata('success_msg')){ ?>
				<div class="alert alert-success alert-dismissible show" role="alert">
					<?=$this->session->flashdata('success_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('warning_msg')){ ?>
				<div class="alert alert-warning alert-dismissible show" role="alert">
					<?=$this->session->flashdata('warning_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('error_msg')){ ?>
				<div class="alert alert-danger alert-dismissible show" role="alert">
					<?=$this->session->flashdata('error_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<div class="top-filter">
                 <div class="row">
                            <div class="col-lg-3 col-md-3 col-12">
                                <label><?=$this->lang->line('name'); ?></label>
                                <input type="text" name="name" class="form-control" placeholder="<?=$this->lang->line('agent'); ?>" id="name">
                                </div>
                                <?php if($admin['admin_type'] !='admin'){?>
                            <div class="col-lg-3 col-md-3 col-12">
                               
                                 <select name="usertype" id="usertype" class="form-control" data-validation="required" >
                                            <option value=""><?=$this->lang->line('usertype'); ?></option>
                                            <?php foreach($agent_type_array as $t){
                                            if($t['id'] !=1){?>
                                            <option value="<?=$t['id']?>">
                                            <?=$t['type']?></option>
                                                <?php }
                                                }?>
            						</select> 

                            </div>
                            <?php }?>
                 
                            <!--<div class="col-lg-3 col-md-3 col-12">-->
                            <!--    <label><?=$this->lang->line('from'); ?></label>-->
                            <!--    <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="<?=$this->lang->line('from'); ?>" >-->

                            <!--</div>-->
                            <!--    <div class="col-lg-3 col-md-3 col-12">-->
                            <!--        <label><?=$this->lang->line('to'); ?></label>-->
                            <!--        <input type="text" name="tdate" class="form-control datepicker" placeholder="<?=$this->lang->line('to'); ?>" id="datepick1">-->
                                        

                            <!--    </div>-->
                                <div class="col-lg-2 col-md-2 col-12">
                                    <label> </label><br>
                                            <div class="form-group">
                                                <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return myfunction4()"><?=$this->lang->line('search'); ?></button>
                                                <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?=$this->lang->line('refresh'); ?></a>
                                            </div>
                              </div>
                            
                              </div>
                </div>
							  <div id="transport_bk">
                              <div class="card ox-card">
                              <table  class="table table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                            <?php if($user_type!='admin'){?>
                                                                                            <th><?=$this->lang->line('usertype'); ?></th>
                                                                                            <?php }?>
                                                                                            <th><?=$this->lang->line('username'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('accessibility'); ?></th>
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
															<td><?=$row->agent_name.", ".$row->agent_lastname?></td> 
                                                            <?php if($user_type!='admin'){?>
                                                                <td>
                                                                <?php 
                                                                foreach($agent_type_array as $type){
                                                                    if($type['id']== $row->agent_type){
                                                                                echo $type['type'];
                                                                    }
                                                                }
                                                            
                                                           
                                                                   ?></td><?php }?>
                                                                
															<td><?=$row->agent_username?></td>
														
                                                        <td> <?php 
                                                                $agent_access_arr = json_decode($row->agent_access, true);
                                                                
                                                                if (!is_array($agent_access_arr)) {
                                                                    $agent_access_arr = [];
                                                                }
                                                                
                                                                foreach ($agent_access_arr as $mod) {
                                                                    echo htmlspecialchars($mod) . '<br>';
                                                                }
                                                                ?>
                                                    </td>
															
															
															<td><?php if($row->agent_status==1) { ?>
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
                                                                        	<?php if($row->agent_status==1) { 
                                                                                 ?>
                                                                      <li>
                                                                        <?php if($user_type=='admin'){?>
                                                                           
                                                                            <a class="dropdown-item" href="<?=site_url("agent/status/".$row->agent_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a>
                                                                            <?php }
                                                                            else{?>
                                                                         <a class="dropdown-item" href="<?=site_url("agent_users/status/".$row->agent_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a>
                                                                                <?php }?>
                                                                    </li>
                                                                      	<?php } else { ?>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        <a class="dropdown-item" href="<?=site_url("agent/status/".$row->agent_id."/0");?>"><?=$this->lang->line('activate'); ?></a>
                                                                        <?php }
                                                                        else{?>
                                                                         <a class="dropdown-item" href="<?=site_url("agent_users/status/".$row->agent_id."/0");?>"><?=$this->lang->line('activate'); ?></a>
                                                                        
                                                                      <?php   }?>
                                                                        </li>
                                                                      	<?php } ?>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        <a class="dropdown-item" href="<?=site_url('agent/edit')?>/<?=$row->agent_id?>"><?=$this->lang->line('edit'); ?></a>
                                                                        <?php }else{?>
                                                                        
                                                                        <a class="dropdown-item" href="<?=site_url('agent_users/edit')?>/<?=$row->agent_id?>"><?=$this->lang->line('edit'); ?></a>    
                                                                        <?php }?>
                                                                    </li>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        
                                                                        <a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('agent/drop')?>/<?=$row->agent_id?>"><?=$this->lang->line('drop'); ?></a>
                                                                       <?php }
                                                                        else{?>
                                                                        <a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('agent_users/drop')?>/<?=$row->agent_id?>"><?=$this->lang->line('drop'); ?></a>
                                                                            <?php }?>
                                                                        </li>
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
    </div>
	<script type="text/javascript">
     function myfunction4()
    {
        var name=$("#name").val();		
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
        $.ajax({

            url: "<?php echo site_url('agent/search_list');?>",
            type: "POST",
            data: {'name': name, from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ 
                $("#transport_bk").html(response);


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