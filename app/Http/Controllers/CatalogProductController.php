<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CatalogProduct;
use App\Models\Company;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class CatalogProductController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = CatalogProduct::with(['company', 'category', 'brand']);

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole('asesor')) {
            $query->where('company_id', $user->company_id);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('product_category_id', $request->category);
        }

        $products = $query->latest()->paginate(15);

        // Categories for filter dropdown
        $categoriesQuery = ProductCategory::where('status', 'active');
        if (!$user->hasRole('admin')) {
            $categoriesQuery->where('company_id', $user->company_id);
        }
        $categories = $categoriesQuery->get();

        return view('catalog.index', compact('products', 'categories'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
            $categories = ProductCategory::where('status', 'active')->get();
            $brands = Brand::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
            $categories = ProductCategory::where('company_id', $user->company_id)->where('status', 'active')->get();
            $brands = Brand::where('company_id', $user->company_id)->where('status', 'active')->get();
        }
        return view('catalog.create', compact('companies', 'categories', 'brands'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'security_level' => 'required|in:bajo,medio,alto',
            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        CatalogProduct::create($validated);
        return redirect()->route('catalog.index')->with('success', 'Producto agregado al catalogo.');
    }

    public function edit(Request $request, CatalogProduct $catalogProduct)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $catalogProduct->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
            $categories = ProductCategory::where('status', 'active')->get();
            $brands = Brand::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
            $categories = ProductCategory::where('company_id', $user->company_id)->where('status', 'active')->get();
            $brands = Brand::where('company_id', $user->company_id)->where('status', 'active')->get();
        }
        return view('catalog.edit', compact('catalogProduct', 'companies', 'categories', 'brands'));
    }

    public function update(Request $request, CatalogProduct $catalogProduct)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $catalogProduct->company_id !== $user->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'security_level' => 'required|in:bajo,medio,alto',
            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        $catalogProduct->update($validated);
        return redirect()->route('catalog.index')->with('success', 'Producto actualizado.');
    }

    public function toggleStatus(Request $request, CatalogProduct $catalogProduct)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $catalogProduct->company_id !== $user->company_id) {
            abort(403);
        }
        $catalogProduct->update(['status' => $catalogProduct->status === 'active' ? 'inactive' : 'active']);
        return redirect()->route('catalog.index')->with('success', 'Estado actualizado.');
    }
}
