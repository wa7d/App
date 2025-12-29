<?php include 'cdb.php';?>
<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
        <!--<meta http-equiv="refresh" content="10;URL=http://localhost/bb/webmobile/index.html">-->

		<meta name="viewport" content="width=device-width,initial-scale=1">
		<title>قريبا</title>
		<link rel="stylesheet" href="themes/Bootstrap.css">
		<link rel="stylesheet" href="themes/jquery.mobile.structure-1.4.0.min.css" />
		<link rel="stylesheet" href="themes/jquery.mobile.icons.min.css" />
		<script src="themes/jquery-1.8.2.min.js"></script>
		<script src="themes/jquery.mobile-1.4.0.min.js"></script>

         	<style>

.ui-body-w {
    font-weight: bold;
    color: brown  rgba(0, 0, 0, 0.4);
    background-color: orange;
	background:url(03-l.jpg) no-repeat center center fixed;
    	-webkit-background-size: cover;
  	-moz-background-size: cover;
  	-o-background-size: cover;
  	background-size: cover;
  	overflow-x: hidden;
      font-weight: bold      ;
	  rgba(0, 0, 0, 0.4);
	  color:#FFF;


}
#t a:hover{
		background:url(08.jpg);
		color:#FFF;

	background-color:#999;  rgba(0, 0, 0, 0.4);}
#he{
	float:!important;
width:245px;}

		</style>
</head>
<body>



   <div data-role="page" data-theme="e" id='soon'  class ="ui-body-w">

			<div data-role="header" data-position="inline">


                                            <a href="#" data-rel="back" rel='external' data-iconpos="notext" data-transition="none" data-role="button" data-icon="back" title="Home"></a>

                           	<h1  style=" border-radius: 2em; "> مرحبا <br>بك</h1>

			</div>
            	<a  data-role ="button" align="center"  style=" border-radius: 2em; ">   قريبا    </a>
			<div data-role="content" class ="ui-body-w" data-theme="a" align="center"  style=" border-radius: 2em; ">


                       <img src='images/soon.jpg' width="100%" height="400" />



             </div>

		</div>



</body>

</html>
