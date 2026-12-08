<?php
    // Direct visit (POST) -> go to the form
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formAdd.php"); // send the user to the add form
        exit(); // stop the script after redirecting
    }

    $nom = trim($_POST['nom'] ?? ''); // get the last name and remove surrounding spaces
    $prenom = trim($_POST['prenom'] ?? ''); // get the first name and remove surrounding spaces
    $points = filter_var($_POST['points'] ?? '', FILTER_VALIDATE_INT); // validate points as an integer (false if invalid)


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


    // prepare the SQL statement to insert a new person
    $stmt = $pdo->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)"); // prepared query with named placeholders (protects against SQL injection)
    $stmt->bindParam(':nom', $nom); // bind the last name parameter
    $stmt->bindParam(':prenom', $prenom); // bind the first name parameter
    $stmt->bindParam(':points', $points); // bind the points parameter

    // excute the request add to the database
    $stmt->execute([ // run the query with these values
        ':id' => null, // let the database auto-generate the ID
        ':nom' => $nom, // last name value
        ':prenom' => $prenom, // first name value
        ':points' => $points // points value
    ]);

    header("Location: index.php"); // go to the main table page
    exit(); // stop the script
?>
