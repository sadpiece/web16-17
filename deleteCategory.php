<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Видалення категорії</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $categoryId = getPostInt("id");

        if ($categoryId > 0) {
          $imagesToDelete = [];
          $stmtImages = executePrepared(
            $db,
            "SELECT `image` FROM `products` WHERE `category_id` = ?",
            "i",
            [$categoryId]
          );

          if ($stmtImages) {
            $resultImages = mysqli_stmt_get_result($stmtImages);
            if ($resultImages) {
              while ($imageRow = mysqli_fetch_assoc($resultImages)) {
                $imagesToDelete[] = $imageRow["image"];
              }
            }
            mysqli_stmt_close($stmtImages);
          }

          $stmtDeleteProducts = executePrepared(
            $db,
            "DELETE FROM `products` WHERE `category_id` = ?",
            "i",
            [$categoryId]
          );
          if ($stmtDeleteProducts) {
            mysqli_stmt_close($stmtDeleteProducts);
          }

          $stmtDeleteCategory = executePrepared(
            $db,
            "DELETE FROM `categories` WHERE `category_id` = ?",
            "i",
            [$categoryId]
          );

          if ($stmtDeleteCategory) {
            $affectedRows = mysqli_stmt_affected_rows($stmtDeleteCategory);
            mysqli_stmt_close($stmtDeleteCategory);

            if ($affectedRows > 0) {
              foreach ($imagesToDelete as $imagePath) {
                deleteProductImage($imagePath);
              }
              echo "<p>Категорію та всі її товари успішно видалено.</p>";
            } else {
              echo "<p>Категорію з таким ID не знайдено.</p>";
            }
          } else {
            echo "<p>Помилка видалення категорії</p>";
          }
        } else {
          echo "<p>Некоректний ID категорії.</p>";
        }
      } else {
        echo "<p>ID категорії не вказано.</p>";
      }

      echo "<p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";

      mysqli_close($db);
    ?>
  </body>
</html>