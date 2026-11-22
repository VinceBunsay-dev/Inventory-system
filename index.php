<?php

	session_start();
	include('global/model.php');

	if (isset($_SESSION['sess'])) {
		echo "<script>window.open('admin/index.php','_self');</script>";
	}

	$model = new Model();
	$customize = $model->displayReportEdit();
	$theme_id = $customize['theme'];

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="keywords" content="" />
		<meta name="author" content="" />
		<meta name="robots" content="" />

		<meta property="og:image" content="assets/images/cover.png" />
		<meta name="format-detection" content="telephone=no">
		
		<link rel="icon" href="assets/images/<?php echo $customize['logo_file']; ?>" type="image/x-icon" /> <!-- Customizable system logo -->
		<link rel="shortcut icon" type="image/x-icon" href="assets/images/<?php echo $customize['logo_file']; ?>" /> <!-- Customizable system logo -->

		<title><?php echo $customize['sys_name'] ?></title> <!-- Customizable system name -->

		<meta name="viewport" content="width=device-width, initial-scale=1">

		<link rel="stylesheet" type="text/css" href="assets/css/assets.css">
		<link rel="stylesheet" type="text/css" href="assets/css/typography.css">
		<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link class="skin" rel="stylesheet" type="text/css" href="assets/css/color/color-1.css">
		
	</head>
	<body id="bg">
		<div class="page-wraper">
			<div id="loading-icon-bx"></div>
			<div class="account-form">
				<div class="
					<?php if($theme_id == '1'): ?> 
						account-heads
					<?php elseif($theme_id == '2'): ?> 
						account-headss
					<?php else: ?> 
						account-headsss
					<?php endif; ?> " 
						style="background-image:url(assets/images/<?php echo $customize['login_image']; ?>);"> <!-- dynamic image background -->
						
					<div class="login">
					</div>
					<img src="assets/images/<?php echo $customize['logo_file']; ?>" class="login-logo" alt="logo"> <!-- dyinamic logo -->
				</div>

				<div class="account-form-inner">
					<div class="account-container">

						<!-- Header title -->
						<h2 class="title-head text-center mt-3">
							<?php echo $customize['sys_name'] ?> <!-- dynamic system name -->
						</h2> <!-- Header title -->

						<!-- Log-in Account Form -->
						<form class="contact-bx" method="POST">
							<div class="row placeani">
								<div class="col-lg-12">
									<div class="form-group col-12">
										<div class="row">
											<label class="col-form-label">Username</label>
											<input class="form-control" name="username" type="text"  placeholder="Enter your Username" required>
										</div>
									</div>
								</div>
								<div class="col-lg-12">
									<div class="form-group col-12">
										<div class="row"> 
											<label class="col-form-label">Password</label>
											<input class="form-control" name="password" type="password" minlength="5" maxlength="20" placeholder="Enter your Password" required>
										</div>
									</div>
								</div>
								
								<div class="col-lg-6">
								</div><br>
								<div class="col-lg-12 m-b30">

									<!-- submit-button -->
									<div id="submit-button">
										<button name="submit" type="submit" value="Submit" class="btn btn-success btn-block">Login</button>
									</div> <!-- submit-button -->


									<br>
								</div> <!-- col -->
							</div> <!-- row -->
						</form> <!-- form contact-bx -->

						
						<?php

							// Submit Log-in
							if (isset($_POST['submit'])) {
								$uname = $_POST['username'];
								$pword = $_POST['password'];
								$model = new Model();
								$rows = $model->signIn($uname, $pword);

								if (!empty($rows)) {
									foreach ($rows as $row) {
										$_SESSION['sess'] = $row['id'];
										$_SESSION['session_name'] = $row['username'];
										$_SESSION['userPermissions'] = $row['role_id'];

										echo "<script>window.location.href='admin/index';</script>";
									}
								}
								else {
									echo "<center><br><h5 style='color: red;'>Account not found</h5></center>";
								}
							}
						?>


					</div> <!-- account-container -->
				</div> <!-- account-form-inner -->
			</div> <!-- account-form -->
		</div> <!-- page-wrapper -->
	</body>
</html>

