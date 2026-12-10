<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Редагування категорії</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/admin.css" />
  </head>

  <body>
    <?php
      require_once "connect.php";
      require_once "functions.php";

      if (isset($_GET["id"])) {
        $categoryId = (int)$_GET["id"];

        if ($categoryId > 0) {
          $stmtEdit = executePrepared(
            $db,
            "SELECT `category_id`, `category_name` FROM `categories` WHERE `category_id` = ?",
            "i",
            [$categoryId]
          );

          if ($stmtEdit) {
            $result = mysqli_stmt_get_result($stmtEdit);
            $category = mysqli_fetch_assoc($result);

            if (!$category) {
              echo "<p>Категорію не знайдено.</p>
                    <p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";
            } else {
              echo "<div class='main'>
                      <div class='content'>
                        <h1 class='page-title'>Редагування категорії</h1>
                        <div class='admin-box'>
                          <form action='updateCategory.php' method='POST' onsubmit='return validateCategoryForm()'>
                            <input type='hidden' name='categoryId' value='" . (int)$category["category_id"] . "' />

                            <div class='form-group'>
                              <label for='categoryName'>Назва категорії:</label>
                              <input type='text' id='categoryName' name='categoryName' value='" . htmlspecialchars($category["category_name"]) . "' />
                              <p id='categoryNameError' class='error'></p>
                            </div>

                            <button type='submit' class='btn'>Зберегти зміни</button>
                            <a href='admin.php#tab-categories' class='btn-small'>Скасувати</a>
                          </form>
                        </div>
                      </div>
                    </div>";
            }

            mysqli_stmt_close($stmtEdit);
          } else {
            echo "<p>Помилка виконання запиту</p>
                  <p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";
          }
        } else {
          echo "<p>Некоректний ID категорії.</p>
                <p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";
        }
      } else {
        echo "<p>ID категорії не вказано.</p>
              <p><a href='admin.php#tab-categories'>Повернутися до адмін-панелі</a></p>";
      }

      mysqli_close($db);
    ?>

    <script src="js/admin.js"></script>
  </body>
</html>