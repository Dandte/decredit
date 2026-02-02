<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Brand::withCount('products')->with('company');

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole('asesor')) {
            $query->where('company_id', $user->company_id);
        }

        $brands = $query->latest()->paginate(15);
        return view('brands.index', compact('brands'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('brands.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:100',
            'enrollment_instructions' => 'nullable|string',
            'enrollment_image' => 'nullable|image|max:2048',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        if ($request->hasFile('enrollment_image')) {
            $validated['enrollment_image'] = $request->file('enrollment_image')->store('brands/enrollment', 'public');
        }

        Brand::create($validated);
        return redirect()->route('brands.index')->with('success', 'Marca creada correctamente.');
    }

    public function edit(Request $request, Brand $brand)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $brand->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('brands.edit', compact('brand', 'companies'));
    }

    public function update(Request $request, Brand $brand)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $brand->company_id !== $user->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:100',
            'enrollment_instructions' => 'nullable|string',
            'enrollment_image' => 'nullable|image|max:2048',
        ]);

        if (!$user->hasRole('admin')) {
            $validated['company_id'] = $user->company_id;
        }

        if ($request->hasFile('enrollment_image')) {
            if ($brand->enrollment_image) {
                Storage::disk('public')->delete($brand->enrollment_image);
            }
            $validated['enrollment_image'] = $request->file('enrollment_image')->store('brands/enrollment', 'public');
        }

        if ($request->boolean('remove_image') && $brand->enrollment_image) {
            Storage::disk('public')->delete($brand->enrollment_image);
            $validated['enrollment_image'] = null;
        }

        $brand->update($validated);
        return redirect()->route('brands.index')->with('success', 'Marca actualizada.');
    }

    public function toggleStatus(Request $request, Brand $brand)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $brand->company_id !== $user->company_id) {
            abort(403);
        }
        $brand->update(['status' => $brand->status === 'active' ? 'inactive' : 'active']);
        return redirect()->route('brands.index')->with('success', 'Estado actualizado.');
    }
}
