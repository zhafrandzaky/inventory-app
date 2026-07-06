<?php

namespace App\service;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class ItemService
{
    public function all(?int $categoryId = null): Collection
    {
        $query = Item::with("category");

        if ($categoryId !== null) {
            $query->where("category_id", $categoryId);
        }

        return $query->get();
    }

    public function find(int $id): Item
    {
        return Item::with("category")->findOrFail($id);
    }

    public function create(array $data): Item
    {
        $item = Item::create($data);

        Log::info("Item created", [
            "id" => $item->id,
            "name" => $item->name,
            "category_id" => $item->category_id,
        ]);

        return $item;
    }

    public function update(int $id, array $data): Item
    {
        $item = Item::findOrFail($id);
        $item->update($data);

        Log::info("Item updated", [
            "id" => $item->id,
            "name" => $item->name,
            "payload" => $data,
        ]);

        return $item;
    }

    public function delete(int $id): void
    {
        Item::destroy($id);

        Log::info("Item deleted", [
            "id" => $id,
        ]);
    }
}
