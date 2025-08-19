<?php
// Simple OTT Platform - College Project
session_start();

// Movie array with video links
$movies = array(
    array('id' => 1, 'title' => '3 Idiots', 'genre' => 'Comedy/Drama', 'year' => 2009,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/d/df/3_idiots_poster.jpg',
          'video' => 'https://hubstream.art/#mir1xu'), 
    array('id' => 2, 'title' => 'Dangal', 'genre' => 'Sports/Drama', 'year' => 2016,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/9/99/Dangal_Poster.jpg',
          'video' => 'https://hubstream.art/#85be9b'), 
    array('id' => 3, 'title' => 'Sitaare Zameen Par', 'genre' => 'Family/Drama', 'year' => 2025,
          'image' => 'https://image.tmdb.org/t/p/w500/adYjCJGSNiL7CIaDW3g0Bcg7r2Z.jpg',
          'video' => 'https://hubstream.art/#dqfa3h'),
    array('id' => 4, 'title' => 'PK', 'genre' => 'Comedy/Drama', 'year' => 2014,
          'image' => 'https://catimages.org/images/2025/02/07/PK.2014.jpg',
          'video' => 'https://hubstream.art/#d9b1t'),
    array('id' => 5, 'title' => 'Kabir Singh', 'genre' => 'Romance/Drama', 'year' => 2019,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/d/dc/Kabir_Singh.jpg',
          'video' => 'https://hubstream.art/#6bmkx'),
    array('id' => 6, 'title' => 'Superman (2025)', 'genre' => 'Adventure/Action', 'year' => 2025,
          'image' => 'https://image.tmdb.org/t/p/w400/ombsmhYUqR4qqOLOxAyr5V8hbyv.jpg',
          'video' => 'https://hubstream.art/#r8xrk6'), 
    array('id' => 7, 'title' => 'Baaghi 3', 'genre' => 'Action/Drama', 'year' => 2020,
          'image' => 'https://image.tmdb.org/t/p/w400/14nxzkz2ZE0BXoywF6UnP5rjfcL.jpg',
          'video' => 'https://hubstream.art/#twprdk'), 
    array('id' => 8, 'title' => 'Smurfs (2025)', 'genre' => 'Animated/Family', 'year' => 2025,
          'image' => 'https://image.tmdb.org/t/p/w500/8o6lkhL32xQJeB52IIG1us5BVey.jpg',
          'video' => 'https://hubstream.art/#eltcip'),      
);

$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

$filtered_movies = $movies;
if (!empty($search)) {
    $filtered_movies = array();
    foreach ($movies as $movie) {
        if (strpos(strtolower($movie['title']), strtolower($search)) !== false) {
            $filtered_movies[] = $movie;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movies - Sasta Netflix</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function playMovie(url) {
            window.open(url, "_blank"); 
        }
    </script>
</head>
<body>
    <!-- Navbar -->
    <?php include 'header.php'; ?>


    <!-- Search Section -->
    <div class="search-section">
        <div class="container" style="margin: -50px 0px 0px 500px;">
            <form method="POST">
                <input type="text" name="search" placeholder="Search movies..." value="<?php echo $search; ?>">
                <button type="submit">Search</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <main class="container">
        <h2>
            <?php if (!empty($search)): ?>
                Search Results for "<?php echo $search; ?>"
            <?php else: ?>
                All Movies
            <?php endif; ?>
        </h2>

        <div class="movies-grid">
            <?php if (empty($filtered_movies)): ?>
                <p class="no-results">No movies found!</p>
            <?php else: ?>
                <?php foreach ($filtered_movies as $movie): ?>
                    <div class="movie-card">
                        <img src="<?php echo $movie['image']; ?>" alt="<?php echo $movie['title']; ?>">
                        <div class="movie-info">
                            <h3><?php echo $movie['title']; ?></h3>
                            <p>Genre: <?php echo $movie['genre']; ?></p>
                            <p>Year: <?php echo $movie['year']; ?></p>
                            <button onclick="playMovie('<?php echo $movie['video']; ?>')">Watch Now</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Sasta Netflix - Hamid Noorani</p>
        </div>
    </footer>
</body>
</html>
