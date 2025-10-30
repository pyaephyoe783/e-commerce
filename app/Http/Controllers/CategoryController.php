<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'icon' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $category = Category::create([
            'name' => $request->name,
        ]);

        if ($request->hasFile('icon')) {
            FileHelper::upload($request->file('icon'), $category, 'category_icons');
        }

        return redirect()->back()->with('success', 'Category created successfully!');
    }
}
