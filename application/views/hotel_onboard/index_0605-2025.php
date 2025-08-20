<?php $language_active=$this->session->flashdata('site_lang')?>
<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">	Hotel Onboarding</h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("hotel_onboard/add");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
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
                    <label>Hotel Name</label>
                      <input type="text" name="hname" class="form-control" placeholder="Hotel name" id="hname">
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
                                    <button class="submit-primary" type="submit"  onclick="return myfunction4()">Search</button>
                                </div>
                              </div>
                              <div class="col-md-2 col-12">
                         <label> </label><br>
                                <div class="form-group">
                             <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> Refresh</a>
                              </div>
                              </div>
							  <div id="hotel_bk">
              <div class="page-content">
              <table  class="table table-striped table-bordered" >
    <thead>
      <tr>
	  														<th>Sl.No.</th>
															<th>Hotel Name</th>
															<th>Image</th>
															<th>Address</th>
															<th>Longitude</th>
															<th>Latitude</th>
															<th>Created Date</th>
															<th>Status</th>
															<th>Action</th>
      </tr>
    </thead>
    <tbody>
        
         
	<?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															$hotel_name_arr=json_decode($row->hotel_onboarding_hotelname, true);
															$longitude_lattitude_arr=json_decode($row->hotel_onboarding_latitude_longitude,true);
															$address_arr=json_decode($row->hotel_onboarding_address,true);?>
															<tr>
															<td><?=$i;?></td>
															<td><?php 
                                                                $eng_hotel=$hotel_name_arr['english'];
                                                                $arab_hotel=$hotel_name_arr['arabic'] ;
                                                                if($language_active=='arabic'){
                                                                    echo $arab_hotel;
                                                                }
                                                                if($language_active=='english'){

                                                                }
                                                                 echo $eng_hotel.'<br>'.$arab_hotel ;?></td>
															<td><img src="<?=base_url()?>../b2c/dev/uploads/hotel_onboard/main/<?=$row->hotel_onboarding_image?>" width="50px" height="50px"></td>
															<td><?php echo $address_arr['english'];?><br><?php echo $address_arr['arabic'];?>
														</td>
															<td><?php echo $longitude_lattitude_arr['logitude'];?></td>
															<td><?php echo $longitude_lattitude_arr['latitude'];?></td>
															<td><?=$row->created_at ;?></td>
															
															<td><?php if($row->hotel_onboarding_status==1) { ?>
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
                                                                        	<?php if($row->hotel_onboarding_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("hotel_onboard/status/".$row->hotel_onboarding_id."/1");?>">Deactivate</a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("hotel_onboard/status/".$row->hotel_onboarding_id."/0");?>">Activate</a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('hotel_onboard/edit')?>/<?=$row->hotel_onboarding_id?>">Edit</a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('hotel_onboard/drop')?>/<?=$row->hotel_onboarding_id?>">Drop</a></li>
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
														</div>
              </div>
              </div>
      </main>
    </div>
	<script type="text/javascript">
    function myfunction4()
    {
        var bref=$("#hname").val();
		
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();

        $.ajax({

            url: "<?php echo site_url('hotel_onboard/search_list');?>",
            type: "POST",
            data: {hname: bref,from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ alert(response);
                $("#hotel_bk").html(response);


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

                    $("#activity_bk").html('');
                    //alert('hello');
                    $("#activity_bk").html(data);
                }
            });
        });
    }


</script>