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
			<li ><a href="parents.html"><em class="fa fa-users">&nbsp;</em> Parents</a></li>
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
				<li class="active">Map</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Map</h1>
			</div>
		</div><!--/.row-->
			<div class="row">
		<div class="col-sm-12">
		


		<div class="panel panel-container">
<h1>Last Location</h1>
<?php
$myID = $_GET['id'];
$date_ = $_GET['date_'];

?>
<legend><h3>Date:  <b><?php echo $date_; ?> </b></h3></legend>
<div id="googleMap" style="width:100%;height:400px;"></div>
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
<script>
 
  
function myMap() {
firebase.auth().onAuthStateChanged(function(user) {
  if (user) {
   


       
		/*
        var flightPlanCoordinates = [
		  {lat: 7.420050, lng: 125.832012},
		  {lat: 7.420880, lng: 125.832795},
		  {lat: 7.422604, lng: 125.831111},
		  {lat: 7.423814, lng: 125.830030},
          {lat: 7.424262, lng: 125.830589}
        ];
		*/
			var currentuser_ = "<?php echo $myID ?>";
			var currentdate_ = "<?php echo $date_ ?>";
		var arrayVal = new Array();
		var lastLang;
		var database = firebase.database().ref().child("arrayMap").child(currentuser_+'/'+currentdate_);
   database.once('value', function(snapshot){
        if(snapshot.exists()){
            snapshot.forEach(function(data){
			 var val = data.val();
			   lastLang= new google.maps.LatLng(val[0],val[1]);
			arrayVal.push({lat: val[0],lng: val[1]});
			//window.alert("lat:"+val[0]+",lang:"+val[1]);
            });
		/*
		arrayVal.push({lat: 7.4245884, lng: 125.8314283});
			arrayVal.push({lat: 7.420050, lng: 125.832012});
     
		  arrayVal.push({lat: 7.420880, lng: 125.832795});
		 arrayVal.push( {lat: 7.422604, lng: 125.831111});
		 arrayVal.push( {lat: 7.423814, lng: 125.830030});
          arrayVal.push({lat: 7.424262, lng: 125.830589});
		  */
			// var flightPlanCoordinates = flightPlanCoordinates;
			var myLatLng = new google.maps.LatLng(7.420050,125.832012);
			var map = new google.maps.Map(document.getElementById('googleMap'), {
			zoom: 16,
			center: lastLang,
			mapTypeId: 'terrain'
			});
			 var marker = new google.maps.Marker({
          position: lastLang,
          map: map,
          title: 'Destination'
        });
		marker.setMap(map);
		
		
		  var flightPlanCoordinates = arrayVal;
		 //  window.alert(flightPlanCoordinates);
        var flightPath = new google.maps.Polyline({
          path: flightPlanCoordinates,
          geodesic: true,
          strokeColor: '#0000FF',
          strokeOpacity: 1.0,
          strokeWeight: 10
        });

        flightPath.setMap(map);
        }
		
    }); 
	
		
  }  else {
    // No user is signed in.
  }
});
} 





</script>


<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDBtmv62_ey0rShFsFwFgPShTeDq0Ypoe8&callback=myMap"></script>
<!--
<script src="https://maps.googleapis.com/maps/api/directions/json?origin=New+York,+NY&destination=Boston,+MA&waypoints=optimize:true|Providence,+RI|Hartford,+CT&key=AIzaSyDBtmv62_ey0rShFsFwFgPShTeDq0Ypoe8&callback=myMap"></script>
-->	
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
<!--<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBQxQXjsfmLjqYnuZGKP9aZK8YT6ne_KcY"></script>
-->
	<script type="text/javascript">
	$(function() {
	
firebase.auth().onAuthStateChanged(function(user) {
  if (user) {
  
  // https://maps.googleapis.com/maps/api/directions/json?origin=New+York,+NY&destination=Boston,+MA&waypoints=optimize:true|Providence,+RI|Hartford,+CT&key=AIzaSyBQxQXjsfmLjqYnuZGKP9aZK8YT6ne_KcY
	 
	 
	 
  }  else {
    // No user is signed in.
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