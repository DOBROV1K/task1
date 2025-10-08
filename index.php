<!-- админ 
login: admin
pswrd: admin123 -->

<?php
require_once 'config.php';
$pdo = getPDO();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ЛОГИН/ЛОГАУТ АДМИНА
if(isset($_GET['logout'])){
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// АДМИНКА
if(str_ends_with($uri, 'index.php/admin')){
    if(empty($_SESSION['admin_logged_in'])){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $stmt=$pdo->prepare('SELECT * FROM admins WHERE username=:u');
            $stmt->execute([':u'=>$_POST['username']]);
            $admin=$stmt->fetch();
            if($admin && password_verify($_POST['password'],$admin['password_hash'])){
                $_SESSION['admin_logged_in']=true;
                $_SESSION['admin_id']=$admin['id'];
                header('Location: index.php/admin'); exit;
            } else $err="Неверные данные";
        }
        ?>
        <!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Вход администратора</title></head><body>
        <h1>Вход администратора</h1>
        <?php if(!empty($err)) echo "<p>$err</p>"; ?>
        <form method="post">
          <input name="username" placeholder="Логин"><br>
          <input name="password" type="password" placeholder="Пароль"><br>
          <button type="submit">Войти</button>
        </form>
        </body></html>
        <?php exit; }

    // Удаление записей
    if(!empty($_GET['delete_id'])){
        $id = (int)$_GET['delete_id'];
        $stmt = $pdo->prepare('SELECT screenshot FROM reports WHERE id=?');
        $stmt->execute([$id]);
        $file = $stmt->fetchColumn();
        if($file && file_exists(UPLOAD_DIR.'/'.$file)) unlink(UPLOAD_DIR.'/'.$file);
        $stmt = $pdo->prepare('DELETE FROM reports WHERE id=?');
        $stmt->execute([$id]);
        header('Location: index.php/admin');
        exit;
    }

    $reports=$pdo->query('SELECT * FROM reports ORDER BY created_at DESC')->fetchAll();
    ?>
    <!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Админка</title>
    <style>table{border-collapse:collapse;width:100%}td,th{border:1px solid #ddd;padding:6px}img{max-width:200px}</style>
    </head><body>
    <h1>Заявки</h1>
    <p><a href="index.php?logout=1">Выйти</a></p>
    <table>
      <tr><th>ID</th><th>Сообщение</th><th>Скриншот</th><th>Дата</th><th>Действие</th></tr>
    <?php foreach($reports as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
        <td><?php if($r['screenshot']): ?><a href="<?=UPLOAD_URL.'/'.rawurlencode($r['screenshot'])?>" target="_blank">Открыть</a><?php else: ?>—<?php endif; ?></td>
        <td><?= $r['created_at'] ?></td>
        <td><a href="index.php/admin?delete_id=<?= $r['id'] ?>" onclick="return confirm('Удалить запись?')">Удалить</a></td>
      </tr>
    <?php endforeach; ?></table>
    </body></html>
    <?php exit; }

// Пользователь
$showForm = isset($_GET['showform']);
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Сообщить о проблеме</title></head><body>
<h1>Сообщить о проблеме</h1>
<?php if(!$showForm): ?>
<form method="get">
  <button type="submit" name="showform" value="1">Сообщить о проблеме</button>
</form>
<?php else: ?>
  <?php if(isset($_GET['sent'])) echo "<p'>Сообщение отправлено!</p>"; ?>
  <form action="submit.php" method="post" enctype="multipart/form-data">
    <textarea name="message" required placeholder="Опишите проблему"></textarea><br>
    <input type="file" name="screenshot" accept="image/*"><br>
    <button type="submit">Отправить</button>
  </form>
<?php endif; ?>
<p><a href="index.php/admin">Админка</a></p>
</body></html>