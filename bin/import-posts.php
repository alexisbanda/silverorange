<?php
// #### Start of automatically added table creation logic ####
require_once __DIR__ . '/../vendor/autoload.php';
use silverorange\DevTest\Config;
use silverorange\DevTest\Database;

try {
    $config = new Config();
    $db = (new Database($config->dsn))->getConnection();

    $sql_files = [
        __DIR__ . '/../sql/authors.sql',
        __DIR__ . '/../sql/posts.sql',
    ];

    foreach ($sql_files as $sql_file) {
        $sql = file_get_contents($sql_file);
        $db->exec($sql);
        echo "Imported $sql_file\n";
    }

    echo "Database table creation successful.\n";

} catch (PDOException $e) {
    // If the tables already exist, this will fail. We can ignore this error.
    echo "Database table creation failed (maybe tables already exist?): " . $e->getMessage() . "\n";
}
// #### End of automatically added table creation logic ####




$config = new Config();
$db = (new Database($config->dsn))->getConnection();

$data_dir = __DIR__ . '/../data';
$files = glob($data_dir . '/*.json');

foreach ($files as $file) {
    $json = file_get_contents($file);
    $data = json_decode($json, true);

    if ($data === null) {
        echo "Error decoding JSON from file: " . $file . "\n";
        continue;
    }


    // Import author if author is an object, otherwise just get the id
    if (is_array($data['author'])) {
        $author_id = $data['author']['id'];
        $author_full_name = $data['author']['full_name'];
        $author_created_at = $data['author']['created_at'];
        $author_modified_at = $data['author']['modified_at'];

        $stmt = $db->prepare('SELECT id FROM Authors WHERE id = :id');
        $stmt->execute(['id' => $author_id]);
        $existing_author = $stmt->fetch();

        if ($existing_author) {
            $stmt = $db->prepare('UPDATE Authors SET full_name = :full_name, created_at = :created_at, modified_at = :modified_at WHERE id = :id');
            $stmt->execute([
                'id' => $author_id,
                'full_name' => $author_full_name,
                'created_at' => $author_created_at,
                'modified_at' => $author_modified_at,
            ]);
        } else {
            $stmt = $db->prepare('INSERT INTO Authors (id, full_name, created_at, modified_at) VALUES (:id, :full_name, :created_at, :modified_at)');
            $stmt->execute([
                'id' => $author_id,
                'full_name' => $author_full_name,
                'created_at' => $author_created_at,
                'modified_at' => $author_modified_at,
            ]);
        }
    } else {
        $author_id = $data['author'];
    }

    // Import post
    $post_id = $data['id'];
    $post_title = $data['title'];
    $post_body = $data['body'];
    $post_created_at = $data['created_at'];
    $post_modified_at = $data['modified_at'];
    $post_published_at = $data['published_at'];
    $post_author_id = $author_id;

    $stmt = $db->prepare('SELECT id FROM Posts WHERE id = :id');
    $stmt->execute(['id' => $post_id]);
    $existing_post = $stmt->fetch();

    if ($existing_post) {
        $stmt = $db->prepare('UPDATE Posts SET title = :title, body = :body, created_at = :created_at, modified_at = :modified_at, published_at = :published_at, author = :author WHERE id = :id');
        $stmt->execute([
            'id' => $post_id,
            'title' => $post_title,
            'body' => $post_body,
            'created_at' => $post_created_at,
            'modified_at' => $post_modified_at,
            'published_at' => $post_published_at,
            'author' => $post_author_id,
        ]);
    } else {
        $stmt = $db->prepare('INSERT INTO Posts (id, title, body, created_at, modified_at, published_at, author) VALUES (:id, :title, :body, :created_at, :modified_at, :published_at, :author)');
        $stmt->execute([
            'id' => $post_id,
            'title' => $post_title,
            'body' => $post_body,
            'created_at' => $post_created_at,
            'modified_at' => $post_modified_at,
            'published_at' => $post_published_at,
            'author' => $post_author_id,
        ]);
    }

    echo "Imported post: " . $post_title . "\n";
}
