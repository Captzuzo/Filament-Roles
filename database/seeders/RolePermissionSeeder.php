<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // system / master
            'manage users',
            'manage akademik',
            'manage kelas',
            'manage mapel',
            'manage roles',
            'manage permissions',
            'manage system',

            // e-learning content
            'manage materi',
            'create materi',
            'edit materi',
            'publish materi',
            'manage tugas',
            'create tugas',
            'submit tugas',
            'manage ujian',
            'create ujian',
            'take ujian',
            'manage bank soal',
            'input nilai',
            'nilai siswa',

            // monitoring / reporting
            'view laporan',
            'export laporan',
            'view absensi',
            'rekap absensi',
            'rekap nilai',
            'view statistik akademik',
            'view activity_log',

            // siswa permissions
            'view materi',
            'view nilai',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // roles (explicit mapping for requested personas)
        $roles = [
            // full access (developer / operator pusat)
            'superadmin' => $permissions,

            // central / school admin
            'admin' => [
                'manage users',
                'manage akademik',
                'manage kelas',
                'manage mapel',
                'manage roles',
                'manage permissions',
                'view activity_log',
                'view laporan',
                'export laporan',
                // E-Learning (admin should be able to CRUD learning content & assessments)
                'manage materi',
                'create materi',
                'edit materi',
                'publish materi',
                'manage tugas',
                'create tugas',
                'manage ujian',
                'create ujian',
                'manage bank soal',
                'input nilai',
                'nilai siswa',
            ],
            'admin_sekolah' => [
                'manage users',
                'manage akademik',
                'manage kelas',
                'manage mapel',
                'view laporan',
                'view activity_log',
                // give admin_sekolah basic e-learning oversight
                'manage materi',
                'manage tugas',
                'view materi',
                'view nilai',
            ],

            // kepala sekolah (monitoring & statistics)
            'kepala_sekolah' => [
                'view laporan',
                'view statistik akademik',
                'export laporan',
            ],

            // wali kelas (per-class monitoring)
            'wali_kelas' => [
                'view laporan',
                'view absensi',
                'rekap nilai',
                'rekap absensi',
            ],

            // guru (content + assessment)
            'guru' => [
                'manage materi',
                'create materi',
                'edit materi',
                'publish materi',
                'manage tugas',
                'create tugas',
                'manage ujian',
                'create ujian',
                'manage bank soal',
                'input nilai',
                'nilai siswa',
            ],

            // siswa (limited)
            'siswa' => [
                'view materi',
                'submit tugas',
                'take ujian',
                'view nilai',
            ],
        ];

        foreach ($roles as $role => $perms) {
            $roleObj = Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web'
            ]);

            $roleObj->syncPermissions($perms);
        }
    }
}
