<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;


class CategoryController extends Controller
    {
    public function index()
        {
            
            $categories = Category::paginate(5);
            return view('categories.index', compact('categories'));
          
        }
        
    public function create()
        {
            return view('categories.create');
        }

    public function toggleStatus(Category $category )
        {
            $category -> status = $category->status == 1 ? 0 : 1 ;
            $category -> save();

            return back()->with('success',"Updated status");
        }

    public function store(Request $request)
        {
            
            $request ->validate([
                'category_name' => 'required|string',
                'status' => 'required'
            ]);
            
// dd($request->all());

            Category::create([
                'category_name' => $request->category_name,
                'status' => $request->status,
            ]);
            return redirect()-> route('categories.index')->with ('success', 'Category Created Successfully');
          
        }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update (Request $request, Category $category)
    {
        $request ->validate([
            'category_name' =>'required|string',
            'status' => 'required|boolean',
        ]);

        $category->update([
            'category_name' => $request->category_name,
            'status' => $request->status,
        ]);

        return redirect()-> route('categories.index')->with ('success', 'Category Updated Successfully');
    }
    

    public function destroy($category)
    {
        $category = Category::find($category);

        if ($category == null) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Category Not Found');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'category deleted Successfully');
    }

    

}
