<?php

namespace App\Http\Controllers;

use App\Models\Batik;
use App\Models\Category;
use Illuminate\Http\Request;

class BatikController extends Controller
{
    public function index(Request $request)
    {
        $query = Batik::with('category');
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        // Search by name or origin
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('origin', 'like', "%{$search}%")
                  ->orWhere('philosophy', 'like', "%{$search}%");
            });
        }
        
        $batiks = $query->paginate(12);
        $categories = Category::all();
        
        return view('batik.index', compact('batiks', 'categories'));
    }
    
    public function show(Batik $batik)
    {
        $batik->load('category');
        $relatedBatiks = Batik::where('category_id', $batik->category_id)
                             ->where('id', '!=', $batik->id)
                             ->limit(4)
                             ->get();
        
        return view('batik.show', compact('batik', 'relatedBatiks'));
    }
    
    public function category(Category $category)
    {
        $batiks = $category->batiks()->paginate(12);
        $categories = Category::all();
        
        return view('batik.category', compact('batiks', 'categories', 'category'));
    }
}
