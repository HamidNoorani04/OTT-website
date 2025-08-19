<?php
$movies = array(
    array('id' => 1, 'title' => '3 Idiots', 'genre' => 'Comedy/Drama', 'year' => 2009,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/d/df/3_idiots_poster.jpg',
          'video' => 'https://hubstream.art/#mir1xu'), 
    array('id' => 2, 'title' => 'Dangal', 'genre' => 'Sports/Drama', 'year' => 2016,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/9/99/Dangal_Poster.jpg',
          'video' => 'https://hubstream.art/#85be9b'), 
    array('id' => 3, 'title' => 'Sitaare Zameen Par', 'genre' => 'Family/Drama', 'year' => 1975,
          'image' => 'https://image.tmdb.org/t/p/w500/adYjCJGSNiL7CIaDW3g0Bcg7r2Z.jpg',
          'video' => 'https://hubstream.art/#dqfa3h'),
    array('id' => 4, 'title' => 'PK', 'genre' => 'Comedy/Drama', 'year' => 2014,
          'image' => 'https://upload.wikimedia.org/wikipedia/en/c/c3/PK_poster.jpg',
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

// Check filter
$filter = isset($_GET['filter']) ? strtoupper($_GET['filter']) : null;

// Filter movies if letter selected
if ($filter) {
    if ($filter === "0-9") {
        $movies = array_filter($movies, function($movie) {
            return preg_match('/^[0-9]/', $movie['title']);
        });
    } else {
        $movies = array_filter($movies, function($movie) use ($filter) {
            return strtoupper(substr($movie['title'], 0, 1)) === $filter;
        });
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Movies | Sasta Netflix</title>
  <style>
    body {font-family: Arial, sans-serif; background:#111; color:#fff; margin:0; padding:0;}
    header {background:#222; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;}
    header h1 {color:#f39c12; margin:0;}
    nav a {color:#fff; margin:0 12px; text-decoration:none; font-weight:bold;}
    nav a:hover {color:#f39c12;}
    .container {max-width:1200px; margin:30px auto; padding:20px;}
    h2 {color:#f39c12; margin-bottom:15px;}
    .alphabet {text-align:center; margin-bottom:20px;}
    .alphabet a {
      display:inline-block; 
      margin:3px; 
      padding:6px 10px; 
      background:#333; 
      color:#fff; 
      border-radius:4px; 
      text-decoration:none;
      font-weight:bold;
    }
    .alphabet a:hover {background:#f39c12; color:#111;}
    .alphabet a.active {background:#e67e22; color:#fff;}
    .grid {display:grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap:20px;}
    .card {background:#1c1c1c; border-radius:12px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.5); transition:0.3s;}
    .card:hover {transform:scale(1.05);}
    .card img {width:100%; height:320px; object-fit:cover;}
    .card-body {padding:12px;}
    .card-body h3 {margin:0 0 10px; font-size:18px; color:#fff;}
    .card-body p {margin:5px 0; color:#ccc;}
    .btn {display:inline-block; margin-top:10px; padding:8px 12px; background:#e67e22; color:#fff; border-radius:6px; text-decoration:none; font-weight:bold;}
    .btn:hover {background:#d35400;}
    footer {background:#222; text-align:center; padding:15px; margin-top:30px; color:#aaa; font-size:14px;}
  </style>
</head>
<body>
  <header>
    <h1>Sasta Netflix</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="movie.php">Movies</a>
      <a href="about.php">About</a>
    </nav>
  </header>

  <div class="container">
    <h2>🎬 Explore Movies</h2>
    <p>Browse our collection of movies across genres. Click on any title to start watching instantly.</p>
    
    <!-- Alphabet Filter -->
    <div class="alphabet">
      <a href="movie.php" class="<?php echo !$filter ? 'active' : ''; ?>">Show All</a>
      <a href="?filter=0-9" class="<?php echo $filter==='0-9' ? 'active' : ''; ?>">#</a>
      <?php foreach (range('A','Z') as $letter): ?>
        <a href="?filter=<?php echo $letter; ?>" class="<?php echo $filter===$letter ? 'active' : ''; ?>">
          <?php echo $letter; ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="grid">
      <?php if (!empty($movies)): ?>
        <?php foreach ($movies as $movie): ?>
          <div class="card">
            <img src="<?php echo $movie['image']; ?>" alt="<?php echo $movie['title']; ?>">
            <div class="card-body">
              <h3><?php echo $movie['title']; ?></h3>
              <p><?php echo $movie['genre']; ?> (<?php echo $movie['year']; ?>)</p>
              <a class="btn" href="<?php echo $movie['video']; ?>" target="_blank">▶ Watch Now</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No movies found for "<?php echo htmlspecialchars($filter); ?>"</p>
      <?php endif; ?>
    </div>
  </div>

  <footer>
    <p>© 2025 CineStream | Built by Hamid Noorani</p>
  </footer>
</body>
</html>
