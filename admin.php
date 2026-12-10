<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Адмін-панель</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/admin.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";

      $productsSql = "SELECT products.product_id, products.image, products.product_name, products.brand, products.price, categories.category_name
                      FROM products
                      LEFT JOIN categories ON products.category_id = categories.category_id
                      ORDER BY products.product_id ASC";
      $productsResult = mysqli_query($db, $productsSql);

      $totalProducts = 0;
      if ($productsResult) {
        $totalProducts = mysqli_num_rows($productsResult);
      }

      $categoriesSql = "SELECT categories.category_id, categories.category_name, COUNT(products.product_id) AS products_count
                        FROM categories
                        LEFT JOIN products ON categories.category_id = products.category_id
                        GROUP BY categories.category_id, categories.category_name
                        ORDER BY categories.category_id ASC";
      $categoriesResult = mysqli_query($db, $categoriesSql);

      $categories = [];
      if ($categoriesResult) {
        while ($categoryRow = mysqli_fetch_assoc($categoriesResult)) {
          $categories[] = $categoryRow;
        }
      }
      $totalCategories = count($categories);

      echo "<div class='main'>
              <div class='content'>
                <h1 class='page-title'>Панель адміністратора</h1>

                <div class='admin-tabs'>
                  <button class='tab-btn active' data-tab='tab-info' onclick=\"openAdminTab('tab-info', this)\">Загальна інформація</button>
                  <button class='tab-btn' data-tab='tab-categories' onclick=\"openAdminTab('tab-categories', this)\">Керування категоріями</button>
                  <button class='tab-btn' data-tab='tab-products' onclick=\"openAdminTab('tab-products', this)\">Керування товарами</button>
                </div>

                <div id='tab-info' class='admin-panel active'>
                  <div class='admin-box'>
                    <h2>Зведення по каталогу</h2>
                    <p>Кількість товарів у базі даних: <strong>" . $totalProducts . "</strong></p>
                    <p>Кількість категорій: <strong>" . $totalCategories . "</strong></p>
                  </div>
                </div>

                <div id='tab-categories' class='admin-panel'>
                  <div class='admin-box'>
                    <h2>Додати нову категорію</h2>
                    <form action='addCategory.php' method='POST' onsubmit='return validateCategoryForm()'>
                      <div class='form-group'>
                        <label for='categoryName'>Назва категорії:</label>
                        <input type='text' id='categoryName' name='categoryName' placeholder='Наприклад: Електрочайники' />
                        <p id='categoryNameError' class='error'></p>
                      </div>
                      <button type='submit' class='btn'>Додати категорію</button>
                    </form>
                  </div>

                  <h2 class='admin-subtitle'>Список категорій</h2>
                  <div class='table-box'>
                    <table class='admin-table' id='categoriesTable'>
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Назва категорії</th>
                          <th>Товарів</th>
                          <th>Дії</th>
                        </tr>
                      </thead>
                      <tbody>";

                      if ($totalCategories > 0) {
                        foreach ($categories as $category) {
                          $categoryId = (int)$category["category_id"];
                          $categoryName = htmlspecialchars($category["category_name"]);
                          $productsCount = (int)$category["products_count"];

                          if ($productsCount > 0) {
                            $confirmMsg = "Увага! У цій категорії є товарів: " . $productsCount . ". Вони також будуть видалені. Продовжити?";
                          } else {
                            $confirmMsg = "Видалити цю категорію?";
                          }

                          echo "<tr>
                                  <td>" . $categoryId . "</td>
                                  <td>" . $categoryName . "</td>
                                  <td>" . $productsCount . "</td>
                                  <td>
                                    <a href='editCategory.php?id=" . $categoryId . "' class='btn-small btn-edit'>Редагувати</a>
                                    <form action='deleteCategory.php' method='POST' style='display:inline;' onsubmit=\"return confirm('" . $confirmMsg . "');\">
                                      <input type='hidden' name='id' value='" . $categoryId . "' />
                                      <button type='submit' class='btn-small btn-delete'>Видалити</button>
                                    </form>
                                  </td>
                                </tr>";
                        }
                      } else {
                        echo "<tr><td colspan='4'>Категорій у базі даних поки немає.</td></tr>";
                      }

              echo "</tbody>
                    </table>
                  </div>
                </div>

                <div id='tab-products' class='admin-panel'>
                  <div class='admin-box'>
                    <h2>Додати новий товар</h2>
                    <form action='addProduct.php' method='POST' enctype='multipart/form-data' onsubmit='return validateProductForm()'>
                      <div class='admin-form-grid'>
                        <div class='form-group'>
                          <label for='productName'>Назва товару:</label>
                          <input type='text' id='productName' name='productName' />
                          <p class='error' id='productNameError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productBrand'>Виробник:</label>
                          <input type='text' id='productBrand' name='productBrand' />
                          <p class='error' id='productBrandError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productCategoryId'>Категорія:</label>
                          <select id='productCategoryId' name='productCategoryId'>
                            <option value=''>Оберіть категорію</option>";

                            foreach ($categories as $category) {
                              $categoryId = (int)$category["category_id"];
                              $categoryName = htmlspecialchars($category["category_name"]);
                              echo "<option value='" . $categoryId . "'>" . $categoryName . "</option>";
                            }

                    echo "</select>
                          <p class='error' id='productCategoryIdError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productPrice'>Ціна (грн):</label>
                          <input type='number' id='productPrice' name='productPrice' step='0.01' />
                          <p class='error' id='productPriceError'></p>
                        </div>
                      </div>

                      <div class='form-group'>
                        <label for='productDesc'>Короткий опис:</label>
                        <textarea id='productDesc' name='productDesc' rows='3'></textarea>
                        <p class='error' id='productDescError'></p>
                      </div>

                      <div class='form-group'>
                        <label for='productImage'>Фото товару:</label>
                        <input type='file' id='productImage' name='productImage' accept='image/*' />
                        <p class='error' id='productImageError'></p>
                      </div>

                      <button type='submit' class='btn'>Додати товар</button>
                    </form>
                  </div>

                  <div class='admin-box'>
                    <h2>Список товарів</h2>
                    <table class='admin-table'>
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Фото</th>
                          <th>Назва</th>
                          <th>Виробник</th>
                          <th>Категорія</th>
                          <th>Ціна</th>
                          <th>Дії</th>
                        </tr>
                      </thead>
                      <tbody>";

                      if ($productsResult && $totalProducts > 0) {
                        while ($row = mysqli_fetch_assoc($productsResult)) {
                          $productId = (int)$row["product_id"];
                          $productImage = htmlspecialchars($row["image"]);
                          $productName = htmlspecialchars($row["product_name"]);
                          $productBrand = htmlspecialchars($row["brand"]);
                          $productCategoryName = htmlspecialchars((string)$row["category_name"]);
                          $productPrice = htmlspecialchars($row["price"]);

                          echo "<tr>
                                  <td>" . $productId . "</td>
                                  <td><img src='" . $productImage . "' width='60' alt='Фото' /></td>
                                  <td>" . $productName . "</td>
                                  <td>" . $productBrand . "</td>
                                  <td>" . $productCategoryName . "</td>
                                  <td>" . $productPrice . " грн</td>
                                  <td>
                                    <a href='editProduct.php?id=" . $productId . "' class='btn-small btn-edit'>Редагувати</a>
                                    <form action='deleteProduct.php' method='POST' style='display:inline;' onsubmit=\"return confirm('Видалити цей товар?');\">
                                      <input type='hidden' name='id' value='" . $productId . "' />
                                      <button type='submit' class='btn-small btn-delete'>Видалити</button>
                                    </form>
                                  </td>
                                </tr>";
                        }
                      } else {
                        echo "<tr><td colspan='7'>Товарів у базі даних поки немає.</td></tr>";
                      }

              echo "</tbody>
                    </table>
                  </div>
                </div>

              </div>
            </div>";

      mysqli_close($db);
    ?>

    <script src="js/admin.js"></script>
  </body>
</html>