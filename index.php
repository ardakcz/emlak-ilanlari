<?php
require __DIR__ . '/baglan.php';
$ilanlar = $pdo->query('SELECT * FROM ilanlar ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Emlak İlanları</title></head><body>
<h1>Emlak İlanları (6+ Resimli İlan)</h1>
<p><a href="ekle.php">+ Yeni İlan Ekle</a></p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;">
<?php foreach ($ilanlar as $ilan): ?>
  <article style="border:1px solid #ccc;padding:12px;border-radius:10px;">
    <img src="<?= e($ilan['resim']) ?>" alt="<?= e($ilan['baslik']) ?>" style="width:100%;height:160px;object-fit:cover;">
    <h2><?= e($ilan['baslik']) ?></h2>
    <p><?= e($ilan['ilce']) ?> · <?= e($ilan['oda_sayisi']) ?> · <strong><?= number_format((int)$ilan['fiyat'], 0, ',', '.') ?> TL</strong></p>
  </article>
<?php endforeach; ?>
</div></body></html>
