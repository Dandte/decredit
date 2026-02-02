<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Branch;
use App\Models\CatalogProduct;
use App\Models\Company;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Company
        $company = Company::firstOrCreate(
            ['rfc' => 'DEM123456ABC'],
            [
                'name' => 'DeKredit Demo',
                'legal_name' => 'DeKredit Demo S.A. de C.V.',
                'phone' => '3001234567',
                'email' => 'demo@dekredit.com',
                'address' => 'Calle Principal 123',
                'city' => 'Bogota',
                'state' => 'Cundinamarca',
                'zip_code' => '110111',
                'status' => 'active',
            ]
        );

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@dekredit.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Company admin
        $companyAdmin = User::firstOrCreate(
            ['email' => 'empresa@dekredit.com'],
            [
                'name' => 'Admin Empresa',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'status' => 'active',
            ]
        );
        if (!$companyAdmin->hasRole('administrador_empresa')) {
            $companyAdmin->assignRole('administrador_empresa');
        }

        // Branch
        $branch = Branch::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Sucursal Centro'],
            [
                'phone' => '3009876543',
                'address' => 'Centro Comercial 456',
                'city' => 'Bogota',
                'state' => 'Cundinamarca',
                'status' => 'active',
            ]
        );

        // Advisor
        $advisor = User::firstOrCreate(
            ['email' => 'asesor@dekredit.com'],
            [
                'name' => 'Asesor Demo',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'status' => 'active',
            ]
        );
        if (!$advisor->hasRole('asesor')) {
            $advisor->assignRole('asesor');
        }

        // Category
        $category = ProductCategory::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Smartphones'],
            ['status' => 'active']
        );

        // Brands with enrollment instructions
        $brandsData = [
            [
                'name' => 'Samsung',
                'enrollment_instructions' => "1. Abrir Ajustes del dispositivo\n2. Ir a Seguridad y privacidad > Administracion del dispositivo\n3. Activar 'Administrador de dispositivo desconocido'\n4. Abrir el navegador Chrome\n5. Ingresar a la URL proporcionada por el asesor\n6. Descargar e instalar la aplicacion de seguridad\n7. Otorgar todos los permisos solicitados\n8. Esperar a que se complete la activacion",
            ],
            [
                'name' => 'Xiaomi',
                'enrollment_instructions' => "1. Abrir Ajustes del dispositivo\n2. Ir a Contrasenas y seguridad > Privacidad\n3. Activar 'Fuentes desconocidas'\n4. Ir a Ajustes > Permisos > Autostart\n5. Activar la aplicacion de seguridad en autostart\n6. Abrir el navegador Chrome\n7. Ingresar a la URL proporcionada por el asesor\n8. Descargar e instalar la aplicacion\n9. Otorgar todos los permisos y desactivar la optimizacion de bateria para la app",
            ],
            [
                'name' => 'Motorola',
                'enrollment_instructions' => "1. Abrir Ajustes del dispositivo\n2. Ir a Seguridad > Instalar apps desconocidas\n3. Permitir instalacion desde Chrome\n4. Abrir Chrome e ingresar la URL del asesor\n5. Descargar e instalar la aplicacion de seguridad\n6. Otorgar todos los permisos solicitados\n7. Verificar que la app aparezca como administrador del dispositivo",
            ],
            [
                'name' => 'Apple',
                'enrollment_instructions' => "1. Abrir Ajustes del dispositivo\n2. Ir a General > VPN y administracion de dispositivos\n3. El asesor enviara un perfil de configuracion por correo\n4. Abrir el correo y descargar el perfil\n5. Ir a Ajustes > General > VPN y administracion de dispositivos\n6. Seleccionar el perfil descargado e instalar\n7. Ingresar el codigo de desbloqueo del iPhone cuando se solicite\n8. Esperar a que se complete la activacion del perfil MDM",
            ],
        ];

        $brandModels = [];
        foreach ($brandsData as $brandData) {
            $brand = Brand::firstOrCreate(
                ['company_id' => $company->id, 'name' => $brandData['name']],
                [
                    'slug' => \Illuminate\Support\Str::slug($brandData['name']),
                    'enrollment_instructions' => $brandData['enrollment_instructions'],
                    'status' => 'active',
                ]
            );
            $brandModels[$brandData['name']] = $brand;
        }

        // Products
        $products = [
            ['name' => 'Samsung Galaxy A15', 'model' => 'SM-A156B', 'code' => 'SAM-A15', 'price' => 650000, 'security' => 'medio', 'brand' => 'Samsung'],
            ['name' => 'Samsung Galaxy A25', 'model' => 'SM-A256B', 'code' => 'SAM-A25', 'price' => 950000, 'security' => 'medio', 'brand' => 'Samsung'],
            ['name' => 'Samsung Galaxy A55', 'model' => 'SM-A556B', 'code' => 'SAM-A55', 'price' => 1500000, 'security' => 'alto', 'brand' => 'Samsung'],
            ['name' => 'Xiaomi Redmi Note 13', 'model' => 'RN13', 'code' => 'XIA-RN13', 'price' => 700000, 'security' => 'medio', 'brand' => 'Xiaomi'],
            ['name' => 'Xiaomi Redmi 14C', 'model' => 'R14C', 'code' => 'XIA-R14C', 'price' => 450000, 'security' => 'bajo', 'brand' => 'Xiaomi'],
            ['name' => 'Motorola Moto G24', 'model' => 'XT2417', 'code' => 'MOT-G24', 'price' => 550000, 'security' => 'bajo', 'brand' => 'Motorola'],
            ['name' => 'Motorola Moto G54', 'model' => 'XT2343', 'code' => 'MOT-G54', 'price' => 850000, 'security' => 'medio', 'brand' => 'Motorola'],
            ['name' => 'Apple iPhone 15', 'model' => 'A3090', 'code' => 'APL-IP15', 'price' => 3500000, 'security' => 'alto', 'brand' => 'Apple'],
            ['name' => 'Apple iPhone SE', 'model' => 'A2783', 'code' => 'APL-SE', 'price' => 1800000, 'security' => 'alto', 'brand' => 'Apple'],
        ];

        foreach ($products as $productData) {
            CatalogProduct::firstOrCreate(
                ['company_id' => $company->id, 'code' => $productData['code']],
                [
                    'name' => $productData['name'],
                    'model' => $productData['model'],
                    'sale_price' => $productData['price'],
                    'security_level' => $productData['security'],
                    'product_category_id' => $category->id,
                    'brand_id' => $brandModels[$productData['brand']]->id,
                    'status' => 'active',
                ]
            );
        }
    }
}
