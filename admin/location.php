
<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

<?php 
	if(!canAccessLocation()) {
		echo "<script>alert('Access Deneid!');window.open('index', '_self');</script>";
	}

	$locationDetails = $model->getLocationWithCounts();
?>

<title>Location | <?php echo $customize['sys_name']; ?></title>

</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar" style="background-color: #F3F3F3;">

<!-- main header -->
<?php include('../includes/layouts/main-layouts/ttr-header.php') ?>

		<nav class="ttr-sidebar-navi">
			<ul>
				<li style="padding-left: 20px; padding-top: 5px; padding-bottom: 5px; margin-top: 0px; margin-bottom: 0px;">
					<span class="ttr-label" style="color: #D5D6D8; font-weight: 500;">Main Navigation</span>
				</li>
				<li class="" style="margin-top: 0px;">
					<a href="index" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-home" aria-hidden="true"></i></span>
						<span class="ttr-label">Dashboard</span>
					</a>
				</li>
				<?php if(canAccessInventory()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="inventory" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-database" aria-hidden="true"></i></span>
						<span class="ttr-label">Inventory</span>
					</a>
				</li>
				<?php endif ?>
				<?php if(canAccessAssignment()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="inventory-assignment" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-file-text" aria-hidden="true"></i></span>
						<span class="ttr-label">Assignment</span>
					</a>
				</li>
				<?php endif ?>
				<?php if(canAccessEndUser()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="end-user" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-address-book" aria-hidden="true"></i></span>
						<span class="ttr-label">End Users</span>
					</a>
				</li>
				<?php endif; ?>
				
				<?php if(canAccessCategory()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="category" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-cubes" aria-hidden="true"></i></span>
						<span class="ttr-label">Categories</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessArticle()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="article" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-cube" aria-hidden="true"></i></span>
						<span class="ttr-label">Article</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessLocation()): ?>
				<li class="show" style="margin-top: 0px;">
					<a href="location" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
						<span class="ttr-label">Location</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessReport()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="report.php" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-bar-chart" aria-hidden="true"></i></span>
						<span class="ttr-label">Report</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessGeneralContent() || canAccessComponents() || canAccessActivityLog() || canAccessArchives()): ?>
				<li style="padding-left: 20px; padding-top: 40px; padding-bottom: 5px; margin-top: 0px; margin-bottom: 0px;">
					<span class="ttr-label" style="color: #D5D6D8; font-weight: 500;">Admin Settings</span>
				</li>
				<?php if(canAccessGeneralContent() || canAccessComponents()): ?>
				<li class="" style="margin-top: 0px;">
					<div class="accordion accordion-flush" id="accordionSettings">
						<div class="accordion-item">
							<h2 class="accordion-header">
							<button class="accordion-button ps-3.5 py-1 collapsed" style="text-color: #FFFFFF; color: #FFFFFF;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="true" aria-controls="collapseSettings" ><i class="fa fa-solid fa-gear me-2 pe-3" aria-hidden="true"></i>
							Settings
							</button>
							</h2>
						<div id="collapseSettings" class="accordion-collapse collapse" data-bs-parent="#accordionSettings">
						<div class="accordion-body p-0">
							<?php if(canAccessGeneralContent()): ?>
							<div class="">
								<a href="system-content" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon"></span>
									<span class="ttr-label">General Content</span>
								</a>
							</div>
							<?php endif; ?>
							<?php if(canAccessComponents()): ?>
							<div class="">
								<a href="customize" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon"></span>
									<span class="ttr-label">Components</span>
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
				</li>
				<?php endif; ?>
				<?php if(canAccessActivityLog()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="history" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-history" aria-hidden="true"></i></span>
						<span class="ttr-label">Activity Logs</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessArchives()): ?>
				<li class="" style="margin-top: 0px;">
					<a href="archive-inventory" class="ttr-material-button">
						<span class="ttr-icon"><i class="ti-archive" aria-hidden="true"></i></span>
						<span class="ttr-label">Archives</span>
					</a>
				</li>
				<?php endif; ?>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
</div>
<main class="ttr-wrapper" style="background-color: #F3F3F3;">
	<div class="container-fluid" style="margin-right: 50%;">

		<div clas="ttr-header">
			<div class="float-left">
				<h2 class="title-head float-left">Location<span> </span></h2>
			</div>
			
			<!-- Add location button -->
			<?php if(canCreateLocation()): ?>
				<button type="button" class="btn green radius-xl" style="float: right; background-color: #5ADA86;" data-toggle="modal" data-target="#insert-location"><i class="fa fa-plus"></i>
					<span class="d-none d-md-inline">&nbsp;&nbsp;ADD LOCATION</span>
				</button><!-- Add location button -->
			<?php endif; ?><br><br><br>
		</div>

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">
						
						<!-- Insert location record modal -->
						<div id="insert-location" class="modal fade" role="dialog">
							<form class="insert-location m-b30" method="POST" enctype="multipart/form-data">
								<div class="modal-dialog modal-md">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title">&nbsp;Add Location Record</h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="form-group col-12" style="padding-bottom: 15px;">
													<div class="row">
														<div class="form-group col-12">
															<label class="col-form-label">Location Name</label>
															<input class="form-control" type="text" name="location_name" value="" maxlength="30" placeholder="Enter location name" required>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="modal-footer">
											<input type="submit" class="btn green radius-xl outline" name="insert-location" value="Save Changes">
											<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</form>
						</div> <!-- Insert location record modal -->

						<!-- Location table -->
						<div class="table-responsive">
							<table id="table" class="table hover" style="width:100%">
								<thead>
									<tr>
										<th class="col-1">#</th>
										<th>Location Name</th>
										<th class="col-2">Inventory Count</th>
										<?php if(canReadLocation() && canUpdateLocation() && canDeleteLocation()): ?>
										<th class="col-sm-1 col-lg-2 text-center">Action</th>
										<?php elseif(canUpdateLocation() || canDeleteLocation()): ?>
										<th class="text-center" width="100">Action</th>
										<?php elseif(canReadLocation()): ?>
										<th class="col-1 text-center">Action</th>
										<?php endif; ?>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($locationDetails)): ?>
										<?php foreach ($locationDetails as $key => $location): ?>
										<?php $location_id = $location['location_id']; ?>
										<tr>
											<td><?php echo $key + 1 ?></td>
											<td><?php echo $location['location_name']; ?></td>
											<td><?php echo $location['inventory_count']; ?></td>

											<?php if(canReadLocation() || canUpdateLocation() || canDeleteLocation()): ?>
											<td>
												<center>
													<?php if(canReadLocation()): ?>
													<button class="btn green" id="<?php echo $location_id;?>" onclick="window.location.href='location-view.php?id=<?php echo $location_id;?>'" type="submit" name="view"  style="width: 50px; height: 37px;">
														<span data-toggle="tooltip">
															<i class="ti-search" style="font-size: 12px;"></i>
														</span>
													</button>
													<?php endif; ?>
													<?php if(canUpdateLocation()): ?>
													<button class="btn blue" data-toggle="modal" data-target="#update-<?php echo $location_id; ?>"  style="width: 50px; height: 37px;">
														<span data-toggle="tooltip" title="Update">
															<i class="ti-marker-alt" style="font-size: 12px;"></i>
														</span>
													</button>
													<?php endif; ?>
													<?php if(canDeleteLocation()): ?>
													<button class="btn red" data-toggle="modal" data-target="#delete-<?php echo $location_id; ?>" style="width: 50px; height: 37px;">
														<span data-toggle="tooltip" title="Delete">
															<i class="ti-archive" style="font-size: 12px;"></i>
														</span>
													</button>
													<?php endif; ?>
												</center>
											</td>
											<?php endif; ?>
										</tr>
										
										<!-- Update location record modal -->
										<div id="update-<?php echo $location_id; ?>" class="modal fade" role="dialog">
											<form class="update-location m-b30" method="POST" enctype="multipart/form-data">
												<div class="modal-dialog modal-md">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title">Update Location Record</h4>
															<button type="button" class="close" data-dismiss="modal">&times;</button>
														</div>
														<div class="modal-body">
															<div class="row">
																<input type="hidden" name="location_id" value="<?php echo $location_id ?>">
																<div class="form-group col-12" style="padding-bottom: 15px;">
																	<div class="row">
																		<div class="form-group col-12">
																			<label class="col-form-label">Location Name</label>
																			<input class="form-control" type="text" name="location_name" value="<?php echo $location['location_name']; ?>" maxlength="30" required>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<input type="submit" class="btn green radius-xl outline" name="update-location" value="Save Changes">
															<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
														</div>
													</div>
												</div>
											</form>
										</div> <!-- Update location record modal -->

										<!-- Delete location record modal -->
										<div id="delete-<?php echo $location_id; ?>" class="modal fade" role="dialog">
											<form class="delete-location m-b30" method="POST">
												<div class="modal-dialog modal-md">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title">Delete Record</h4>
															<button type="button" class="close" data-dismiss="modal">&times;</button>
														</div><input type="hidden" name="location_id" value="<?php echo $location_id; ?>">
														<div class="modal-body">
															<div class="row">
																<input type="hidden" name="location_id" value="<?php echo $location_id; ?>">
																<div class="form-group col-12" style="padding-bottom: 15px;">
																	<div class="row">
																		<div class="form-group col-12">
																			<label class="col-form-label">Location Name</label>
																			<input class="form-control" type="text" name="location_name" value="<?php echo $location['location_name']; ?>" readonly>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="modal-footer">
															<input type="submit" class="btn green radius-xl outline" name="delete-location" value="Delete" onClick="return confirm('Delete This Record?')">
															<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
														</div>
													</div>
												</div>
											</form>
										</div> <!-- Delete location record modal -->

										<?php endforeach; ?>
									<?php endif; ?>
								</tbody>
							</table>
						</div> <!-- Location table -->

						<?php
						
							/* Insert location record controller */							
							if (isset($_POST['insert-location'])) {
								$location_name = $_POST['location_name'];

								$model->insertLocation($location_name);
								echo "<script>alert('Location has been added!');window.open('location', '_self')</script>";
							} 
					

							/* Update location record controller */								
							if (isset($_POST['update-location'])) {
								$location_id = $_POST['location_id'];
								$location_name = $_POST['location_name'];

								$old_values = $model->getLocationDetailsById($location_id);

								$updateLocation = $model->updateLocation($location_name, $location_id);
								$logUpdate = $model->logLocationUpdateTransaction($old_values, $newValues);
								
								echo "<script>alert('Location has been updated!');window.open('location', '_self')</script>";
							}

							/* Delete location record controller */						
							if (isset($_POST['delete-location'])) {
								$location_id = $_POST['location_id'];

								$model->deleteLocation($location_id);
								echo "<script>alert('Location record has been deleted!');window.open('location', '_self')</script>";
							}

						?>
					</div> <!-- widget-inner -->
				</div> <!-- widget-box -->
			</div> <!-- col-lg-12 -->
		</div> <!-- row -->
	</div> <!-- container-fluid -->
</main> <!-- ttr-wrapper -->

<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/footer.php') ?>