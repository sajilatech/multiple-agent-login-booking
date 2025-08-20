<?php 
if ($type == 'category') {
    if($temp=='before_update'){
    ?>
   

    <!-- <form id="myForm" action="<?= site_url('main_item/update') ?>" method="POST"> -->
    <input type="text" name="category_name" id="category_name_<?=$category_id ?>" value="<?=set_value('category_name') ? set_value('category_name') : $row->tv_category_name ?>">
    <input type="hidden" name="type" id="type_<?=$category_id ?>" value="<?=$type ?>">
    <input type="hidden" name="pri_id" id="pri_id_<?=$category_id ?>" value="<?=$category_id ?>">
    <button type="button" onclick="updateRow('<?=$category_id ?>')">SAVE</button>
<!-- </form> -->
<?php 
    }
    if($temp=='update_done'){
       echo $row->tv_category_name;
    }
} 

if ($type == 'subcategory') {
  
    ?>
   
<td> <span class="category-name">
     <select name="category" id="category_<?=$pri_id?>" class="selectbox" data-validation="required">
                                            <option value="">Select Category</option>
                                            <?php foreach($category_rows as $raw){?>
                                            <option value="<?php echo $raw->tv_category_id;?>" <?php if($raw->tv_category_id==$row->tv_category_parent_id){ echo 'selected';}?>>
                                            <?php echo $raw->tv_category_name;?></option>
                                                <?php } ?>
            						            </select> 
                                                </span>
                                                <span class="subcategory-name">
     <input type="text" name="sub_category_name" id="sub_category_name_<?=$pri_id ?>" value="<?=set_value('sub_category_name') ? set_value('sub_category_name') : $row->tv_category_name ?>">
     </span>

   
    <input type="hidden" name="type" id="type_<?=$pri_id ?>" value="<?=$type ?>">
    <input type="hidden" name="pri_id" id="pri_id_<?=$pri_id ?>" value="<?=$pri_id ?>">
    <button type="button" onclick="updateRow('<?=$pri_id ?>')">SAVE</button>
<!-- </form> -->
<?php 
   
} 
if ($type == 'transport') {
    if($temp=='before_update'){
    ?>
   
    <input type="text" name="transport_name" id="transport_name<?=$pri_id ?>" value="<?=set_value('transport_name') ? set_value('transport_name') : $row->transport_type_name ?>">
    <input type="hidden" name="type" id="type_<?=$pri_id ?>" value="<?=$type ?>">
    <input type="hidden" name="pri_id" id="pri_id_<?=$pri_id ?>" value="<?=$pri_id ?>">
    <button type="button" onclick="updateRow('<?=$pri_id ?>')">SAVE</button>
<?php 
    }
    if($temp=='update_done'){
       echo  $row->transport_type_name;
    }
} 


if ($type == 'vehicle_model') {
    if($temp=='before_update'){
    ?>
    <td>&nbsp;</td>
   <td>
    <input type="text" name="vehicle_name" id="vehicle_name_<?=$pri_id ?>" value="<?=set_value('vehicle_name') ? set_value('vehicle_name') : $row->tv_category_name ?>">
    </td>
    <td>
                <select name="category" id="category_<?=$pri_id?>" class="selectbox" data-validation="required">
                    <option value="">Selec  Category</option>
                    <?php foreach($category_rows as $raw){?>
                    <option value="<?php echo $raw->tv_category_id;?>" <?php if($raw->tv_category_id==$category_id){ echo 'selected';}?>>
                    <?php echo $raw->tv_category_name;?></option>
                        <?php } ?>
                </select> 
                    </td>
    <td>
                <select name="subcategory" id="subcategory_<?=$pri_id?>" class="selectbox" data-validation="required">
                    <option value="">Select  Sub Category</option>
                    <?php foreach($sub_category_rows as $raw){?>
                    <option value="<?php echo $raw->tv_category_id;?>" <?php if($raw->tv_category_id==$row->tv_category_parent_id){ echo 'selected';}?>>
                    <?php echo $raw->tv_category_name;?></option>
                        <?php } ?>
                </select> 
                    </td>
    <td>
    <input type="hidden" name="type" id="type_<?=$pri_id ?>" value="<?=$type ?>">
    <input type="hidden" name="pri_id" id="pri_id_<?=$pri_id ?>" value="<?=$pri_id ?>">
    <button type="button" onclick="updateRow('<?=$pri_id ?>')">SAVE</button>
                    </td>
<?php 
    }
    if($temp=='update_done'){
       echo  $row->tv_category_name;
    }
} 
?>

