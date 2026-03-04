<?php
//phpinfo();
//echo "Loaded php.ini: " . php_ini_loaded_file() . "\n";
//echo "Extension dir: " . ini_get('extension_dir') . "\n";
//print_r(PDO::getAvailableDrivers());
//var_dump(getenv('PHPRC'));
//var_dump(getenv('PHP_INI_SCAN_DIR'));
//var_dump(getenv('PHP_EXTENSION_DIR'));
//print_r(php_ini_scanned_files());
//ini_set('extension_dir', 'F:\mbo\jaar 1\programmeren\Program1\php-resources\php-8.4.8-Win32-vs17-x64\ext');
//echo ini_get('extension_dir');
$movies = [];
try {
    $pdo = new PDO('sqlite:lineup.sqlite');
    echo 'connection succesful this time';
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
        SELECT 
            mn.movie_name AS movie_name,
            mp.url AS poster_url,
            p.producer_name AS producer,
            ry.year AS release_year
        FROM movie_name mn
        JOIN movie_poster mp ON mn.ID = mp.movie_name_id
        JOIN producer p ON mn.producer_id = p.ID
        JOIN release_year ry ON mn.ID = ry.movie_name_id
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $movies[] = [
            'url' => $row['poster_url'],
            'name' => $row['movie_name'],
            'producer' => $row['producer'],
            'releaseYear' => (int)$row['release_year']
        ];
    }

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}


include "views/lineup_page_view.php";
