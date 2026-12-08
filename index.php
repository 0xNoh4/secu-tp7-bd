<?php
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
                    ->fetchAll(PDO::FETCH_ASSOC); // return all rows as associative arrays

    $totalPoints = $pdo->query("SELECT SUM(points) AS total FROM person") // sum the points of everyone
                    ->fetch(PDO::FETCH_ASSOC)['total'] ?? 0; // take the total (0 if the table is empty)
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>student manger</title>
        <link rel="stylesheet" href="style.css">
        <style>
            body {
                background-color: #fff;
                color: rgb(0, 0, 0);
            }
            .table_container tr th {
                background-color: #636363;
            }
            .table_container #container_summary {
                background-color: #636363;
            }
        </style>
    </head>
    <body>
        <div class="table_container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($personnes as $p) { /* loop over each person to build one table row */ ?>
                        <tr>
                            <td><?= htmlspecialchars($p['id']) /* print the id (escaped for safety) */ ?></td>
                            <td><?= htmlspecialchars($p['nom']) /* print the last name (escaped) */ ?></td>
                            <td><?= htmlspecialchars($p['prenom']) /* print the first name (escaped) */ ?></td>
                            <td><?= htmlspecialchars($p['points']) /* print the points (escaped) */ ?></td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>

            <div id="container_summary">
                <p id="p1"><?php echo count($personnes); /* number of rows in the table */ ?> line(s)</p>
                <p id="p2"></p>
                <p id="p3">Total points(s) = <?php echo $totalPoints; /* sum of all points */ ?></p>
            </div>

            <div class="buttons">
                <input type="button" value="view on console" id="onConsole">

                <form action="formAdd.php" method="get">
                    <button id="add_btn" type="submit">Add</button>
                </form>

                <form action="formDelete.php" method="post">
                    <?php if (!empty($personnes)): /* if the list has people */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete">
                    <?php else: /* if the list is empty */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete" disabled>
                    <?php endif; /* end of the list check */ ?>
                </form>

                <form action="formModify.php" method="post">
                    <input type="submit" value="modify" id="modify">
                </form>
            </div>
        </div>

        <script>
            document.getElementById("onConsole").addEventListener('click', () => { // when the "view on console" button is clicked
                fetch("dataJson.php") // request the people list from dataJson.php
                .then(res => res.json()) // convert the response to a JS object
                .then(data => console.log("data:", data)); // print the data in the browser console
            })
        </script>
    </body>
</html>
