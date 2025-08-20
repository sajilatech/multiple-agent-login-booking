<div class="page-content">

<table  class="table table-striped table-bordered" >

<thead>

<tr>

                                                <th><?=$this->lang->line('sl_no'); ?></th>

                                                <th><?=$this->lang->line('cuisine'); ?></th>

                                                <th><?=$this->lang->line('image'); ?></th>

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

                <td><?=$row->cuisine_name?></td>



                <td><img src="<?= base_url().$imagepath.$row->cuisine_image  ?>" width="50px" height="50px"></td>





<td><?php if($row->cuisine_status==1) { ?>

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

                              <?php if($row->cuisine_status==1) { ?>

                          <li><a class="dropdown-item" href="<?php echo site_url("cuisines/status/".$row->cuisine_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>

                            <?php } else { ?>

                          <li><a class="dropdown-item" href="<?php echo site_url("cuisines/status/".$row->cuisine_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>

                            <?php } ?>

                          <li><a class="dropdown-item" href="<?=site_url('cuisines/edit')?>/<?=$row->cuisine_id?>"><?=$this->lang->line('edit'); ?></a></li>

                          <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('cuisines/drop')?>/<?=$row->cuisine_id?>"><?=$this->lang->line('drop'); ?></a></li>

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