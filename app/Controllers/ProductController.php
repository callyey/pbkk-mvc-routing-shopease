<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    /**
     * Halaman katalog produk dengan dukungan pencarian, filter kategori, dan pengurutan.
     */
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $search       = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('category'));
        $sort         = (string) ($this->request->getGet('sort') ?? 'terbaru');

        if (! in_array($sort, ['terbaru', 'termurah', 'termahal'], true)) {
            $sort = 'terbaru';
        }

        $categories     = $categoryModel->getCategoriesWithCount();
        $activeCategory = null;

        if ($categorySlug !== '') {
            $activeCategory = $categoryModel->findBySlug($categorySlug);
            if ($activeCategory === null) {
                $categorySlug = '';
            }
        }

        $products = $productModel->getCatalog($search, $categorySlug, $sort);

        $data = [
            'title'            => $activeCategory ? ($activeCategory['name'] . ' — Katalog ShopEase') : 'Katalog Produk — ShopEase',
            'metaDescription'  => 'Jelajahi katalog lengkap produk berkualitas ShopEase dengan filter kategori dan pencarian cepat.',
            'activeNav'        => 'products',
            'categories'       => $categories,
            'footerCategories' => $categories,
            'activeCategory'   => $activeCategory,
            'products'         => $products,
            'search'           => $search,
            'sort'             => $sort,
            'formAction'       => base_url('products'),
        ];

        return view('frontend/products', $data);
    }

    /**
     * Halaman katalog produk berdasarkan slug kategori (/categories/(:segment)).
     */
    public function category(string $slug): string
    {
        $categoryModel  = new CategoryModel();
        $productModel   = new ProductModel();
        $activeCategory = $categoryModel->findBySlug($slug);

        if ($activeCategory === null) {
            throw PageNotFoundException::forPageNotFound('Kategori "' . $slug . '" tidak ditemukan.');
        }

        $search = trim((string) $this->request->getGet('q'));
        $sort   = (string) ($this->request->getGet('sort') ?? 'terbaru');

        if (! in_array($sort, ['terbaru', 'termurah', 'termahal'], true)) {
            $sort = 'terbaru';
        }

        $categories = $categoryModel->getCategoriesWithCount();
        $products   = $productModel->getCatalog($search, $slug, $sort);

        $data = [
            'title'            => $activeCategory['name'] . ' — Kategori ShopEase',
            'metaDescription'  => $activeCategory['description'] ?? ('Daftar produk kategori ' . $activeCategory['name'] . ' di ShopEase.'),
            'activeNav'        => 'products',
            'categories'       => $categories,
            'footerCategories' => $categories,
            'activeCategory'   => $activeCategory,
            'products'         => $products,
            'search'           => $search,
            'sort'             => $sort,
            'formAction'       => base_url('categories/' . $activeCategory['slug']),
        ];

        return view('frontend/products', $data);
    }

    /**
     * Halaman detail produk berdasarkan slug (/products/(:segment)).
     */
    public function detail(string $slug): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $product = $productModel->findDetailBySlug($slug);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk "' . $slug . '" tidak ditemukan.');
        }

        $categories      = $categoryModel->getCategoriesWithCount();
        $relatedProducts = $productModel->getRelated((int) $product['category_id'], (int) $product['id'], 3);

        $data = [
            'title'            => $product['name'] . ' — ShopEase',
            'metaDescription'  => $product['short_desc'],
            'activeNav'        => 'products',
            'footerCategories' => $categories,
            'product'          => $product,
            'relatedProducts'  => $relatedProducts,
        ];

        return view('frontend/product_detail', $data);
    }
}
