<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Оновлення товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $productId = getPostInt("productId");
        $oldImage = getPostString("oldImage");
        $productName = getPostString("productName");
        $productBrand = getPostString("productBrand");
        $productCategoryId = getPostInt("productCategoryId");
        $productPrice = getPostFloat("productPrice");
        $productDesc = getPostString("productDesc");

        if ($productId <= 0 || $productName === "" || $productBrand === "" || $productCategoryId <= 0 || $productPrice <= 0 || $productDesc === "") {
          echo "<p>Заповніть усі поля форми коректно.</p>";
        } elseif (mb_strlen($productName) > 100 || mb_strlen($productBrand) > 60) {
          echo "<p>Назва товару або виробника занадто довга.</p>";
        } elseif ($productPrice <= 0 || $productPrice > 10000000) {
          echo "<p>Ціна має бути в межах від 0.01 до 10 000 000 грн.</p>";
        } else {
          $imageCheck = validateProductImage("productImage", false);

          if (!$imageCheck["ok"]) {
            echo "<p>" . htmlspecialchars($imageCheck["message"]) . "</p>";
          } else {
            $imageDbPath = $oldImage;
            $isFileSaved = true;

            if ($imageCheck["hasFile"]) {
              $newImageDbPath = saveProductImage(
                $imageCheck["tmpName"],
                $imageCheck["format"],
                $productId
              );

              if ($newImageDbPath === false) {
                echo "<p>Помилка запису на диск.</p>";
                $isFileSaved = false;
              } else {
                if ($oldImage !== "" && $oldImage !== $newImageDbPath) {
                  deleteProductImage($oldImage);
                }
                $imageDbPath = $newImageDbPath;
                echo "<p><img src='" . htmlspecialchars($imageDbPath) . "?v=" . time() . "' alt='Фото' width='220' /></p>";
              }
            }

            if ($isFileSaved) {
              $updateQuery = "UPDATE `products`
                              SET `product_name` = ?, `brand` = ?, `category_id` = ?, `image` = ?, `price` = ?, `description` = ?
                              WHERE `product_id` = ?";
              $stmt = executePrepared(
                $db,
                $updateQuery,
                "ssisdsi",
                [$productName, $productBrand, $productCategoryId, $imageDbPath, $productPrice, $productDesc, $productId]
              );

              if ($stmt) {
                mysqli_stmt_close($stmt);
                echo "<p>Зміни успішно збережено.</p>";
              } else {
                echo "<p>Помилка оновлення товару</p>";
              }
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