<?php
include("dbconnect.php");
extract($_REQUEST);
$rdate=date("d-m-Y");
$ch1=mktime(date('h')+5,date('i')+30,date('s'));
$rtime=date('h:i:s A',$ch1);

$mq=mysqli_query($connect,"select max(id) from dam_det");
$mr=mysqli_fetch_array($mq);
$id=$mr['max(id)']+1;

$ss=explode("/",$status);
$bc=$ss[0];
$qry=mysqli_query($connect,"insert into dam_det(id,details,sms_st,bcode,rdate,rtime) values($id,'$status','0','$bc','$rdate','$rtime')");
if($qry)
{
echo "success";
}
else
{
echo "failed";
}

//iot_fa

//$mq1=mysqli_query($connect,"select * from dam_data where id=1");
//$mr1=mysqli_fetch_array($mq1);
//echo $mr1['home'];
?>