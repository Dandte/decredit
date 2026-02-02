<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = ProductCategory::withCount('products')->with('company');

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole('asesor')) {
            $query->where('company_id', $user->company_id);
        }

        $categories = $query->latest()->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('categories.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        ProductCategory::create($validated);
        return redirect()->route('categories.index')->with('success', 'Categoria creada correctamente.');
    }

    public function edit(Request $request, ProductCategory $category)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $category->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('categories.edit', compact('category', 'companies'));
    }

    public function update(Request $request, ProductCategory $category)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $category->company_id !== $user->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        $category->update($validated);
        return redirect()->route('categories.index')->with('success', 'Categoria actualizada.');
    }

    public function toggleStatus(Request $request, ProductCategory $category)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $category->company_id !== $user->company_id) {
            abort(403);
        }
        $category->update(['status' => $category->status === 'active' ? 'inactive' : 'active']);
        return redirect()->route('categories.index')->with('success', 'Estado actualizado.');
    }
}
