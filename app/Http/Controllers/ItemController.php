<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\service\ItemService;
use Illuminate\Http\Request;

class ItemController extends BaseController
{
    protected ItemService $svc;

    public function __construct(ItemService $svc)
    {
        $this->svc = $svc;
    }

    /**
     * Return all items, optionally filtered by the category_id query parameter.
     * When category_id is omitted or null, every item is returned.
     * A valid category_id with no matching items yields an empty collection (200 OK, not 404).
     */
    public function index(Request $request)
    {
        $categoryId = $request->query("category_id");

        return $this->success(
            $this->svc->all($categoryId ? (int) $categoryId : null),
            "Berhasil menarik semua data Item",
        );
    }

    public function store(StoreItemRequest $req)
    {
        $item = $this->svc->create($req->validated());

        return $this->success($item, "Item berhasil dibuat", 201);
    }

    public function show($id)
    {
        try {
            $item = $this->svc->find($id);

            return $this->success($item, "Berhasil menarik satu data Item");
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 404);
        }
    }

    public function update(UpdateItemRequest $req, $id)
    {
        $item = $this->svc->update($id, $req->validated());

        return $this->success($item, "Item berhasil diperbarui");
    }

    public function destroy($id)
    {
        $this->svc->delete($id);

        return $this->success(null, "Item berhasil dihapus", 204);
    }
}
