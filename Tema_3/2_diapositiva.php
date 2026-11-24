<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Results</title>
</head>
<body>
    <?php
        if (!empty($_GET)) {
            $name = $_GET["name"];

            if (isset($_GET["role"])) {
                $roles = implode(", ", $_GET["role"]);
                echo "<p>$name has the following roles: $roles.</p>";
            } else {
                echo "<p>$name has no roles selected.</p>";
            }
        }
    ?>
</body>
</html>