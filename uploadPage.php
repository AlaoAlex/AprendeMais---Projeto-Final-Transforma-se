<?php
    session_start();


$errors=[
    "sizeError" => $_SESSION['filesize_error'] ?? "",
    "uploadError" => $_SESSION['upload_error'] ?? "",
    "typeError" => $_SESSION['filetype_error'] ?? "",
    "readError" => $_SESSION['upload_error'] ?? "",
    "apiError" => $_SESSION['api_error'] ?? ""
];

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="uploadPage.css">
    <title>Aprenda+ - Upload de arquivos</title>
</head>
<body>
    <div class="form-box">
        <form action="uploads.php" method="post" enctype="multipart/form-data">
            <input type="file" name="file"> <br>
            <button type="submit" name="submit">Upload</button> <br>
        </form> <br>
        <?= showError($errors["sizeError"]); ?> <br>
        <?= showError($errors["uploadError"]); ?> <br>
        <?= showError($errors["typeError"]); ?> <br>
        <?= showError($errors["readError"]); ?> <br>
        <?= showError($errors["apiError"]); ?> <br>
    </div>
</body>
<script src="script.js"></script>
</html>