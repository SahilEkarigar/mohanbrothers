<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Product extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function view(string $slug = 'static-dynamic-balancing-apparatus'): string
    {
        $product = $this->productModel->getProduct($slug);

        if (!$product) {
            $product = $this->productModel->getProduct('static-dynamic-balancing-apparatus');
        }

        $category = null;
        if (isset($product['category_slug'])) {
            $category = $this->categoryModel->getCategory($product['category_slug']);
        }

        $allCategories = $this->categoryModel->getAllCategories();

        $data = [
            'title' => $product['name'] . ' | ' . ($product['category_name'] ?? 'Engineering Lab Equipment') . ' | Ambros India',
            'meta_description' => substr($product['overview'], 0, 160) . '...',
            'product' => $product,
            'category' => $category,
            'all_categories' => $allCategories,
        ];

        return view('product/view', $data);
    }

    public function downloadBrochure(string $slug = 'static-dynamic-balancing-apparatus')
    {
        $product = $this->productModel->getProduct($slug);

        if (!$product || empty($product['brochure'])) {
            return redirect()->back()->with('error', 'Brochure is not available for this product.');
        }

        $relativePath = ltrim($product['brochure'], '/\\');
        $fullPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

        if (!is_file($fullPath)) {
            return redirect()->back()->with('error', 'Brochure file not found.');
        }

        $downloadName = basename($fullPath);
        return $this->response->download($fullPath, null)->setFileName($downloadName);
    }
}
