<?php
require_once __DIR__ . '/../vendor/autoload.php';

// Note: This script is intended to be run from the host machine.
// It uses a DSN that connects to the database via the port exposed on the host.
$dsn = 'pgsql:host=localhost;port=5532;dbname=silverorange';
$user = 'silverorange';
$password = 'silverorange';

try {
    $pdoconnection = new PDO(
        $dsn,
        $user,
        $password,
        [
             PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    $sql_files = [
        __DIR__ . '/../sql/authors.sql',
        __DIR__ . '/../sql/posts.sql',
    ];

    foreach ($sql_files as $sql_file) {
        $sql = file_get_contents($sql_file);
        $pdoconnection->exec($sql);
        echo "Imported $sql_file
";
    }

    echo "Database import successful.
";

} catch (PDOException $e) {
    echo "Database import failed: " . $e->getMessage() . "
";
    exit(1);
}
