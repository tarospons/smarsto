<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cashier\StoreMenuRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Display a listing of all canteen menus.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->integer('category_id');

        $menusQuery = Menu::query()->with('category')->orderBy('name');

        if ($search !== '') {
            $menusQuery->search($search);
        }

        if ($categoryId > 0) {
            $menusQuery->where('category_id', $categoryId);
        }

        return view('pages.cashier.menus.index', [
            'menus' => $menusQuery->paginate(12)->withQueryString(),
            'categories' => Category::query()->orderBy('display_order')->get(),
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    /**
     * Show the form for creating a new menu.
     */
    public function create(): View
    {
        return view('pages.cashier.menus.create', [
            'categories' => Category::query()->orderBy('display_order')->get(),
        ]);
    }

    /**
     * Store a newly created menu in storage.
     */
    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        Menu::create([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'current_stock' => $validated['current_stock'],
            'is_available' => $request->boolean('is_available', true),
            'image_url' => $imagePath,
        ]);

        return redirect()->route('manage.menu.index')
            ->with('success', 'Menu baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing menu.
     */
    public function edit(Menu $menu): View
    {
        return view('pages.cashier.menus.edit', [
            'menu' => $menu,
            'categories' => Category::query()->orderBy('display_order')->get(),
        ]);
    }

    /**
     * Update an existing menu.
     */
    public function update(StoreMenuRequest $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = $menu->image_url;
        if ($request->hasFile('image')) {
            if ($menu->image_url && ! str_starts_with($menu->image_url, 'assets/') && ! str_starts_with($menu->image_url, 'http')) {
                Storage::disk('public')->delete($menu->image_url);
            }

            $imagePath = $request->file('image')->store('menus', 'public');
        }

        $menu->update([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'current_stock' => $validated['current_stock'],
            'is_available' => $request->boolean('is_available'),
            'image_url' => $imagePath,
        ]);

        return redirect()->route('manage.menu.index')
            ->with('success', "Menu {$menu->name} berhasil diperbarui.");
    }

    /**
     * Delete a menu item if it is not referenced by existing order items.
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->orderItems()->exists()) {
            $menu->update([
                'is_available' => false,
                'current_stock' => 0,
            ]);

            return redirect()->route('manage.menu.index')
                ->with('warning', "Menu {$menu->name} memiliki riwayat transaksi sehingga dinonaktifkan (bukan dihapus permanen).");
        }

        if ($menu->image_url && ! str_starts_with($menu->image_url, 'assets/') && ! str_starts_with($menu->image_url, 'http')) {
            Storage::disk('public')->delete($menu->image_url);
        }

        $menu->delete();

        return redirect()->route('manage.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
