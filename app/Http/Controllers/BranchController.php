<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Branch::with('company')->withCount('users', 'clients');

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        }

        $branches = $query->latest()->paginate(15);
        return view('branches.index', compact('branches'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('branches.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
        ]);

        if ($user->hasRole('administrador_empresa')) {
            $validated['company_id'] = $user->company_id;
        }

        Branch::create($validated);
        return redirect()->route('branches.index')->with('success', 'Sucursal creada correctamente.');
    }

    public function edit(Request $request, Branch $branch)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $branch->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('admin')) {
            $companies = Company::where('status', 'active')->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }
        return view('branches.edit', compact('branch', 'companies'));
    }

    public function update(Request $request, Branch $branch)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $branch->company_id !== $user->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
        ]);

        if ($user->hasRole('administrador_empresa')) {
            $validated['company_id'] = $user->company_id;
        }

        $branch->update($validated);
        return redirect()->route('branches.index')->with('success', 'Sucursal actualizada correctamente.');
    }

    public function toggleStatus(Request $request, Branch $branch)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $branch->company_id !== $user->company_id) {
            abort(403);
        }
        $branch->update(['status' => $branch->status === 'active' ? 'inactive' : 'active']);
        return redirect()->route('branches.index')->with('success', 'Estado actualizado.');
    }
}
