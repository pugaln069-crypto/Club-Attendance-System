<!DOCTYPE html>
<html>
	<head>
		<title>Shusseki </title>
		<style>
			*{
				margin=0;
				padding=0;
			}
		
			body{
			    background: rgb(131,58,180);

background: linear-gradient(90deg, rgba(131,58,180,1) 0%, rgba(253,29,214,1) 50%, rgba(252,176,69,1) 100%);


filter: progid: DXImageTransform.Microsoft.gradient( startColorstr="#fd1dd6", endColorstr="#833ab4", GradientType=1 );
			}	

			header{
				background-color :plum;
				color : black;
				text-align:center;
				font-family: Monospace;
			}
			footer{
				color: black;
				text-align: center;
				padding: 30px;
				align-content:flex-end;
			}



			h3{
				color:#000000;
			}

			table{
				background-color:lightgray;
				border-collapse:collapse;
				border: 3px groove black;
			}

			td{
				padding:5px;
			}
			tr:hover{
				background-color:lightpink;
			}

			nav{
				background-color:#000000;
				padding:5px;
			}

			a{
				background-color:yellow;
				color:purple;
				padding:5px 25px;
				text-decoration:none;
				display:inline-block;
				border-radius:8px;
			}
			a:hover{
				background-color:cyan;
			}

			input,
			select,
			button{
				padding:5px;
				margin-top:5px;
				border-radius:8px;
			}

			input[type=submit]:hover{
				background-color:whitesmoke
				color:black
			}
			
        </style>
	</head>
	<body>







	
<header>
<!-- Tajuk sistem. Akan dipaparkan disebelah atas -->
<h1> KELAB KOMPUTER SMK USJ 12</h1>
<p>Sistem Pengesahan Kehadiran Ahli</p>
</header>



<nav>
<?PHP if (!empty($_SESSION['tahap'])and $_SESSION['tahap'] == "ADMIN") { ?>
	<!-- Menu admin : dipaparkan sekiranya admin telah login -->
	| <a href='index.php'                   >Laman Utama-1</a>
	| <a href='profil.php'                  >Profil</a>
	| <a href='kehadiran-rekod.php'         >Kaunter Kehadiran</a>
	| <a href='senarai-ahli.php'            >Senarai ahli</a>
	| <a href='senarai-aktiviti.php'        >Senarai Aktiviti</a>
	| <a href='kehadiran-laporan.php'       >Laporan Kehadiran</a>
	| <a href='logout.php'                  >Logout</a>
	| <hr>
<?php } else if(!empty($_SESSION['tahap']) and $_SESSION['tahap']== "AHLI BIASA"){?>
    <!-- Menu ahli biasa : dipaparkan sekiranya ahli telah login -->
    | <a href='index.php'     >Laman Utama-2</a>
    | <a href='profil.php'    >Profil</a>
    | <a href='logout.php'    >Logout</a>
    | <hr>
<?php } else { ?>
	<!-- menu Laman Utama : dipaparkan sekiranya admin atau ahli tidak login -->
	 | <a href='index.php'            >Laman Utama-3</a>
	 | <a href='login-borang.php'     >Daftar Masuk Ahli</a>
	 | <hr>
<?php } ?>

</nav>
<article>

