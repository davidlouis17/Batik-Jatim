<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batik;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BatikController extends Controller
{
    public function index()
    {
        $batiks = Batik::with('category')->paginate(10);
        return view('admin.batik.index', compact('batiks'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.batik.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'philosophy' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_ecommerce' => 'nullable|url',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'tiktok' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('batik-images', 'public');
        }

        Batik::create($data);

        return redirect()->route('admin.batik.index')->with('success', 'Batik berhasil ditambahkan!');
    }

    public function show(Batik $batik)
    {
        $batik->load('category');
        return view('admin.batik.show', compact('batik'));
    }

    public function edit(Batik $batik)
    {
        $categories = Category::all();
        return view('admin.batik.edit', compact('batik', 'categories'));
    }

    public function update(Request $request, Batik $batik)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'philosophy' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_ecommerce' => 'nullable|url',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'tiktok' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($batik->image) {
                \Storage::disk('public')->delete($batik->image);
            }
            $data['image'] = $request->file('image')->store('batik-images', 'public');
        }

        $batik->update($data);

        return redirect()->route('admin.batik.index')->with('success', 'Batik berhasil diperbarui!');
    }

    public function destroy(Batik $batik)
    {
        if ($batik->image) {
            \Storage::disk('public')->delete($batik->image);
        }
        
        $batik->delete();

        return redirect()->route('admin.batik.index')->with('success', 'Batik berhasil dihapus!');
    }
}
