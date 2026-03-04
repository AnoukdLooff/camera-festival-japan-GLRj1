<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Line-up</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital@0;1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-rounded {
            font-variation-settings:
                    'FILL' 0,
                    'wght' 500,
                    'GRAD' 0,
                    'opsz' 48
        }

        body {
            padding: 0;
            margin: 0;
            background-color: #080505;
            color: #ffffff;
            font-family: Lato;
        }

        header {
            background-image: url("../media/header-background.jpg");
            background-size: cover;
            background-position: center;
            background-color: black;
            width: 100%;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header h1 {
            font-size: 40px;
            padding-left: 30px;
        }



        nav {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            padding-right: 30px;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
        }

        nav a:visited {
            color: #ffffff;
            text-decoration: none;
        }


        .dropdown {
            position: relative;
            display: none;

        }

        .hamburger {
            color: #ffffff;
            background-color:rgba(0, 0, 0, 0);
            border: none;
            padding-right: 30px;
            display: none;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #AA8556;
            min-width: 160px;
            z-index: 1;
        }

        .dropdown-content a {
            color: #ffffff;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #0C57F8;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }


        main {
            padding-left: 30px;
            padding-right: 30px;
        }

        .lineup {
            border: #CE8AA2 dashed 2px;
            display: grid;
            grid-template-columns: repeat(4,1fr); /* media queries to make less or more */
        }

        .lineup image {
            height: 200px;
        }

        .movie {
            display: flex;
            margin: 10px;
            padding: 10px;
        }

        .movie-image {
            margin-right: 20px;
        }

        .movie-info {
            flex: 1;
        }

        @media screen and (max-width: 1180px) {
            .hamburger {
                display: block;
            }
            .dropdown {
                display: inline-block;
            }
            nav {
                display: none;
            }
        }


        @media screen and (max-width: 1610px) {
            .lineup {
                grid-template-columns: repeat(3,1fr);
            }
        }

        @media screen and (max-width: 1234px) {
            .lineup {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media screen and (max-width: 845px) {
            .lineup {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<header>
    <h1>CAMERA JAPAN FESTIVAL</h1>
    <nav>
        <a href="home.html"><h2>Home</h2></a>
        <a href="info.html"><h2>Info</h2></a>
        <a href="tickets.html"><h2>Tickets</h2></a>
        <a href="contact.html"><h2>Contact</h2></a>
        <a href="programma.html"><h2>Programma</h2></a>

    </nav>
    <div class="dropdown">
        <button class="hamburger">
            <span class="material-symbols-rounded" style="font-size: 50px;">menu</span>
        </button>
        <div class="dropdown-content">
            <a href="home.html">Home</a>
            <a href="info.html">Info</a>
            <a href="tickets.html">Tickets</a>
            <a href="contact.html">Contact</a>
            <a href="programma.html">Programma</a>

        </div>
    </div>
</header>
<main>
    <h2>Line-up</h2>
    <section id="lineup" class="lineup">
        <?php
//        error_log($movies);
        if ($movies !== null) {
        foreach ($movies as $movie): ?>
            <div class="movie">
                <div class="movie-image">
                    <img src="media/<?= htmlspecialchars($movie['url']) ?>" alt="<?= htmlspecialchars($movie['name']) ?>" height="200px">
                </div>
                <div class="movie-info">
                    <h2><?= htmlspecialchars($movie['name']) ?></h2>
                    <p>Producer: <?= htmlspecialchars($movie['producer']) ?></p>
                    <p style="font-style: italic;">Release Year: <?= $movie['releaseYear'] ?></p>
                </div>
            </div>
        <?php endforeach; }?>
    </section>

</main>



</body>

</html>