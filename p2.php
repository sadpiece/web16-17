<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інформація про автомобілі</title>
</head>
<body>

<h3>Інформація про автомобілі</h3>

<?php
function printAutoTable($sqlQuery, $db)
{
    $result = mysqli_query($db, $sqlQuery);

    if (!$result) {
        echo "<p>Помилка запиту: " . mysqli_error($db) . "</p>";
        return;
    }

    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    $isHeaderPrinted = false;

    while ($myrow = mysqli_fetch_assoc($result)) {
        if (!$isHeaderPrinted) {
            echo "<tr>";
            foreach ($myrow as $columnName => $value) {
                echo "<th>" . htmlspecialchars($columnName) . "</th>";
            }
            echo "</tr>";
            $isHeaderPrinted = true;
        }

        echo "<tr>";
        foreach ($myrow as $value) {
            echo "<td>" . htmlspecialchars((string)$value) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
}

$db = mysqli_connect("localhost", "root", "");

if (!$db) {
    die("<p>Помилка підключення до MySQL: " . mysqli_connect_error() . "</p>");
}

if (!mysqli_select_db($db, "avto")) {
    die("<p>Не вдалося обрати базу даних avto.</p>");
}

$insertQuery = "INSERT INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES ('A7', 'BMW', '2007-01-11', 'grey', 30000)";
$insertResult = mysqli_query($db, $insertQuery);

if ($insertResult) {
    echo "<p>Новий запис успішно додано до таблиці</p>";
} else {
    echo "<p>Помилка додавання запису: " . mysqli_error($db) . "</p>";
}

printAutoTable("SELECT * FROM auto", $db);

mysqli_close($db);
?>

</body>
</html>