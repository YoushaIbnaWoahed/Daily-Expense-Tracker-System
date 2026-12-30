<?php
require_once __DIR__ . '/includes/init.php';
header('Referrer-Policy: no-referrer');
$token = isset($_GET['token']) && is_string($_GET['token']) ? $_GET['token'] : post('token');
$reset = db_row('SELECT UserId FROM tblpasswordreset WHERE TokenHash=? AND ExpiresAt > ?',
    hash('sha256', $token), date('Y-m-d H:i:s'));
$msg = $reset ? '' : 'This reset link is invalid or has expired.';
if ($reset && isset($_POST['submit'])) {
    $password = post('newpassword');
    if (!valid_new_password($password) || $password !== post('confirmpassword')) {
        $msg = 'Passwords must match and be 8 to 72 characters.';
    } else {
        db('UPDATE tbluser SET Password=? WHERE ID=?', password_hash($password, PASSWORD_DEFAULT), $reset['UserId']);
        db('DELETE FROM tblpasswordreset WHERE UserId=?', $reset['UserId']);
        $msg = 'Password successfully changed. You can log in now.';
        $reset = null;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daily Expense Tracker - Forgot Reset</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
} 

</script>
</head>
<body>
	<div class="row">
			<h2 align="center">Daily Expense Tracker</h2>
	<hr />
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Reset Password</div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<?php if ($reset) { ?>
<form role="form" action="" method="post" name="changepassword" onsubmit="return checkpass()">
<?php echo csrf_field(); ?>
<input type="hidden" name="token" value="<?php echo e($token); ?>">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="Password" name="newpassword" type="password" value="" required="true">
							</div>
							
							<div class="form-group">
								<input class="form-control" placeholder="Confirm Password" name="confirmpassword" type="password" value="" required="true">
							</div>
							<div class="checkbox">
								<button type="submit" value="" name="submit" class="btn btn-primary">Reset</button><span style="padding-left:250px"><a href="index.php" class="btn btn-primary">Login</a></span>

							</div>
						
							</fieldset>
					</form>
<?php } else { ?>
<p align="center"><a href="index.php" class="btn btn-primary">Login</a></p>
<?php } ?>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</body>
</html>
