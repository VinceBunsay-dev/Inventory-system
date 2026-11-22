
<!-- header & styles -->
<?php include('../includes/layouts/main-layouts/head-section.php') ?>

	<title>Report | <?php echo $customize['sys_name']; ?></title>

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
				<li class="" style="margin-top: 0px;">
					<a href="location" class="ttr-material-button">
						<span class="ttr-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
						<span class="ttr-label">Location</span>
					</a>
				</li>
				<?php endif; ?>
				<?php if(canAccessReport()): ?>
				<li class="show" style="margin-top: 0px;">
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

		<div class="float-left">
			<h2 class="title-head float-left">Report</h2>
		</div><br><br><br>

		<div class="row">
			<div class="col-lg-12 m-b30">
				<div class="widget-box">
					<div class="widget-inner">
						
							<div class="row justify-content-center align-items-center">
								<div class="form-group col-md-12 col-lg-2">
									<label class="col-form-label">Generate Report</label>
									<select class="form-control form-control-sm" name="doc" id="report_type" required>
										<option value="" selected disabled hidden>-- Select module --</option>
										<option value="inventory">Inventory</option>
										<option value="assignment">Inventory Assignment</option>
										<option value="category">Category</option>
										<option value="location">Location</option>
									</select>
								</div>
							</div>

							<!-- Inventory Report Include -->
							<?php include('../includes/layouts/report-layouts/report-inventory.php') ?>

							<!-- Inventory Assignment Include -->
							<?php include('../includes/layouts/report-layouts/report-assignment.php') ?>

							<!-- Category Report Include -->
							<?php include('../includes/layouts/report-layouts/report-category.php') ?>

							<!-- Location Report Include -->
							<?php include('../includes/layouts/report-layouts/report-location.php') ?>

						</div>
					</div> <!-- widger-inner -->
				</div> <!-- widget-box -->
			</div> <!-- col-lg-12 -->
		</div> <!-- row -->
	</div> <!-- container-fluid -->
</main>

<div class="ttr-overlay"></div>
		
	

		<script src="../dashboard/assets/js/jquery.min.js"></script>

        <!-- bootstrap -->
		<script src="../dashboard/assets/vendors/bootstrap/js/popper.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap/js/bootstrap.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap/js/bootstrap.bundle.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>

        <!-- scroll, button, input, function -->        
		<script src='../dashboard/assets/vendors/scroll/scrollbar.min.js'></script>
		<script src="../dashboard/assets/js/admin.js"></script>
		<script src="../dashboard/assets/vendors/owl-carousel/owl.carousel.js"></script>
		<script src="../dashboard/assets/js/functions.js"></script>

        <!-- data tables -->
		<script src="../dashboard/assets/js/jquery.dataTables.min.js"></script>
		<script src="../dashboard/assets/js/dataTables.bootstrap4.min.js"></script>

		 <!-- data tables -->
		 <script type="text/javascript">
			$(document).ready(function() {
				$('#table').DataTable();
			});

			$(document).ready(function(){
				$('[data-toggle="tooltip"]').tooltip();
			});
		</script>

		<script>
            $(document).ready(function() {
                $('#report_type').change(function() {
                    var reportType = $(this).val();
                    if (reportType === 'inventory') {
                        $('#inventory_form').show();
                        $('#assignment_form').hide();
                        $('#category_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'assignment') {
                        $('#assignment_form').show();
                        $('#inventory_form').hide();
                        $('#category_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'category') {
                        $('#category_form').show();
                        $('#inventory_form').hide();
                        $('#assignment_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'location') {
                        $('#location_form').show();
                        $('#inventory_form').hide();
                        $('#assignment_form').hide();
                        $('#category_form').hide();
                    }
                });
            });
        </script>

		<!-- Inventory report form -->
		<script>
			document.addEventListener('DOMContentLoaded', function() {
				const pickInventoryCheckbox = document.querySelector('.pick-inventory-checkbox');
				const allInventoryCheckbox = document.querySelector('.all-inventory-checkbox');

				// Inventory form elements
				const pickDatesInventory = document.querySelector('#pick-dates-inventory');
				const allDatesInventory = document.querySelector('#all-dates-inventory');

				pickInventoryCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesInventory.style.display = 'flex';
						allDatesInventory.style.display = 'none';
						allInventoryCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						pickDatesInventory.style.display = 'none';
					}
				});


				allInventoryCheckbox.addEventListener('change', function() {
					if (this.checked) {
						allDatesInventory.style.display = 'flex';
						pickDatesInventory.style.display = 'none';
						pickInventoryCheckbox.checked = false; // Uncheck the Pick Dates checkbox
					} else {
						allDatesInventory.style.display = 'none';
					}
				});
			});
		</script> <!-- Inventory report form -->

		<!-- Inventory assignment report form -->
		<script>
			document.addEventListener('DOMContentLoaded', function() {
		
				// Assignment check box
				const pickAssignmentCheckbox = document.querySelector('.pick-assignment-checkbox');
				const allAssignmentCheckbox = document.querySelector('.all-assignment-checkbox');

				// Inventory Assignment form elements
				const pickDatesAssignment = document.querySelector('#pick-dates-assignment');
				const allDatesAssignment = document.querySelector('#all-dates-assignment');

		
				pickAssignmentCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesAssignment.style.display = 'flex';
						allDatesAssignment.style.display = 'none';
						allAssignmentCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						pickDatesAssignment.style.display = 'none';
					}
				});

				allAssignmentCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesAssignment.style.display = 'none';
						allDatesAssignment.style.display = 'flex';
						pickAssignmentCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						allDatesAssignment.style.display = 'none';
					}
				});
	
			});
		</script> <!-- Inventory assignment report form -->

		<!-- Category report form -->
		<script>
			document.addEventListener('DOMContentLoaded', function() {
		
				// Category check box
				const pickCategoryCheckbox = document.querySelector('.pick-category-checkbox');
				const allCategoryCheckbox = document.querySelector('.all-category-checkbox');

				// Inventory Category form elements
				const pickDatesCategory = document.querySelector('#pick-dates-category');
				const allDatesCategory = document.querySelector('#all-dates-category');

		
				pickCategoryCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesCategory.style.display = 'flex';
						allDatesCategory.style.display = 'none';
						allCategoryCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						pickDatesCategory.style.display = 'none';
					}
				});

				allCategoryCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesCategory.style.display = 'none';
						allDatesCategory.style.display = 'flex';
						pickCategoryCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						allDatesCategory.style.display = 'none';
					}
				});
	
			});
		</script> <!-- Inventory Category report form -->

		
		<!-- Location report form -->
		<script>
			document.addEventListener('DOMContentLoaded', function() {
		
				// Location check box
				const pickLocationCheckbox = document.querySelector('.pick-location-checkbox');
				const allLocationCheckbox = document.querySelector('.all-location-checkbox');

				// Inventory Location form elements
				const pickDatesLocation = document.querySelector('#pick-dates-location');
				const allDatesLocation = document.querySelector('#all-dates-location');

		
				pickLocationCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesLocation.style.display = 'flex';
						allDatesLocation.style.display = 'none';
						allLocationCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						pickDatesLocation.style.display = 'none';
					}
				});

				allLocationCheckbox.addEventListener('change', function() {
					if (this.checked) {
						pickDatesLocation.style.display = 'none';
						allDatesLocation.style.display = 'flex';
						pickLocationCheckbox.checked = false; // Uncheck the All Dates checkbox
					} else {
						allDatesLocation.style.display = 'none';
					}
				});
	
			});
		</script> <!-- Inventory Location report form -->


	</body>

</html>