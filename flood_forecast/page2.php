<?php
session_start();
include("dbconnect.php");
extract($_REQUEST);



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
  
  
  
  
  <div class="row">
  
  
  	<?php
	$q1=mysqli_query($connect,"select * from dam_details where id=$sid");
	while($r1=mysqli_fetch_array($q1))
	{
	$rn=rand(0,9);
	$rn1=rand(0,3);
	$rnn=rand(1,7);
	
	$qs1=mysqli_query($connect,"select * from dam_details where id=".$r1['id']."");
	$rs1=mysqli_fetch_array($qs1);
	
		if($rnn==5)
		{
		$res=$rs1['av_height']-$rn1;
			if($res>0) 
			{
			mysqli_query($connect,"update dam_details set av_height=av_height-$rn where id=".$r1['id']."");
			}
		
		
		}
		else
		{
		$res=$rs1['av_height']+$rn;
			if($res<$rs1['height']) 
			{
			
			mysqli_query($connect,"update dam_details set av_height=av_height+$rn where id=".$r1['id']."");
			}
		}
	
	?>
  	<div class="col-md-4">
		<h3><?php echo "".$r1['name']; ?></h3>
    	<p><img src="upload/<?php echo $r1['photo']; ?>" width="150" height="150"></p>	
		<p><?php echo "Location: ".$r1['location']; ?></p>
		
		<p><?php echo "Dam Height: ".$r1['height']." Feet<br> Total Storage: ".$r1['storage']." tmc"; ?>
		
		</p>
		<?php
		
		$avh=$r1['height']-$r1['av_height'];
		$avh1=$avh-7;
				if($avh1<=7)
				{
				$rainfall=rand(16,20);
				echo "Rainfall: ".$rainfall."mm";
				
				
					if($r1['sms_st']=="0")
					{
				$mess="".$r1['name'].", water reached ".$r1['av_height']." feet";
				?><span style="color:#FF0000"><?php echo $mess; ?>!!!</span><?php
				
				$q4=mysqli_query($connect,"select * from dam_user where dam_id='".$r1['id']."' order by id desc limit 0,3");
				while($r4=mysqli_fetch_array($q4))
				{
				$mobile=$r4['mobile'];
				$name=$r4['name'];
				echo '<iframe src="http://iotcloud.co.in/testsms/sms.php?sms=emr&name='.$name.'&mess='.$mess.'&mobile='.$mobile.'" width="10" height="10" ></iframe>'; 
				}
				mysqli_query($connect,"update dam_details set sms_st=1 where id=".$r1['id']."");
				
				$mq=mysqli_query($connect,"select max(id) from dam_alert");
$mr=mysqli_fetch_array($mq);
$id=$mr['max(id)']+1;
mysqli_query($connect,"insert into dam_alert(id,damid,dam,height) values($id,'".$r1['id']."','".$r1['name']."','".$r1['av_height']."')");
					}
				
					?>
			
		
		<p style="color:#FF0000">Alert: Water Overflow, <?php echo $r1['av_height']; ?> Feet</p>
				<?php
				}
				else
				{
				mysqli_query($connect,"update dam_details set sms_st=0 where id=".$r1['id']."");
		?>
		
			<?php
			$rainfall=rand(1,6);
			?>
		Rainfall: <?php echo $rainfall; ?>mm
		<p style="color:#0033CC">Currently Available: <?php echo $r1['av_height']; ?> Feet</p>
				<?php
				}
				?>
		

		
  	</div>
	<?php
	}
	?>  
  </div>
  
  
  
  <script>
//Using setTimeout to execute a function after 5 seconds.
setTimeout(function () {
   //Redirect with JavaScript
   window.location.href= 'page2.php?sid=<?php echo $sid; ?>';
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