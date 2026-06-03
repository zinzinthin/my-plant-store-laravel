<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function paginate($perPage = 15, $with = [])
    {
        return Product::with($with)->paginate($perPage);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug(is_array($data['name']) ? ($data['name']['en'] ?? reset($data['name'])) : $data['name']);
        }

        $product = Product::create($data);

        if (isset($data['tags']) && is_array($data['tags'])) {
            $product->tags()->sync($data['tags']);
        }

        return $product->fresh();
    }

    public function find($id, $with = [])
    {
        return Product::with($with)->find($id);
    }

    public function update($id, array $data)
    {
        $product = Product::find($id);
        if (!$product) {
            return null;
        }

        if (array_key_exists('slug', $data) && empty($data['slug'])) {
            $data['slug'] = Str::slug(is_array($data['name']) ? ($data['name']['en'] ?? reset($data['name'])) : $data['name']);
        }

        $product->update($data);

        if (isset($data['tags']) && is_array($data['tags'])) {
            $product->tags()->sync($data['tags']);
        }

        return $product->fresh();
    }

    public function delete($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return false;
        }

        return (bool) $product->delete();
    }
}
