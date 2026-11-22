<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

<?php
	if(!canAccessRole()) {
		echo "<script>alert('Access Deneid!');window.open('index', '_self');</script>";
	}

	if (isset($_GET['id'])) {
		$role_id = $_GET['id'];
		$role_info = $model->getRoleIdInfo($role_id);
		$modulePermissions = $model->getAllPermissions();
		$rolePermissions = $model->getAllRolePermissions($role_id);

		$assignedPermissions = [];

		// Store permission module names assigned to the role in the array
		foreach ($rolePermissions as $permission) {
			$assignedPermissions[] = $permission['module'];
		}
	}
?>

	<title>Permission | <?php echo $customize['sys_name']; ?></title>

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
						<span class="ttr-icon"><i class="fa fa-cube" aria-hidden="true"></i></span>
						<span class="ttr-label">Categories</span>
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

		<h2 class="title-head">Permissions<span> </span></h2>

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">
					
									
						<div class="col-6 mb-5">
							<h3><?php echo $role_info['name']; ?></h3>
						</div>
						<form action="" method="post">
						<input type="hidden" name="role_id" value="<?php echo $role_id; ?>">
						<div class="table-responsive col-lg-12">

							<!-- inventory, fund cluster, categories, activity log table -->
							<table>
								<thead>
									<tr>
										<th class="col-4">Module</th>
										<th class="text-center col-1">Access</th>
										<th class="text-center col-1">Create</th>
										<th class="text-center col-1">View</th>
										<th class="text-center col-1">Update</th>
										<th class="text-center col-1">Delete</th>
										<th class="text-center col-1">All</th>
									</tr>
								</thead>
								<tbody>
								<!-- display assigned permissions and mark them as checked or unchecked -->
								<?php foreach ($rolePermissions as $modulePermission): ?>
								
								<!-- check if module is fund cluster -->
								<?php if($modulePermission['module']=='end_user'): ?>
									<tr>
										<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
										<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_read'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_update'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_delete'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
									</tr>
								<?php elseif($modulePermission['module']=='report'): ?>
								<?php elseif($modulePermission['module']=='user' || $modulePermission['module']=='role'): ?>
								<?php elseif($modulePermission['module']=='general_content'): ?>
								<?php elseif($modulePermission['module']=='archives'): ?>
								<?php elseif($modulePermission['module']=='components'): ?>
								<?php else: ?>
									<tr>
										<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
										<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_read'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_update'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_delete'] ? 'checked' : ''; ?>></td>
										<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
									</tr>
								<?php endif; ?>
								<?php endforeach; ?>

								<!-- Display unassigned permissions -->
								<?php foreach ($modulePermissions as $modulePermission): ?>
									<?php if($modulePermission['module']=='user' || $modulePermission['module']=='role'): ?>
									<?php elseif($modulePermission['module']=='report'): ?>
									<?php elseif($modulePermission['module']=='general_content'): ?>
									<?php elseif($modulePermission['module']=='components'): ?>
									<?php elseif($modulePermission['module']=='archives'): ?>
									<?php elseif($modulePermission['module']=='end_user'): ?> <!-- if fundcluster -->
										<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
											</tr>
										<?php endif; ?>
									<?php else: ?>
										<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
											</tr>
										<?php endif; ?>
									<?php endif; ?>
								<?php endforeach; ?>
								</tbody>
							</table> <!-- inventory, fund cluster, categories, activity log table -->

							<!-- user management table -->
							<table >
								<thead class="bt-none" style="border-top: none;">

										<tr>
											<th class="ps-0 col-4">User management</th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
										</tr>

								</thead>
								<tbody>
									<?php foreach ($rolePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='role' || $modulePermission['module']=='user'): ?>
										<tr>
											<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
											<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_read'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_update'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_delete'] ? 'checked' : ''; ?>></td>
											<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
										</tr>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php foreach ($modulePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='role' || $modulePermission['module']=='user'): ?>
											<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
											</tr>
											<?php endif; ?>
										<?php endif; ?>
									<?php endforeach; ?>
								</tbody>
							</table> <!-- user management table -->

							<!-- settings table -->
							<table >
								<thead class="bt-none" style="border-top: none;">

										<tr>
											<th class="ps-0 col-4">Settings</th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
											<th class="text-center col-1"></th>
										</tr>

								</thead>
								<tbody>
									<?php foreach ($rolePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='general_content'): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_update'] ? 'checked' : ''; ?>></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
											</tr>
										<?php elseif($modulePermission['module']=='components'): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox"  class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_delete'] ? 'checked' : ''; ?>></td>
												<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
											</tr>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php foreach ($modulePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='general_content'): ?>
											<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><input type="checkbox" name="update_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
											</tr>
											<?php endif; ?>
										<?php elseif($modulePermission['module']=='components'): ?>
											<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><small>-<small></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center col-1"><input type="checkbox" class="master-checkbox"></td>
											</tr>
											<?php endif; ?>
										<?php endif; ?>
									<?php endforeach; ?>
								</tbody>
							</table> <!-- settings table -->

							<!-- report table -->
							<table>
								<thead>
									<tr>
										<th class="col-5 p-0">Others</th>
										<th class="text-center col-2">Acess</th>
										<th class="text-center col-2">Generate</th>
										<th class="text-center col-2">Download</th>
										<th class="text-center col-1">All</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($rolePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='report'): ?>
										<tr>
											<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
											<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_read'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
										</tr>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php foreach ($modulePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='report'): ?>
											<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="read_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
											</tr>
											<?php endif; ?>
										<?php endif; ?>
									<?php endforeach; ?>
								</tbody>
							</table> <!-- report table -->

							<!-- archive table -->
							<table>
								<thead>
									<tr>
										<th class="col-5"></th>
										<th class="text-center col-2">Acess</th>
										<th class="text-center col-2">Restore</th>
										<th class="text-center col-2">Delete</th>
										<th class="text-center col-1">All</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($rolePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='archives'): ?>
										<tr>
											<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
											<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_access'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_create'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>" <?php echo $modulePermission['can_delete'] ? 'checked' : ''; ?>></td>
											<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
										</tr>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php foreach ($modulePermissions as $modulePermission): ?>
										<?php if($modulePermission['module']=='archives'): ?>
											<?php if (!in_array($modulePermission['module'], $assignedPermissions)): ?>
											<tr>
												<td><?php echo ucwords(str_replace('_', ' ', strtolower($modulePermission['module']))); ?></td>
												<td class="text-center"><input type="checkbox" class="access-checkbox" name="access_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="create_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" name="delete_<?php echo strtolower($modulePermission['module']); ?>"></td>
												<td class="text-center"><input type="checkbox" class="master-checkbox"></td>
											</tr>
											<?php endif; ?>
										<?php endif; ?>
									<?php endforeach; ?>
								</tbody>
							</table> <!-- archive table -->

							

							<button style="height: 50px; margin: 0px;" type="submit" name="save_permissions" class="btn btn-block btn-success">Save permissions</button>
						</div>
						</form>

						<?php 
							if (isset($_POST['save_permissions'])) {
								$role_id = $_POST['role_id'];
								
								$module_permissions = [];

								foreach ($_POST as $key => $value) {
									if (strpos($key, 'access_') === 0) {
										$module_name = substr($key, strlen('access_'));

										$permissions = [
											'access' => isset($_POST['access_' . $module_name]) ? 1 : 0,
											'create' => isset($_POST['create_' . $module_name]) ? 1 : 0,
											'read' => isset($_POST['read_' . $module_name]) ? 1 : 0,
											'update' => isset($_POST['update_' . $module_name]) ? 1 : 0,
											'delete' => isset($_POST['delete_' . $module_name]) ? 1 : 0
										];

										$module_permissions[$module_name] = $permissions;
									}
								}

								$model->saveRolePermissions($role_id, $module_permissions);

								echo "<script>alert('Permissions saved successfully!');window.open('permission.php?id=$role_id', '_self');</script>";

							}
							
						?>
						

					</div>
				</div>
			</div>
		</div>
	</div>
</main>


	<!-- footer and scripts -->
<?php include('../includes/layouts/main-layouts/footer.php') ?>