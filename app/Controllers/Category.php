<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Category extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function view(string $slug = 'theory-of-machine-lab'): string
    {
        // Currently restricted to Theory of Machine Lab only
        $allowedSlug = 'theory-of-machine-lab';
        $category = $this->categoryModel->getCategory($allowedSlug);

        if (!$category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $allCategories = [$allowedSlug => $category];

        $data = [
            'title' => $category['title'] . ' | Mohan Brothers — Ambros India',
            'meta_description' => substr($category['desc'], 0, 160) . '...',
            'category' => $category,
            'all_categories' => $allCategories,
        ];

        return view('category/view', $data);
    }
}
