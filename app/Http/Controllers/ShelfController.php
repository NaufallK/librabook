<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShelfController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $shelves = Shelf::query()
            ->when($search, function ($query, $search) {
                $query->where('code', 'ilike', "%{$search}%")
                    ->orWhere('location', 'ilike', "%{$search}%");
            })
            ->withCount('books')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('shelves.index', compact('shelves', 'search'));
    }

    public function create(): View
    {
        return view('shelves.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:shelves,code'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = $request->boolean('status');

        Shelf::create($data);

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil ditambahkan.');
    }

    public function show(Shelf $shelf): View
    {
        $shelf->load('books');

        return view('shelves.show', compact('shelf'));
    }

    public function edit(Shelf $shelf): View
    {
        return view('shelves.edit', compact('shelf'));
    }

    public function update(Request $request, Shelf $shelf): RedirectResponse
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('shelves', 'code')->ignore($shelf->id),
            ],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = $request->boolean('status');

        $shelf->update($data);

        return redirect()->route('shelves.index')
            ->with('success', 'Data rak berhasil diperbarui.');
    }

    public function destroy(Shelf $shelf): RedirectResponse
    {
        if ($shelf->books()->exists()) {
            return back()->with(
                'error',
                'Rak tidak dapat dihapus karena masih digunakan oleh buku.'
            );
        }

        $shelf->delete();

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil dihapus.');
    }
}
