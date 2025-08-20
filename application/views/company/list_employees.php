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
        <h2 class="float-start"><?=$this->lang->line('company_employees') ?></h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("company/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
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
                                <label><?=$this->lang->line('company'); ?></label>
                                 <select name="company" id="company" class="selectbox" data-validation="required">
                                        
                                            <option value="">Select Company</option>
                                            <?php foreach($company_rows as $raw){?>
                                            <option value="<?=$raw->comp_id?>" <?php if($raw->comp_id ==set_value('company')) { echo 'selected';}?>>
                                            <?=$raw->comp_name?></option>
                                                <?php } ?>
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
							  <div id="transport_bk">
                                            <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                             <th><?=$this->lang->line('company'); ?></th>
                                                                                            <th><?=$this->lang->line('address'); ?></th>
                                                                                            <th><?=$this->lang->line('postcode'); ?></th>
                                                                                            <th><?=$this->lang->line('phone'); ?></th>
                                                                                            
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															    $condi=array('comp_id'=>$row->comp_company_id);
															    $company_row=get_row_by_id('bv_company', $condi, array('comp_name'));
															    
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?echo $row->comp_employee_firstname.','.$row->comp_employee_lastname 	?></td>
															<td><?=$company_row->comp_name?></td>
															<td><?=$row->comp_employee_address ?></td>
                                                            <td><?=$row->comp_employee_pincode?></td>
															<td>
                                                            <?=$row->comp_employee_phone?>
														</td>
                                                       
                                                    </td>
															
															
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
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("company/employee_status/".$row->comp_employee_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("company/employee_status/".$row->comp_employee_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('company/edit_employees')?>/<?=$row->comp_employee_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('company/drop_employees')?>/<?=$row->comp_employee_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
                                                                                                    </div>
                                                        </div>
              </div>
      </main>
    </div>
	<script type="text/javascript">
    function myfunction4()
    {
        var company_name=$("#company").val();
		
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();

        $.ajax({

            url: "<?php echo site_url('company/employee_search_list');?>",
            type: "POST",
            data: {'company_name': company_name, from: fdate,to: tdate},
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