<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $products = $this->productModel->findAll();

        return view('products/index', ['products' => $products]);
    }
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function show($id)
    {
        $product = $this->productModel->find($id);

        if ($product === null) {
            return "Ürün bulunamadı.";
        }

        $output  = "İsim: " . $product->name . "<br>";
        $output .= "Fiyat (ham çıktı): " . $product->price . " (tip: " . gettype($product->price) . ")<br>";
        $output .= "Formatlanmış Fiyat: " . $product->getFormattedPrice() . "<br>";
        $output .= "Stok Durumu (boolean): " . ($product->status ? 'true' : 'false') . " (tip: " . gettype($product->status) . ")<br>";
        $output .= "Stokta var mı?: " . ($product->isInStock() ? 'Evet' : 'Hayır') . "<br>";

        return $output;
    }

    public function updateStock($id)
    {
        $product = $this->productModel->find($id);

        if($product === null){
            return "Ürün bulunamadı.";
        }

        //Entity nin kendi iş mantığı

        $product->decreaseStock(3);

        //değişen Entity'yi tekrar veritabanına yazıyoruz
        $this->productModel->save($product);

        return "Yeni stok: " . $product->stock;
    }

    public function showCreateForm()
    {
        return view('products/create');

    }
    public function create()
    {
        $data = [
            'name'          => $this->request->getPost('name'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'stock'         => $this->request->getPost('stock'),
            'status'        => $this->request->getPost('status') ? 1 : 0,
        ];

        if(! $this->productModel->save($data)) {
            //doğrulama başarısız oldu.
            $errors = $this->productModel->errors();
            return view('products/create', ['errors' => $errors, 'old' => $data]);
        }

        return redirect()->to('/product');
    }
    
    public function showEditForm($id)
    {
        $product = $this->productModel->find($id);

        if ($product === null) {
            return redirect()->to('/product')->with('error', 'Ürün bulunamadı.');

        }
        return view('products/edit', ['product' => $product]);
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if ($product === null){
            return redirect()->to('/product')->with('error', 'Ürün bulunamadı.');

        }

        $product->fill([
            'name'          => $this->request->getPost('name'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'stock'         => $this->request->getPost('stock'),
            'status'        => $this->request->getPost('status') ? 1 : 0,
        ]);

         if (! $this->productModel->save($product)) {
        $errors = $this->productModel->errors();
        return view('products/edit', ['errors' => $errors, 'product' => $product]);
     }

        return redirect()->to('/product');
    }

            public function delete($id)
        {
            $product = $this->productModel->find($id);

            if ($product === null) {
                return redirect()->to('/product')->with('error', 'Ürün bulunamadı.');
            }

            $this->productModel->delete($id);

            return redirect()->to('/product');
        }

    public function showBySlug($slug)
    {
        $product = $this->productModel->where('slug', $slug)->first();

        if ($product === null)
            {
                return "Ürün bulunamadı.";
            }

        $output = "İsim: " . $product->name ."<br>";
        $output = "Slug: " . $product->slug . "<br>";
        $output = "Formatlanmış Fiyat: " . $product->getFormattedPrice() . "<br>";

        return $output;
    }


}