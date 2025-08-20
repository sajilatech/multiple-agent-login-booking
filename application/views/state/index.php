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
        <h2 class="float-start">State</h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("country/create/state");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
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
                                <label><?=$this->lang->line('country'); ?></label>
                                <select name="country_id" id="country_id" class="form-control"  onChange="active(this.value,'<?=site_url('country/selection')?>','txtmsg1','stateselection');">
                                        <option value="">Select Country</option>
                                        <?php foreach($country as $row) { ?>
                                            <option value="<?= $row->co_id ?>"><?= $row->name ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                    
                 
                            <div class="col-lg-3 col-md-3 col-12">
                                <label><?=$this->lang->line('state'); ?></label>
                                <div id="txtmsg1">
                                <select name="sstate" id="sstate" class="form-control" >
                                    <option value="">Select State</option>
                                </select>
                             </div>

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
							  <div id="state_filter">
                                            <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                <th><?=$this->lang->line('sl_no')?></th>
                                                                <th><?=$this->lang->line('state')?></th>
                                                                <th><?=$this->lang->line('country')?></th>
                                                                
                                                                <th><?=$this->lang->line('status') ?></th>
                                                                <th><?=$this->lang->line('actions')?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                                                $country_condi=array('co_id'=>$row->country_id);
                                                                $country_row=get_row_by_id('m_country', $country_condi, array('name'));
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?=$row->name?></td>
															<td><?=$country_row->name?></td>
															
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
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("country/status/".$row->id."/1/state");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("country/status/".$row->id."/0/state");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('country/edit')?>/<?=$row->id?>/state"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('country/drop/state')?>/<?=$row->id?>"><?=$this->lang->line('drop'); ?></a></li>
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
        function active(str,url,div,mod)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str,'mod':mod},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }
    function myfunction4()
    { 
        var state=$("#sstate").val();
        country=$("#country_id").val();

        $.ajax({

            url: "<?php echo site_url('country/search_result');?>",
            type: "POST",
            data: {'state': state, 'country' : country, 'type': 'state'},
            dataType: "html",
            success: function(response){ 
                $("#state_filter").html(response);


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

                  
                    $("#state_filter").html(data);
                }
            });
        });
    }


</script>