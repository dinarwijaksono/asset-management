<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    protected $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->itemService->getAllItems();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        $item = $this->itemService->createItem($request->validated());
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $code)
    {
        $validator = Validator::make(['code' => $code], [
            'code' => 'exists:items,item_code'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message'   => 'Data yang diberikan tidak valid.',
                'errors'      => $validator->errors()
            ], 422);
        }

        return response()->json([
            'data' => $this->itemService->getItemByCode($code)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, $code)
    {
        $validator = Validator::make(['code' => $code], [
            'code' => 'exists:items,item_code'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message'   => 'Data yang diberikan tidak valid.',
                'errors'      => $validator->errors()
            ], 422);
        }

        $item = Item::where('item_code', $code)->first();

        $item = $this->itemService->updateItem($item, $request->validated());
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($code)
    {
        $validator = Validator::make(['code' => $code], [
            'code' => 'exists:items,item_code'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message'   => 'Data yang diberikan tidak valid.',
                'errors'      => $validator->errors()
            ], 422);
        }

        $this->itemService->deleteItemByCode($code);

        return response()->json([
            'message' => "Item berhasil dihapus."
        ], 200);
    }
}
