<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'reports');
define('DB_USER', 'root');
define('DB_PASS', '');


// папка для хранения фотографий
define('UPLOAD_DIR', __DIR__ . '/uploads');

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseUrl = rtrim(dirname($scriptName), '/\\');
if ($baseUrl === '/' || $baseUrl === '\\') $baseUrl = '';
define('BASE_URL', $baseUrl);
define('UPLOAD_URL', BASE_URL . '/uploads');
define('MAX_FILE_SIZE', 5*1024*1024);


$ALLOWED_MIME = ['image/jpeg','image/png'];


session_start();


function getPDO(){
static $pdo = null;
if(!$pdo){
$pdo = new PDO(
'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
DB_USER, DB_PASS,
[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]
);
}
return $pdo;
}