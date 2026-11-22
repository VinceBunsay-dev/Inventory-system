<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

<?php
	if(!canAccessUser()) {
		echo "<script>alert('Access Deneid!');window.open('index', '_self');</script>";
	}
	$users = $model->displayUsers();
	$roles = $model->displayRoles();
?>

	<title>User Management | <?php echo $customize['sys_name']; ?></title>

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
				<li class="" style="margin-top: 0px;">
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
							<div class="show">
								<a href="users" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon-show"></span>
									<span class="ttr-label-show">User</span>
								</a>
							</div>
							<?php endif; ?>
							<?php if(canAccessRole()): ?>
							<div class="">
								<a href="roles" class="ttr-material-button mx-0 my-0">
									<span class="ttr-icon"></span>
									<span class="ttr-label">Roles</span>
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
	<div class="container-fluid">

		<!-- Header title -->
		<div class="float-left">
			<h2 class="title-head float-left">User</h2>
		</div>
		<div>
			<button type="button" class="btn green radius-xl" style="float: right; background-color: #5ADA86;" data-toggle="modal" data-target="#insert-account"><i class="fa fa-plus"></i><span>&nbsp;&nbsp;ADD USER</span></button>
		</div><br><br><br> <!-- Header title -->

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">

						<!-- Insert new user record modal/form -->
						<div id="insert-account" class="modal fade" role="dialog">
							<form class="edit-profile m-b30" method="POST" enctype="multipart/form-data">
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title">Add User Record</h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="form-group col-12" style="padding-bottom: 15px;">
													<div class="row">
														<div class="form-group col-8">
															<label class="col-form-label">Username</label>
															<input class="form-control" type="text" name="username" value="" placeholder="Enter username" maxlength="20" required>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Role</label>
															<select class="form-control" name="user_role" required>
															<option value="" selected disabled hidden>-- Select role --</option>

																<?php if (!empty($roles = $model->displayRoles())): ?>
																	<?php foreach ($roles as $role_row): ?>
																		<?php if($role_row['id'] != '1'): ?>
																		<option value="<?php echo $role_row['id']; ?>"><?php echo $role_row['name']; ?></option>
																		<?php endif; ?>
																	<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</div>
														<div class="form-group col-8">
															<label class="col-form-label">Password</label>
															<input class="form-control" type="password" name="password" value="" placeholder="Enter password" maxlength="50" required>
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
						</div> <!-- Insert new user record modal/form -->

						<div style="padding: 25px;"></div>
						<div class="table-responsive">
							<table id="table" class="table hover" style="width:100%">
								<thead>
									<tr>
										<th>Username</th>
										<th>Role</th>
										<th>Date Created</th>
										<th width="150">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($users)): ?>
										<?php foreach ($users as $row): ?>
											<?php $account_id = $row['id']; ?>
											<?php $role_id = $row['role_id']; ?>
											<?php if($role_id != '1' || $session_role == '1'):?>

												<tr>
													<td><?php echo $row['username']; ?></button></td>
													<td><!--<span style="background-color: #5ADA86; padding: 5px; border-radius: 10px; color: white;">--><?php echo $row['role_name']; ?></span></td>
													
													<td><?php echo date('M. d, Y g:i A', strtotime($row['date_created'])); ?></td>
													<td>
														<center>
															<button id="<?php echo $par_id;?>" onclick="window.location.href='user-view.php?id=<?php echo $account_id; ?>'" type="submit" name="view" class="btn green" style="width: 50px; height: 37px;">
																<span data-toggle="tooltip" title="View">
																	<i class="ti-search" style="font-size: 12px;"></i>
																</span>
															</button>
															<?php if ($role_id != '1'): ?>
																<button data-toggle="modal" data-target="#update-<?php echo $account_id; ?>" class="btn blue" style="width: 50px; height: 37px;">
																	<span data-toggle="tooltip" title="Update">
																		<i class="ti-marker-alt" style="font-size: 12px;"></i>
																	</span>
																</button>
															<?php endif; ?>
															<?php if ($role_id != '1'): ?>
																<button data-toggle="modal" data-target="#delete-<?php echo $account_id; ?>" class="btn red" style="width: 50px; height: 37px;">
																	<span data-toggle="tooltip" title="Delete">
																		<i class="ti-archive" style="font-size: 12px;"></i>
																	</span>
																</button>
															<?php endif; ?>
														</center>
													</td>
												</tr>

												<!-- update modal -->
												<div id="update-<?php echo $account_id; ?>" class="modal fade" role="dialog">
													<form class="edit-profile m-b30" method="POST" enctype="multipart/form-data">
														<div class="modal-dialog modal-lg">
															<div class="modal-content">
																<div class="modal-header">
																	<h4 class="modal-title">Update Record</h4>
																	<button type="button" class="close" data-dismiss="modal">&times;</button>
																</div>
																<div class="modal-body">
																	<div class="row">
																		<input type="hidden" name="user_id" value="<?php echo $account_id; ?>">
																		<input type="hidden" name="role_id" value="<?php echo $role_id; ?>">
																		<div class="form-group col-12" style="padding-bottom: 15px;">
																			<div class="row">
																				<div class="form-group col-4">
																					<label class="col-form-label">Username</label>
																					<input class="form-control" type="text" name="username" value="<?php echo $row['username']; ?>" maxlength="20" required>
																				</div>
																				<div class="form-group col-4">
																					<label class="col-form-label">Password</label>
																					<input class="form-control" type="password" name="password" value="<?php echo $row['password']; ?>" maxlength="50" required>
																				</div>
																				<div class="form-group col-4">
																					<label class="col-form-label">User Role</label>
																					<select class="form-control" name="user_role" required>
																						<?php if (!empty($roles)): ?>
																							<?php foreach ($roles as $role): ?>
																								<?php if($role['id'] != '1'): ?>

																									<option value="<?php echo $role['id']; ?>" <?php if ($row['role_id'] == $role['id']) { echo 'selected'; } ?>><?php echo $role['name']; ?></option>

																								<?php endif; ?>
																							<?php endforeach; ?>
																						<?php endif; ?>
																					</select>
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
												</div> <!-- update modal -->

												<!-- delete modal -->
												<div id="delete-<?php echo $account_id; ?>" class="modal fade" role="dialog">
													<form class="edit-profile m-b30" method="POST" enctype="multipart/form-data">
														<div class="modal-dialog modal-md">
															<div class="modal-content">
																<div class="modal-header">
																	<h4 class="modal-title">Delete Record</h4>
																	<button type="button" class="close" data-dismiss="modal">&times;</button>
																</div>
																<div class="modal-body">
																	<div class="row">
																		<input type="hidden" name="user_id" value="<?php echo $account_id; ?>">
																		<div class="form-group col-12" style="padding-bottom: 15px;">
																			<div class="row">
																				<div class="form-group col-12">
																					<label class="col-form-label">Username</label>
																					<input class="form-control" type="text" name="username" value="<?php echo $row['username']; ?>" readonly>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="modal-footer">
																	<input type="submit" class="btn green radius-xl outline" name="delete" value="Delete" onClick="return confirm('Archive This Record?')">
																	<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
																</div>
															</div>
														</div>
													</form>
												</div> <!-- delete modal end -->

											<?php endif; ?>
										<?php endforeach; ?>
									<?php endif; ?>

									<?php

										// Insert new user record controller
										if (isset($_POST['insert'])) {
											$username = $_POST['username'];
											$password = $_POST['password'];
											$user_role = $_POST['user_role'];

											$model->insertUser($user_role, $username, $password);

											echo "<script>alert('User has been added!');window.open('users', '_self')</script>";
										}

										// Update user record controller
										if (isset($_POST['update'])) {
											$user_id = $_POST['user_id'];
											$username = $_POST['username'];
											$password = $_POST['password'];
											$user_role = $_POST['user_role'];

											$model->updateUser($user_role, $username, $password, $user_id);

											echo "<script>alert('User has been updated!');window.open('users', '_self')</script>";
										}

										// Delete user record controller
										if (isset($_POST['delete'])) {
											$user_id = $_POST['user_id'];
											$model->deleteUser($user_id);	
											echo "<script>alert('User has been deleted!');window.open('user-management', '_self')</script>";
										}
									?>
								</tbody>
							</table>
						</div><br>
					</div> <!-- widget-inner -->
				</div> <!-- widget-box -->
			</div> <!-- col-lg-12 -->
		</div> <!-- row -->
	</div> <!-- container-fluid -->
</main> <!-- ttr-wrapper -->

	<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/footer.php') ?>