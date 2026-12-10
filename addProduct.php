<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Додавання товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $productName       = getPostString("productName");
        $productBrand      = getPostString("productBrand");
        $productCategoryId = getPostInt("productCategoryId");
        $productPrice      = getPostFloat("productPrice");
        $productDesc       = getPostString("productDesc");

        if ($productName === "" || $productBrand === "" || $productCategoryId <= 0 || $productPrice <= 0 || $productDesc === "") {
          echo "<p>Заповніть усі поля форми коректно.</p>";
        } elseif (mb_strlen($productName) > 100 || mb_strlen($productBrand) > 60) {
          echo "<p>Назва товару або виробника занадто довга.</p>";
        } elseif ($productPrice <= 0 || $productPrice > 10000000) {
          echo "<p>Ціна має бути в межах від 0.01 до 10 000 000 грн.</p>";
        } else {
          $imageCheck = validateProductImage("productImage", true);

          if (!$imageCheck["ok"]) {
            echo "<p>" . htmlspecialchars($imageCheck["message"]) . "</p>";
          } else {
            $emptyImage = "";
            $insertQuery = "INSERT INTO `products` (`product_name`, `brand`, `category_id`, `image`, `price`, `description`)
                            VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = executePrepared(
              $db,
              $insertQuery,
              "ssisds",
              [$productName, $productBrand, $productCategoryId, $emptyImage, $productPrice, $productDesc]
            );

            if ($stmt) {
              $newProductId = mysqli_insert_id($db);
              mysqli_stmt_close($stmt);

              $imageDbPath = saveProductImage(
                $imageCheck["tmpName"],
                $imageCheck["format"],
                $newProductId
              );

              if ($imageDbPath !== false) {
                $stmtUpdate = executePrepared(
                  $db,
                  "UPDATE `products` SET `image` = ? WHERE `product_id` = ?",
                  "si",
                  [$imageDbPath, $newProductId]
                );
                if ($stmtUpdate) {
                  mysqli_stmt_close($stmtUpdate);
                }

                echo "<p><img src='" . htmlspecialchars($imageDbPath) . "?v=" . time() . "' alt='Фото' width='220' /></p>
                      <p>Товар успішно додано.</p>";
              } else {
                $stmtCleanup = executePrepared(
                  $db,
                  "DELETE FROM `products` WHERE `product_id` = ?",
                  "i",
                  [$newProductId]
                );
                if ($stmtCleanup) {
                  mysqli_stmt_close($stmtCleanup);
                }

                echo "<p>Помилка запису зображення на диск.</p>";
              }
            } else {
              echo "<p>Помилка додавання товару</p>";
            }
          }
        }
      } else {
        echo "<p>Дані товару не передано. Спочатку заповніть форму в адмін-панелі.</p>";
      }

      echo "<p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";

      mysqli_close($db);
    ?>
  </body>
</html>