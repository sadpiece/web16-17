<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Редагування товару</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/admin.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if (isset($_GET["id"])) {
        $productId = (int)$_GET["id"];

        if ($productId > 0) {
          $stmtEdit = executePrepared(
            $db,
            "SELECT `product_id`, `product_name`, `brand`, `category_id`, `image`, `price`, `description` FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
          );

          if ($stmtEdit) {
            $result = mysqli_stmt_get_result($stmtEdit);
            $product = mysqli_fetch_assoc($result);

            if (!$product) {
              echo "<p>Товар не знайдено.</p>
                    <p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";
            } else {
              $categoriesResult = mysqli_query($db, "SELECT `category_id`, `category_name` FROM `categories` ORDER BY `category_id` ASC");

              echo "<div class='main'>
                      <div class='content'>
                        <h1 class='page-title'>Редагування товару</h1>
                        <div class='admin-box'>
                          <form action='updateProduct.php' method='POST' enctype='multipart/form-data' onsubmit='return validateProductForm(true)'>
                            <input type='hidden' name='productId' value='" . (int)$product["product_id"] . "' />
                            <input type='hidden' name='oldImage' value='" . htmlspecialchars($product["image"]) . "' />

                            <div class='admin-form-grid'>
                              <div class='form-group'>
                                <label for='productName'>Назва товару:</label>
                                <input type='text' id='productName' name='productName' value='" . htmlspecialchars($product["product_name"]) . "' />
                                <p class='error' id='productNameError'></p>
                              </div>

                              <div class='form-group'>
                                <label for='productBrand'>Виробник:</label>
                                <input type='text' id='productBrand' name='productBrand' value='" . htmlspecialchars($product["brand"]) . "' />
                                <p class='error' id='productBrandError'></p>
                              </div>

                              <div class='form-group'>
                                <label for='productCategoryId'>Категорія:</label>
                                <select id='productCategoryId' name='productCategoryId'>
                                  <option value=''>Оберіть категорію</option>";

                                  if ($categoriesResult) {
                                    while ($category = mysqli_fetch_assoc($categoriesResult)) {
                                      $categoryId = (int)$category["category_id"];
                                      $categoryName = htmlspecialchars($category["category_name"]);
                                      $selectedAttr = "";
                                      if ($categoryId === (int)$product["category_id"]) {
                                        $selectedAttr = " selected";
                                      }

                                      echo "<option value='" . $categoryId . "'" . $selectedAttr . ">" . $categoryName . "</option>";
                                    }
                                  }

                          echo "</select>
                                <p class='error' id='productCategoryIdError'></p>
                              </div>

                              <div class='form-group'>
                                <label for='productPrice'>Ціна (грн):</label>
                                <input type='number' id='productPrice' name='productPrice' step='0.01' value='" . htmlspecialchars($product["price"]) . "' />
                                <p class='error' id='productPriceError'></p>
                              </div>
                            </div>

                            <div class='form-group'>
                              <label for='productDesc'>Короткий опис:</label>
                              <textarea id='productDesc' name='productDesc' rows='3'>" . htmlspecialchars($product["description"]) . "</textarea>
                              <p class='error' id='productDescError'></p>
                            </div>

                            <div class='form-group'>
                              <label>Поточне фото:</label><br />
                              <img src='" . htmlspecialchars($product["image"]) . "' width='100' alt='Фото товару' />
                            </div>

                            <div class='form-group'>
                              <label for='productImage'>Замінити фото:</label>
                              <input type='file' id='productImage' name='productImage' accept='image/*' />
                              <p class='error' id='productImageError'></p>
                            </div>

                            <button type='submit' class='btn'>Зберегти зміни</button>
                            <a href='admin.php#tab-products' class='btn-small'>Скасувати</a>
                          </form>
                        </div>
                      </div>
                    </div>";
            }

            mysqli_stmt_close($stmtEdit);
          } else {
            echo "<p>Помилка виконання запиту</p>
                  <p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";
          }
        } else {
          echo "<p>Некоректний ID товару.</p>
                <p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";
        }
      } else {
        echo "<p>ID товару не вказано.</p>
              <p><a href='admin.php#tab-products'>Повернутися до адмін-панелі</a></p>";
      }

      mysqli_close($db);
    ?>

    <script src="js/admin.js"></script>
  </body>
</html>