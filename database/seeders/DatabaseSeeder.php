<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organization;
use App\Models\Department;
use App\Models\Resource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin User
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@penjadwalan.com',
            'password' => Hash::make('password'),
        ]);

        // Create Organizations
        $sekolah = Organization::create([
            'name' => 'SMA Negeri 1 Jakarta',
            'type' => 'sekolah',
            'description' => 'Sekolah Menengah Atas Negeri dengan fasilitas lengkap',
            'address' => 'Jl. Pemuda No. 123, Jakarta',
            'phone' => '(021) 555-1234',
            'email' => 'smn1@example.com',
            'is_active' => true,
        ]);

        $kampus = Organization::create([
            'name' => 'Universitas Terbuka',
            'type' => 'kampus',
            'description' => 'Universitas dengan program studi beragam',
            'address' => 'Jl. Cikini No. 456, Jakarta',
            'phone' => '(021) 555-5678',
            'email' => 'ut@example.com',
            'is_active' => true,
        ]);

        $kantor = Organization::create([
            'name' => 'PT Maju Jaya Indonesia',
            'type' => 'kantor',
            'description' => 'Perusahaan teknologi dan konsultasi bisnis',
            'address' => 'Gedung Menara, Jl. Sudirman No. 789',
            'phone' => '(021) 555-9999',
            'email' => 'ptmji@example.com',
            'is_active' => true,
        ]);

        // ==================== SEKOLAH ====================

        // Create Departments for Sekolah
        $dept_ipa = Department::create([
            'organization_id' => $sekolah->id,
            'name' => 'Departemen IPA',
            'code' => 'IPA',
            'description' => 'Departemen Ilmu Pengetahuan Alam',
            'is_active' => true,
        ]);

        $dept_ips = Department::create([
            'organization_id' => $sekolah->id,
            'name' => 'Departemen IPS',
            'code' => 'IPS',
            'description' => 'Departemen Ilmu Pengetahuan Sosial',
            'is_active' => true,
        ]);

        $dept_bahasa = Department::create([
            'organization_id' => $sekolah->id,
            'name' => 'Departemen Bahasa',
            'code' => 'BAHASA',
            'description' => 'Departemen Bahasa dan Sastra',
            'is_active' => true,
        ]);

        // Create Resources (Guru) for IPA
        Resource::create([
            'department_id' => $dept_ipa->id,
            'name' => 'Bu Rina Wijaya, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_IPA_001',
            'description' => 'Guru Biologi',
            'email' => 'rina@sekolah.com',
            'phone' => '08123456789',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_ipa->id,
            'name' => 'Pak Budi Santoso, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_IPA_002',
            'description' => 'Guru Kimia',
            'email' => 'budi@sekolah.com',
            'phone' => '08234567890',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_ipa->id,
            'name' => 'Pak Dono Hartono, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_IPA_003',
            'description' => 'Guru Fisika',
            'email' => 'dono@sekolah.com',
            'phone' => '08345678901',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        // Create Resources (Guru) for IPS
        Resource::create([
            'department_id' => $dept_ips->id,
            'name' => 'Bu Siti Nurhaliza, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_IPS_001',
            'description' => 'Guru Sejarah',
            'email' => 'siti@sekolah.com',
            'phone' => '08456789012',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_ips->id,
            'name' => 'Pak Ahmad Suryanto, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_IPS_002',
            'description' => 'Guru Geografi',
            'email' => 'ahmad@sekolah.com',
            'phone' => '08567890123',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        // Create Resources (Guru) for Bahasa
        Resource::create([
            'department_id' => $dept_bahasa->id,
            'name' => 'Bu Dewi Lestari, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_BAHASA_001',
            'description' => 'Guru Bahasa Indonesia',
            'email' => 'dewi@sekolah.com',
            'phone' => '08678901234',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_bahasa->id,
            'name' => 'Pak Rudi Hermawan, S.Pd',
            'type' => 'guru',
            'code' => 'GURU_BAHASA_002',
            'description' => 'Guru Bahasa Inggris',
            'email' => 'rudi@sekolah.com',
            'phone' => '08789012345',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        // Create Resources (Ruangan) for Sekolah
        Resource::create([
            'department_id' => $dept_ipa->id,
            'name' => 'Ruang Lab IPA',
            'type' => 'ruangan',
            'code' => 'RUANG_LAB_IPA',
            'description' => 'Laboratorium IPA',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_ips->id,
            'name' => 'Ruang Kelas X IPS 1',
            'type' => 'ruangan',
            'code' => 'RUANG_KELAS_X_IPS_1',
            'description' => 'Kelas X IPS 1',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        // ==================== KAMPUS ====================

        // Create Departments for Kampus
        $dept_teknik = Department::create([
            'organization_id' => $kampus->id,
            'name' => 'Departemen Teknik Informatika',
            'code' => 'TEKNIK_IF',
            'description' => 'Program Studi Teknik Informatika',
            'is_active' => true,
        ]);

        $dept_manajemen = Department::create([
            'organization_id' => $kampus->id,
            'name' => 'Departemen Manajemen',
            'code' => 'MANAJEMEN',
            'description' => 'Program Studi Manajemen Bisnis',
            'is_active' => true,
        ]);

        // Create Resources (Dosen) for Teknik IF
        Resource::create([
            'department_id' => $dept_teknik->id,
            'name' => 'Dr. Bambang Sutrisno, M.Kom',
            'type' => 'dosen',
            'code' => 'DOSEN_TIF_001',
            'description' => 'Dosen Basis Data',
            'email' => 'bambang@ut.ac.id',
            'phone' => '08812345678',
            'skills' => json_encode(['Database', 'SQL', 'PostgreSQL']),
            'max_hours_per_week' => 24,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_teknik->id,
            'name' => 'Ir. Cahyo Prasetyo, MT',
            'type' => 'dosen',
            'code' => 'DOSEN_TIF_002',
            'description' => 'Dosen Pemrograman Web',
            'email' => 'cahyo@ut.ac.id',
            'phone' => '08923456789',
            'skills' => json_encode(['PHP', 'Laravel', 'JavaScript', 'React']),
            'max_hours_per_week' => 24,
            'is_active' => true,
        ]);

        // Create Resources (Dosen) for Manajemen
        Resource::create([
            'department_id' => $dept_manajemen->id,
            'name' => 'Dr. Endang Mulyani, MBA',
            'type' => 'dosen',
            'code' => 'DOSEN_MGM_001',
            'description' => 'Dosen Manajemen Sumber Daya Manusia',
            'email' => 'endang@ut.ac.id',
            'phone' => '08934567890',
            'max_hours_per_week' => 24,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_manajemen->id,
            'name' => 'Prof. Sukarno Widodo, S.E, M.M',
            'type' => 'dosen',
            'code' => 'DOSEN_MGM_002',
            'description' => 'Dosen Manajemen Keuangan',
            'email' => 'sukarno@ut.ac.id',
            'phone' => '08945678901',
            'max_hours_per_week' => 24,
            'is_active' => true,
        ]);

        // Create Resources (Ruangan) for Kampus
        Resource::create([
            'department_id' => $dept_teknik->id,
            'name' => 'Ruang Lab Komputer 1',
            'type' => 'ruangan',
            'code' => 'RUANG_LAB_KOMP_1',
            'description' => 'Laboratorium Komputer Gedung A',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_manajemen->id,
            'name' => 'Aula Kuliah Utama',
            'type' => 'ruangan',
            'code' => 'AULA_UTAMA',
            'description' => 'Aula untuk kuliah besar',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        // ==================== KANTOR ====================

        // Create Department for Kantor
        $dept_it = Department::create([
            'organization_id' => $kantor->id,
            'name' => 'Divisi IT',
            'code' => 'IT',
            'description' => 'Divisi Teknologi Informasi',
            'is_active' => true,
        ]);

        $dept_hr = Department::create([
            'organization_id' => $kantor->id,
            'name' => 'Divisi HR',
            'code' => 'HR',
            'description' => 'Divisi Human Resources',
            'is_active' => true,
        ]);

        // Create Resources (Karyawan) for IT
        Resource::create([
            'department_id' => $dept_it->id,
            'name' => 'Edi Gunawan',
            'type' => 'karyawan',
            'code' => 'EMP_IT_001',
            'description' => 'Senior Developer',
            'email' => 'edi.gunawan@ptmji.com',
            'phone' => '08956789012',
            'skills' => json_encode(['PHP', 'Python', 'Java']),
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_it->id,
            'name' => 'Fatimah Azzahra',
            'type' => 'karyawan',
            'code' => 'EMP_IT_002',
            'description' => 'QA Engineer',
            'email' => 'fatimah.azzahra@ptmji.com',
            'phone' => '08967890123',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        // Create Resources (Karyawan) for HR
        Resource::create([
            'department_id' => $dept_hr->id,
            'name' => 'Gita Saraswati',
            'type' => 'karyawan',
            'code' => 'EMP_HR_001',
            'description' => 'HR Manager',
            'email' => 'gita.saraswati@ptmji.com',
            'phone' => '08978901234',
            'max_hours_per_week' => 40,
            'is_active' => true,
        ]);

        // Create Resources (Ruangan) for Kantor
        Resource::create([
            'department_id' => $dept_it->id,
            'name' => 'Ruang Server',
            'type' => 'ruangan',
            'code' => 'RUANG_SERVER',
            'description' => 'Ruang Server Room',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_hr->id,
            'name' => 'Ruang Meeting A',
            'type' => 'ruangan',
            'code' => 'RUANG_MEETING_A',
            'description' => 'Ruang Pertemuan Kapasitas 20 orang',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);

        Resource::create([
            'department_id' => $dept_it->id,
            'name' => 'Proyektor Presentasi',
            'type' => 'peralatan',
            'code' => 'PERALATAN_PROJ_001',
            'description' => 'Proyektor untuk presentasi',
            'max_hours_per_week' => 168,
            'is_active' => true,
        ]);
    }
}
