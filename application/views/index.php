<div class="content-wrapper">
	<section class="content-header">
		<h1>
			Questionnaire <small>&nbsp;</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="javascript:;"><i class="fa fa-plane"></i> Visa Consultation</a></li>
			<li class="active"><a href="javascript:;">Questionnaire</a></li>
		</ol>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box">
					<div class="box-header with-border">
						<form id="filter-form" action="<?=site_url('questionnaire/filter')?>">
							<div class="row">
								<div class="col-md-2">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><i class="fa fa-filter" aria-hidden="true"></i></div>
											<select name="filter_visa" id="filter-visa" class="form-control selectfilter" data-title="Filter by visa type">
												<option value="" selected>All visa types</option>
												<?php if ( empty($visa_types) == false ) { ?>
												<?php foreach ( $visa_types as $row ) { ?>
												<option value="<?=$row->bv_id?>"><?=$row->bv_title?></option>
												<?php } } ?>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><i class="fa fa-filter" aria-hidden="true"></i></div>
											<select name="filter_type" id="filter-type" class="form-control selectfilter" data-live-search="true" data-title="Filter by consultation type">
												<option value="" selected>All consultation types</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><i class="fa fa-filter" aria-hidden="true"></i></div>
											<select name="filter_subtype" id="filter-subtype" class="form-control selectfilter" data-live-search="true" data-title="Filter by consultation subtype">
												<option value="" selected>All consultation subtypes</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><i class="fa fa-filter" aria-hidden="true"></i></div>
											<select name="filter_country" id="filter-country" class="form-control selectfilter" data-live-search="true" data-title="Filter by country">
												<option value="" selected>All countries</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><i class="fa fa-filter" aria-hidden="true"></i></div>
											<select name="filter_status" id="filter-status" class="form-control selectfilter"  data-title="Filter by marital status">
												<option value="" selected>All marital statuses</option>
												<option value="single">Single</option>
												<option value="married">Married</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-md-1">
									<div class="form-group pull-right">
										<a href="<?=site_url('questionnaire/add')?>" class="btn btn-primary" <?php /* ?> onclick="popup_add(true)" <?php */ ?>><i class="fa fa-plus-circle" aria-hidden="true">&nbsp;</i> Add New</a>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="box-body">
						<table id="filter-list" class="table table-bordered table-striped table-hover">
							<thead>
								<tr>
									<th>#</th>
									<th>Visa type</th>
									<th>Consultation type</th>
									<th>Consultation subtype</th>
									<th>Country</th>
									<th>Marital status</th>
									<th>Updated at</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
							<?php if ( empty($result) == false ) { ?>
							<?php foreach ( $result as $key => $row ) { $key++; $class = 'btn-danger'; $status = 'Inactive'; $value = 1; ?>
							<?php if ( $row->bq_status ) { $class = 'btn-success'; $status = 'Active'; $value = 0; } ?>
								<tr>
									<td><?=$key?></td>
									<td><?=visa_type($row->bq_bv_id)?></td>
									<td><?=consultation_type($row->bq_bc_id)?></td>
									<td><?=consultation_subtype($row->bq_bs_id)?></td>
									<td><?=country($row->bq_country)?></td>
									<td><?=str_replace('_', ' ', ucwords($row->bq_marital_status))?></td>
									<td><?=date('Y-m-d h:i A', strtotime($row->bq_updated_at))?></td>
									<td><button id="status-<?=$row->bq_id?>" class="btn btn-sm <?=$class?>" onclick="change_status('<?=base64_encode($row->bq_id)?>', '<?=$value?>')"><?=$status?></button></td>
									<td>
										<div class="btn-group">
											<button type="button" class="btn btn-sm btn-primary">Action</button>
											<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
												<span class="caret"></span><span class="sr-only">Toggle Dropdown</span>
											</button>
											<ul class="dropdown-menu" role="menu">
												<li>
													<a href="<?=site_url('questionnaire/edit/'.$row->bq_id)?>">Edit</a>
													<a href="<?=site_url('questionnaire_plus/lists/'.$row->bq_id)?>">Plus</a>
												</li>
											</ul>
										</div>
									</td>
								</tr>
							<?php } ?>
							<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
<div class="modal fade in" id="popup-add" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<form id="add-form" action="<?=site_url('questionnaire/add')?>" method="post">
				<div class="modal-header">
					<h4 class="modal-title">Add Questionnaire</h4>
				</div>
				<div class="modal-body"></div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary" name="submit">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade in" id="popup-edit" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<form id="edit-form" action="<?=site_url('questionnaire/edit')?>" method="post">
				<div class="modal-header">
					<h4 class="modal-title">Edit Questionnaire</h4>
				</div>
				<div class="modal-body"></div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary" name="submit">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade in" id="popup-add-qoq" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<form id="add-qoq-form" class="qoq" action="<?=site_url('questionnaire/qoq')?>" method="post">
				<div class="modal-header">
					<h4 class="modal-title"></h4>
				</div>
				<div class="modal-body"></div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" onclick="dismiss_modal('popup-add-qoq')">Cancel</button>
					<button type="submit" class="btn btn-primary" name="submit">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>