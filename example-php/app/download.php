<?php
#fix path traverse
$f = $_GET['file'];
$f = str_replace("..", "", $f);

$filePath = '/var/www/html/files/' . $f;

if (file_exists($filePath)) {
    $fileName = basename($filePath);
    $fileSize = filesize($filePath);
    
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream'); 
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . $fileSize);

    $file = fopen($filePath, 'rb');
    while (!feof($file)) {
        print fread($file, 8192);
        flush();
    }
    fclose($file);
    exit;
} else {
    header("HTTP/1.0 404 Not Found");
    echo "Error: File not found.";
}
?>
