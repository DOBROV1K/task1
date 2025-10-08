<?php
require_once 'config.php';
$pdo = getPDO();


if($_SERVER['REQUEST_METHOD'] !== 'POST'){
die('Неверный метод запроса');
}


$message = trim($_POST['message'] ?? '');
if(!$message){ die('Описание обязательно'); }


$screenshot = null;
$mime = null;


try {
if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);



if(!empty($_FILES['screenshot']['name'])){
    $f = $_FILES['screenshot'];
if($f['error'] === UPLOAD_ERR_OK && $f['size'] <= MAX_FILE_SIZE){
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $m = finfo_file($fi, $f['tmp_name']);
    finfo_close($fi);
    global $ALLOWED_MIME;
if(in_array($m, $ALLOWED_MIME)){
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $fname = bin2hex(random_bytes(8)) . '.' . $ext;
if(!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $fname)){
    die('Не удалось сохранить файл');
}
$screenshot = $fname;
$mime = $m;
} else {
    die('Недопустимый формат файла');
}
} else {
    die('Ошибка загрузки файла или превышен размер');
}
}



$stmt = $pdo->prepare('INSERT INTO reports (message, screenshot, mime) VALUES (?, ?, ?)');
$stmt->execute([$message, $screenshot, $mime]);
header('Location: index.php?sent=1');
exit;


} catch(PDOException $e){
    die('Ошибка базы данных: ' . $e->getMessage());
} catch(Exception $e){
    die('Ошибка: ' . $e->getMessage());
}