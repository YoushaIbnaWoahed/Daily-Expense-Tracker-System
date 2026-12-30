<?php
require_once __DIR__ . '/includes/init.php';
$msg = '';
if (isset($_POST['submit'])) {
    $user = db_row('SELECT ID, Email FROM tbluser WHERE Email=?', trim(post('email')));
    if ($user) {
        $token = bin2hex(random_bytes(32));
        db('REPLACE INTO tblpasswordreset (UserId, TokenHash, ExpiresAt) VALUES (?,?,?)',
            $user['ID'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 1800));
        $link = APP_URL . '/reset-password.php?token=' . $token;
        $sent = @mail($user['Email'], 'Password reset',
            "Reset your password within 30 minutes:\n" . $link, 'From: ' . MAIL_FROM);
        if (!$sent) {
            // No mail server (typical on XAMPP): the link is in the PHP/Apache error log.
            error_log('Password reset link: ' . $link);
        }
    }
    // Same answer either way, so nobody can test which emails exist.
    $msg = 'If that email is registered, a reset link has been sent.';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daily Expense Tracker - Forgot Password</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	
</head>
<body>
	<div class="row">
			<h2 align="center">Daily Expense Tracker</h2>
	<hr />
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Forgot Password</div>
				<div class="panel-body">
					<p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
					<form role="form" action="" method="post" id="" name="login">
<?php echo csrf_field(); ?>
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="E-mail" name="email" type="email" autofocus="" required="true">
							</div>
							<div class="checkbox">
								<button type="submit" value="" name="submit" class="btn btn-primary">Reset</button><span style="padding-left:250px"><a href="index.php" class="btn btn-primary">Login</a></span>

							</div>
							</fieldset>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</body>
</html>
