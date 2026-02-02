<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Client::with(['company', 'branch', 'advisor']);

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole('asesor')) {
            $query->where('advisor_id', $user->id);
        }

        $clients = $query->latest()->paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $branches = Branch::with('company')->where('status', 'active')->get();
            $advisors = User::role('asesor')->where('status', 'active')->get();
        } elseif ($user->hasRole('administrador_empresa')) {
            $branches = Branch::where('company_id', $user->company_id)->where('status', 'active')->get();
            $advisors = User::role('asesor')->where('company_id', $user->company_id)->where('status', 'active')->get();
        } else {
            $branches = Branch::where('company_id', $user->company_id)->where('status', 'active')->get();
            $advisors = collect([$user]);
        }

        return view('clients.create', compact('branches', 'advisors'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'curp' => 'nullable|string|max:18',
            'ine' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'monthly_income' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'advisor_id' => 'nullable|exists:users,id',
        ]);

        if ($user->hasRole('asesor')) {
            $validated['advisor_id'] = $user->id;
            $validated['company_id'] = $user->company_id;
            $validated['branch_id'] = $user->branch_id;
        } elseif ($user->hasRole('administrador_empresa')) {
            $validated['company_id'] = $user->company_id;
        } else {
            $branch = Branch::find($validated['branch_id']);
            $validated['company_id'] = $branch?->company_id;
        }

        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function edit(Request $request, Client $client)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $client->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('asesor') && $client->advisor_id !== $user->id) {
            abort(403);
        }

        if ($user->hasRole('admin')) {
            $branches = Branch::with('company')->where('status', 'active')->get();
            $advisors = User::role('asesor')->where('status', 'active')->get();
        } elseif ($user->hasRole('administrador_empresa')) {
            $branches = Branch::where('company_id', $user->company_id)->where('status', 'active')->get();
            $advisors = User::role('asesor')->where('company_id', $user->company_id)->where('status', 'active')->get();
        } else {
            $branches = Branch::where('company_id', $user->company_id)->where('status', 'active')->get();
            $advisors = collect([$user]);
        }

        return view('clients.edit', compact('client', 'branches', 'advisors'));
    }

    public function update(Request $request, Client $client)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $client->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('asesor') && $client->advisor_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'curp' => 'nullable|string|max:18',
            'ine' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'monthly_income' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'advisor_id' => 'nullable|exists:users,id',
        ]);

        $client->update($validated);
        return redirect()->route('clients.index')->with('success', 'Cliente actualizado correctamente.');
    }
}
