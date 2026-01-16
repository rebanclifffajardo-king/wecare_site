<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>WeCareApp</title>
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
	<link rel="stylesheet" href="datatables/dataTables.bootstrap.css">
</head>
<body>
	<nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse"><span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span></button>
				<a class="navbar-brand" href="#"><span>WeCare</span>App</a>
				 
			</div>
		</div><!-- /.container-fluid -->
	</nav>
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="profile-sidebar">
			<div class="profile-userpic">
				<img src="http://placehold.it/50/30a5ff/fff" class="img-responsive" alt="">
			</div>
			<div class="profile-usertitle">
				<div class="profile-usertitle-name">Admin</div>
				<div class="profile-usertitle-status"><span class="indicator label-success"></span>Online</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="divider"></div>
		 
		<ul class="nav menu">
			<li class="active"><a href="students.php"><em class="fa fa-address-card-o">&nbsp;</em> Students</a></li>
			<li><a href="parents.html"><em class="fa fa-users">&nbsp;</em> Parents</a></li>
			<li><a href="teachers.html"><em class="fa fa-user-secret">&nbsp;</em> Teachers</a></li>
			<!--	<li><a href="groups.html"><em class="fa fa-user-circle-o">&nbsp;</em> Groups</a></li>
		--><li><a href="setting.html"><em class="fa fa-cogs">&nbsp;</em> Settings</a></li>
			 
			<li><a href="login/index.html"><em class="fa fa-close">&nbsp;</em> Logout</a></li>
		</ul>
	</div><!--/.sidebar-->
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Students</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Students</h1>
			</div>
		</div><!--/.row-->
			<div class="row">
		<div class="col-sm-12">
	
		<div class="panel panel-container">
		
		<table id="accountsData" class="table table-bordered table-striped" data-role="datatable" data-searching="true">
					<legend><h3>Students</h3></legend>
					<thead>
					<tr>
					<th>Image</th>
					<th>Username</th>
					<th>Name</th>
					<th>School</th>
					<th>Type</th>
					</tr>
					</thead>
  
		</table>	
		 
			</div>
		</div>
	  </div>
	</div>	<!--/.main-->
	
	<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>
	<script>
		window.onload = function () {
	var chart1 = document.getElementById("line-chart").getContext("2d");
	window.myLine = new Chart(chart1).Line(lineChartData, {
	responsive: true,
	scaleLineColor: "rgba(0,0,0,.2)",
	scaleGridLineColor: "rgba(0,0,0,.05)",
	scaleFontColor: "#c5c7cc"
	});
};
	</script>
	<script src="https://www.gstatic.com/firebasejs/4.9.0/firebase.js"></script>
<script>
  // Initialize Firebase
  var config = {
    apiKey: "AIzaSyAZU6YbO-8wIPHEGJC1vAtmmJsnM2-0AL8",
    authDomain: "fireapp-a2758.firebaseapp.com",
    databaseURL: "https://fireapp-a2758.firebaseio.com",
    projectId: "fireapp-a2758",
    storageBucket: "fireapp-a2758.appspot.com",
    messagingSenderId: "467036440429"
  };
  firebase.initializeApp(config);
</script>		
	<script type="text/javascript">
	$(function() {
	
firebase.auth().onAuthStateChanged(function(user) {
  if (user) {
  
  /* student */
  var table = $('#accountsData').DataTable();
 var database = firebase.database().ref().child("Users");
   database.orderByChild("type").equalTo("Student").once('value', function(snapshot){
        if(snapshot.exists()){
            var content = '';
            snapshot.forEach(function(data){
                var val = data.val();
				table.row.add( $(
				"<tr>"+
				"<td><img src='"+val.image+"' width='100px' height='100px' alt=''></td>"+
				"<td>"+ val.email + "</td>"+
				"<td>" + val.name + "</td>"+
				"<td>" + val.school + "</td>"+
				"<td>" + val.type + "</td>"+
				"<td><a href='student_map.php?id="+data.key+"&name="+val.name+"' ><button type='button' class='btn btn-lg btn-success'> View Location </button></a></td>"+
				"</tr>"
				)[0] ).draw();
            });
     
        }
    }); 
	 
	 
	 
	 
  }  else {
  
     
  }
});




	});

	</script>
	<script src="datatables/jquery.dataTables.min.js"></script>
<script src="datatables/dataTables.bootstrap.min.js"></script>
<script type="text/javascript">
$('#accountsData').DataTable({
   	"paging": true,
      "lengthChange": true,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false
   });
</script>
</body>
</html>