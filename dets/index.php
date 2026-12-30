<?php
require_once __DIR__ . '/includes/init.php';
$msg = '';
if (isset($_POST['login'])) {
    $password = post('password');
    $user = db_row('SELECT ID, Password FROM tbluser WHERE Email=?', post('email'));
    $ok = false;
    if ($user) {
        if (preg_match('/^[a-f0-9]{32}$/', $user['Password'])) {
            // Old MD5 hash: accept it once, then upgrade it.
            $ok = hash_equals($user['Password'], md5($password));
            if ($ok) {
                db('UPDATE tbluser SET Password=? WHERE ID=?', password_hash($password, PASSWORD_DEFAULT), $user['ID']);
            }
        } else {
            $ok = password_verify($password, $user['Password']);
        }
    }
    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['detsuid'] = $user['ID'];
        redirect('dashboard.php');
    }
    $msg = 'Invalid Details.';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daily Expense Tracker - Login</title>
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
				<div class="panel-heading">Log in</div>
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
							<a href="forgot-password.php">Forgot Password?</a>
							<div class="form-group">
								<input class="form-control" placeholder="Password" name="password" type="password" value="" required="true">
							</div>
							<div class="checkbox">
								<button type="submit" value="login" name="login" class="btn btn-primary">login</button><span style="padding-left:250px">
								<a href="register.php" class="btn btn-primary">Register</a></span>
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
