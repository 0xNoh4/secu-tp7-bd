<?php
    if ($_SERVER["REQUEST_METHOD"] !== "GET") { // if the request is not a GET
        header("Location: index.php"); // redirect to the main page
        exit(); // stop the script after redirecting
    }

    // configuration for the database connection
    $host = "localhost"; // database server address
    $user = "root"; // database username
    $password = "root"; // database password
    $dbname = "db_persons"; // name of the database to use
    $port = 3306; // default MySQL port

    // data source name
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port; // build the connection string for PDO

    // create a new PDO instance
    try {
        $pdo = new PDO($dsn, $user, $password); // create a new PDO instance
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // set error mode to exception
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage()); // if connection fails, display the error message and stop the script
    }

    // select from person
    $personnes = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id") // get all people sorted by id
                    ->fetchAll(PDO::FETCH_ASSOC); // return all rows as associative arrays (column name => value)

    header("Content-Type: application/json"); // tell the browser the response is JSON
    echo json_encode($personnes ?? [], JSON_PRETTY_PRINT); // output the people list as formatted JSON (empty array if none)
    exit(); // stop the script
?>
