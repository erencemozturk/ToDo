<!DOCTYPE html>
<html lang="tr">
    <head>
    <meta charset="UTF-8">
    <title>Ürün Listesi</title>
    </head>
    <body>
        <h1>Ürünler</h1>


    <a href="/product/showCreateForm">Yeni Ürün Ekle</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>İsim</th>
                <th>Fiyat</th>
                <th>Stok</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= esc($product->id) ?></td>
                    <td><?= esc($product->name) ?></td>
                    <td><?= esc($product->getFormattedPrice()) ?></td>
                    <td><?= esc($product->stock) ?></td>
                    <td><?= $product->isInStock() ? 'Stokta Var' : 'Tükendi' ?></td>
                    <td>
                        <a href="/product/edit/<?= $product->id ?>">Düzenle</a> |
                        <a href="/product/delete/<?= $product->id ?>" onclick="return confirm('Emin misiniz?')">Sil</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>








    </body>
</html>