<div class="ox-dashboard">
    <!-- Main Content -->
    <div class="container">
        <!-- Info Boxes -->
        <div class="row">
            <div class="col-md-12">
                <div class="page-head">
                    <h2><?php echo $this->lang->line('activity'); ?></h2>
                    <div class="float-end"><a class="btn oryx-primary" href="<?php echo site_url("ma_activity/create"); ?>"><i class="fa fa-plus"></i><?php echo $this->lang->line('add_new'); ?></a></div>
                </div>
            </div>
        </div>
        <?php $this->load->view('layout/session_message'); ?>
        <div class="top-filter">
            <!-- Filters Section -->
            <div class="row mb-3">
            <div class="col-lg-2 col-md-2 col-12">
                <label><?php echo $this->lang->line('category'); ?></label>
                <select id="bStatus" class="selectbox form-select">
                    <option value=""><?php echo $this->lang->line('category'); ?></option>
                    <?php foreach ($category as $raw) { ?>
                            <option value="<?php echo $raw->activity_category_id; ?>">
                                <?php echo $raw->activity_category_name; ?>
                            </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-2 col-12">
                <label><?php echo $this->lang->line('from'); ?></label>
                <input type="date" name="fdate" class="form-control datepicker" id="datepick"  placeholder="<?php echo $this->lang->line('from'); ?>" >
            </div>
            <div class="col-lg-2 col-md-2 col-12">
                <label><?php echo $this->lang->line('to'); ?></label>
                <input type="date" name="tdate" class="form-control datepicker" placeholder="<?php echo $this->lang->line('to'); ?>" id="datepick1">
            </div>
            <div class="col-lg-2 col-md-2 col-12">
                         <label> </label><br>
                    <div class="form-group">
                        <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return my_search()"><?php echo $this->lang->line('search'); ?></button>
                            <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?php echo $this->lang->line('refresh'); ?></a>
                    </div>
            </div>
          </div>
        </div>
        <!-- Latest Booking Table -->
        <div id="filter-table">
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
            <!-- <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav> -->

        </div>
    </div>
</div>
<!-- Bootstrap 5 JS and dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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
                
                    $("#filter-table").html(data);
                }
            });
        });
    }
    function my_search()
    {
        var status=$("#bStatus").val();
    
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
       


        $.ajax({

            url: "<?php echo site_url('ma_activity/search_list'); ?>",
            type: "POST",
            data: {status: status,from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ 
                $("#filter-table").html(response);


            }
            
        });
    }
// function filters()
// {
    
// 		var siteUrl="<?= site_url() ?>";
// 		var bStatus	= $.trim($('#bStatus').val());
// 	$.ajax({
// 			type: 'POST',
// 			url: siteUrl + 'ma_activity/filterActivity',
// 			dataType: "html",
// 			data: {					
// 					bStatus: bStatus
// 			      },
// 			success: function (response) {
// 				if ( response ) {
// 					alert(response);
// 				$("#filter-table").html(response);
          
// 				}
// 			}
// 		});
        
// 	}
</script>	