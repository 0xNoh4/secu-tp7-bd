<?php
    // Direct visit (POST) -> go to the form
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formDelete.php"); // send the user to the add form
        exit(); // stop the script after redirecting
    }

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    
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

    if ($id !== false) { // only continue if the id is valid
        // remove the person by his id
        $stmt = $pdo->prepare("DELETE FROM person WHERE id = :id"); // prepared DELETE query with an :id placeholder

        $stmt->execute([':id' => $id]); // run the query with the given id
    }

    header("Location: index.php"); // go back to the main page
    exit(); // stop the script
