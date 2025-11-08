<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemService
{
    public function getAllItems()
    {
        return Item::with('category')->get();
    }

    public function createItem(array $data)
    {
        $data['item_code'] = Str::random(10);
        return Item::create($data);
    }

    public function getItemByCode(string $code)
    {
        return Item::with('category')->where('item_code', $code)->first();
    }

    public function updateItem(Item $item, array $data)
    {
        $item->update($data);
        return $item;
    }

    public function deleteItemByCode($code)
    {
        Item::where('item_code', $code)->delete();
    }
}
