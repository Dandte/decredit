<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CatalogProduct;
use App\Models\Client;
use App\Models\Company;
use App\Models\CreditApplication;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('administrador_empresa')) {
            return $this->companyDashboard($user);
        }

        if ($user->hasRole('asesor')) {
            return $this->advisorDashboard($user);
        }

        return view('dashboards.default');
    }

    private function adminDashboard()
    {
        $stats = [
            'total_companies' => Company::where('status', 'active')->count(),
            'total_branches' => Branch::where('status', 'active')->count(),
            'total_users' => User::where('status', 'active')->count(),
            'total_credits' => CreditApplication::count(),
            'pending_review' => CreditApplication::whereIn('status', ['submitted', 'in_review'])->count(),
            'total_clients' => Client::where('status', 'active')->count(),
            'new_leads' => Lead::where('status', 'new')->count(),
            'total_leads' => Lead::count(),
        ];

        return view('dashboards.admin', compact('stats'));
    }

    private function companyDashboard(User $user)
    {
        $companyId = $user->company_id;

        $stats = [
            'total_branches' => Branch::where('company_id', $companyId)->where('status', 'active')->count(),
            'total_advisors' => User::where('company_id', $companyId)->role('asesor')->where('status', 'active')->count(),
            'total_clients' => Client::where('company_id', $companyId)->where('status', 'active')->count(),
            'total_credits' => CreditApplication::where('company_id', $companyId)->count(),
            'pending_credits' => CreditApplication::where('company_id', $companyId)->whereIn('status', ['submitted', 'in_review'])->count(),
            'catalog_products' => CatalogProduct::where('company_id', $companyId)->where('status', 'active')->count(),
        ];

        return view('dashboards.company-admin', compact('stats'));
    }

    private function advisorDashboard(User $user)
    {
        $stats = [
            'my_clients' => Client::where('advisor_id', $user->id)->where('status', 'active')->count(),
            'my_credits' => CreditApplication::where('advisor_id', $user->id)->count(),
        ];

        return view('dashboards.advisor', compact('stats'));
    }
}
