#!/usr/bin/env python3
"""
Script untuk membuat template Excel dengan NAMA MATA PELAJARAN (bukan singkatan)
"""

try:
    import openpyxl
    from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
except ImportError:
    print("ERROR: openpyxl tidak terinstall!")
    exit(1)

# Buat workbook baru
wb = openpyxl.Workbook()
ws = wb.active
ws.title = "Template Soal"

# Header kolom - MENGGUNAKAN NAMA MATA PELAJARAN
headers = [
    'mata_pelajaran',  # <-- PERUBAHAN: pakai nama lengkap bukan singkatan
    'tag',
    'pertanyaan',
    'opsi_a',
    'skor_a',
    'opsi_b',
    'skor_b',
    'opsi_c',
    'skor_c',
    'opsi_d',
    'skor_d',
    'opsi_e',
    'skor_e',
    'pembahasan'
]

# Styling untuk header
header_fill = PatternFill(start_color="4472C4", end_color="4472C4", fill_type="solid")
header_font = Font(bold=True, color="FFFFFF", size=11)
header_alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
thin_border = Border(
    left=Side(style='thin'),
    right=Side(style='thin'),
    top=Side(style='thin'),
    bottom=Side(style='thin')
)

# Tulis header
for col_num, header in enumerate(headers, 1):
    cell = ws.cell(row=1, column=col_num)
    cell.value = header
    cell.fill = header_fill
    cell.font = header_font
    cell.alignment = header_alignment
    cell.border = thin_border

# Set lebar kolom
column_widths = {
    'A': 35,  # mata_pelajaran (lebih lebar untuk nama lengkap)
    'B': 15,  # tag
    'C': 50,  # pertanyaan
    'D': 40,  # opsi_a
    'E': 10,  # skor_a
    'F': 40,  # opsi_b
    'G': 10,  # skor_b
    'H': 40,  # opsi_c
    'I': 10,  # skor_c
    'J': 40,  # opsi_d
    'K': 10,  # skor_d
    'L': 40,  # opsi_e
    'M': 10,  # skor_e
    'N': 50,  # pembahasan
}

for col, width in column_widths.items():
    ws.column_dimensions[col].width = width

# Tambahkan contoh data (3 baris) - PAKAI NAMA LENGKAP
example_data = [
    [
        'TES KARAKTERISTIK PRIBADI',  # <-- Nama lengkap
        'Paket1',
        'Saya diminta memimpin tim proyek penting yang sebelumnya belum pernah saya tangani. Sikap saya:',
        'Menolak karena tidak percaya diri dengan kemampuan saya',
        '1',
        'Menerima dengan antusias dan belajar hal baru',
        '5',
        'Meminta pertimbangan atasan terlebih dahulu',
        '3',
        'Menerima sambil mengeluh tentang beban kerja',
        '2',
        'Menolak mentah-mentah karena tidak mau repot',
        '1',
        'Sikap yang tepat adalah menerima dengan antusias karena menunjukkan motivasi belajar dan berkembang.'
    ],
    [
        'TES WAWASAN KEBANGSAAN',  # <-- Nama lengkap
        'Paket1',
        'Pancasila sebagai dasar negara Indonesia tercantum dalam:',
        'Pembukaan UUD 1945 alinea ke-4',
        '5',
        'Pasal 1 ayat (1) UUD 1945',
        '0',
        'Batang Tubuh UUD 1945',
        '0',
        'Penjelasan UUD 1945',
        '0',
        'Pasal 33 UUD 1945',
        '0',
        'Pancasila tercantum dalam Pembukaan UUD 1945 alinea keempat yang berbunyi "...maka disusunlah kemerdekaan kebangsaan Indonesia itu dalam suatu Undang-Undang Dasar Negara Indonesia yang terbentuk dalam suatu susunan Negara Republik Indonesia yang berkedaulatan rakyat dengan berdasar kepada..."'
    ],
    [
        'TES INTELEGENSI UMUM',  # <-- Nama lengkap
        'Paket2',
        'Jika semua A adalah B, dan semua B adalah C, maka:',
        'Semua A adalah C',
        '5',
        'Semua C adalah A',
        '0',
        'Sebagian A adalah C',
        '0',
        'Tidak ada hubungan A dan C',
        '0',
        'A dan C berbeda',
        '0',
        'Dari silogisme yang diberikan, dapat disimpulkan bahwa semua A pasti juga merupakan C karena A adalah subset dari B dan B adalah subset dari C.'
    ]
]

# Tulis contoh data dengan styling
for row_num, row_data in enumerate(example_data, 2):
    for col_num, value in enumerate(row_data, 1):
        cell = ws.cell(row=row_num, column=col_num)
        cell.value = value
        cell.border = thin_border
        cell.alignment = Alignment(wrap_text=True, vertical="top")
        
        # Highlight kolom skor dengan warna kuning muda
        if col_num in [5, 7, 9, 11, 13]:  # kolom skor
            cell.fill = PatternFill(start_color="FFF2CC", end_color="FFF2CC", fill_type="solid")
            cell.alignment = Alignment(horizontal="center", vertical="center")

# Freeze header row
ws.freeze_panes = 'A2'

# Tambahkan sheet instruksi
ws_instruksi = wb.create_sheet("Instruksi")
ws_instruksi.column_dimensions['A'].width = 120

instruksi_text = [
    ["INSTRUKSI PENGGUNAAN TEMPLATE UPLOAD SOAL (UPDATE: PAKAI NAMA MATA PELAJARAN)"],
    [""],
    ["1. DAFTAR NAMA MATA PELAJARAN YANG BISA DIGUNAKAN:"],
    ["   - TES INTELEGENSI UMUM"],
    ["   - TES WAWASAN KEBANGSAAN"],
    ["   - TES KARAKTERISTIK PRIBADI"],
    ["   - Kompetensi Teknis"],
    [""],
    ["   ATAU bisa juga pakai singkatan:"],
    ["   - TIU = TES INTELEGENSI UMUM"],
    ["   - TWK = TES WAWASAN KEBANGSAAN"],
    ["   - TKP = TES KARAKTERISTIK PRIBADI"],
    ["   - TEKNIS = Kompetensi Teknis"],
    [""],
    ["2. KOLOM MATA_PELAJARAN:"],
    ["   - Isi dengan NAMA LENGKAP mata pelajaran (recommended)"],
    ["   - Contoh: TES INTELEGENSI UMUM, TES WAWASAN KEBANGSAAN, dll"],
    ["   - Sistem akan mencocokkan dengan database"],
    ["   - Tidak perlu persis 100%, sistem akan mencari yang mirip"],
    [""],
    ["3. KOLOM TAG:"],
    ["   - Gunakan untuk mengelompokkan soal"],
    ["   - Contoh: Paket1, Paket2, Batch-01, dll"],
    ["   - Berguna saat upload banyak soal sekaligus"],
    ["   - Boleh dikosongkan jika tidak perlu"],
    [""],
    ["4. KOLOM PERTANYAAN:"],
    ["   - Isi dengan teks soal/pertanyaan"],
    ["   - WAJIB DIISI, tidak boleh kosong"],
    [""],
    ["5. KOLOM OPSI (opsi_a sampai opsi_e):"],
    ["   - Isi dengan pilihan jawaban"],
    ["   - SEMUA OPSI WAJIB DIISI (A sampai E)"],
    ["   - Tidak boleh ada yang kosong"],
    [""],
    ["6. KOLOM SKOR (skor_a sampai skor_e):"],
    ["   - Berikan skor untuk setiap opsi"],
    ["   - SEMUA SKOR WAJIB DIISI"],
    ["   - Opsi yang BENAR biasanya diberi skor lebih tinggi (misal: 5)"],
    ["   - Opsi yang SALAH diberi skor 0"],
    ["   - Untuk soal TKP, setiap opsi bisa punya skor berbeda (1-5)"],
    [""],
    ["7. KOLOM PEMBAHASAN:"],
    ["   - Isi dengan penjelasan jawaban yang benar"],
    ["   - Boleh dikosongkan, sistem akan isi dengan '-'"],
    [""],
    ["8. CATATAN PENTING:"],
    ["   - Baris pertama HARUS header (mata_pelajaran, tag, pertanyaan, dst)"],
    ["   - SEMUA kolom opsi (A-E) dan skor (A-E) WAJIB DIISI"],
    ["   - Gunakan format file .xlsx atau .xls"],
    ["   - Lihat contoh data di sheet 'Template Soal'"],
    [""],
    ["9. CARA UPLOAD:"],
    ["   - Buka halaman Bank Soal (http://127.0.0.1:8000/admin/questions)"],
    ["   - Klik tombol 'Import Excel'"],
    ["   - Pilih file Excel yang sudah diisi"],
    ["   - Klik Upload"],
    [""],
    ["Jika ada error saat upload:"],
    ["- Periksa apakah nama mata pelajaran sudah benar"],
    ["- Pastikan SEMUA kolom opsi (A-E) terisi"],
    ["- Pastikan SEMUA kolom skor (A-E) terisi"],
    ["- Cek apakah ada kolom yang kosong"],
]

for row_num, text_row in enumerate(instruksi_text, 1):
    cell = ws_instruksi.cell(row=row_num, column=1)
    cell.value = text_row[0]
    cell.alignment = Alignment(wrap_text=True, vertical="top")
    
    # Bold untuk judul
    if row_num == 1 or ("DAFTAR" in str(text_row[0]) or "KOLOM" in str(text_row[0]) or "CATATAN" in str(text_row[0]) or "CARA" in str(text_row[0])):
        cell.font = Font(bold=True, size=12)

# Simpan file
output_file = 'template_soal_v2.xlsx'
wb.save(output_file)
print(f"✅ Template V2 berhasil dibuat: {output_file}")
print(f"📝 Menggunakan kolom 'mata_pelajaran' (nama lengkap)")
print(f"📋 Contoh:")
print(f"   - TES INTELEGENSI UMUM")
print(f"   - TES WAWASAN KEBANGSAAN")
print(f"   - TES KARAKTERISTIK PRIBADI")
print(f"   - Kompetensi Teknis")
print(f"\n📂 Copy ke public/templates:")
print(f"cp {output_file} public/templates/template_soal.xlsx")
