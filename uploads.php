<?php
session_start();

if (isset($_POST['submit']) && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = $_FILES['file']['name'];
    $fileTmpName = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileError = $_FILES['file']['error'];
    $fileType = $_FILES['file']['type'];


    $fileExt = explode('.', $fileName);
    $fileActualExt = strtolower(end($fileExt));

    $allowed = array('pdf');

    if (in_array($fileActualExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 500000000) {
                $pdfBytes = file_get_contents($fileTmpName);
                if ($pdfBytes === false || $pdfBytes === '') {
                    $_SESSION['upload_error'] = 'Falha ao ler o arquivo!';
                    header('Location: uploadPage.php');
                    exit();
                }
                $apiUrl = 'http://127.0.0.1:8000/api/processar_pdf';

                $ch = curl_init($apiUrl);
                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => $pdfBytes,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 120,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/pdf',
                        'Content-Length: ' . strlen($pdfBytes),
                    ],
                ]);

                $responseBody = curl_exec($ch);
                $curlError = curl_error($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($responseBody === false || $httpCode < 200 || $httpCode >= 300) {
                    $_SESSION['api_error'] = 'API error: ' . ($curlError ?: "HTTP $httpCode");
                    header('Location: uploadPage.php');
                    exit();
                }

                $_SESSION['ai_result'] = json_decode($responseBody, true);
                header('Location: intranet.html');
                exit();
            }else{
                $_SESSION['filesize_error']='Your file is too big!';
                header('Location: uploadPage.php');
                exit();
            }
        }else{
            $_SESSION['upload_error']='There was an error uploading your file!';
            header('Location: uploadPage.php');
            exit();
        }
    }else{
        $_SESSION['filetype_error']='You cannot upload files of this type!';
        header('Location: uploadPage.php');
        exit();
    }
}

?>