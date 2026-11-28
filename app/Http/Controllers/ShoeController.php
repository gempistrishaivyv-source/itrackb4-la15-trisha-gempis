<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class ShoeController extends Controller
{
    public function index(Request $request)
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $category = $request->query('category', 'all');
        $brand = $request->query('brand', 'all');
        $search = $request->query('search', '');
        $isFeatured = $request->query('is_featured', '');
        $sort = $request->query('sort', 'name');

        if (! in_array($sort, ['name', 'price'])) {
            $sort = 'name';
        }

        $query = Shoe::with('category');

        if ($category !== 'all') {
            $query->where('category_id', $category);
        }

        if ($brand !== 'all') {
            $query->where('brand', $brand);
        }

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($isFeatured !== '') {
            $query->where('is_featured', $isFeatured);
        }

        $shoes = $query->orderBy($sort)->paginate(7)->withQueryString();

        $queryCount = count(DB::getQueryLog());

        $categories = Category::all();

        return view('shoes.index', compact(
            'shoes',
            'category',
            'brand',
            'search',
            'isFeatured',
            'sort',
            'categories',
            'queryCount'
        ));
    }

    public function create()
    {
        Gate::authorize('create', Shoe::class);

        $categories = Category::all();
        return view('shoes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Shoe::class);

        $data = $request->validate([
            'name' => 'required|max:255',
            'brand' => 'required|in:Nike,Converse,Puma,Vans,ASICS,New Balance',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:1'
        ]);

        $shoe = Shoe::create($data);

        Log::info('Shoe saved', [
            'id' => $shoe->id,
        ]);

        return redirect()->route('shoe.index')
            ->with('success', 'Shoe added successfully.');
    }

    public function show(Shoe $shoe)
    {
        return view('shoes.show', ['item' => $shoe]);
    }

    public function edit(Shoe $shoe)
    {
       
        Gate::authorize('update', $shoe);

        $categories = Category::all();
        return view('shoes.edit', compact('shoe', 'categories'));
        
    }

    public function update(Request $request, Shoe $shoe)
    {
        Gate::authorize('update', $shoe);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'brand' => 'required|in:Nike,Converse,Puma,Vans,ASICS,New Balance',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:1'
        ]);

        $shoe->update($validated);

        return redirect()->route('shoe.index')
            ->with('success', 'Shoe updated successfully.');
    }

    public function destroy(Shoe $shoe)
    {

        Gate::authorize('delete', $shoe);
        abort_if($shoe->category->shoes()->count() === 1, 403);

        $shoe->delete();

        return redirect()->route('shoe.index');
    }

    public function featured()
    {
        $item = Shoe::findOrFail(3);

        return view('shoes.featured', ['item' => $item]);
    }
}
