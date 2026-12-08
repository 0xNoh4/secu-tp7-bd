<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Student Info</title>
    <style>
        body {
            width: 100%;
            display: flex;
            align-items: center;
            flex-direction: column;
        }
        form {
            display: flex;
            align-items: left;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 10px;
        }
        form .form_field {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form label {
            font-size: 16px;
            font-weight: 600;
        }
        .cancel_link,
        input[type="submit"] {
            padding: 4px 8px;
            border: 1px solid #767676;
            border-radius: 3px;
            background: #efefef;
            color: #000;
            text-decoration: none;
            font-size: 13.33px;
        }
    </style>
</head>
<body>
    <form action="modifyPerson.php" method="post"> <!-- send the data to modifyPerson.php with POST -->
        <label for="">ID:</label>
        <input type="number" name="id" class="form_field" required> <!-- id of the person to modify (required) -->

        <label for="">New Nom:</label>
        <input type="text" name="nom" class="form_field"> <!-- new last name -->

        <label for="">New Prenom:</label>
        <input type="text" name="prenom" class="form_field"> <!-- new first name -->

        <label for="">new Points:</label>
        <input type="number" name="points" class="form_field"> <!-- new points -->

        <div class="buttons">
            <input type="submit" name="modify" value="modify"> <!-- submit the form -->
            <a href="index.php" class="cancel_link">Annuler</a>
        </div>
    </form>
</body>
</html>