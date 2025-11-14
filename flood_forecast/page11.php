<?php
session_start();
include("dbconnect.php");
extract($_REQUEST);

//$uname=$_SESSION['uname'];
$qs=mysqli_query($connect,"select * from dam_data where uname='$user'");
$rs=mysqli_fetch_array($qs);
$bcode=$rs['bcode'];

$dam_level=$rs['dam_level'];
$rain_level=$rs['rain_level'];
$temp_min=$rs['temp_min'];
$temp_max=$rs['temp_max'];
$humidity=$rs['humidity'];

?>
<html>
<head>
    <meta charset="utf-8">
    <title><?php include("title.php"); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

</head>

<body>
  
  <p>&nbsp;</p>
  
   <div class="container-fluid booking mt-5 pb-5">
        <div class="container pb-5">
            <div class="bg-light shadow" style="padding: 30px;">
  				<h3>Monitoring and Flood Forecasting</h3>
  
  <div class="row">
  	<div class="col-md-3"></div>
 
  		<div class="col-md-6">
		 <?php
  $q1=mysqli_query($connect,"select * from dam_data where bcode='$bcode'");
	$r1=mysqli_fetch_array($q1);
	
	
	$q2=mysqli_query($connect,"select * from dam_details where id='$sid'");
	$r2=mysqli_fetch_array($q2);
	$dname=$r2['name'];
  ?>
  		<h4 align="center"><?php echo "".$r2['name']; ?></h4>
    	<p align="center"><img src="upload/<?php echo $r2['photo']; ?>" width="250" height="250"></p>	
		<p>Location: <?php echo $r2['location']; ?></p>
		<p><?php echo "Dam Height: ".$r2['height']." Feet<br> Total Storage: ".$r2['storage']." tmc"; ?>
		
		</p>
		<?php
		 $qry1=mysqli_query($connect,"select * from dam_det where bcode='$bcode' && sms_st=0 order by id desc");
   			$n1=mysqli_num_rows($qry1);
			if($n1>0)
			{
			$row1=mysqli_fetch_array($qry1);
			$sv=explode("/",$row1['details']);
			mysqli_query($connect,"update dam_det set sms_st=1 where id='".$row1['id']."'");
				if($sv[1]<$dam_level)
				{
				$message="Dam: ".$dname." is currently overfull, Immediate action is advised";
				}
				else if($sv[2]>$rain_level)
				{
				$message="Dam: ".$dname.",Excessive rainfall recorded";
				}
				else if($sv[3]<$temp_min)
				{
				$message="Dam: ".$dname.", Temperature is Low";
				}
				else if($sv[3]>$temp_min)
				{
				$message="Dam: ".$dname.", Temperature is High";
				}
				else if($sv[1]>$dam_level)
				{
				$message="Dam: ".$dname.",High humidity levels detected";
				}
				
				$q4=mysqli_query($connect,"select * from dam_user where dam_id='$sid' order by id desc limit 0,3");
				while($r4=mysqli_fetch_array($q4))
				{
				?>
				<script language="javascript">
		window.open("http://iotcloud.co.in/testsms/sms.php?sms=emr&name=<?php echo $r4['name']; ?>&mess=<?php echo $message; ?>&mobile=<?php echo $r4['mobile']; ?>","sms");
		</script>
				<?php
				}
				?>
				<h5 align="center" style="color:#FF0000"><?php echo $message; ?></h5>
				<?php
			}
		
		
		$q3=mysqli_query($connect,"select * from dam_det where bcode='$bcode' order by id desc");
		$r3=mysqli_fetch_array($q3);
		$ss1=explode("/",$r3['details']);
		?>
		
		<?php
		
		?>
		<p>Dam Level: <?php echo $ss1[1]; ?></p>
		<p>Rain Level: <?php echo $ss1[2]; ?></p>
		<p>Temperature: <?php echo $ss1[3]; ?></p>
		<p>Humidity: <?php echo $ss1[4]; ?></p>
  		</div>
		
	
  </div><!--#####row close-->
  
  
  <br>
  <div class="row">
  	<div class="col-md-12">
		<?php
		$qry=mysqli_query($connect,"select * from dam_det where bcode='$bcode' order by id desc limit 0,100");
  $num=mysqli_num_rows($qry);
  
  if($num>0)
  {
  ?>
  <div style="height:400px; overflow:auto">
  <table width="100%" class="table" border="1" align="center" cellpadding="5">
    <tr>
      <th width="37" class="bg1" scope="row">Sno</th>
      <th width="292" class="bg1">Dam Level </th>
	  <th width="292" class="bg1">Rain Level</th>
	  <th width="292" class="bg1">Temperature</th>
	  <th width="292" class="bg1">Humidity</th>
      <th width="162" class="bg1">Date / Time </th>
    </tr>
	<?php
	$i=0;
	
	while($row=mysqli_fetch_array($qry))
	{
	$i++;
	$ss=explode("/",$row['details']);
	
	
	?>
    <tr>
      <td class="bg2" scope="row">
      <?php echo $i; ?></td>
      <td class="bg2"><?php 
	  echo $ss[1];
	
	   ?></td>
	   <td><?php echo $ss[2]; ?></td>
	   <td><?php echo $ss[3]; ?></td>
	   <td><?php echo $ss[4]; ?></td>
      <td class="bg2"><?php echo $row['rdate']." ".$row['rtime']; ?></td>
    </tr>
		
	<?php
		
		
	}
	?>
  </table>
  </div>
 <p align="center"><input type="submit" name="btn" value="Delete All" /></p>
   <?php
  }
  else
  {
  echo '<div align="center">No Data Found!</div>';
  }
		?>
	</div>
  </div>
  
  
  
  		</div>
		</div>
		</div>
  		
  <script>
//Using setTimeout to execute a function after 5 seconds.
setTimeout(function () {
   //Redirect with JavaScript
   window.location.href= 'page.php?sid=<?php echo $sid; ?>&user=<?php echo $user; ?>';
}, 5000);
</script>
  
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="../static/lib/easing/easing.min.js"></script>
    <script src="../static/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="../static/lib/tempusdominus/js/moment.min.js"></script>
    <script src="../static/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="../static/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="../static/mail/jqBootstrapValidation.min.js"></script>
    <script src="../static/mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="../static/js/main.js"></script>
</body>

</html>