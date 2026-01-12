<?php

namespace App\Repositories;

use App\Models\Warehouse;

class WarehouseRepository
{
    //

    public function getAll(array $fields)
    {
        // ambil semua warehouse dengan field tertentu
        return Warehouse::select($fields)->with(['products.category'])->latest()->paginate(10);
    }

    public function getById(int $id, array $fields)
    {
        // ambil warehouse by id dengan field tertentu
        return Warehouse::select($fields)->with(['products.category'])->findOrFail($id);
    }

    public function create(array $data)
    {
        // buat warehouse baru
        return Warehouse::create($data);
    }

    public function update(int $id, array $data)
    {
        // update warehouse by id
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update($data);
        return $warehouse;
    }

    public function delete(int $id)
    {
        // hapus warehouse by id
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->delete();
    }

}