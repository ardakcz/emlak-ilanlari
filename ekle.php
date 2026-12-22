<?php
require __DIR__ . '/baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol($_POST['csrf'] ?? null);
    $resim = 'img/ilan1.jpg';
    if (!empty($_FILES['resim']['tmp_name']) && $_FILES['resim']['error'] === UPLOAD_ERR_OK) {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['resim']['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if ($ext && $_FILES['resim']['size'] <= 3 * 1024 * 1024) {
            $resim = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $ext;
            move_uploaded_file($_FILES['resim']['tmp_name'], __DIR__ . '/' . $resim);
        }
    }
    $stmt = $pdo->prepare('INSERT INTO ilanlar (baslik, ilce, oda_sayisi, fiyat, resim) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([trim($_POST['baslik']), trim($_POST['ilce']), trim($_POST['oda_sayisi']), (int)$_POST['fiyat'], $resim]);
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>İlan Ekle</title></head><body>
<h1>Yeni Emlak İlanı</h1>
<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input name="baslik" required placeholder="Başlık">
  <input name="ilce" required placeholder="İlçe">
  <input name="oda_sayisi" required placeholder="3+1">
  <input name="fiyat" type="number" required placeholder="Fiyat">
  <input name="resim" type="file" accept="image/jpeg,image/png,image/webp">
  <button type="submit">Ekle</button>
</form></body></html>
