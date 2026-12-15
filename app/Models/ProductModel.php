<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'name',
        'slug',
        'price',
        'original_price',
        'stock',
        'rating',
        'badge',
        'image',
        'short_desc',
        'description',
        'is_featured',
    ];

    /**
     * Ambil daftar produk unggulan untuk landing page.
     *
     * @return list<array<string, mixed>>
     */
    public function getFeatured(int $limit = 6): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->where('products.is_featured', 1)
            ->orderBy('products.id', 'ASC')
            ->findAll($limit);
    }

    /**
     * Ambil daftar produk katalog dengan pencarian, filter kategori, dan pengurutan.
     *
     * @return list<array<string, mixed>>
     */
    public function getCatalog(?string $search = null, ?string $categorySlug = null, string $sort = 'terbaru'): array
    {
        $builder = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'inner');

        if ($categorySlug !== null && $categorySlug !== '') {
            $builder->where('categories.slug', $categorySlug);
        }

        if ($search !== null && trim($search) !== '') {
            $keyword = trim($search);
            $builder->groupStart()
                ->like('products.name', $keyword)
                ->orLike('products.short_desc', $keyword)
                ->orLike('products.description', $keyword)
                ->orLike('categories.name', $keyword)
                ->groupEnd();
        }

        switch ($sort) {
            case 'termurah':
                $builder->orderBy('products.price', 'ASC');
                break;
            case 'termahal':
                $builder->orderBy('products.price', 'DESC');
                break;
            case 'terbaru':
            default:
                $builder->orderBy('products.is_featured', 'DESC')
                    ->orderBy('products.id', 'DESC');
                break;
        }

        return $builder->findAll();
    }

    /**
     * Cari detail satu produk beserta informasi kategorinya berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public function findDetailBySlug(string $slug): ?array
    {
        $row = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug, categories.icon AS category_icon')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->where('products.slug', $slug)
            ->first();

        return is_array($row) ? $row : null;
    }

    /**
     * Ambil produk terkait dari kategori yang sama (atau fallback produk lain).
     *
     * @return list<array<string, mixed>>
     */
    public function getRelated(int $categoryId, int $excludeProductId, int $limit = 3): array
    {
        $sameCategory = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->where('products.category_id', $categoryId)
            ->where('products.id !=', $excludeProductId)
            ->orderBy('products.is_featured', 'DESC')
            ->findAll($limit);

        if (count($sameCategory) >= $limit) {
            return $sameCategory;
        }

        $excludeIds = [$excludeProductId];
        foreach ($sameCategory as $item) {
            $excludeIds[] = (int) $item['id'];
        }

        $remaining = $limit - count($sameCategory);
        $others    = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->whereNotIn('products.id', $excludeIds)
            ->orderBy('products.is_featured', 'DESC')
            ->findAll($remaining);

        return array_merge($sameCategory, $others);
    }
}
