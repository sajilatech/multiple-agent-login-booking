  <div class="card ox-card">
   <table  class="table table-bordered" >
    <thead>
      <tr>
        <th><?php echo $this->lang->line('sl_no'); ?></th>
        <th><?php echo $this->lang->line('title'); ?></th>
        <th><?php echo $this->lang->line('description'); ?></th>
        <th><?php echo $this->lang->line('category'); ?></th>
        <th><?php echo $this->lang->line('sub_category'); ?></th>
        <th><?php echo $this->lang->line('location'); ?></th>
        <th><?php echo $this->lang->line('featured_image'); ?></th>
        <th><?php echo $this->lang->line('multiple_images'); ?></th>
        
        <th><?php echo $this->lang->line('price'); ?></th>
        <th><?php echo $this->lang->line('status'); ?></th>
        <th></th>
                                    <!-- <th>Edit</th> -->
      </tr>
    </thead>
    <tbody>          
    <?php 
    if (!empty($activity_list)) {
        $start_counter = $start_counter + 1;
        foreach ($activity_list as $row) {
            if ($row->activity_title == 'Array' || $row->activity_title == '') {
                $English_title = '';
                $Arabic_title = '';
            } else {
                $titledetails = json_decode($row->activity_title);

                $English_title = $titledetails[0]->english;

                $Arabic_title = $titledetails[0]->arabic;
            }

            if ($row->discription == 'Array' || $row->discription == '') {
                $discription_eng = '';
                $discription_arab = '';

            } else {
                $discription_details = json_decode($row->discription);
                $discription_eng = $discription_details[0]->english;
                $discription_arab = $discription_details[0]->arabic;
                // $sub_total =  $checkindetails_price->HotelResult[0]->Rooms[0]->TotalFare;
                // $total=$price + $sub_total;
            }

            ?>
                                            <tr>
                                                 <td><?= $start_counter ?></td>
                                                 <td><?php if ($language_active == 'english') {
                                                     echo $English_title;
                                                 }
                                                 if ($language_active == 'arabic') {
                                                     $Arabic_title;
                                                 } ?>
                                                 </td>
                                                 <td><?php if ($language_active == 'english') {
                                                     echo $discription_eng;
                                                 }
                                                 if ($language_active == 'arabic') {
                                                     echo $discription_arab;
                                                 } ?>
                                                    </td>
                                                    <td><?php
                                                    $c = array('activity_category_id' => $row->activity_category_id);
                                                    $s = array('activity_category_name');
                                                    $activity_row = get_row_by_id('activity_category', $c, $s);
                                                    echo $activity_row->activity_category_name; ?>
                                                    </td> 
                                                    <td><?php
                                                    $c2 = array('activity_category_id' => $row->activity_sub_category_id);
                                                    $s2 = array('activity_category_name');
                                                    $activity_row2 = get_row_by_id('activity_category', $c2, $s2);
                                                    echo $activity_row2->activity_category_name;
                                                    ?>
                                                     </td>
                                                     <td> <?= $row->location ?></td>
                                                      <td><?php if (!empty($row->featured_image)): ?>
                                                                        <img src="<?= base_url() ?>../b2c/dev/uploads/activity/featured_img/<?= $row->featured_image; ?>" width="100" height="100" alt="">
                                                         <?php endif; ?></td>
                                                         <?php $mul = json_decode($row->multtiple_image, true); ?>
                                                         <td >
                                                          <?php if (is_array($mul)) {
                                                              foreach ($mul as $image) { ?>
                                                                                            <div class="image-container">
                                                                                              <img src="<?= base_url() ?>../b2c/dev/uploads/activity/multtiple_image/<?= $image; ?>" width="50" height="50" alt="" style="display: inline-block; margin-right: 5px;">
                                                                                            </div><?php }
                                                          } ?> </td>
                                                            <td><?= $row->price ?></td>
                                                             <td> <?php if ($row->status == 1) { ?><button type="button" class="btn btn-sm btn-success"><?php echo $this->lang->line('active'); ?></button>
                                                               <?php } else { ?>
                                                                                <button type="button" class="btn btn-sm btn-danger"><?php echo $this->lang->line('inactive'); ?></button>
                                                                <?php } ?>
                                                              </td>
                                                              <td>
                                                              <div class="dropdown">
                                  <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <?php echo $this->lang->line('actions'); ?>
                                  </button>
                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php if ($row->status == 1) { ?>
                                                      <li><a class="dropdown-item"
                                                          href="<?php echo site_url("ma_activity/status/" . $row->activity_id . "/1"); ?>"><?php echo $this->lang->line('deactivate'); ?></a>
                                                      </li>
                                    <?php }
                                    if ($row->status == 0) { ?>
                                                      <li><a class="dropdown-item"
                                                          href="<?php echo site_url("ma_activity/status/" . $row->activity_id . "/0"); ?>"><?php echo $this->lang->line('active'); ?></a>
                                                      </li>
                                    <?php } ?>
                                    <!--<li><a class="dropdown-item" href="<?= site_url('ma_activity/drop') ?>/<?= $row->activity_id ?>"><?php echo $this->lang->line('drop'); ?></a></li>-->
                                    <li><a class="dropdown-item"
                                        href="<?php echo site_url('ma_activity/view_edit_activity') . "/" . $row->activity_id; ?>"><?php echo $this->lang->line('edit'); ?></a>
                                    </li>

                                  </ul>
                                </div>
                                </td> <?php $start_counter++;
        }
    }
    ?>  
    </tr> 
    </tbody>
  </table>
</div>
            <!-- Pagination -->
            <div class="pagination justify-content-center" id="ajax_pg"><?php echo $links; ?></div>