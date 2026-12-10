<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Видалення товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $productId = getPostInt("id");

        if ($productId > 0) {
          $imagePath = "";
          $stmtImage = executePrepared(
            $db,
            "SELECT `image` FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
          );

          if ($stmtImage) {
            $resultImage = mysqli_stmt_get_result($stmtImage);
            if ($resultImage) {
              $imageRow = mysqli_fetch_assoc($resultImage);
              if ($imageRow) {
                $imagePath = $imageRow["image"];
              }
            }
            mysqli_stmt_close($stmtImage);
          }

          $stmtDelete = executePrepared(
            $db,
            "DELETE FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
          );

          if ($stmtDelete) {
            $affectedRows = mysqli_stmt_affected_rows($stmtDelete);
            mysqli_stmt_close($stmtDelete);

            if ($affectedRows > 0) {
              deleteProductImage($imagePath);
              echo "<p>Товар успішно видалено.</p>";
            } else {
              echo "<p>Товар з таким ID не знайдено.</p>";
            }
          } else {
              echo "<p>Помилка збереження товару. Можливо, обрану категорію вже видалено.</p>";
            }
        } else {
          echo "<p>Некоректний ID товару.</p>";
        }
      } else {
        echo "<p>ID товару не вказано.</p>";
      }

      echo "<p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";

      mysqli_close($db);
    ?>
  </body>
</html>