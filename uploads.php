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
                    header('Location: intranet.html');
                    exit();
                }
                $apiUrl = 'http://127.0.0.1:8000/api/processar_pdf';
                // $apiUrl = 'https://project-ai-agent-api.vercel.app//api/processar_pdf';
                // link real da API, para o escopo do projeto, dados estão sendo extraido do arquivo
                // "retorno.json", saída obtida em servidor local durante testes da API.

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
                    header('Location: intranet.html');
                    exit();
                }

                $_SESSION['ai_result'] = json_decode($responseBody, true);
                header('Location: intranet.php');
                exit();
            }else{
                $_SESSION['filesize_error']='Seu arquivo é muito grande!';
                header('Location: intranet.php');
                exit();
            }
        }else{
            $_SESSION['upload_error']='Houve um erro para subir seu arquivo!';
            header('Location: intranet.php');
            exit();
        }
    }else{
        $_SESSION['filetype_error']='Você não pode subir arquivos desse tipo!';
        header('Location: intranet.php');
        exit();
    }
}

?>