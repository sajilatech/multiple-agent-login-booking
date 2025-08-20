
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
                 <h2 class="float-start"><?php echo $this->lang->line('activity_title'); ?></h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("ma_activity/create");?>"><i class="lni lni-plus"></i><?php echo $this->lang->line('add_new'); ?></a></div>
       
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
					<?php echo $this->session->flashdata('error_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
<?php }?>
        <div class="top-filter">
                <div class="row">
                  <div class="col-lg-3 col-md-3 col-12">
                     <label><?php echo $this->lang->line('category'); ?></label>
                      <select  id="bStatus" class="selectbox" >
                          <option value=""><?php echo $this->lang->line('category'); ?></option>
                          
                          <?php foreach($category as $raw){?>
            						<option value="<?php echo $raw->activity_category_id ;?>">
            						<?php echo $raw->activity_category_name;?></option>
            					    <?php } ?>
                        
                          </select>
                         
					          </div>
                    
                   
                  <div class="col-lg-3 col-md-3 col-12">
                                <label><?php echo $this->lang->line('from'); ?></label>
                                <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="<?php echo $this->lang->line('from'); ?>" >

                  </div>
                    <div class="col-lg-3 col-md-3 col-12">
                                <label><?php echo $this->lang->line('to'); ?></label>
                                <input type="text" name="tdate" class="form-control datepicker" placeholder="<?php echo $this->lang->line('to'); ?>" id="datepick1">
                      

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
                          
              <div id="filter-table">
              <div class="page-content" >
              <table  class="table table-striped table-bordered" >
    <thead>
      <tr>
      	          <th><?=$this->lang->line('sl_no'); ?></th>
									<th><?=$this->lang->line('title'); ?></th>
									<th><?=$this->lang->line('description'); ?></th>
									<th><?=$this->lang->line('category'); ?></th>
									<th><?=$this->lang->line('sub_category'); ?></th>
									<th><?=$this->lang->line('location'); ?></th>
                  <th><?=$this->lang->line('featured_image'); ?></th>
                  <th><?=$this->lang->line('multiple_images'); ?></th>

                  <th><?=$this->lang->line('price'); ?></th>
                  <th><?=$this->lang->line('status'); ?></th>
                  <?php if($admin['admin_type'] !='admin'){ 
                    if($admin['admin_type'] !=$restricted['actions'][0]){?>
                        <th><?=$this->lang->line('status'); ?></th>
               <?php   }
               }?>
									
									
									<!-- <th>Edit</th> -->
      </tr>
    </thead>
    <tbody>
    <?php 
                                   
                                   if(!empty($activity_list)){ $start_counter=$start_counter+1;
                                    foreach($activity_list as $row){
                                      if($row->activity_title == 'Array' || $row->activity_title == ''){
                                        $English_title =  '';
                                        $Arabic_title = ''; 
                                      }else{
                                        $titledetails = json_decode($row->activity_title);
                                       
                                        $English_title =  $titledetails[0]->english;
                                      
                                        $Arabic_title =  $titledetails[0]->arabic; 
                                      }
                                      
                                      if($row->discription == 'Array' || $row->discription == ''){
                                        $discription_eng =  '';
                                        $discription_arab =  '';
                                       
                                      }else{
                                        $discription_details = json_decode($row->discription);
                                        $discription_eng =  $discription_details[0]->english;
                                        $discription_arab =  $discription_details[0]->arabic;
                                        // $sub_total =  $checkindetails_price->HotelResult[0]->Rooms[0]->TotalFare;
                                        // $total=$price + $sub_total;
                                      }
                                      
                                  ?>
                                  	<tr>
                                    <td><?=$start_counter?></td>
									<td><?php if($language_active=='english'){
									            echo $English_title;
									           }
									           if($language_active=='arabic'){
									           echo $Arabic_title;
									   }?>
									           </td>
									<td><?php if($language_active=='english'){
									            echo $discription_eng;
									           }
									           if($language_active=='arabic'){
									               
									           echo $discription_arab;
									   }?>
									   </td>
									<td><?php
									$c=array('activity_category_id'=>$row->activity_category_id);
									$s=array('activity_category_name');
									$activity_row=get_row_by_id('activity_category', $c, $s);
								    echo $activity_row->activity_category_name ;?>
									   
									 </td> 
                                   
									<td><?php 
										$c2=array('activity_category_id'=>$row->activity_sub_category_id);
									$s2=array('activity_category_name');
									$activity_row2=get_row_by_id('activity_category', $c2, $s2);
								
								    echo $activity_row2->activity_category_name;
									?>
									   
									  </td>
									<td>
									    <?=$row->location?>
									    </td>
                  <td>
                                        <?php if (!empty($row->featured_image)): ?>
                                            <img src="<?=base_url()?><?=$feature_image?><?= $row->featured_image; ?>" width="100" height="100" alt="">
                                        <?php else: ?>
                                            <!-- Add an empty td tag -->
                                        <?php endif; ?>
                                    </td>
                                  <?php $mul = json_decode($row->multtiple_image, true);  ?>
                                <td >
                                    <?php
                                    if (is_array($mul)) {
                                        foreach ($mul as $image) { ?>
                                           <div class="image-container">
                                                <img src="<?=base_url()?><?=$multiple_image?><?= $image; ?>" width="50" height="50" alt="" style="display: inline-block; margin-right: 5px;">
                                        </div>
                                    <?php }
                                    } ?>
                                </td>


                  <td><?=$row->price?></td>
                  <td>
										<?php if($row->status == 1) { ?>
										<button type="button" class="btn btn-sm btn-success"><?=$this->lang->line('active'); ?></button>
										<?php } else { ?>
										<button type="button" class="btn btn-sm btn-danger"><?=$this->lang->line('inactive'); ?></button>
										<?php } ?>
									</td>
                  <?php if($admin['admin_type'] !='admin'){ 
                    if($admin['admin_type'] !=$restricted['actions'][0]){?>
									<td>
									    
									    <div class="dropdown">
                                            <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                              <?php echo $this->lang->line('actions'); ?>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                	<?php if($row->status == 1) { ?>
                                              <li><a class="dropdown-item" href="<?=site_url("ma_activity/status/".$row->activity_id."/1");?>"><?php echo $this->lang->line('deactivate'); ?></a></li>
                                              <?php } if($row->status == 0) {?>
                                              <li><a class="dropdown-item" href="<?=site_url("ma_activity/status/".$row->activity_id."/0");?>"><?php echo $this->lang->line('active'); ?></a></li>
                                              <?php }?>
                                              <!--<li><a class="dropdown-item" href="<?=site_url('ma_activity/drop')?>/<?=$row->activity_id?>"><?php echo $this->lang->line('drop'); ?></a></li>-->
                                              <li><a class="dropdown-item" href="<?=site_url('ma_activity/view_edit_activity')."/".$row->activity_id;?>"><?php echo $this->lang->line('edit'); ?></a></li>
                                             
                                            </ul>
                                          </div>
									 
									</td><?php }}?>
                            <?php    $start_counter++;   }
                                  }
                                      
							?>
   
    </tbody>
  </table>
  <div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
              </div>
              </div>
      </main>
    </div>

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

            url: "<?php echo site_url('ma_activity/search_list');?>",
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
    
// 		var siteUrl="<?=site_url()?>";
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