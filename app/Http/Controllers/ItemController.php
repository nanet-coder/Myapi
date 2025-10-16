<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
{
    $menuId = $request->query('menu_id');

    // Apply menu_id filter if present
    $items = Item::when($menuId, function ($query) use ($menuId) {
        return $query->where('menu_id', $menuId);
    })->get();

    // Convert image path to full URL
    return $items->map(function ($item) {
        if ($item->image) {
            $item->image = url('storage/' . $item->image);
        }
        return $item;
    });
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // max 2MB
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        return Item::create($data);
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $item->update($data);

        return response()->json(['message' => 'Updated', 'item' => $item]);
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
