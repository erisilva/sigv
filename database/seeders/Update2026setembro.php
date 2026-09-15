<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Permission;
use App\Models\Role;

class Update2026setembro extends Seeder
{
    /**
     * Run the database seeds for September 2026 updates.
     * 
     * php artisan db:seed --class=Update2026setembro
     * php artisan db:seed --class=Acl
     */
    public function run(): void
    {
        // Novas permissões da Classificação da Vaga
        $permissions = [
            ['name' => 'classificacao-index', 'description' => 'Lista de classificacoes'],
            ['name' => 'classificacao-create', 'description' => 'Registrar nova classificacao'],
            ['name' => 'classificacao-edit', 'description' => 'Alterar dados da classificacao'],
            ['name' => 'classificacao-delete', 'description' => 'Excluir classificacao'],
            ['name' => 'classificacao-show', 'description' => 'Mostrar dados da classificacao'],
            ['name' => 'classificacao-export', 'description' => 'Exportação de dados das classificacoes'],
        ];

        foreach ($permissions as $permData) {
            Permission::firstOrCreate(
                ['name' => $permData['name']],
                ['description' => $permData['description']]
            );
        }

        // Atribuição de permissões aos perfis
        $admin = Role::where('name', 'admin')->first();
        $gerente = Role::where('name', 'gerente')->first();
        $operador = Role::where('name', 'operador')->first();
        $leitor = Role::where('name', 'leitor')->first();

        $perms = Permission::whereIn('name', [
            'classificacao-index',
            'classificacao-create',
            'classificacao-edit',
            'classificacao-delete',
            'classificacao-show',
            'classificacao-export',
        ])->get()->keyBy('name');

        if ($admin && $perms->isNotEmpty()) {
            $admin->permissions()->syncWithoutDetaching($perms->pluck('id'));
        }

        if ($gerente && $perms->isNotEmpty()) {
            $gerente->permissions()->syncWithoutDetaching([
                $perms['classificacao-index']->id ?? null,
                $perms['classificacao-create']->id ?? null,
                $perms['classificacao-edit']->id ?? null,
                $perms['classificacao-show']->id ?? null,
                $perms['classificacao-export']->id ?? null,
            ]);
        }

        if ($operador && $perms->isNotEmpty()) {
            $operador->permissions()->syncWithoutDetaching([
                $perms['classificacao-index']->id ?? null,
                $perms['classificacao-show']->id ?? null,
                $perms['classificacao-export']->id ?? null,
            ]);
        }

        if ($leitor && $perms->isNotEmpty()) {
            $leitor->permissions()->syncWithoutDetaching([
                $perms['classificacao-index']->id ?? null,
                $perms['classificacao-show']->id ?? null,
            ]);
        }
    }
}
