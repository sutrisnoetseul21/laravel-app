# 🧪 INSTRUKSI TESTING UPLOAD EXCEL

## 📋 File Yang Tersedia Untuk Testing:

### 1. **contoh_soal_test.xlsx** ✅ (RECOMMENDED untuk testing)
- Lokasi: `/home/sutris/laravel-app-v5/laravel-app/contoh_soal_test.xlsx`
- Juga tersedia di: `/home/sutris/laravel-app-v5/laravel-app/public/contoh_soal_test.xlsx`
- Berisi: 10 soal siap upload
  - 3 soal TIU (tag: TestPaket1, TestPaket2)
  - 3 soal TWK (tag: TestPaket1, TestPaket2)  
  - 3 soal TKP (tag: TestPaket1, TestPaket2)
  - 1 soal TEKNIS (tag: TestPaket2)

### 2. **template_soal.xlsx** ✅
- Lokasi: `/home/sutris/laravel-app-v5/laravel-app/public/templates/template_soal.xlsx`
- Berisi: Template dengan 3 contoh soal

## 🔍 Mengecek File Excel Yang Akan Diupload

Sebelum upload, cek dulu file Anda dengan script checker:

```bash
cd /home/sutris/laravel-app-v5/laravel-app
python3 check_excel_headers.py namafile.xlsx
```

Script akan menampilkan:
- ✅ Header yang terdeteksi
- ✅ Validasi apakah header sudah benar
- ✅ Contoh 3 baris data pertama

## 🧪 CARA TESTING:

### Testing 1: Upload File Contoh (Harus Berhasil 100%)

1. Buka browser: http://127.0.0.1:8000/admin/questions
2. Klik tombol **"Import Excel"** (hijau)
3. Klik **"Pilih File Excel"**
4. Pilih file: `/home/sutris/laravel-app-v5/laravel-app/contoh_soal_test.xlsx`
5. Klik **"Import"**

**Hasil yang Diharapkan:**
```
✅ Soal berhasil diimport dari file Excel.
```

**Jika Muncul di Daftar Soal:**
- 10 soal baru dengan berbagai tag (TestPaket1, TestPaket2)
- Bisa difilter berdasarkan tag

### Testing 2: Download Template Baru

1. Buka: http://127.0.0.1:8000/admin/questions
2. Klik **"Import Excel"**
3. Klik **"Download Template Format Excel"**
4. File `template_soal.xlsx` akan terdownload
5. Cek file dengan script checker:
   ```bash
   python3 check_excel_headers.py ~/Downloads/template_soal.xlsx
   ```
6. Hapus 3 baris contoh, isi dengan data Anda sendiri
7. Upload kembali

## ❌ TROUBLESHOOTING

### Error: "Kolom 'singkatan_mapel' kosong atau tidak ditemukan"

**Penyebab:**
- File Excel lama (format header berbeda)
- Header tidak di baris 1
- Ada spasi atau karakter tersembunyi di header

**Solusi:**
1. **JANGAN gunakan file Excel lama!**
2. Download template baru dari sistem
3. Copy data dari file lama ke template baru
4. Cek dengan script checker sebelum upload

### Error: "Mata pelajaran dengan singkatan 'XXX' tidak ditemukan"

**Penyebab:**
- Singkatan salah atau typo

**Solusi:**
- Gunakan singkatan yang PERSIS: TIU, TWK, TKP, TEKNIS (huruf besar semua)

### Error Lain

Cek log detail:
```bash
cd /home/sutris/laravel-app-v5/laravel-app
tail -100 storage/logs/laravel.log
```

## 📊 Verifikasi Hasil Upload

Setelah upload berhasil:

1. **Cek Jumlah Soal:**
   - Lihat di tabel, harus bertambah sesuai jumlah yang diupload

2. **Cek Filter Tag:**
   - Gunakan filter tag untuk melihat soal berdasarkan tag
   - Misal filter "TestPaket1" harus muncul soal dengan tag tersebut

3. **Cek Detail Soal:**
   - Klik salah satu soal untuk melihat detail
   - Pastikan semua opsi dan pembahasan muncul

## 📞 Jika Masih Error

Kirimkan output dari:

1. Script checker:
   ```bash
   python3 check_excel_headers.py file_yang_error.xlsx
   ```

2. Log Laravel (50 baris terakhir):
   ```bash
   tail -50 storage/logs/laravel.log
   ```

---

**SILAKAN TESTING SEKARANG!** 🚀

Gunakan file `contoh_soal_test.xlsx` untuk testing pertama.
Jika berhasil 10 soal masuk, berarti sistem sudah OK.
