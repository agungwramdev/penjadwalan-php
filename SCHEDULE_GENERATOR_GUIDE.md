# 🚀 Panduan Jadwal Generator (Auto-Generate Jadwal)

## Apa itu Jadwal Generator?

Jadwal Generator adalah fitur untuk **otomatis membuat jadwal berulang** untuk setiap hari kerja dalam periode yang ditentukan.

Misalnya:
- Tentukan Kelas 1A punya 3 guru: Bu Rina, Pak Budi, Bu Siti
- Tentukan jam kerja: 07:00 - 15:00
- Tentukan Bu Rina mengajar 2 jam, Pak Budi 3 jam, Bu Siti 3 jam
- **Sistem otomatis buat jadwal setiap hari** (Senin-Jumat) berdasarkan config organisasi!

---

## 🎯 Alur Kerja

```
1. Buat Schedule Generator (Nama, Periode, Resource)
                      ↓
2. Set Resource dan Jam Mengajar masing-masing
                      ↓
3. Klik "Generate Jadwal"
                      ↓
4. Sistem membuat jadwal otomatis untuk setiap hari kerja
                      ↓
5. Lihat jadwal yang telah dibuat
```

---

## 📋 Cara Menggunakan

### Step 1: Konfigurasi Organisasi (Opsional tapi Recommended)

Sebelum membuat generator, pastikan organisasi sudah di-set dengan benar:

1. Buka **Organisasi** → Pilih organisasi Anda
2. Edit dan set:
   - **Jam Mulai Kerja**: 07:00 (default)
   - **Jam Akhir Kerja**: 15:00 (default)
   - **Hari Kerja**: Senin-Jumat untuk sekolah, atau Senin-Sabtu untuk kantor
   - **Total Jam Kerja per Hari**: 8 jam (default)

### Step 2: Siapkan Resource (Guru/Dosen/Karyawan)

1. Buat **Resource** dengan tipe yang sesuai:
   - `guru` untuk sekolah
   - `dosen` untuk kampus
   - `karyawan` untuk perusahaan
   - dll

2. Contoh:
   ```
   Nama: Bu Rina Wijaya
   Type: guru
   Department: Departemen IPA (Sekolah)
   ```

### Step 3: Buat Schedule Generator

1. Klik menu **Generator** di sidebar
2. Klik **Buat Generator Baru**
3. Isi form:

#### **Bagian 1: Informasi Dasar**
```
Organisasi: SMA Negeri 1 Jakarta
Nama Generator: Kelas 1A
Deskripsi: Jadwal mengajar kelas 1A (opsional)
```

#### **Bagian 2: Periode & Waktu**
```
Tanggal Mulai: 2025-11-17
Tanggal Akhir: 2025-12-05
Jam Mulai: 07:00
Jam Akhir: 15:00
```

#### **Bagian 3: Resource/Guru**
Tambahkan guru dengan jam mengajar masing-masing:

```
Guru 1: Bu Rina Wijaya → 2 jam/hari
Guru 2: Pak Budi Santoso → 2.5 jam/hari
Guru 3: Bu Siti Nurhaliza → 3 jam/hari
```

4. Klik **Simpan Generator**

### Step 4: Generate Jadwal

1. Di halaman detail generator, klik **Generate Jadwal**
2. Sistem akan:
   - Mengecek hari kerja (Senin-Jumat, sesuai config organisasi)
   - Membuat jadwal untuk setiap resource setiap hari
   - Mengecek konflik (jika ada resource bentrok, akan ditampilkan error)
3. Klik OK untuk konfirmasi

### Step 5: Lihat Hasil Jadwal

Jadwal yang dihasilkan akan ditampilkan di halaman detail generator dengan format:

```
Tanggal: 17 Nov 2025
Waktu: 07:00 - 09:00 (2 jam)
Resource: Bu Rina Wijaya
Status: scheduled
```

---

## 📊 Contoh Praktis

### Skenario: Kelas 1 SD

**Input:**
```
Generator: Kelas 1A
Organisasi: SMA Negeri 1 Jakarta
Periode: 17 Nov - 21 Nov 2025
Jam Kerja: 07:00 - 15:00 (Hari kerja: Senin-Jumat)

Guru yang mengajar:
1. Bu Rina (IPA) → 2 jam/hari
2. Pak Budi (Matematika) → 2.5 jam/hari
3. Bu Siti (Bahasa) → 2.5 jam/hari
```

**Output Jadwal Senin:**
```
07:00 - 09:00 → Bu Rina (IPA) [2 jam]
09:00 - 11:30 → Pak Budi (Matematika) [2.5 jam]
11:30 - 14:00 → Bu Siti (Bahasa) [2.5 jam]
14:00 - 15:00 → Free/Break [1 jam]
```

**Output Jadwal Selasa-Jumat:** (SAMA seperti Senin)

---

## ⚙️ Fitur Lanjutan

### Edit Generator

Jika perlu ubah resource atau jam:
1. Klik edit generator
2. Ubah resource atau jam
3. Klik update
4. **Generate ulang** untuk membuat jadwal baru

### Validasi Otomatis

Generator akan **otomatis detect masalah**:

✅ **Jam tidak melebihi jam kerja organisasi**
- Jika Bu Rina 2 jam + Pak Budi 2.5 jam + Bu Siti 2.5 jam = 7 jam < 8 jam kerja → OK
- Jika total > 8 jam → ERROR

✅ **Cek konflik dengan jadwal existing**
- Jika resource sudah punya jadwal di waktu yang sama → ERROR

✅ **Validasi periode**
- Tanggal akhir harus lebih besar dari tanggal mulai → ERROR

---

## 🛠️ Troubleshooting

### Error: "Jadwal konflik dengan jadwal lain"
**Penyebab**: Resource sudah punya jadwal di waktu yang sama
**Solusi**:
- Hapus jadwal lama terlebih dahulu, atau
- Ubah waktu generator

### Error: "Resource melebihi jam kerja"
**Penyebab**: Total jam guru > jam kerja organisasi
**Solusi**:
- Kurangi jam per guru, atau
- Edit organisasi untuk nambah jam kerja

### Jadwal tidak ter-generate
**Penyebab**: Belum pilih resource
**Solusi**: Pastikan sudah tambah minimal 1 resource di form

---

## 📝 Catatan Penting

1. **Generator hanya untuk periode tertentu**
   - Jika perlu jadwal baru, buat generator baru lagi

2. **Jadwal yang di-generate bisa di-edit**
   - Masuk ke halaman Jadwal dan edit jadwal individual jika perlu

3. **Hapus jadwal tidak menghapus generator**
   - Generator tetap ada, bisa di-generate ulang

4. **Setiap generator bisa di-reuse**
   - Ubah periode dan generate ulang untuk periode berikutnya

---

## 🔄 Workflow Lengkap

```
┌─────────────────────────────────────┐
│  1. Setup Organisasi                │
│     - Jam kerja                     │
│     - Hari kerja (Sen-Jum/Jum)      │
└─────────────────────────────────────┘
           ↓
┌─────────────────────────────────────┐
│  2. Buat Resource                   │
│     - Guru/Dosen/Karyawan          │
│     - Department                    │
└─────────────────────────────────────┘
           ↓
┌─────────────────────────────────────┐
│  3. Buat Generator                  │
│     - Nama (Kelas/Grup)             │
│     - Periode                       │
│     - Resource + Jam                │
└─────────────────────────────────────┘
           ↓
┌─────────────────────────────────────┐
│  4. Generate Jadwal                 │
│     - Auto-create jadwal harian     │
│     - Cek konflik & validasi        │
└─────────────────────────────────────┘
           ↓
┌─────────────────────────────────────┐
│  5. View & Manage Jadwal            │
│     - Lihat jadwal yang dibuat      │
│     - Edit individual jadwal        │
│     - Export/Print (future)         │
└─────────────────────────────────────┘
```

---

## 💡 Tips & Tricks

### Tip 1: Tentukan Jam Kerja yang Fleksibel
Jika organisasi Anda punya jam yang berbeda per hari, buat generator terpisah:
- Generator 1: Jam regular (07:00-15:00)
- Generator 2: Jam extended (07:00-17:00) untuk lab

### Tip 2: Gunakan Resource Pool
Buat semua guru dulu di Resource, baru assign ke generator:
```
Resource: 10 guru + 5 ruangan
Generator 1: Kelas 1A (3 guru)
Generator 2: Kelas 1B (3 guru)
Generator 3: Kelas 2A (4 guru)
```

### Tip 3: Test dengan 1 Minggu Dulu
Jangan langsung periode 1 semester. Test dulu:
1. Buat generator periode 1 minggu
2. Generate dan lihat hasilnya
3. Kalau OK, buat lagi untuk periode lebih panjang

---

## 📞 Support

Jika ada pertanyaan atau error:
1. Cek halaman error yang muncul - sudah ada penjelasan
2. Lihat troubleshooting di atas
3. Cek kembali input data (tanggal, jam, resource)

---

**Selamat mencoba fitur Jadwal Generator! 🎉**

Untuk feedback atau improvement, silakan hubungi admin. Happy Scheduling! 📅

---

*Last Updated: November 16, 2025*
