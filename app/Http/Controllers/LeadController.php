<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
            'accepted_terms' => 'accepted',
            'accepted_data_usage' => 'accepted',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'phone.required' => 'El telefono es obligatorio.',
            'email.email' => 'El correo no es valido.',
            'accepted_terms.accepted' => 'Debes aceptar los terminos y condiciones.',
            'accepted_data_usage.accepted' => 'Debes autorizar el uso de datos personales.',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['source'] = 'welcome';

        Lead::create($validated);

        return back()->with('lead_success', 'Tus datos fueron enviados correctamente. Un asesor se comunicara contigo pronto.');
    }

    public function index(Request $request)
    {
        $query = Lead::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $leads = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'contacted' => Lead::where('status', 'contacted')->count(),
            'converted' => Lead::where('status', 'converted')->count(),
        ];

        return view('leads.index', compact('leads', 'stats'));
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,converted,discarded',
            'notes' => 'nullable|string|max:1000',
        ]);

        $lead->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $lead->notes,
        ]);

        return back()->with('success', 'Estado del prospecto actualizado.');
    }
}
