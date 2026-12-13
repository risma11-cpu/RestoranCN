<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $active = $request->query('kategori');

        $categories = Category::orderBy('id')->get();

        $groups = Category::with(['menus' => fn ($q) => $q->where('is_available', true)->orderBy('id')])
            ->when($active, fn ($q) => $q->where('slug', $active))
            ->orderBy('id')
            ->get()
            ->filter(fn ($category) => $category->menus->isNotEmpty());

        return view('menu.index', compact('categories', 'groups', 'active'));
    }

    public function show(Menu $menu): View
    {
        abort_unless($menu->is_available, 404);

        $menu->load('category');
        $related = Menu::with('category')
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->where('is_available', true)
            ->take(3)
            ->get();

        return view('menu.show', compact('menu', 'related'));
    }
}