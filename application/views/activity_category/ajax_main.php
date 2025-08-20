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
	  														<th>Sl.No.</th>
															<th>Category Name</th>
														
															<th>Created Date</th>
															<th>Status</th>
															<th>Action</th>
      </tr>
    </thead>
    <tbody>
        
         
	 <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
														?>
															<tr>
															<td><?=$i;?></td>
															
														
															<td id="category_<?=$row->activity_category_id?>"><?=$row->activity_category_name?></td>
														
															<td><?=$row->activity_category_created_at ;?></td>
															
															<td><?php if($row->activity_category_status==1) { ?>
																<div class="btn btn-sm btn-success">Active</div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger">Inactive</div>
																<?php } ?>
															</td>
															<td>
                              <div class="dropdown">
                                          <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                          </button>
                                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php if($row->activity_category_status==1) { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/1/category");?>">Deactivate</a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/0/category");?>">Activate</a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" href="<?php echo site_url("activity_category/edit_category/".$row->activity_category_id."/category");?>">Edit</a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('activity_category/drop/'.$row->activity_category_id.'/category')?>">Drop</a></li>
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
      <th>Sl.No.</th>
                                  <th>
                                <span class="category-heading">Category Name</span>
                                
                                <span class="subcategory-heading">Sub Category</span>
                            </th>
															<th>Created Date</th>
															<th>Status</th>
															<th>Action</th>
      </tr>
    </thead>
    <tbody>
        
         
	 <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                $condi=array('activity_category_id'=>$row->activity_category_parent_id);
                                $category_row=get_row_by_id('activity_category', $condi,array('activity_category_name'));
                              
														?>
															<tr>
															<td><?=$i;?></td>
															
													
                            <!-- sub category name -->
                            
                            <td id="subcategory_<?=$row->activity_category_id?>"> 
                              <span class="category-name"><?=$category_row->activity_category_name?></span>
                               <!-- Add spaces between the two values -->
                              <span class="subcategory-name"><?=$row->activity_category_name?></span>
                          </td>
                              
															<td><?=$row->activity_category_created_at ;?></td>
															
															<td><?php if($row->activity_category_status==1) { ?>
																<div class="btn btn-sm btn-success">Active</div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger">Inactive</div>
																<?php } ?>
															</td>
															<td>
                              <div class="dropdown">
                                          <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                          </button>
                                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php if($row->activity_category_status==1) { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/1/subcategory");?>">Deactivate</a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/0/subcategory");?>">Activate</a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item"onclick="ajax_edit('<?=site_url('activity_category/edit')?>','<?=$row->activity_category_id?>','subcategory');">Edit</a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('activity_category/drop/'.$row->activity_category_id.'/subcategory')?>">Drop</a></li>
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