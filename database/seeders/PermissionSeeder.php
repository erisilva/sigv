<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // permission list for users table
        DB::table('permissions')->insert([
            'name' => 'user-index',
            'description' => 'Lista de operadores',
        ]);
        DB::table('permissions')->insert([
            'name' => 'user-create',
            'description' => 'Registrar novo operador',
        ]);
        DB::table('permissions')->insert([
            'name' => 'user-edit',
            'description' => 'Alterar dados do operador',
        ]);
        DB::table('permissions')->insert([
            'name' => 'user-delete',
            'description' => 'Excluir operador',
        ]);
        DB::table('permissions')->insert([
            'name' => 'user-show',
            'description' => 'Mostrar dados do operador',
        ]);
        DB::table('permissions')->insert([
            'name' => 'user-export',
            'description' => 'Exportação de dados dos operadores',
        ]);


        // permission list for roles table
        DB::table('permissions')->insert([
            'name' => 'role-index',
            'description' => 'Lista de perfis',
        ]);
        DB::table('permissions')->insert([
            'name' => 'role-create',
            'description' => 'Registrar novo perfil',
        ]);
        DB::table('permissions')->insert([
            'name' => 'role-edit',
            'description' => 'Alterar dados do perfil',
        ]);
        DB::table('permissions')->insert([
            'name' => 'role-delete',
            'description' => 'Excluir perfil',
        ]);
        DB::table('permissions')->insert([
            'name' => 'role-show',
            'description' => 'Alterar dados do perfil',
        ]);
        DB::table('permissions')->insert([
            'name' => 'role-export',
            'description' => 'Exportação de dados dos perfis',
        ]);

        // permission list for permissions table
        DB::table('permissions')->insert([
            'name' => 'permission-index',
            'description' => 'Lista de permissões',
        ]);
        DB::table('permissions')->insert([
            'name' => 'permission-create',
            'description' => 'Registrar nova permissão',
        ]);
        DB::table('permissions')->insert([
            'name' => 'permission-edit',
            'description' => 'Alterar dados da permissão',
        ]);
        DB::table('permissions')->insert([
            'name' => 'permission-delete',
            'description' => 'Excluir permissão',
        ]);
        DB::table('permissions')->insert([
            'name' => 'permission-show',
            'description' => 'Mostrar dados da permissão',
        ]);
        DB::table('permissions')->insert([
            'name' => 'permission-export',
            'description' => 'Exportação de dados das permissões',
        ]);

        // permission list for logs table
        DB::table('permissions')->insert([
            'name' => 'log-index',
            'description' => 'Lista de permissões',
        ]);
        DB::table('permissions')->insert([
            'name' => 'log-show',
            'description' => 'Mostrar dados da permissão',
        ]);
        DB::table('permissions')->insert([
            'name' => 'log-export',
            'description' => 'Exportação de dados das permissões',
        ]);

        // permission list for situacaos table
        DB::table('permissions')->insert([
            'name' => 'situacao-index',
            'description' => 'Lista de situações',
        ]);
        DB::table('permissions')->insert([
            'name' => 'situacao-create',
            'description' => 'Registrar nova situação',
        ]);
        DB::table('permissions')->insert([
            'name' => 'situacao-edit',
            'description' => 'Alterar dados da situação',
        ]);
        DB::table('permissions')->insert([
            'name' => 'situacao-delete',
            'description' => 'Excluir situação',
        ]);
        DB::table('permissions')->insert([
            'name' => 'situacao-show',
            'description' => 'Mostrar dados da situação',
        ]);
        DB::table('permissions')->insert([
            'name' => 'situacao-export',
            'description' => 'Exportação de dados das situações',
        ]);

        // permission list for justificativas table
        DB::table('permissions')->insert([
            'name' => 'justificativa-index',
            'description' => 'Lista de justificativas',
        ]);
        DB::table('permissions')->insert([
            'name' => 'justificativa-create',
            'description' => 'Registrar nova justificativa',
        ]);
        DB::table('permissions')->insert([
            'name' => 'justificativa-edit',
            'description' => 'Alterar dados da justificativa',
        ]);
        DB::table('permissions')->insert([
            'name' => 'justificativa-delete',
            'description' => 'Excluir justificativa',
        ]);
        DB::table('permissions')->insert([
            'name' => 'justificativa-show',
            'description' => 'Mostrar dados da justificativa',
        ]);
        DB::table('permissions')->insert([
            'name' => 'justificativa-export',
            'description' => 'Exportação de dados das justificativas',
        ]);

        // permission list for solicitacaos table
        DB::table('permissions')->insert([
            'name' => 'solicitacao-index',
            'description' => 'Lista de solicitações',
        ]);

        DB::table('permissions')->insert([
            'name' => 'solicitacao-show',
            'description' => 'Mostrar dados da solicitação',
        ]);

        DB::table('permissions')->insert([
            'name' => 'solicitacao-export',
            'description' => 'Exportação de dados das solicitações',
        ]);

        DB::table('permissions')->insert([
            'name' => 'solicitacao-create',
            'description' => 'Registrar nova solicitação',
        ]);

        DB::table('permissions')->insert([
            'name' => 'solicitacao-edit',
            'description' => 'Alterar dados da solicitação',
        ]);

        DB::table('permissions')->insert([
            'name' => 'solicitacao-delete',
            'description' => 'Excluir solicitação',
        ]);


    }
}
