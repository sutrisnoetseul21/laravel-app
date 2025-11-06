#!/usr/bin/env python3
"""
Script untuk membuat template Excel TANPA sheet instruksi (lebih simple)
Sheet instruksi dipindah ke file terpisah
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

# Header kolom
headers = [
    'mata_pelajaran',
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
    'A': 35, 'B': 15, 'C': 50, 'D': 40, 'E': 10,
    'F': 40, 'G': 10, 'H': 40, 'I': 10, 'J': 40,
    'K': 10, 'L': 40, 'M': 10, 'N': 50,
}

for col, width in column_widths.items():
    ws.column_dimensions[col].width = width

# Tambahkan contoh data (5 baris) dengan berbagai mata pelajaran
example_data = [
    [
        'TES KARAKTERISTIK PRIBADI',
        'Paket1',
        'Saya diminta memimpin tim proyek penting yang sebelumnya belum pernah saya tangani. Sikap saya:',
        'Menolak karena tidak percaya diri',
        '1',
        'Menerima dengan antusias dan belajar hal baru',
        '5',
        'Meminta pertimbangan atasan',
        '3',
        'Menerima sambil mengeluh',
        '2',
        'Menolak mentah-mentah',
        '1',
        'Sikap terbaik adalah menerima dengan antusias.'
    ],
    [
        'TES WAWASAN KEBANGSAAN',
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
        'Pancasila tercantum dalam Pembukaan UUD 1945 alinea keempat.'
    ],
    [
        'TES INTELEGENSI UMUM',
        'Paket1',
        'Jika semua A adalah B, dan semua B adalah C, maka:',
        'Semua A adalah C',
        '5',
        'Semua C adalah A',
        '0',
        'Sebagian A adalah C',
        '0',
        'Tidak ada hubungan',
        '0',
        'A dan C berbeda',
        '0',
        'Semua A pasti juga merupakan C.'
    ],
    [
        'Kompetensi Teknis',
        'Paket2',
        'Fungsi utama firewall dalam jaringan komputer adalah:',
        'Melindungi jaringan dari akses tidak sah',
        '5',
        'Mempercepat koneksi internet',
        '0',
        'Menyimpan data backup',
        '0',
        'Menghubungkan ke printer',
        '0',
        'Mengatur alamat IP',
        '0',
        'Firewall melindungi jaringan dari akses tidak sah.'
    ],
    [
        'TIU',  # Bisa pakai singkatan juga
        'Paket2',
        'Sinonim dari kata KOMPREHENSIF adalah:',
        'Menyeluruh',
        '5',
        'Sederhana',
        '0',
        'Terbatas',
        '0',
        'Singkat',
        '0',
        'Khusus',
        '0',
        'Komprehensif berarti menyeluruh.'
    ],
]

# Tulis contoh data
for row_num, row_data in enumerate(example_data, 2):
    for col_num, value in enumerate(row_data, 1):
        cell = ws.cell(row=row_num, column=col_num)
        cell.value = value
        cell.border = thin_border
        cell.alignment = Alignment(wrap_text=True, vertical="top")
        
        # Highlight kolom skor
        if col_num in [5, 7, 9, 11, 13]:
            cell.fill = PatternFill(start_color="FFF2CC", end_color="FFF2CC", fill_type="solid")
            cell.alignment = Alignment(horizontal="center", vertical="center")

# Freeze header
ws.freeze_panes = 'A2'

# Tambahkan catatan di bawah contoh data
info_row = 8
ws.merge_cells(f'A{info_row}:N{info_row}')
cell = ws.cell(row=info_row, column=1)
cell.value = "📋 CARA MENGGUNAKAN TEMPLATE INI:"
cell.font = Font(bold=True, size=12, color="1F4E78")
cell.alignment = Alignment(horizontal="left", vertical="center")

info_texts = [
    "1. HAPUS baris contoh di atas (baris 2-6)",
    "2. ISI data soal Anda mulai dari baris 2",
    "3. Kolom 'mata_pelajaran': Isi dengan nama lengkap (TES INTELEGENSI UMUM, TES WAWASAN KEBANGSAAN, TES KARAKTERISTIK PRIBADI, Kompetensi Teknis) atau singkatan (TIU, TWK, TKP, TEKNIS)",
    "4. Kolom 'tag': Isi untuk mengelompokkan soal (misal: Paket1, Batch1) - BOLEH KOSONG",
    "5. SEMUA kolom opsi (opsi_a sampai opsi_e) dan skor (skor_a sampai skor_e) WAJIB DIISI - TIDAK BOLEH KOSONG!",
    "6. Kolom 'pembahasan': Boleh kosong, sistem akan isi dengan '-'",
    "7. Simpan file dengan format .xlsx atau .xls",
    "8. Upload di: http://127.0.0.1:8000/admin/questions → Import Excel",
]

for i, text in enumerate(info_texts, info_row + 1):
    ws.merge_cells(f'A{i}:N{i}')
    cell = ws.cell(row=i, column=1)
    cell.value = text
    cell.font = Font(size=10)
    cell.alignment = Alignment(horizontal="left", vertical="top", wrap_text=True)
    ws.row_dimensions[i].height = 25

# Simpan file
output_file = 'template_soal_final.xlsx'
wb.save(output_file)
print(f"✅ Template FINAL berhasil dibuat: {output_file}")
print(f"📝 Fitur:")
print(f"   - Hanya 1 sheet (Template Soal)")
print(f"   - 5 contoh soal dengan berbagai mata pelajaran")
print(f"   - Instruksi singkat di bawah contoh")
print(f"   - Siap digunakan!")
print(f"\n📂 Copy ke public/templates:")
print(f"cp {output_file} public/templates/template_soal.xlsx")
