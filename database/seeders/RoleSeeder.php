<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
       
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $docente = Role::firstOrCreate(['name' => 'docente']);
        $estudiante = Role::firstOrCreate(['name' => 'estudiante']);
        $personalAdministracion = Role::firstOrCreate(['name' => 'gestor']);

        $permissions = [
            'ver proyecto',
            'ver proyecto carrera',
            'crear proyecto',
            'crear usuario',
            'editar proyecto',
            'editar usuario',
            'eliminar proyecto',
            'eliminar usuario',
            'eliminar carrera',
            'crear carrera',
            'editar carrera',
            'descargar proyecto',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin->givePermissionTo(Permission::all());
        $personalAdministracion->givePermissionTo([
            'ver proyecto',
            'ver proyecto carrera',
            'crear proyecto',
            'editar proyecto',
            'eliminar proyecto',
            'eliminar carrera',
            'crear carrera',
            'editar carrera',
        ]);

        $docente->givePermissionTo([
            'ver proyecto',
            'ver proyecto carrera',
            'crear proyecto',
            'editar proyecto',
            'eliminar proyecto',
        ]);

        // Admin
        $adminUser = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'ADMINISTRADOR',
            'password' => bcrypt('password')
        ]);
        $adminUser->assignRole($admin);

        // Docentes
        $docentes = [
            ['name' => 'Wilder Lopez', 'email' => 'WilderLopez@gmail.com', 'carrera_id' => 1],
            ['name' => 'Maria Perez', 'email' => 'MariaPerez@gmail.com', 'carrera_id' => 2],
            ['name' => 'Carlos Gomez', 'email' => 'CarlosGomez@gmail.com', 'carrera_id' => 3],
        ];

        foreach ($docentes as $docenteData) {
            $user = User::firstOrCreate([
                'email' => $docenteData['email'],
            ], [
                'name' => $docenteData['name'],
                'password' => bcrypt('password')
            ]);
            $user->assignRole($docente);

          DB::table('docente_carreras')->updateOrInsert([
                'docente_id' => $user->id,
                'carrera_id' => $docenteData['carrera_id'],
            ]);

        }

        // Estudiante de ejemplo
        $estudianteUser = User::firstOrCreate([
            'email' => 'JuanEstrada@gmail.com',
        ], [
            'name' => 'Juan Estrada',
            'password' => bcrypt('password')
        ]);
        $estudianteUser->assignRole($estudiante);
    }
}
