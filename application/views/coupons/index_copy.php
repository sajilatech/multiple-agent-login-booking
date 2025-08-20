
<div class="ox-dashboard">
    <!-- Main Content -->
    <div class="container">
<main class="col-12 ">
          <div class="page-body">
            <div class="page-head">
              <h2 class="float-start"><?=$title?></h2>
                  <div class="float-end"><a class="btns oryx-primary" href="<?php echo site_url("coupons/create");?>"><i class="lni lni-plus"></i>Add New</a></div>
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
                               <select name="modules" id="modules" class="form-control"  onchange="ajax_display(this.value,'<?= site_url('coupons/ajax_modules') ?>','modules')">
                                  <option value="">---Select--</option>         
                                  <?php foreach($modules_listing_array as $mod){
                                      
                                  ?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>
                                </div>
                                <!--<div class="col-lg-3 col-md-3 col-12"> -->
                                <!--<div id="div_modules">-->
                                <!--      <select name="activity" id="activity_id"  class="form-control"   data-validation="required">-->
                                <!--            <option value="">--select--</option>-->
                                <!--    </select>-->
                                <!--</div>-->
                                <!--</div>-->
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
                        <label></label><br>
                        <div class="form-group">
                                     <input type="hidden" name="fdate" class="form-control" id="datepick"  value="<?=date('Y-m-d')?>" >
                                                <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return search()"><?=$this->lang->line('search'); ?></button>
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
                                        <th><?=$this->lang->line('coupon_code'); ?></th>
                                        <?php if($admin['admin_type']=='admin'){?>
                                        <th><?=$this->lang->line('agent'); ?></th>
                                        <?php }?>
                                        <th><?=$this->lang->line('module_name'); ?></th>
                                        <th><?=$this->lang->line('discount_type'); ?></th>
                                        <th><?=$this->lang->line('discount_value'); ?></th>
                                        <th><?=$this->lang->line('no_times_use'); ?></th>
                                        <th><?=$this->lang->line('limit'); ?></th>
                                        <th><?=$this->lang->line('end_date'); ?></th>
                                        <th><?=$this->lang->line('status'); ?></th>
                                        <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($table_rows)) {
                                            $i = 1;

                                            foreach ($table_rows as $row) {
                                                $condi = array('coupon_id' => $row->coupon_id);
                                                $select = array('modules', 'discount_type', 'discount_value');
                                                $coupon_row = get_row_by_id('coupons', $condi, $select);

                                                if ($row->done_by == 0) {
                                                    $agent_name = 'Oryx Admin';
                                                } else {
                                                    $condi_agent = array('agent_id' => $row->done_by);
                                                    $agent_row = get_row_by_id('m_agent', $condi_agent, array('agent_name'));
                                                    $agent_name = $agent_row->agent_name;
                                                }

                                                ?>
                                                <tr>
                                                    <td><?=$i;?></td>
                                                    <td><?=$row->coupon_code ?></td>
                                                              <?php if($admin['admin_type']=='admin'){?>
                                                             <td><?= $agent_name ?></td>
                                                             <?php }?>

                                                            <td><?php 
                                                                foreach($modules_listing_array as $module){
                                                                    if($module['id']==$coupon_row->modules){
                                                                        echo $module['type'];
                                                                    }
                                                                }?></td>
                                                            <td><?php 
                                                            foreach($discount_type_array as $discount_type){
                                                                 if($discount_type['id']==$coupon_row->discount_type){
                                                                        echo $discount_type['type'];
                                                                    }
                                                                   
                                                            }?></td>
														
                                                            <td><?php  if($coupon_row->discount_type==2){
                                                                       
                                                                       $discount_value = number_format((float) $coupon_row->discount_value, 2, '.', '') . '%';
                                                                    }
                                                                    else{
                                                                         $discount_value=$coupon_row->discount_value;
                                                                    }
                                                           echo  $discount_value;?></td>
                                                            <td><?php if($row->no_times_use==1){ echo 'Yes';}else{ echo 'No';}?></td>
                                                            <td><?=$row->limit?></td>
                                                            <td><?=date('Y-m-d', strtotime($row->expiry_date))?></td>
                                                           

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
                                                                      <li><a class="dropdown-item" href="<?=site_url("coupons/status/".$row->coupon_code_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url("coupons/status/".$row->coupon_code_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                     <li><a class="dropdown-item" href="<?=site_url('coupons/edit')?>/<?=$row->coupon_code_id?>"><?=$this->lang->line('edit')?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('coupons/drop')?>/<?=$row->coupon_code_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
                                            <div class="bottom-container">
                                                    <div class="pagination" id="ajax_pg"><?=$links; ?></div>
                                                </div>         
                                            </div>
                                          </div>
                                        </div>
      </main>

    </div>

	<script type="text/javascript">

  

    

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


function search()
    { 
        var modules=$("#modules").val();
        var agent_id=$("#agent_id").val();
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
        activity_id=$("#activity_id").val();

        $.ajax({

            url: "<?php echo site_url('coupons/search_list');?>",
            type: "POST",
            data: {'modules': modules,'from': fdate,'to': tdate,'pri_id':activity_id 'agent_id': agent_id},
            dataType: "html",
            success: function(response){ 
                $("#transport_bk").html(response);


            }
            
        });
    }
function ajax_display(id, url, div) { alert("hhhh");exit;
    $.ajax({
      type: 'POST',
      url: url,
      data: { 'by_id': id, 'mod': div },
      dataType: "html",
      success: function (data) {
        $("#div_" + div).html(data);
      },
      error: function (xhr, status, error) {
        console.log("Error: " + error);
      }
    });
  }

</script>