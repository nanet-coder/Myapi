<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // GET /api/menus
    public function index()
    {
        return Menu::all();
    }

    // GET /api/menus/{id}/items
    public function items($id)
    {
        $menu = Menu::with('items')->findOrFail($id);
        return $menu->items;
    }
}
