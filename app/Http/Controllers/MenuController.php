<?php
namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller {
    public function index() {
        $menus = Menu::all();
        return view('menus.index', compact('menus'));
    }

    public function create() {
        return view('menus.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'          => 'required|string',
            'category'      => 'required|string',
            'price_per_kilo'=> 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
        ]);
        Menu::create($request->all());
        return redirect()->route('menus.index')->with('success', 'Rice product added!');
    }

    public function edit(Menu $menu) {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu) {
        $request->validate([
            'name'          => 'required|string',
            'category'      => 'required|string',
            'price_per_kilo'=> 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
        ]);
        $menu->update($request->all());
        return redirect()->route('menus.index')->with('success', 'Rice product updated!');
    }

    public function destroy(Menu $menu) {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Rice product deleted!');
    }
}