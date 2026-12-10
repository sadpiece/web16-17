<?php

function getPostString($key)
{
    if (isset($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return "";
}

function getPostInt($key)
{
    if (isset($_POST[$key])) {
        return (int)$_POST[$key];
    }
    return 0;
}

function getPostFloat($key)
{
    if (isset($_POST[$key])) {
        return (float)trim($_POST[$key]);
    }
    return 0.0;
}


function validateProductImage($inputName,$isRequired = true)
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]["error"] === UPLOAD_ERR_NO_FILE) {
        if ($isRequired) {
            return [
                "ok" => false,
                "hasFile" => false,
                "message" => "Файл зображення не передано."
            ];
        }
        return [
            "ok" => true,
            "hasFile" => false
        ];
    }

    $fileTmpName = $_FILES[$inputName]["tmp_name"];
    $errorCode = $_FILES[$inputName]["error"];

    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {$errorMessages = [
            UPLOAD_ERR_INI_SIZE => "Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP.",
            UPLOAD_ERR_FORM_SIZE => "Розмір завантажуваного файлу перевищив значення MAX_FILE_SIZE в HTML-формі.",
            UPLOAD_ERR_PARTIAL => "Завантажуваний файл був одержаний тільки частково.",
            UPLOAD_ERR_NO_FILE => "Файл не був завантажений.",
            UPLOAD_ERR_NO_TMP_DIR => "Відсутня тимчасова папка.",
            UPLOAD_ERR_CANT_WRITE => "Не вдалося записати файл на диск.",
            UPLOAD_ERR_EXTENSION => "PHP-розширення зупинило завантаження файлу."
        ];

        $outputMessage = "При завантаженні файлу виникла невідома помилка.";
        if (isset($errorMessages[$errorCode])) {$outputMessage = $errorMessages[$errorCode];
        }

        return [
            "ok" => false,
            "hasFile" => false,
            "message" => $outputMessage
        ];
    }

    $fi = finfo_open(FILEINFO_MIME_TYPE);$mime = (string)finfo_file($fi,$fileTmpName);

    if (strpos($mime, "image") === false) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Можна завантажувати лише зображення."
        ];
    }

    $limitBytes = 1024 * 1024 * 5;
    if (filesize($fileTmpName) >$limitBytes) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Розмір зображення не повинен перевищувати 5 Мбайт."
        ];
    }

    $image = getimagesize($fileTmpName);
    if ($image === false) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Не вдалося обробити зображення."
        ];
    }

    $extension = image_type_to_extension($image[2]);
    $format = str_replace("jpeg", "jpg", $extension);

    return [
        "ok" => true,
        "hasFile" => true,
        "tmpName" => $fileTmpName,
        "format" => $format
    ];
}

function saveProductImage($fileTmpName, $format, $productId)
{
    $uploadDir = __DIR__ . "/upload";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fullFileName = "product" . (int)$productId . $format;
    $destination = $uploadDir . "/" . $fullFileName;

    if (!move_uploaded_file($fileTmpName, $destination)) {
        return false;
    }

    return "upload/" . $fullFileName;
}


function deleteProductImage($relativePath)
{
    if ($relativePath !== "" && strpos($relativePath, "upload/") === 0) {
        $fullPath = __DIR__ . "/" . $relativePath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}

function executePrepared($db, $sql, $types = "", $params = [])
{
    $stmt = false;

    try {
        $stmt = mysqli_prepare($db, $sql);
        if (!$stmt) {
            return false;
        }

        if ($types !== "" && count($params) > 0) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        return $stmt;
    } catch (mysqli_sql_exception $e) {
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        return false;
    }
}