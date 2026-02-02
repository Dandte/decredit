<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Companies
            'companies.view', 'companies.create', 'companies.edit', 'companies.delete',
            // Branches
            'branches.view', 'branches.create', 'branches.edit', 'branches.delete',
            // Users
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Clients
            'clients.view', 'clients.create', 'clients.edit', 'clients.delete',
            // Catalog
            'catalog.view', 'catalog.create', 'catalog.edit', 'catalog.delete',
            // Credits
            'credits.view', 'credits.create', 'credits.edit',
            'credits.review', 'credits.approve', 'credits.reject', 'credits.delete',
            // Dashboard
            'dashboard.admin', 'dashboard.company', 'dashboard.advisor',
            // Reports
            'reports.view', 'reports.export',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Admin - full access
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Administrador Empresa
        $companyAdmin = Role::create(['name' => 'administrador_empresa']);
        $companyAdmin->givePermissionTo([
            'branches.view', 'branches.create', 'branches.edit', 'branches.delete',
            'users.view', 'users.create', 'users.edit',
            'clients.view', 'clients.create', 'clients.edit',
            'catalog.view', 'catalog.create', 'catalog.edit', 'catalog.delete',
            'credits.view', 'credits.create', 'credits.edit',
            'credits.review', 'credits.approve', 'credits.reject',
            'dashboard.company',
            'reports.view', 'reports.export',
        ]);

        // Asesor
        $advisor = Role::create(['name' => 'asesor']);
        $advisor->givePermissionTo([
            'clients.view', 'clients.create', 'clients.edit',
            'catalog.view',
            'credits.view', 'credits.create', 'credits.edit',
            'dashboard.advisor',
        ]);
    }
}
