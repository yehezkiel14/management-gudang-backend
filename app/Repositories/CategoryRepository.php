<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{
    //
    public function getAll(array $fields)
    {
        // ambil semua category dengan field tertentu
        return Category::select($fields)->latest()->paginate(50);
    }

    public function getById(int $id, array $fields)
    {
        // ambil category by id dengan field tertentu
        return Category::select($fields)->findOrFail($id);
    }


    public function create(array $data)
    {
        // buat category baru
        return Category::create($data);
    }

    public function update(int $id, array $data)
    {
        // update category by id
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function delete(int $id)
    {
        // hapus category by id
        $category = Category::findOrFail($id);
        $category->delete();
    }

}
