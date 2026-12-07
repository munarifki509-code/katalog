<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::with('category')
            ->when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->category, function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('games.index', compact('games', 'categories'));
    }

    public function show(Game $game)
    {
        $game->load('category');
        return view('games.show', compact('game'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'product_url' => ['nullable', 'url', 'max:255'],
        ]);

        Game::create($data);

        return redirect()->route('games.index')->with('success', 'Produk/game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();
        return view('games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'product_url' => ['nullable', 'url', 'max:255'],
        ]);

        $game->update($data);

        return redirect()->route('games.index')->with('success', 'Produk/game berhasil diubah.');
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('games.index')->with('success', 'Produk/game berhasil dihapus.');
    }
}