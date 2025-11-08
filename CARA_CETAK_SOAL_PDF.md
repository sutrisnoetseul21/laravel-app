# 📄 Cara Cetak Soal ke PDF

## Fitur Cetak Soal PDF

Fitur ini memungkinkan Anda untuk mencetak soal ke dalam format PDF dengan berbagai opsi filter dan format.

### Langkah-Langkah:

1. **Buka Halaman Bank Soal**
   - Login sebagai admin
   - Buka menu **Bank Soal** di admin panel
   - URL: `http://127.0.0.1:8000/admin/questions`

2. **Klik Tombol "Cetak PDF"**
   - Tombol berwarna merah di bagian atas kanan
   - Modal filter akan muncul

3. **Pilih Filter**
   
   **a. Filter Mata Pelajaran (Opsional)**
   - Centang mata pelajaran yang ingin dicetak
   - Bisa memilih multiple (lebih dari 1)
   - Contoh: TWK, TIU, TKP
   
   **b. Filter TAG Soal (Opsional)**
   - Centang TAG yang ingin dicetak
   - Bisa memilih multiple
   - TAG digunakan untuk mengelompokkan soal
   
   **c. Opsi Kunci Jawaban & Pembahasan**
   - ✅ **Centang**: Cetak dengan kunci jawaban dan pembahasan
   - ⬜ **Tidak dicentang**: Cetak soal saja (untuk ujian)

4. **Klik "Cetak PDF"**
   - File PDF akan otomatis terdownload
   - Nama file: `Soal_[NamaMapel]_[Tanggal].pdf`

### Format PDF:

#### Header (Rata Tengah):
```
LEMBAR SOAL
[Nama Mata Pelajaran]
Bimbel Excellent
```

**Contoh:**
- Jika 1 mapel: `Tes Wawasan Kebangsaan`
- Jika 2 mapel: `Tes Wawasan Kebangsaan dan Tes Intelegensia Umum`
- Jika 3+ mapel: `TWK, TIU, dan TKP`

#### Body (Rata Kiri):
```
Mata Pelajaran : Tes Wawasan Kebangsaan
TAG Soal       : Pancasila

1. [Teks Soal]
   A. Opsi A
   B. Opsi B
   C. Opsi C
   D. Opsi D
   E. Opsi E
   
   ✓ Jawaban: C (Skor: 5)      [Jika cetak dengan jawaban]
   
   📝 Pembahasan:              [Jika cetak dengan pembahasan]
   [Teks pembahasan...]

---

Mata Pelajaran : Tes Intelegensia Umum
TAG Soal       : Logika

2. [Teks Soal berikutnya...]
```

#### Footer (Rata Tengah):
```
Bimbel Excellent
Lembaga Bimbingan Belajar Persiapan Tes CPNS & Kedinasan
Website: www.bimbelexcellent.com

⚠️ DOKUMEN INI ADALAH HAK CIPTA BIMBEL EXCELLENT
DILARANG KERAS MENYEBARKAN, MEMPERBANYAK, ATAU MENGGUNAKAN
UNTUK KEPENTINGAN KOMERSIAL TANPA IZIN TERTULIS
```

### Catatan Penting:

1. **Filter Fleksibel**
   - Jika tidak memilih filter apapun, semua soal akan dicetak
   - Bisa kombinasi: Filter berdasarkan mapel DAN tag
   
2. **Urutan Cetak**
   - Soal diurutkan berdasarkan: Mata Pelajaran → TAG → ID Soal
   - Memudahkan pembacaan yang sistematis
   
3. **Gambar**
   - Gambar soal dan opsi akan otomatis disertakan
   - Gambar pembahasan juga akan muncul (jika cetak dengan pembahasan)
   
4. **Page Break**
   - Soal tidak akan terpotong di tengah halaman
   - Satu soal lengkap selalu dalam satu halaman

### Troubleshooting:

**Q: PDF tidak terdownload?**
- Pastikan popup blocker browser tidak aktif
- Coba gunakan browser lain (Chrome/Firefox)

**Q: Gambar tidak muncul di PDF?**
- Pastikan gambar ada di folder `storage/questions/`
- Jalankan: `php artisan storage:link`

**Q: Error "No questions found"?**
- Filter yang dipilih tidak ada soalnya
- Coba pilih filter lain atau hapus semua filter

### Kegunaan:

1. **Cetak Tanpa Jawaban**: Untuk membuat soal ujian/tryout
2. **Cetak Dengan Jawaban**: Untuk bahan belajar siswa
3. **Cetak Per Mapel**: Untuk fokus satu mata pelajaran
4. **Cetak Per TAG**: Untuk topik tertentu (misal: Pancasila, UUD 1945)

---

**Dibuat oleh:** Bimbel Excellent Development Team
**Tanggal:** 8 November 2025
