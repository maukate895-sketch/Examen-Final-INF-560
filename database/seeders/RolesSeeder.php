<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $perms = [
            'tours.manage',
            'guias.manage',
            'categorias.manage',
            'servicios.manage',
            'reservas.manage-all',
            'reservas.own',
            'estadisticas.view',
        ];
        foreach ($perms as $p) {
            Permission::findOrCreate($p, 'web');
        }

        Role::findOrCreate('admin', 'web')->syncPermissions($perms);
        Role::findOrCreate('operador', 'web')->syncPermissions(
            ['tours.manage', 'guias.manage', 'categorias.manage', 'servicios.manage', 'reservas.manage-all']

        );
        Role::findOrCreate('cliente', 'web')->syncPermissions(['reservas.own']);

        foreach ([
            ['Admin', 'admin@turismo.test', 'admin'],
            ['Operador', 'operador@turismo.test', 'operador'],
            ['Cliente', 'cliente@turismo.test', 'cliente'],
        ] as [$nombre, $email, $rol]) {
            User::updateOrCreate(['email' => $email], ['name' => $nombre, 'password' => Hash::make('password')])
                ->syncRoles($rol);
        }
    }
}