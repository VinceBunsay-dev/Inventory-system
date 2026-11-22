
<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

	<title>Dashboard | <?php echo $customize['sys_name']; ?></title>

</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar" style="background-color: #F3F3F3;">

<!-- main header -->
<?php include('../includes/layouts/main-layouts/ttr-header.php') ?>

		<nav class="ttr-sidebar-navi">
			<ul>
				<li style="padding-left: 20px; padding-top: 5px; padding-bottom: 5px; margin-top: 0px; margin-bottom: 0px;">
					<span class="ttr-label" style="color: #D5D6D8; font-weight: 500;">Main Navigation</span>
				</li>
				<li class="show" style="margin-top: 0px;">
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
	</div> <!-- ttr-sidebar-wrapper content-scroll -->
</div> <!-- ttr-sidebar -->

<main class="ttr-wrapper" style="background-color: #F3F3F3;">
	<div class="container-fluid">

		<div class="float-left">
			<h2 class="title-head float-left">Dashboard<span> </span></h2>
		</div><br><br><br>

		<div class="widget-box">
			<div class="widget-inner">
				<div class="row">

					<!-- inventory card -->
					<?php if(canAccessInventory()): ?>
					<div class="col-xl-3 col-md-6 mb-4">
						<div class="card shadow h-100 py-2" style="border-left: 5px solid #4e73df;">
							<div class="card-body">
								<div class="row no-gutters align-items-center">
									<div class="col mr-2">
										<?php $totalInventoryRecords = $model->getTotalInventoryRecords(); ?>
										<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
											Inventory</div>
										<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo$totalInventoryRecords?></div>
									</div>
									<div class="col-auto">
										<i class="fa fa-database fa-2x" style="color: #b7b7b7;"></i>
									</div>
								</div>
							</div>
						</div>
					</div> <!-- inventory card -->
					<?php endif; ?>

					<!-- Category card -->		
					<?php if(canAccessAssignment()): ?>
					<div class="col-xl-3 col-md-6 mb-4">
						<div class="card shadow h-100 py-2" style="border-left: 5px solid #5ADA86;">
							<div class="card-body">
								<div class="row no-gutters align-items-center">
									<div class="col mr-2">
										<?php $totalCategoryRecords = $model->getTotalCategories(); ?>
										
										<div class="text-xs font-weight-bold text-green text-uppercase mb-1">
											Category </div>
										<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalCategoryRecords ?></div>
									</div>
									<div class="col-auto">
										<i class="fa fa-database fa-2x" style="color: #b7b7b7;"></i>
									</div>
								</div>
							</div>
						</div>
					</div> <!-- Category card -->
					<?php endif; ?>

					<!-- Location Count Card -->
					<div class="col-xl-3 col-md-6 mb-4">
						<div class="card shadow h-100 py-2" style="border-left: 5px solid #87CEEB;">
							<div class="card-body">
								<div class="row no-gutters align-items-center">
									<div class="col mr-2">
										<?php $totalLocationRecords = $model->getTotalLocationRecords(); ?>
										<div class="text-xs font-weight-bold text-info text-uppercase mb-1">
											Location </div>
										<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalLocationRecords ?></div>
									</div>
									<div class="col-auto">
										<i class="fa fa-database fa-2x" style="color: #b7b7b7;"></i>
									</div>
								</div>
							</div>
						</div>
					</div> <!-- Location Count Card -->
							
					<!-- Assignment Count Card -->
					<div class="col-xl-3 col-md-6 mb-4">
						<div class="card shadow h-100 py-2" style="border-left: 5px solid #FCD12A;" >
							<div class="card-body">
								<div class="row no-gutters align-items-center">
									<div class="col mr-2">
										<?php $totalAssignmentRecords = $model->getTotalAssignmentRecords(); ?>
										<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
											Assignments</div>
										<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalAssignmentRecords ?></div>
									</div>
									<div class="col-auto">
										<i class="fa fa-database fa-2x" style="color: #b7b7b7;"></i>
									</div>
								</div>
							</div>
						</div>
					</div> <!-- Assignment Count Card -->

					<!-- Category Overview -->
					<div class="col-xl-8 col-lg-7">
						<div class="card shadow mb-4">
							<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
								<h6 class="m-0 font-weight-bold text-primary">Category Overview</h6>
							</div>
							<div class="card-body">
								<div class="chart-bar">
									<canvas id="myBarChart"></canvas>
								</div>
								<hr>
							</div>
						</div>
					</div>


						<!-- Donut Chart -->
					<div class="col-xl-4 col-lg-5">
						<div class="card shadow mb-4">
							<!-- Card Header - Dropdown -->
							<div class="card-header py-3">
								<h6 class="m-0 font-weight-bold text-primary">Status & Remarks Overview</h6>
							</div>
							<!-- Card Body -->
							<div class="card-body">
								<div class="chart-pie pt-4">
									<canvas id="myPieChart"></canvas>
								</div>
								<hr>
							</div>
						</div>
					</div>
			
				</div> <!-- row -->
			</div> <!-- widget-inner -->
		</div> <!-- widget-box -->
	</div> <!-- container-fluid -->
</main> <!-- ttr-wrapper -->

<!-- footer/scripts -->
<?php include('../includes/layouts/main-layouts/footer.php') ?>
