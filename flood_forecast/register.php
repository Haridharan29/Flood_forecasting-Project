<?php
session_start();
include("dbconnect.php");
extract($_REQUEST);

$msg="";
$id="";
if(isset($btn))
{

		$qq=mysqli_query($connect,"select * from dam_user where uname='$uname'");
		$nn=mysqli_num_rows($qq);
		if($nn==0)
		{
$mq=mysqli_query($connect,"select max(id) from dam_user");
$mr=mysqli_fetch_array($mq);
$id=$mr['max(id)']+1;

$ins=mysqli_query($connect,"insert into dam_user(id,name,mobile,email,uname,pass,status) values($id,'$name','$mobile','$email','$uname','$pass','1')");
					if($ins)
					{
					$mess="Dear $name, Dam Operator Username: $uname, Password: $pass";
					?>
					
 <iframe src="http://iotcloud.co.in/testmail/testmail1.php?message=<?php echo $mess; ?>&email=<?php echo $email; ?>&subject=Dam Operator" width="10" height="10" frameborder="0"></iframe>
					<?php
					$msg="ok";
					?>
					
					<?php
					}
		}
		else
		{
		$msg="fail";
		}
}
/////////////////
if($act=="del")
{
mysqli_query($connect,"delete from dam_user where id=$did");
?>
<script language="javascript">
window.location.href="register.php";
</script>
<?php
}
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
<script language="javascript">
function validate()
{
	if(document.form1.name.value=="")
	{
	alert("Enter the Name");
	document.form1.name.focus();
	return false;
	}

	if(document.form1.mobile.value=="")
	{
	alert("Enter the Mobile No.");
	document.form1.mobile.focus();
	return false;
	}
	if(isNaN(document.form1.mobile.value))
	{
	alert("Invalid Mobile No.");
	document.form1.mobile.select();
	return false;
	}
	if(document.form1.mobile.value.length!=10)
	{
	alert("Mobile No. must be 10 digits!");
	document.form1.mobile.select();
	return false;
	}
	if(document.form1.email.value=="")
	{
	alert("Enter the Email");
	document.form1.email.focus();
	return false;
	}
	if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.form1.email.value))  
	{
	
	}
	else
	{
	alert("Invalid E-mail!");
	document.form1.email.select();
	return false;
	}
	if(document.form1.uname.value=="")
	{
	alert("Enter the Username");
	document.form1.uname.focus();
	return false;
	}
	if(document.form1.pass.value=="")
	{
	alert("Enter the Password");
	document.form1.pass.focus();
	return false;
	}
	
return true;
}
</script>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-light pt-3 d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <p><i class="fa fa-envelope mr-2"></i>flood@info.com</p>
                        <p class="text-body px-3">|</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+012 345 6789</p>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-primary pl-3" href="">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="" class="navbar-brand">
                    <h1 class="m-0 text-primary"><span class="text-dark">Flood</span> Forecasting</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="admin.php" class="nav-item nav-link">Home</a>
						<a href="register.php" class="nav-item nav-link active">Dam Operator</a>
						<a href="contact2.php" class="nav-item nav-link">Aadhar Database</a>
						<a href="http://localhost:5000/" class="nav-item nav-link">Analysis</a>
						<a href="logout.php" class="nav-item nav-link">Logout</a>
                        <!--<a href="about.html" class="nav-item nav-link">About</a>
                        <a href="service.html" class="nav-item nav-link">Services</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu border-0 rounded-0 m-0">
                                <a href="blog.html" class="dropdown-item">Blog Grid</a>
                                <a href="single.html" class="dropdown-item">Blog Detail</a>
                                <a href="destination.html" class="dropdown-item">Destination</a>
                                <a href="guide.html" class="dropdown-item">Travel Guides</a>
                                <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link">Contact</a>-->
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0">
        <div id="header-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/rn1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3"></h4>
                            <h1 class="display-3 text-white mb-md-4">Flood Alert</h1>
                            
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/rn1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3"></h4>
                            <h1 class="display-3 text-white mb-md-4">Flood Alert</h1>
                            
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n2"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n2"></span>
                </div>
            </a>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Booking Start -->
    <div class="container-fluid booking mt-5 pb-5">
        <div class="container pb-5">
            <div class="bg-light shadow" style="padding: 30px;">
                <div class="row">
					
					<div class="col-md-5">
					<h4>Dam Operator Information</h4>
					<?php
					$i=0;
					$q1=mysqli_query($connect,"select * from dam_user");
					while($r1=mysqli_fetch_array($q1))
					{
					$i++;
					?>
					<table class="table">
					<tr>
					<td width="91%"><?php echo $i.") Dam Operator: ".$r1['name']; ?></td>
					</tr>
					<tr>
					  <td><?php echo "Mobile No.: ".$r1['mobile']; ?></td>
					</tr>
					<tr>
					  <td><?php echo "Email: ".$r1['email']; ?></td>
					</tr>
					
					<tr>
					  <td align="right"><?php echo '<a href="register.php?act=del&did='.$r1['id'].'">Delete</a>'; 
					  
					 // echo '<a href="monitor.php?sid='.$r1['id'].'">Monitor</a>';
					  ?></td>
					</tr>
					</table>
					
					<hr>
					<p>&nbsp;</p>
					
					<?php
					}
					?>
					</div>
					<div class="col-md-1"></div>
                    <div class="col-md-5">
					<h4>Add Dam Operator</h4>
					
					<?php
					if($msg=="ok")
					{
					?>
					
					<span style="color:#009900">Added Success</span>
					<script>
//Using setTimeout to execute a function after 5 seconds.
setTimeout(function () {
   //Redirect with JavaScript
   window.location.href= 'register.php';
}, 3000);
</script>
					<script>
  // window.location.href= 'reg.php?uid=<?php //echo $id; ?>';
</script>
					<?php
					}
					if($msg=="fail")
					{
					?><span style="color:#FF0000">Already Exist!</span>
					<?php
					}
					?>
				
					<form name="form1" method="post" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
							Name
							</div>
							<div class="col-md-6">
                                <input type="text" name="name" class="form-control p-4 datetimepicker-input" placeholder="" />
                            </div>
							
						</div>
						<br>
						
						<div class="row">
							<div class="col-md-6">
							Mobile No.
							</div>
							<div class="col-md-6">
                               <input type="text" name="mobile" maxlength="10" class="form-control p-4 datetimepicker-input" placeholder="" />
                            </div>
							
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
							Email
							</div>
							<div class="col-md-6">
                               <input type="text" name="email" class="form-control p-4 datetimepicker-input" placeholder="" />
                            </div>
							
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
							Username
							</div>
							<div class="col-md-6">
                                <input type="text" name="uname"  class="form-control p-4 datetimepicker-input" placeholder="" />
                            </div>
							
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
							Password
							</div>
							<div class="col-md-6">
                                <input type="password" name="pass" class="form-control p-4 datetimepicker-input" placeholder="" />
                            </div>
							
						</div>
						
						<br>
						
                        <div class="row">
						
                            <div class="col-md-6">
                              
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-primary btn-block" type="submit" name="btn" style="height: 47px; margin-top: -2px;" onClick="return validate()">Add</button>
                            </div>
                            
						
                        </div>
					</form>
					
					
					
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->


    <!-- About Start -->
   
    <!-- About End -->


    <!-- Feature Start -->
  
    <!-- Feature End -->


    <!-- Destination Start -->
   
    <!-- Destination Start -->


    <!-- Service Start -->
    
    <!-- Service End -->


    <!-- Packages Start -->
    
    <!-- Packages End -->


    <!-- Registration Start -->
   
    <!-- Registration End -->


    <!-- Team Start -->
    
    <!-- Team End -->


    <!-- Testimonial Start -->
    
    <!-- Testimonial End -->


    <!-- Blog Start -->
  
    <!-- Blog End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="" class="navbar-brand">
                    <h1 class="text-primary"><span class="text-white"><?php include("title.php"); ?></span></h1>
                </a>
                <p>Rainfall is a measurement of how much water falls as rain in a certain period of time. Rainfall is measured by collecting rain water across different areas and times.</p>
                <h6 class="text-white text-uppercase mt-4 mb-3" style="letter-spacing: 5px;">Follow Us</h6>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary btn-square" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Our Services</h5>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>About</a>
                    <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Services</a>
                    <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>Blog</a>
                </div>
            </div>
           
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Contact Us</h5>
                <p><i class="fa fa-map-marker-alt mr-2"></i>Tamilnadu</p>
                <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
                <p><i class="fa fa-envelope mr-2"></i>flood@info.com</p>
                
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white-50"><?php include("title.php"); ?><a href="#"></a></a>
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <p class="m-0 text-white-50"><a href="https://htmlcodex.com"></a>
                </p>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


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