<?php if($type =='category'){ 

		if(isset($success_msg)){?>
			<div style="color:green"><?=$success_msg?>
		</div>
	<?php	}
	if(isset($error_msg)){?>
		<div style="color:red"><?=$error_msg?></div>
	<?php }
	
	?>
	<table  class="table table-striped table-bordered" >
    <thead>
      <tr>
	  														<th><?=$this->lang->line('sl_no'); ?></th>
															<th><?=$this->lang->line('category'); ?></th>
														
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
															
														
															<td id="category_<?=$row->tv_category_id?>"><?=$row->tv_category_name?></td>
														
															<td><?=$row->tv_category_created_at ;?></td>
															
															<td><?php if($row->tv_category_status==1) { ?>
																<div class="btn btn-sm btn-success"><?=$this->lang->line('activate'); ?></div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger"><?=$this->lang->line('inactivate'); ?></div>
																<?php } ?>
															</td>
															<td>
                              <div class="dropdown">
                                          <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                          </button>
                                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php if($row->tv_category_status==1) { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/1/category");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/0/category");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" onclick="ajax_edit('<?=site_url('main_item/edit')?>','<?=$row->tv_category_id?>','category');"><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/category')?>"><?=$this->lang->line('drop'); ?></a></li>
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
<?php } if($type =='subcategory'){
	
		if(isset($success_msg)){ ?>
			<div style="color:green"><?=$success_msg?>
		</div>
	<?php	}
	if(isset($error_msg)){?>
		<div style="color:red"><?=$error_msg?></div>
	<?php }
	
	?>
	<table  class="table table-striped table-bordered" >
    <thead>
      <tr>
      <th><?=$this->lang->line('sl_no'); ?></th>
                                  <th>
                                <span class="category-heading"><?=$this->lang->line('category'); ?></span>
                                
                                <span class="subcategory-heading"><?=$this->lang->line('subcategory'); ?></span>
                            </th>
															<th><?=$this->lang->line('created_date'); ?></th>
															<th><?=$this->lang->line('status'); ?></th>
															<th><?=$this->lang->line('actions'); ?></th>
      </tr>
    </thead>
    <tbody>
        
         
	 <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                $condi=array('tv_category_id'=>$row->tv_category_parent_id);
                                $category_row=get_row_by_id('tv_category', $condi,array('tv_category_name'));
                              
														?>
															<tr>
															<td><?=$i;?></td>
															
													
                            <!-- sub category name -->
                            
                            <td id="subcategory_<?=$row->tv_category_id?>"> 
                              <span class="category-name"><?=$category_row->tv_category_name?></span>
                               <!-- Add spaces between the two values -->
                              <span class="subcategory-name"><?=$row->tv_category_name?></span>
                          </td>
                              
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
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/1/subcategory");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/0/subcategory");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item"onclick="ajax_edit('<?=site_url('main_item/edit')?>','<?=$row->tv_category_id?>','subcategory');"><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/subcategory')?>"><?=$this->lang->line('drop'); ?></a></li>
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

	<?php }
	
	if($type=='vehicle_model'){
		if(isset($success_msg)){?>
			<div style="color:green"><?=$success_msg?>
		</div>
	<?php	}
	if(isset($error_msg)){?>
		<div style="color:red"><?=$error_msg?></div>
	<?php }
		?>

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
                                            <li><a class="dropdown-item" onclick="ajax_edit('<?=site_url('main_item/edit')?>','<?=$row->tv_category_id?>','vehicle_model');"><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')"href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/vehicle_model')?>"><?=$this->lang->line('drop'); ?></a></li>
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
<?php }
if($type=='transport'){  
	if(isset($success_msg)){?>
		<div style="color:green"><?=$success_msg?>
	</div>
<?php	}
if(isset($error_msg)){?>
	<div style="color:red"><?=$error_msg?></div>
<?php }
	
	?>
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
                                            <li><a class="dropdown-item" onclick="ajax_edit('<?=site_url('main_item/edit')?>','<?=$row->transport_type_id?>','transport');"><?=$this->lang->line('edit'); ?></a></li>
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

<?php }

?>