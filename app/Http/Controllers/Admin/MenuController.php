<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('category')->orderBy('category_id')->orderBy('id')->get();

        return view('admin.menus.index', compact('menus'));
    }

    public function create(): View
    {
        return view('admin.menus.form', [
            'menu' => new Menu(['is_available' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('status', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.form', [
            'menu' => $menu,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $this->payload($request);

        if ($menu->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $menu->id);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('status', 'Menu diperbarui.');
    }

    public function toggle(Menu $menu): RedirectResponse
    {
        $menu->update(['is_available' => ! $menu->is_available]);

        return back()->with('status', $menu->name . ($menu->is_available ? ' ditampilkan.' : ' disembunyikan dari pelanggan.'));
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('status', 'Menu dihapus.');
    }

    private function payload(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'category_id.required' => 'Pilih kategori.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat (rupiah).',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        return $data;
    }

    /** Simpan ke public/assets/menu supaya langsung terbaca oleh asset('assets/...'). */
    private function storeImage(UploadedFile $file): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'menu';
        $name = $base . '-' . Str::random(6) . '.' . $file->extension();
        $file->move(public_path('assets/menu'), $name);

        return 'menu/' . $name;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        $i = 2;

        while (Menu::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}