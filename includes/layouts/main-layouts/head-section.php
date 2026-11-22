<?php
	session_start(); 
	include('../global/model.php');
	require_once('middleware.php');
	
	$model = new Model();
?>

<?php

	// Check session status
	if (isset($_SESSION['sess'])) {
		$session_name = $_SESSION['session_name'];
		$session_role = $_SESSION['userPermissions'];
		$role_info = $model->getRoleIdInfo($session_role);
	} else {
		echo "<script>alert('You are not logged in. Redirecting to login page.');window.open('../index.php', '_self');</script>";
		exit;
	}
	
	$account_id = $_SESSION['sess'];
	$customize = $model->displayReportEdit();
	$theme_id = $customize['theme'];

?>

<!DOCTYPE html>
<html lang="en">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Datatables bootstrap -->
	<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/dataTables.bootstrap4.min.css">

	<!-- Bootstrap -->
	<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/bootstrap.css">

	<!-- Assets (vendors) -->
	<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/assets.css">

	<!-- Typography -->
	<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/typography.css">

	<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/shortcodes/shortcodes.css">

	
	<!-- theme 1 (green, black) -->
	<?php if($theme_id == '1'): ?> 
		<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/dashboard.css">

	<!-- theme 2 (maroon, white) -->	
	<?php elseif($theme_id == '2'): ?>
		<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/dashboard-1.css">

	<!-- theme 2 (grey, white) -->	
	<?php elseif($theme_id == '3'): ?>
		<link rel="stylesheet" type="text/css" href="../dashboard/assets/css/dashboard-2.css">
	<?php endif; ?>


	<link rel="icon" href="../assets/images/<?php echo $customize['logo_file']; ?>" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="../assets/images/<?php echo $customize['logo_file']; ?>" />

	
	