<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Додавання категорії</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $categoryName = getPostString("categoryName");

        if ($categoryName === "") {
          echo "<p>Введіть назву категорії.</p>";
        } else {
          $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE LOWER(`category_name`) = LOWER(?)",
            "s",
            [$categoryName]
          );

          if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);

            if ($checkResult && mysqli_num_rows($checkResult) > 0) {
              echo "<p>Категорія з такою назвою вже існує.</p>";
              mysqli_stmt_close($stmtCheck);
            } else {
              mysqli_stmt_close($stmtCheck);

              $stmt = executePrepared(
                $db,
                "INSERT INTO `categories` (`category_name`) VALUES (?)",
                "s",
                [$categoryName]
              );

              if ($stmt) {
                echo "<p>Категорію успішно додано.</p>";
                mysqli_stmt_close($stmt);
              } else {
                echo "<p>Помилка додавання категорії</p>";
              }
            }
          } else {
            echo "<p>Помилка перевірки категорії</p>";
          }
        }
      } else {
        echo "<p>Дані категорії не передано.</p>";
      }

      echo "<p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";

      mysqli_close($db);
    ?>
  </body>
</html>