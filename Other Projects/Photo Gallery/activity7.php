<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Photo Gallery</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/lightbox.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="js/lightbox.js"></script>
    <style>
	
		body {
        background-color: #212529;  
    }
        .thumbnail img{
            width: 350px;
            height: 200px;
        }
		
		 h3 {
        color: #fff;
		text-align: center;
    }
		.navbar {
        background-color:  #000;
		border: 2px solid #000;
    }
	
		.navbar .nav > li > a {
        color: #fff;
		
    }
	
		 .navbar .navbar-brand {
        color: #fff;
		
    }
	
		 footer p {
        color: #fff;
    }
	
	 h3 {
        font-family: 'Times New Roman', sans-serif;
    }
	
		.navbar {
        font-family: 'Times New Roman' , times,serif;
    }
    .navbar .navbar-brand,
    .navbar .nav > li > a {
        font-family: 'Times New Roman', times,serif;
    }
	
	.navbar .navbar-brand {
        font-size: 24px; /* Font size for the navbar brand */
        font-weight: bold;
    }
    .navbar .nav > li > a {
        font-size: 18px; /* Font size for navbar links */
        font-weight: 400;
		
		h3 {
        font-size: 28px; /* Header font size */
        font-weight: bold;
		
		
        </style>

</head>
<body>
<nav class="navbar navbar-default">
    <div class="container">
    <div class="navbar-header">
        <div class="navbar-brand">Photo Gallery</div>
</div>

<ul class="nav navbar-nav navbar-right">
    <li><a href="activity7.php">Home</a></li>
    <li><a href="Jujutsu kaisen.php">Jujutsu Kaisen</a></li>
    <li><a href="others.php">Others</a></li>
</ul>
</div>
</nav>

<div class="container">
    <div class="row">
    <div class="col-md-10 col-md-offset-1">
    <div class="carousel slide" data-ride="carousel" id="slider">
    <ol class="carousel-indicators">
        <li data-target="#slider" data-slide-to="0" class="active"></li>
        <li data-target="#slider" data-slide-to="1"></li>
        <li data-target="#slider" data-slide-to="2"></li>
        <li data-target="#slider" data-slide-to="3"></li>
</ol>

<div class="carousel-inner">
    <div class="item active">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8985.jpg"/>
</div>
<div class="item">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8987.jpg"/>
</div>
<div class="item">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8990.jpg"/>
</div>
<div class="item">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8992.jpg"/>
</div>
</div>
<a href="#slider" data-slide="prev" class="left carousel-control">
    <span class="glyphicon glyphicon-cheveron-left"></span>
</a>
<a href="#slider" data-slide="next" class="right carousel-control">
    <span class="glyphicon glyphicon-cheveron-right"></span>
</a>

</div>
</div>
</div>

<div class="page-header">
    <h3>Jujutsu Kaisen</h3>


</div>

<div class="row">
    <div class="col-md-4">
        <a href="#m1" data-toggle="modal" class="thumbnail">
            <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8999.jpg">
</a>
<div class="modal fade" id="m1">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-8999.jpg" class="img-thumbnail">
    </div>
    <div class="modal-footer">Gojo Satoru</div>
        </div>
    </div>
</div>

    </div>
    <div class="col-md-4">
        <a href="#m2" data-toggle="modal" class="thumbnail">
            <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-9002.jpg">
</a>
<div class="modal fade" id="m2">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="https://cdn.wallpaper.tn/large/Jujutsu-Kaisen-Manga-Wallpaper-9002.jpg" class="img-thumbnail">
    </div>
    <div class="modal-footer">School 2</div>
        </div>
    </div>
</div>
</div>

    <div class="col-md-4">
        <a href="#m3" data-toggle="modal" class="thumbnail">
            <img src="https://c.wallhere.com/photos/07/73/Jujutsu_Kaisen_anime_Anime_screenshot_Fushiguro_Toji_water_splash-2288920.jpg!d">
</a>
<div class="modal fade" id="m3">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="https://c.wallhere.com/photos/07/73/Jujutsu_Kaisen_anime_Anime_screenshot_Fushiguro_Toji_water_splash-2288920.jpg!d" class="img-thumbnail">
    </div>
    <div class="modal-footer">Fushiguro</div>
        </div>
    </div>
</div>
</div>

    <div class="col-md-4">
        <a href="#m4" data-toggle="modal" class="thumbnail">
            <img src="http://m.gettywallpapers.com/wp-content/uploads/2022/03/Yuta-Okkotsu-Background-Photos.webp">
</a>
<div class="modal fade" id="m4">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="http://m.gettywallpapers.com/wp-content/uploads/2022/03/Yuta-Okkotsu-Background-Photos.webp" class="img-thumbnail">
    </div>
    <div class="modal-footer">Yuta</div>
        </div>
    </div>
</div>
</div>

    <div class="col-md-4">
        <a href="#m5" data-toggle="modal" class="thumbnail">
            <img src="https://wallpapers.com/images/high/sukuna-sitting-unbothered-4k-nku51cj3gycxihkd.webp">
</a>
<div class="modal fade" id="m5">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="https://wallpapers.com/images/high/sukuna-sitting-unbothered-4k-nku51cj3gycxihkd.webp" class="img-thumbnail">
    </div>
    <div class="modal-footer">Sukuna</div>
        </div>
    </div>
</div>
</div>

    <div class="col-md-4">
        <a href="#m6" data-toggle="modal" class="thumbnail">
            <img src="https://c.wallhere.com/photos/40/2e/Jujutsu_Kaisen_Yuji_Itadori_uniform_hoods_pink_hair_undercut_hairstyle_candles_anime-2272320.jpg!d">
</a>
<div class="modal fade" id="m6">
<div class="modal-dialog">
    <div class="modal-ceontent">
        <div class="modal-header">Jujutsu Kaisen</div>
        <div class="modal-body">
        <img src="https://c.wallhere.com/photos/40/2e/Jujutsu_Kaisen_Yuji_Itadori_uniform_hoods_pink_hair_undercut_hairstyle_candles_anime-2272320.jpg!d" class="img-thumbnail">
    </div>
    <div class="modal-footer">Itadori Yuji</div>
        </div>
    </div>
</div>
</div>
</div>

<footer class="navbar navbar-default navbar-fixed-bottom">
    <div class="container">
        <p class="text-center" style="padding: 10px;">Created by Leo Zata</p>
    </div>
    </footer>

</body>
</html>