<style type="text/css">
  #main_scrl {
    height:100%;
 }
 #scrl_list {
    overflow-x:scroll;
    overflow-y:scroll;
    height:700px;
    width:100%;
    overflow:none;
 }
 .form-control-sm { padding: .25rem .5rem; line-height: 1.5; }
 .success { color: green; font-size: 19px; font-weight: 400; }
 .failure { color: red; font-size: 19px; font-weight: 400; }
 .warning { color: orange; font-size: 19px; font-weight: 400; }
 .box-title { font-size: 20px; padding-top: 5px }
 .pagination { margin: 0 }
 .btn-group { width: 80px; }
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="nav-tabs-custom"></div>
					
					
					<div class="box-body">
						<div class="box box-primary">
						<div class="tab-content">
						<div class="box-header with-border">
							<h3 class="box-title">
								Vacation Packages
								
							</h3>
						</div>
						    <br>
							    &ensp;&ensp;<a href="<?php echo site_url("holiday_package/AddvacationPackages");?>"><button type="button" class="btn btn-primary"><i class="fa fa-plus">Add Packages</i></button></a>
								    
								<!-- pull-right -->
								<div class="clearfix"></div>
								<br>
								
								</div>
								<!-- col-12 -->
								<div class="box-body">
									<div id="main_scrl">
											<div id="scrl_list">
											
												<table class="table table-bordered table-striped" id="example3">
													<thead>
														<tr>
															<th>Sl.No.</th>
															<th>Package Title</th>															
															<th>Image</th>															
															<th>Status</th>															
															<th>Action</th>
															
														</tr>
													</thead>
													<tbody>
													<?php
															$i=1;
															if($packList->num_rows()>0){
															foreach($packList->result() as $row){
																$images=explode(",",$row->image);
																?>
															<tr>
														<td><?=$i?></td>
														<td><?=$row->vp_title?></td>
														<td><img src="<?=$path; ?>uploads/holiday/<?=$images[0]?>" height="100px" width="100px"></td>
														<td><?php if($row->vp_status==1) { ?>
																<button class="btn btn-sm btn-success">Active</button>
																<?php }else { ?>
																<button class="btn btn-sm btn-danger">Inactive</button>
																<?php } ?>
															</td>
															<td>
																<div class="btn-group">
																	<button type="button" class="btn btn-sm btn-primary">Action</button>
																	<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
																	<span class="caret"></span>
																	<span class="sr-only">Toggle Dropdown</span>
																	</button>
																	<ul class="dropdown-menu" role="menu">
																		<li>
																			<?php if($row->vp_status==1) { ?>
																			<a href="<?php echo site_url('holiday_package/deactivatePackages/')."/".$row->vp_id;?>">Deactivate</a>
																			<?php } else { ?>
																			<a href="<?php echo site_url('holiday_package/activatePackages/')."/".$row->vp_id;?>">Activate</a>
																			<?php } ?>
																		</li>
																		<li>
																			<a href="<?php echo site_url('holiday_package/EditVacationPackages/')."/".$row->vp_id;?>">Edit</a>
																		</li>
																	</ul>
																</div>
															</td>
														
															</tr>
															<?php $i++; } } ?>
													</tbody>
												</table>
											</div>
										<!-- scrl-list -->
									</div>
									<!-- main-scrl -->
								</div>
								<!-- box-body -->
							</div>
							<!-- box-primary -->
						</div>
						<!-- box-body -->
					</form>
        
      	<!-- /.tab-content -->
      </div>
    	<!-- /.col -->
    
  </section>
</div>

       