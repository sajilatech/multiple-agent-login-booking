<link rel="stylesheet" href="<?php echo base_url();?>plugins/datepicker/datepicker3.css">
<link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
<main class="col-10 ">
          <div class="page-body">
    <div class="top-filter">
                <div class="row">
                  <div class="col-lg-3 col-md-3 col-12">
                    <label>Package Title</label>
                       <select name="title" class="selectbox" id="title">
                                      <option value="0">----Select---</option>
                                      <?php if(!empty($pack_title)){
                                      foreach($pack_title as $pack_title){  $pack_arr=json_decode($pack_title->title, true);?>
                                           <option value="<?=$pack_arr['english']?>"><?=$pack_arr['english']?></option>
                                     <?php }
                                      }?>

                                    </select>
					</div>
                    
                   
					 <div class="col-lg-3 col-md-3 col-12">
                         <label>From</label>
                         <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="From" >

					</div>
					 <div class="col-lg-3 col-md-3 col-12">
                         <label>To</label>
                         <input type="text" name="tdate" class="form-control datepicker" placeholder="To" id="datepick1">
							

					</div>
                    <div class="col-lg-2 col-md-2 col-12">
                         <label> </label><br>
                                <div class="form-group">
                                    <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return myfunction4()">Search</button>
                                </div>
                              </div>
                              <div class="col-md-2 col-12">
                         <label> </label><br>
                                <div class="form-group">
                             <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> Refresh</a>
                              </div>
                              </div>
              <div class="page-head">
        <h2 class="float-start">	Holiday Packages</h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("holiday_package/addPackage");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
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
             
              <div class="page-content"  id="pkl">
                                <table id="data-tables" class="table table-striped table-bordered" >
                                        <thead>
                                          <tr>
                                    	  <th>Sl.No.</th>
                                    															<th>Package Title</th>
                                    																<th>Package Type</th>
                                    															<th>Package Duration</th>
                                    															<th>Package Price</th>
                                    															<th>Package Image</th>
                                    															
                                    															<th>Status</th>
                                    															<th>Action</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                            
                                             
                                    	<?php
															$i=1;
													foreach( $packList as $row){
                                                            $titleArr = json_decode($row->title, true);
                                                            $eng_title = $titleArr['english'];
                                                            $arab_title = $titleArr['arabic'];
                                                          
                                                            ?>
															<tr>
															<td><?=$i;?></td>
															<td>
                                                            <?php   if($language_active=='english'){
                                                                          echo $eng_title;
                                                                                               
                                                                      }else{  
                            
                                                                        echo $arab_title ;
                                                                      } ?>
                                                                
                                                              </td>
                                                                  
                                                                  <td>  <?php foreach($pack_type as $mod) {
                                                                        if($row->pack_type==$mod['id']){ echo $mod['type']; } } ?>
                                                                        </td>
                                                                  
															<td><?=$row->day_duration?><?="D"?><?=$row->night_duration?><?="N"?></td>
															<td><?=$row->package_price;?></td>
															
																<td>
																    <img src="<?=base_url()?>../b2c/dev/uploads/holiday/featured/small/<?=$row->featured_image;?>" width="50px;" height="50px;"></td>
															
															<td><?php if($row->package_status==1) { ?>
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
                                                                        	<?php if($row->package_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("holiday_package/inactive/".$row->id."/0");?>">Deactivate</a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("holiday_package/active/".$row->id."/1");?>">Activate</a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('holiday_package/editPackage')?>/<?=$row->id?>">Edit</a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this package?')" href="<?=site_url('holiday_package/drop')?>/<?=$row->id?>">Drop</a></li>
                                                                      <!-- Add more actions as needed -->
                                                                    </ul>
                                                                  </div>
															</td>
															</tr>
															<?php $i++;}?>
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

                   
                    $("#pkl").html(data);
                }
            });
        });
    }

    function myfunction4()
    {
        var title=$("#title").val();
     
	
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
       


        $.ajax({

            url: "<?php echo site_url('holiday_package/search_packages');?>",
            type: "POST",
            data: {title: title,from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ 
                $("#pkl").html(response);


            }
            
        });
    }
    
    </script>