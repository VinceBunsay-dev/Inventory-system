<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

<?php 

	if(!canAccessRole()) {
		echo "<script>alert('Access Deneid!');window.open('index', '_self');</script>";
	}

	$roles = $model->displayRoles();
?>

	<title>Roles | <?php echo $customize['sys_name']; ?></title>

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
				<?php if(canAccessUser() || canAccessRole()): ?>
				<li class="show" style="margin-top: 0px;">
					<div class="accordion accordion-flush" id="accordionUser">
						<div class="accordion-item">
							<h2 class="accordion-header">
							<button class="accordion-button ps-3.5 py-1 show" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo" ><i class="fa fa-user me-2 pe-3" aria-hidden="true"></i>
							User Management
							</button>
							</h2>
						<div id="collapseTwo" class="accordion-collapse show" data-bs-parent="#accordionUser">
						<div class="accordion-body p-0">
							<?php if(canAccessUser()): ?>
							<div class="">
								<a href="users" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon"></span>
									<span class="ttr-label">User</span>
								</a>
							</div>
							<?php endif; ?>
							<?php if(canAccessRole()): ?>
							<div class="show">
								<a href="roles" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon-show"></span>
									<span class="ttr-label-show">Roles</span>
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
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
				<li class="" style="margin-top: 0px;">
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
							<button class="accordion-button ps-3.5 py-1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="true" aria-controls="collapseSettings" ><i class="fa fa-solid fa-gear me-2 pe-3" aria-hidden="true"></i>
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
	<div class="container-fluid">

		<!-- Header title -->
		<div class="float-left">
			<h2 class="title-head float-left">Roles</h2>
		</div>

		<!-- Add/Create role button -->
		<?php if(canCreateRole()): ?>
		<div>
			<button type="button" class="btn green radius-xl" style="float: right; background-color: #5ADA86;" data-toggle="modal" data-target="#insert-account"><i class="fa fa-plus"></i><span>&nbsp;&nbsp;ADD ROLE</span></button>
		</div><?php endif; ?>
		<br><br><br>
		

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">

						<!-- Insert new role record/forms -->
						<div id="insert-account" class="modal fade" role="dialog">
							<form class="edit-profile m-b30" method="POST" enctype="multipart/form-data">
								<div class="modal-dialog modal-md">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title">Add Roles Record</h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="form-group col-12" style="padding-bottom: 15px;">
													<div class="row">
														<div class="form-group col-12">
															<label class="col-form-label">Role Name</label>
															<input class="form-control" type="text" name="name" value="" placeholder="Enter role name" maxlength="20" required>
														</div>
														<div class="form-group col-12">
															<label class="col-form-label">Description</label>
															<textarea class="form-control" name="description" placeholder="Enter description" required></textarea>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="modal-footer">
											<input type="submit" class="btn green radius-xl outline" name="insert" value="Save Changes">
											<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</form>
						</div> <!-- Insert new role record/forms -->
					
						<div style="padding: 25px;"></div>

						<!-- Roles' records table -->
						<div class="table-responsive">
							<table id="table" class="table hover" style="width:100%">
								<thead>
									<tr>
										<th>Name</th>
										<th>Description</th>
										<th>Date Created</th>
										<?php if(canReadRole() && canUpdateRole() && canDeleteRole()): ?>
										<th class="col-sm-1 col-lg-2">Action</th>
										<?php elseif(canUpdateRole() || canDeleteRole()): ?>
										<th width="100">Action</th>
										<?php elseif(canReadRole()): ?>
										<th class="col-1">Action</th>
										<?php else: ?>
										<?php endif; ?>
									</tr>
								</thead>
								<tbody>

									<?php if(!empty($roles)): ?>
										<?php foreach ($roles as $row): ?>
											<?php $role_id = $row['id']; ?>
												<?php if($role_id != '1'): ?>

													<tr>
														<td><?php echo $row['name']; ?></td>
														<td><?php echo $row['description']; ?></td>
														<td><?php echo date('M. d, Y g:i A', strtotime($row['date_created'])); ?></td>

														<?php if(canReadRole() || canUpdateRole() || canDeleteRole()): ?> 
														<td>
															<center>
																<?php if(canReadRole()): ?>
																	<button id="<?php echo $role_id;?>" onclick="window.location.href='permission.php?id=<?php echo $role_id?>'" type="submit" name="view" class="btn green" style="width: 50px; height: 37px;">
																		<span data-toggle="tooltip">
																			<i class="ti-search" style="font-size: 12px;"></i>
																		</span>
																	</button>
																<?php endif; ?>
																<?php if(canUpdateRole()): ?>
																	<button data-toggle="modal" data-target="#update-<?php echo $role_id; ?>" class="btn blue" style="width: 50px; height: 37px;">
																		<span data-toggle="tooltip" title="Update">
																			<i class="ti-marker-alt" style="font-size: 12px;"></i>
																		</span>
																	</button>
																<?php endif; ?>
																<?php if(canDeleteRole()): ?>
																	<button data-toggle="modal" data-target="#delete-<?php echo $role_id; ?>" class="btn red" style="width: 50px; height: 37px;">
																		<span data-toggle="tooltip" title="Delete">
																			<i class="ti-archive" style="font-size: 12px;"></i>
																		</span>
																	</button>
																<?php endif; ?>
															</center>
														</td>
														<?php endif; ?>
													</tr>
																	
													<!-- Update role record modal/form -->
													<div id="update-<?php echo $role_id; ?>" class="modal fade" role="dialog">
														<form class="edit-profile m-b30" method="POST" enctype="multipart/form-data">
															<div class="modal-dialog modal-md">
																<div class="modal-content">
																	<div class="modal-header">
																		<h4 class="modal-title">Update Record</h4>
																		<button type="button" class="close" data-dismiss="modal">&times;</button>
																	</div>
																	<div class="modal-body">
																		<div class="row">
																			<input type="hidden" name="role_id" value="<?php echo $row['id']; ?>">
																			<div class="form-group col-12" style="padding-bottom: 15px;">
																				<div class="row">
																					<div class="form-group col-12">
																						<label class="col-form-label">Role Name</label>
																						<input class="form-control" type="text" name="role_name" value="<?php echo $row['name']; ?>" maxlength="20" required>
																					</div>
																					<div class="form-group col-12">
																						<label class="col-form-label">Description</label>
																						<textarea class="form-control" name="description" required><?php echo $row['description']; ?></textarea>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="modal-footer">
																		<input type="submit" class="btn green radius-xl outline" name="update" value="Save Changes">
																		<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
																	</div>
																</div>
															</div>
														</form>
													</div> <!-- Update role record modal/form -->

													<!-- Delete role record modal/form -->
													<div id="delete-<?php echo $role_id; ?>" class="modal fade" role="dialog">
														<form class="edit-profile m-b30" method="POST">
															<div class="modal-dialog modal-md">
																<div class="modal-content">
																	<div class="modal-header">
																		<h4 class="modal-title">Delete Record</h4>
																		<button type="button" class="close" data-dismiss="modal">&times;</button>
																	</div><input type="hidden" name="role_id" value="<?php echo $role_id; ?>">
																	<div class="modal-body">
																		<div class="row">
																			<input type="hidden" name="role_id" value="<?php echo $row['id']; ?>">
																			<div class="form-group col-12" style="padding-bottom: 15px;">
																				<div class="row">
																				<div class="form-group col-12">
																						<label class="col-form-label">Role Name</label>
																						<input class="form-control" type="text" name="name" value="<?php echo $row['name']; ?>" readonly>
																					</div>
																					<div class="form-group col-12">
																						<label class="col-form-label">Description</label>
																						<textarea class="form-control" name="description" readonly><?php echo $row['description']; ?></textarea>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="modal-footer">
																		<input type="submit" class="btn green radius-xl outline" name="delete" value="Delete" onClick="return confirm('Delete This Record?')">
																		<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
																	</div>
																</div>
															</div>
														</form>
													</div> <!-- Delete role record modal/form -->

												<?php endif; ?>
											<?php endforeach; ?>
										<?php endif; ?>

										<?php
											
											/* Insert new role record controller */
											if (isset($_POST['insert'])) {
												$name = $_POST['name'];
												$description = $_POST['description'];

												$model->insertRoles($name, $description);

												echo "<script>alert('Roles has been added!');window.open('roles', '_self')</script>";
											}

											/* Update role record controller */
											if (isset($_POST['update'])) {
												$id = $_POST['role_id'];
												$name = $_POST['role_name'];
												$description = $_POST['description'];

												$model->updateRole($name, $description, $id);

												echo "<script>alert('Role has been updated!');window.open('roles', '_self')</script>";
											}

											/* Delete role record controller */
											if (isset($_POST['delete'])) {
												$id = $_POST['role_id'];
												$model->deleteRole($id);	
												echo "<script>alert('Role has been deleted!');window.open('roles', '_self')</script>";
											}

										?>
								</tbody>
							</table>
						</div><br> <!-- Roles' records table -->
					</div> <!-- widget-inner -->
				</div> <!-- widget-box -->
			</div> <!-- col-lg-12 -->
		</div> <!-- row -->
	</div> <!-- container-fluid -->
</main> <!-- ttr-wrapper -->


	<!-- footer and scripts -->
<?php include('../includes/layouts/main-layouts/footer.php') ?>