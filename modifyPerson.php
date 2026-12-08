<?php
    // Direct visit (POST) -> go to the form
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formModify.php"); // send the user to the add form
        exit(); // stop the script after redirecting
    }

    // $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT); // validate the id as an integer (false if invalid)
    $newNom = trim($_POST['nom'] ?? ''); // get the last name and remove surrounding spaces
    $newPrenom = trim($_POST['prenom'] ?? ''); // get the first name and remove surrounding spaces
    $newPoints = filter_var($_POST['points'] ?? '', FILTER_VALIDATE_INT); // validate points as an integer (false if invalid)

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
        $stmt = $pdo->prepare("UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id"); // prepared UPDATE query for the person with this id
        
        // $personnes = $pdo->query("SELECT nom, prenom, points FROM person WHERE id = :id")
        //             ->fetchAll(PDO::FETCH_ASSOC);

        // $personnes->execute([
        //     'id' => $id
        // ]);

        // if (empty($newNom)) {
        //     foreach($personnes as $p) {
        //         $newNom = htmlspecialchars($p['nom']);
        //     }
        // }
        // if (empty($newPrenom)) {
        //     foreach($personnes as $p) {
        //         $newPrenom = htmlspecialchars($p['prenom']) ;
        //     }
        // }
        // if (empty($newPoints)) {
        //     foreach($personnes as $p) {
        //         $newPoints = htmlspecialchars($p['points']) ;
        //     }
        // }

        $stmt->execute([ // run the update with these values
            ':id' => $id, // which person to update
            ':nom' => $newNom, // new last name
            ':prenom' => $newPrenom, // new first name
            ':points' => $newPoints // new points
        ]);

    }

    header("Location: index.php"); // go back to the main page
    exit(); // stop the script

