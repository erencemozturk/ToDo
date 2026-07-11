<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle</title>
</head>
<body>
    <h1>Ürün Düzenle</h1>

    <?php if (! empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/product/edit/<?= $product->id ?>" method="post">
        <?= csrf_field() ?>

        <label>İsim:</label><br>
        <input type="text" name="name" value="<?= esc($product->name) ?>"><br><br>

        <label>Açıklama:</label><br>
        <textarea name="description"><?= esc($product->description) ?></textarea><br><br>

        <label>Fiyat:</label><br>
        <input type="text" name="price" value="<?= esc($product->price) ?>"><br><br>

        <label>Stok:</label><br>
        <input type="text" name="stock" value="<?= esc($product->stock) ?>"><br><br>

        <label>Aktif mi?</label>
        <input type="checkbox" name="status" value="1" <?= $product->status ? 'checked' : '' ?>><br><br>

        <button type="submit">Güncelle</button>
    </form>

    <br>
    <a href="/product">Listeye Dön</a>
</body>
</html>