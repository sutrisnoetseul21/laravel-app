# Format Template Upload Soal Excel

## Struktur Kolom Excel

Template Excel harus memiliki kolom-kolom berikut (sesuai urutan):

| No | Nama Kolom | Keterangan | Contoh |
|----|------------|------------|---------|
| 1  | **singkatan_mapel** | Singkatan mata pelajaran (HARUS sesuai dengan database) | TIU, TWK, TKP, TEKNIS |
| 2  | **tag** | Tag/label untuk mengelompokkan soal (opsional) | Paket1, Paket2, Batch-01 |
| 3  | **pertanyaan** | Isi pertanyaan/soal | Pancasila sebagai dasar negara tercantum dalam... |
| 4  | **opsi_a** | Pilihan jawaban A | Pembukaan UUD 1945 alinea ke-4 |
| 5  | **skor_a** | Skor untuk opsi A | 5 |
| 6  | **opsi_b** | Pilihan jawaban B | Pasal 1 ayat (1) UUD 1945 |
| 7  | **skor_b** | Skor untuk opsi B | 0 |
| 8  | **opsi_c** | Pilihan jawaban C | Batang Tubuh UUD 1945 |
| 9  | **skor_c** | Skor untuk opsi C | 0 |
| 10 | **opsi_d** | Pilihan jawaban D | Penjelasan UUD 1945 |
| 11 | **skor_d** | Skor untuk opsi D | 0 |
| 12 | **opsi_e** | Pilihan jawaban E | Pasal 33 UUD 1945 |
| 13 | **skor_e** | Skor untuk opsi E | 0 |
| 14 | **pembahasan** | Penjelasan jawaban yang benar (opsional) | Pancasila tercantum dalam Pembukaan... |

## Daftar Singkatan Mata Pelajaran yang Valid

| Singkatan | Nama Mata Pelajaran |
|-----------|---------------------|
| **TIU** | TES INTELEGENSI UMUM |
| **TWK** | TES WAWASAN KEBANGSAAN |
| **TKP** | TES KARAKTERISTIK PRIBADI |
| **TEKNIS** | Kompetensi Teknis |

## Catatan Penting

1. **Baris pertama** di Excel harus berisi header kolom (singkatan_mapel, tag, pertanyaan, dst)
2. **Singkatan mata pelajaran** HARUS menggunakan singkatan yang sudah ada di database
3. **Tag** dapat digunakan untuk mengelompokkan soal, misalnya:
   - Upload 100 soal TKP dengan tag "Paket1"
   - Upload 100 soal TKP dengan tag "Paket2"
   - Nanti bisa filter berdasarkan tag saat melihat daftar soal
4. **Skor** pada opsi yang benar biasanya diberi nilai > 0 (misal: 5)
5. **Skor** pada opsi yang salah diberi nilai 0
6. **Pembahasan** boleh dikosongkan, sistem akan otomatis mengisi dengan "-"

## Contoh Pengisian Excel

| singkatan_mapel | tag | pertanyaan | opsi_a | skor_a | opsi_b | skor_b | opsi_c | skor_c | opsi_d | skor_d | opsi_e | skor_e | pembahasan |
|-----------------|-----|------------|--------|--------|--------|--------|--------|--------|--------|--------|--------|--------|------------|
| TKP | Paket1 | Saya diminta memimpin tim... | Menolak karena tidak percaya diri | 1 | Menerima dengan antusias | 5 | Meminta pertimbangan atasan | 3 | Menerima sambil mengeluh | 2 | Menolak mentah-mentah | 1 | Sikap yang tepat adalah menerima dengan antusias... |
| TWK | Paket1 | Pancasila tercantum dalam... | Pembukaan UUD 1945 | 5 | Pasal 1 UUD 1945 | 0 | Batang Tubuh | 0 | Penjelasan | 0 | Amandemen | 0 | Pancasila ada di Pembukaan... |
| TIU | Paket2 | Jika semua A adalah B... | Benar | 5 | Salah | 0 | Tidak dapat ditentukan | 0 | Kadang benar | 0 | Tergantung kondisi | 0 | - |

## Tips Upload

1. Gunakan Microsoft Excel atau LibreOffice Calc
2. Simpan file dengan format `.xlsx` atau `.xls`
3. Pastikan tidak ada kolom yang terlewat
4. Pastikan singkatan mata pelajaran benar (case-sensitive)
5. Gunakan tag yang konsisten untuk memudahkan pengelompokan
