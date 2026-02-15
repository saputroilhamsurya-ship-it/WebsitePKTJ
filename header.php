<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<title>PKTJ</title>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

	<style>
		body {
			background: #eef2f7;
		}

		.navbar {
			background: #002f6c;
			border: none;
		}

		.navbar .navbar-nav > li > a {
			color: #fff !important;
			font-weight: tahoma;
		}

		.navbar .navbar-nav > li > a:hover {
			background: #0059b3 !important;
		}

		.navbar-brand {
			color: #ffd966 !important;
			font-weight: bold;
		}

		.header {
			background: linear-gradient(135deg,#002f6c,#0059b3);
			color: white;
			padding: 30px;
			text-align: center;
		}

		.box {
			background: #ffffff;
			padding: 25px;
			margin-top: 20px;
			border-radius: 10px;
			box-shadow: 0 5px 15px rgba(0,0,0,0.1);
		}

		footer {
			background: #002f6c;
			color: #fff;
			text-align: center;
			padding: 15px;
			margin-top: 30px;
		}
	</style>
</head>

<body>

	<!-- HEADER -->
	<div class="header">
		<h1>PKTJ TEGAL</h1>
		<p>Politeknik Keselamatan Transportasi Jalan Tegal</p>
	</div>

	<div class="container">
		<!-- NAVBAR -->
		<nav class="navbar navbar-default">
			<div class="container-fluid">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
				</div>

				<div id="navbar" class="navbar-collapse collapse">
					<ul class="nav navbar-nav">
						<li class="active"><a href="index.php">Home</a></li>
						<li><a href="tentang.php">Tentang PKTJ</a></li>
						<li><a href="programstudi.php">Program Studi</a></li>
						<li><a href="download.php">Download</a></li>

					</ul>
				</div>
			</div>
		</nav>  
	<!-- FOOTER -->
	<footer>
		© 2026 PKTJ Tegal | Web Bootstrap
	</footer>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>
