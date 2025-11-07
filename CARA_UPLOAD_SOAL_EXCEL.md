# 📋 Cara Upload Soal via Excel

## 🎯 Perubahan Penting

Fitur upload Excel untuk bank soal sudah diperbaiki dengan perubahan berikut:

### ✅ Yang Berubah:
1. **Gunakan SINGKATAN mata pelajaran** (bukan nama lengkap)
2. **Kolom TAG ditambahkan** untuk mengelompokkan soal
3. **Format template Excel baru**

---

## 📥 Langkah-langkah Upload

### 1. Download Template Excel
- Buka halaman: http://127.0.0.1:8000/admin/questions
- Klik tombol **"Import Excel"** (warna hijau)
- Klik link **"Download Template Format Excel"**
- File `template_soal.xlsx` akan terdownload

### 2. Isi Template Excel

#### Kolom-kolom yang HARUS diisi:

| Kolom | Keterangan | Contoh |
|-------|------------|---------|
| **singkatan_mapel** | Singkatan mata pelajaran (WAJIB sesuai daftar) | TWK, TIU, TKP, Teknis, Manajerial, Sosiokul |
| **tag** | Label untuk kelompokkan soal (opsional) | Paket1, Paket2, Batch-01 |
| **pertanyaan** | Isi soal | Pancasila tercantum dalam... |
| **opsi_a sampai opsi_e** | Pilihan jawaban A-E | Pembukaan UUD 1945 |
| **skor_a sampai skor_e** | Skor untuk setiap opsi | 5 (benar), 0 (salah) |
| **pembahasan** | Penjelasan jawaban (opsional) | Pancasila ada di Pembukaan... |

#### ⚠️ PENTING - Daftar Singkatan Mata Pelajaran:

```
TWK         = TES WAWASAN KEBANGSAAN
TIU         = TES INTELEGENSI UMUM
TKP         = TES KARAKTERISTIK PRIBADI
Teknis      = Kompetensi Teknis
Manajerial  = Kompetensi Manajerial
Sosiokul    = Kompetensi Sosial Kultural
```

**PENTING:** Singkatan bisa ditulis dengan huruf besar atau kecil (tidak case sensitive).

Contoh yang VALID:
- `TIU`, `tiu`, `Tiu` → semua diterima
- `TWK`, `twk`, `Twk` → semua diterima
- `Teknis`, `teknis`, `TEKNIS` → semua diterima

### 3. Contoh Pengisian

#### Contoh untuk soal TKP dengan tag "Paket1":

| singkatan_mapel | tag | pertanyaan | opsi_a | skor_a | opsi_b | skor_b | ... | pembahasan |
|-----------------|-----|------------|--------|--------|--------|--------|-----|------------|
| TKP | Paket1 | Saya diminta memimpin tim... | Menolak karena tidak percaya diri | 1 | Menerima dengan antusias | 5 | ... | Sikap yang tepat... |

#### Contoh untuk upload batch soal TWK:

```
Upload 100 soal TWK:
- Soal 1-100: singkatan_mapel = TWK, tag = Paket1
```

Nanti ketika melihat daftar soal, Anda bisa **filter berdasarkan tag "Paket1"** untuk melihat 100 soal tersebut.

### 4. Upload File Excel

1. Kembali ke halaman http://127.0.0.1:8000/admin/questions
2. Klik tombol **"Import Excel"**
3. Klik **"Pilih File Excel"**
4. Pilih file Excel yang sudah diisi
5. Klik **"Import"**
6. Tunggu proses upload selesai

### 5. Verifikasi

Setelah upload berhasil:
- Soal akan muncul di daftar Bank Soal
- Gunakan **Filter Tag** untuk melihat soal berdasarkan tag
- Gunakan **Filter Mata Pelajaran** untuk filter berdasarkan mapel

---

## 💡 Tips & Trik

### Mengelompokkan Soal dengan Tag

**Skenario:** Upload 300 soal TKP dalam 3 batch

```
Batch 1: 100 soal → tag = "Paket1"
Batch 2: 100 soal → tag = "Paket2"  
Batch 3: 100 soal → tag = "Paket3"
```

Nanti bisa filter:
- Filter Tag: "Paket1" → muncul 100 soal pertama
- Filter Tag: "Paket2" → muncul 100 soal kedua
- dst.

### Sistem Penilaian

**Untuk soal pilihan ganda biasa (TIU, TWK, Teknis, Manajerial, Sosiokul):**
```
Jawaban BENAR: skor = 5
Jawaban SALAH: skor = 0
```

**Untuk soal TKP (penilaian gradual):**
```
Opsi terbaik:      skor = 5
Opsi baik:         skor = 4
Opsi cukup:        skor = 3
Opsi kurang:       skor = 2
Opsi buruk:        skor = 1
```

---

## ❌ Kesalahan Umum

### 1. Singkatan Salah
```
✅ BENAR: TIU, tiu, Tiu (semua diterima - tidak case sensitive)
✅ BENAR: TWK, twk, Twk
✅ BENAR: Teknis, teknis, TEKNIS
```

### 2. Mata Pelajaran Tidak Ada
```
❌ ERROR: Mata pelajaran "TEKNIS" tidak ditemukan
💡 SOLUSI: Gunakan "Teknis" (bukan TEKNIS semua huruf besar)

Singkatan yang valid:
- TWK, TIU, TKP (huruf besar/kecil bebas)
- Teknis, Manajerial, Sosiokul (huruf besar/kecil bebas)
```

### 3. Kolom Kurang
```
❌ ERROR: Kolom 'opsi_c' tidak ditemukan
✅ SOLUSI: Pastikan semua kolom ada (singkatan_mapel, tag, pertanyaan, opsi_a-e, skor_a-e, pembahasan)
```

---

## 📞 Troubleshooting

### Upload Gagal?

1. **Cek singkatan mata pelajaran** → harus persis TIU/TWK/TKP/TEKNIS
2. **Cek format file** → harus .xlsx atau .xls
3. **Cek semua kolom** → harus lengkap sesuai template
4. **Lihat pesan error** → akan memberitahu baris mana yang bermasalah

### File Template Hilang?

Generate ulang dengan menjalankan:
```bash
cd /home/sutris/laravel-app-v5/laravel-app
python3 create_template_excel.py
cp template_soal.xlsx public/templates/
```

---

## 📚 Dokumentasi Lengkap

Baca file `public/templates/FORMAT_TEMPLATE_SOAL.md` untuk dokumentasi detail format Excel.

---

**Selamat mencoba! 🚀**
