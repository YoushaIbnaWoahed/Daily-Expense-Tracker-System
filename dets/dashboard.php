<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$msg = '';
$userid = $_SESSION['detsuid'];
$today = date('Y-m-d');
function total($from, $to) {
    global $userid;
    $row = db_row('SELECT COALESCE(SUM(ExpenseCost),0) AS t FROM tblexpense WHERE UserId=? AND ExpenseDate BETWEEN ? AND ?',
        $userid, $from, $to);
    return $row['t'];
}
$yesterday = date('Y-m-d', strtotime('-1 day'));
$cards = [
    ["Today's Expense", total($today, $today), '#30a5ff'],
    ["Yesterday's Expense", total($yesterday, $yesterday), '#ffb53e'],
    ["Last 7 Days", total(date('Y-m-d', strtotime('-6 days')), $today), '#1ebfae'],
    ["Last 30 Days", total(date('Y-m-d', strtotime('-29 days')), $today), '#f9243f'],
    ['Current Year', total(date('Y-01-01'), date('Y-12-31')), '#f9243f'],
    ['Total Expenses', total('1000-01-01', '9999-12-31'), '#f9243f'],
];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daily Expense Tracker - Dashboard</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>
<body>
	
	<?php include_once('includes/header.php');?>
	<?php include_once('includes/sidebar.php');?>
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Dashboard</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Dashboard</h1>
			</div>
		</div><!--/.row-->
		
		
		
		
		<div class="row">
<?php foreach ($cards as $card) { ?>
			<div class="col-xs-6 col-md-3">
				<div class="panel panel-default">
					<div class="panel-body easypiechart-panel">
						<h4><?php echo e($card[0]); ?></h4>
						<div class="easypiechart" data-color="<?php echo $card[2]; ?>" data-percent="<?php echo $card[1] > 0 ? 100 : 0; ?>"><span class="percent"><?php echo e($card[1]); ?></span></div>
					</div>
				</div>
			</div>
<?php } ?>
		</div><!--/.row-->
	</div>	<!--/.main-->
	<?php include_once('includes/footer.php');?>
	<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>
		
</body>
</html>
