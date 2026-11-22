<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

<?php
	if(!canAccessEndUser()) {
		echo "<script>alert('Access Deneid!');window.open('index', '_self');</script>";
	}

	$endUsers = $model->getEndUser();
	$designations = $model->getDesignation();

?>

	<title>End User | <?php echo $customize['sys_name']; ?></title>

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
				<li class="show" style="margin-top: 0px;">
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

		<div clas="ttr-header">
			<!-- Title header -->
			<div class="float-left">
				<h2 class="title-head float-left">End Users<span> </span></h2>
			</div> <!-- Title header -->

			<?php if(canCreateEndUser()): ?>
			<button type="button" class="btn green radius-xl" style="float: right; background-color: #5ADA86;" data-toggle="modal" data-target="#create-endUser"><i class="fa fa-plus"></i><span class="d-none d-md-inline">&nbsp;&nbsp;ADD END USER</span></button>
			<?php endif ?> <br><br><br>
		</div>

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">

						<!-- Create New End user modal/forms -->
						<div id="create-endUser" class="modal fade" role="dialog">
							<form class="create-endUser m-b30" method="POST" enctype="multipart/form-data">
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title">&nbsp;Add End user Record</h4>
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
															<label class="col-form-label">Designation</label>
															<select class="form-control" name="designation" required>
																<option value="" selected disabled hidden>-- Select designation --</option>
																<?php if(!empty($designations)):  ?>
																	<?php foreach ($designations as $add_designation):  ?>
																			
																	<option value="<?php echo $add_designation['id']; ?>"><?php echo $add_designation['designation_name']; ?></option>

																	<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">First name</label>
															<input class="form-control" type="text" name="firstName" value="" placeholder="Enter firstname" maxlength="35" required>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Middle name</label>
															<input class="form-control" type="text" name="middleName" value="" placeholder="Enter middlename" maxlength="35" required>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Last name</label>
															<input class="form-control" type="text" name="lastName" value="" placeholder="Enter lastname" maxlength="35" required>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Birthday</label>
															<input class="form-control" type="date" name="birthday" value="" required max="<?php echo date('Y-m-d'); ?>" >
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Password</label>
															<input class="form-control" type="text" name="password" value="1234" readonly>
														</div>
														<div class="form-group col-4">
															<label class="col-form-label">Sex</label>
															<select name="sex" id="sex">
																<option value="" selected hidden>-- Select sex --</option>
																<option value="Male">Male</option>
																<option value="Female">Female</option>
															</select>
														</div>
														<div class="form-group col-6">
															<label class="col-form-label">Email</label>
															<input class="form-control" type="text" name="email" value="" placeholder="Enter email address" maxlength="50" required>
														</div>
														<div class="form-group col-6">
															<label class="col-form-label">Contact</label>
															<input class="form-control" type="tel" name="contact" placeholder="0912-34-5678" name="contact" value="" size="11" maxlength="11" placeholder="Enter contact number" required>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="modal-footer">
											<input type="submit" class="btn green radius-xl outline" name="create-endUser" value="Save">
											<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</form>
						</div> <!-- Create New End user modal/form -->

						<!-- End User table -->
						<div style="padding: 25px;"></div>
						<div class="table-responsive">
							<table id="table" class="table hover" style="width:100%">
								<thead>
									<tr>
										<th width="50">#</th>
										<th>Name of Accountable Officer</th>
										<th class="col-2">Designation</th>
										<th class="col-3">Date Registered</th>
										<?php if(canUpdateEndUser() && canDeleteEndUser()): ?>
										<th class="text-center" width="150">Action</th>
										<?php elseif(canUpdateEndUser() || canDeleteEndUser()): ?>
										<th class="text-center col-1">Action</th>
										<?php endif; ?>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($endUsers)): ?>
										<?php foreach ($endUsers as $key => $endUser): ?>
											<?php $endUser_id = $endUser['id']; ?>
										
											<tr>
												<td width="50"><?php echo $key + 1; ?></td>
												<td><?php echo $endUser['username']; ?></td>
												<td><?php echo $endUser['designation_name']; ?></td>
												<td><?php echo date('F d, Y', strtotime($endUser['date_registered'])); ?></td>
												<?php if(canUpdateEndUser() || canDeleteEndUser()): ?>
												<td class="text-center">
													<center>
														<?php if(canReadEndUser()): ?>
														<button class="btn green" onclick="window.location.href='end-user-view.php?id=<?php echo $endUser_id;?>'" type="submit" name="view"  style="width: 50px; height: 37px;">
															<span data-toggle="tooltip">
																<i class="ti-search" style="font-size: 12px;"></i>
															</span>
														</button>
														<?php endif; ?>
														<?php if(canUpdateEndUser()): ?>
														<button data-toggle="modal" data-target="#update-endUser-<?php echo $endUser_id; ?>" class="btn blue" style="width: 50px; height: 37px;">
															<span data-toggle="tooltip" title="Update">
																<i class="ti-marker-alt" style="font-size: 12px;"></i>
															</span>
														</button>
														<?php endif; ?>
														<?php if(canDeleteEndUser()): ?>
														<button data-toggle="modal" data-target="#delete-endUser-<?php echo $endUser_id; ?>" class="btn red" style="width: 50px; height: 37px;">
															<span data-toggle="tooltip" title="Delete">
																<i class="ti-archive" style="font-size: 12px;"></i>
															</span>
														</button>
														<?php endif; ?>
													</center>
												</td>
												<?php endif; ?>
											</tr>

											<!-- Update End user modal/form -->
											<div id="update-endUser-<?php echo $endUser_id; ?>" class="modal fade" role="dialog">
												<form class="update-endUser m-b30" method="POST" enctype="multipart/form-data">
													<div class="modal-dialog modal-lg">
														<div class="modal-content">
															<div class="modal-header">
																<h4 class="modal-title">&nbsp;Update Record</h4>
																<button type="button" class="close" data-dismiss="modal">&times;</button>
															</div>
															<div class="modal-body">
																<div class="row">
																	<input type="hidden" name="endUser_id" value="<?php echo $endUser_id; ?>">
																	<div class="form-group col-12" style="padding-bottom: 15px;">
																		<div class="row">
																			<div class="form-group col-8">
																				<label class="col-form-label">Username</label>
																				<input class="form-control" type="text" name="username" value="<?php echo $endUser['username']; ?>" maxlength="20" required>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Designation</label>
																				<select class="form-control" name="designation" required>
																					<?php if (!empty($designations)): ?>
																						<?php foreach ($designations as $update_designation): ?>
																							<option value="<?php echo $update_designation['id']; ?>" <?php if ($endUser['designation_id'] == $update_designation['id']) { echo 'selected'; } ?>>
																								<?php echo $update_designation['designation_name']; ?>
																							</option>
																						<?php endforeach; ?>
																					<?php endif; ?>
																				</select>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">First name</label>
																				<input class="form-control" type="text" name="firstName" value="<?php echo $endUser['first_name']; ?>" maxlength="15" required>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Middle name</label>
																				<input class="form-control" type="text" name="middleName" value="<?php echo $endUser['middle_name']; ?>" maxlength="35" required>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Last name</label>
																				<input class="form-control" type="text" name="lastName" value="<?php echo $endUser['last_name']; ?>" maxlength="35" required>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Birthday</label>
																				<input class="form-control" type="date" name="birthday" value="<?php echo $endUser['birthday']; ?>" required max="<?php echo date('Y-m-d'); ?>">
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Password</label>
																				<input class="form-control" type="password" name="password" value="<?php echo $endUser['password']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Sex</label>
																				<select name="sex" id="sex" class="form-control">
																					<option value="male" <?php if ($endUser['sex'] == 'male') echo 'selected'; ?>>Male</option>
																					<option value="female" <?php if ($endUser['sex'] == 'female') echo 'selected'; ?>>Female</option>
																				</select>
																			</div>
																			<div class="form-group col-6">
																				<label class="col-form-label">Email</label>
																				<input class="form-control" type="text" name="email" value="<?php echo $endUser['email']; ?>" maxlength="50" required>
																			</div>
																			<div class="form-group col-6">
																				<label class="col-form-label">Contact</label>
																				<input class="form-control" type="number" name="contact" value="<?php echo $endUser['contact']; ?>" maxlength="11" required>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="modal-footer">
																<input type="submit" class="btn green radius-xl outline" name="update-endUser" value="Save Changes">
																<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
															</div>
														</div>
													</div>
												</form>
											</div> <!-- Update End user modal/form -->


											<!-- Delete end user record form/modal -->
											<div id="delete-endUser-<?php echo $endUser_id; ?>" class="modal fade" role="dialog">
												<form class="delete-endUser m-b30" method="POST">
													<div class="modal-dialog modal-lg">
														<div class="modal-content">
															<div class="modal-header">
																<h4 class="modal-title">&nbsp;Delete Record</h4>
																<button type="button" class="close" data-dismiss="modal">&times;</button>
															</div>															
															<div class="modal-body">
																<div class="row">
																	<input type="hidden" name="endUser_id" value="<?php echo $endUser_id; ?>">
																	<div class="form-group col-12" style="padding-bottom: 15px;">
																		<div class="row">
																			<div class="form-group col-8">
																				<label class="col-form-label">Username</label>
																				<input class="form-control" type="text" name="username" value="<?php echo $endUser['username']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Designation</label>
																				<input class="form-control" type="text" name="username" value="<?php echo $endUser['designation_name']; ?>" readonly>
																				</select>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">First name</label>
																				<input class="form-control" type="text" name="firstName" value="<?php echo $endUser['first_name']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Middle name</label>
																				<input class="form-control" type="text" name="middleName" value="<?php echo $endUser['middle_name']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Last name</label>
																				<input class="form-control" type="text" name="lastName" value="<?php echo $endUser['last_name']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Birthday</label>
																				<input class="form-control" type="date" name="birthday" value="<?php echo $endUser['birthday']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Password</label>
																				<input class="form-control" type="password" name="password" value="<?php echo $endUser['password']; ?>" readonly>
																			</div>
																			<div class="form-group col-4">
																				<label class="col-form-label">Sex</label>
																				<input class="form-control" type="text" name="birthday" value="<?php echo $endUser['sex']; ?>" readonly>
																			</div>

																			<div class="form-group col-6">
																				<label class="col-form-label">Email</label>
																				<input class="form-control" type="text" name="email" value="<?php echo $endUser['email']; ?>" readonly>
																			</div>
																			<div class="form-group col-6">
																				<label class="col-form-label">Contact</label>
																				<input class="form-control" type="number" name="contact" value="<?php echo $endUser['contact']; ?>" readonly>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="modal-footer">
																<input type="submit" class="btn green radius-xl outline" name="delete-endUser" value="Delete" onClick="return confirm('Delete This Record?')">
																<button type="button" class="btn red outline radius-xl" data-dismiss="modal">Close</button>
															</div>
														</div>
													</div>
												</form>
											</div> <!-- Delete end user record form/modal -->

										<?php endforeach; ?>
									<?php endif; ?>

								</tbody>
							</table>
						</div> <!-- End User table -->

						<?php

							/* Insert new end user controller */
							if (isset($_POST['create-endUser'])) {
								$username = $_POST['username'];
								$firstName = $_POST['firstName'];
								$middleName = $_POST['middleName'];
								$lastName = $_POST['lastName'];
								$birthday = $_POST['birthday'];
								$sex = $_POST['sex'];
								$email = $_POST['email'];
								$password = $_POST['password'];
								$contact = $_POST['contact'];
								$designation = $_POST['designation'];

								$model->createEndUser($username, $firstName, $middleName, $lastName, $birthday, $sex, $email, $password, $contact, $designation);

								echo "<script>alert('New end user succesfully added!');window.open('end-user', '_self')</script>";
							}

							/* Update End user record controller */
							if (isset($_POST['update-endUser'])) {
								$endUser_id = $_POST['endUser_id'];
								$username = $_POST['username'];
								$firstName = $_POST['firstName'];
								$middleName = $_POST['middleName'];
								$lastName = $_POST['lastName'];
								$birthday = $_POST['birthday'];
								$sex = $_POST['sex'];
								$email = $_POST['email'];
								$contact = $_POST['contact'];
								$designation = $_POST['designation'];

								$old_values = $model->getEndUserDetailByID($endUser_id);

								$updateRecord = $model->updateEndUser($username, $firstName, $middleName, $lastName, $birthday, $sex, $email, $contact, $designation, $endUser_id);
								$logRecord = $model->logEndUserUpdateTransaction($old_values, $_POST);

								echo "<script>alert('$username\'s record has been updated successfully!');window.open('end-user', '_self')</script>";
							}

							/* Delete End user record controller */
							if (isset($_POST['delete-endUser'])) {
								$endUser_id = $_POST['endUser_id'];
							

								// Check if the user has existing assignments
								if ($model->hasAssignments($endUser_id)) {
									echo "<script>alert('Cannot delete user with existing assignments!');window.open('end-user', '_self')</script>";
								} else {
									// Proceed with deletion if no assignments exist
									$model->deleteEndUser($endUser_id);
									echo "<script>alert('End user record has been deleted!');window.open('end-user', '_self')</script>";
								}
							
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