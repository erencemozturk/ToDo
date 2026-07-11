<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Yeni Ürün Ekle</title>
    </head>
    <body>
        <h1>Yeni Ürün Ekle</h1>

        <?php if (! empty($errors)): ?>
            <ul style="color:red;">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                    <?php endforeach; ?>

            </ul>
            <?php endif; ?>
            
            <form action="/product/create" method="POST">
                <?=  csrf_field() ?>

                <label>İsim: </label><br>
                <input type="text" name="name" value="<?= esc($old['name'] ?? '') ?>"><br><br>

                <label>Açıklama:</label><br>
                <textarea name="description"><?= esc($old['description'] ?? '') ?></textarea><br><br>

                <label>Fiyat: </label><br> 
                <input type="text" name="price" value="<?= esc($old['price'] ?? '') ?>"><br><br>

                <label>Stok: </label><br>
                <input type="text" name="stock" value="<?= esc($old['stock'] ?? '') ?>"><br><br>

                <label>Aktif mi?</label>
                <input type="checkbox" name="status" value="1" checked><br><br>

                <button type="submit">Kaydet</button>
            </form>

             <br>
             <a href="/product">Listeye Dön</a>       



    </body>
</html>