#!/usr/bin/env python3
"""
Script untuk membuat contoh file Excel yang sudah terisi untuk testing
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
ws.title = "Soal Test"

# Header kolom - SANGAT PENTING: harus persis seperti ini!
headers = [
    'singkatan_mapel',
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
    'A': 18, 'B': 15, 'C': 50, 'D': 40, 'E': 10,
    'F': 40, 'G': 10, 'H': 40, 'I': 10, 'J': 40,
    'K': 10, 'L': 40, 'M': 10, 'N': 50,
}

for col, width in column_widths.items():
    ws.column_dimensions[col].width = width

# Data testing - 10 soal untuk testing
test_data = [
    ['TIU', 'TestPaket1', 'Jika semua A adalah B, dan semua B adalah C, maka:', 
     'Semua A adalah C', '5', 'Semua C adalah A', '0', 'Sebagian A adalah C', '0', 
     'Tidak ada hubungan A dan C', '0', 'A dan C berbeda', '0', 
     'Dari silogisme yang diberikan, dapat disimpulkan bahwa semua A pasti juga merupakan C.'],
    
    ['TIU', 'TestPaket1', 'Angka yang hilang dari deret 2, 4, 8, 16, ... adalah:', 
     '32', '5', '24', '0', '20', '0', '28', '0', '30', '0', 
     'Pola deret adalah kelipatan 2, jadi 16 x 2 = 32'],
    
    ['TWK', 'TestPaket1', 'Pancasila sebagai dasar negara Indonesia tercantum dalam:', 
     'Pembukaan UUD 1945 alinea ke-4', '5', 'Pasal 1 ayat (1) UUD 1945', '0', 
     'Batang Tubuh UUD 1945', '0', 'Penjelasan UUD 1945', '0', 'Pasal 33 UUD 1945', '0', 
     'Pancasila tercantum dalam Pembukaan UUD 1945 alinea keempat.'],
    
    ['TWK', 'TestPaket1', 'Lagu Indonesia Raya diciptakan oleh:', 
     'WR. Supratman', '5', 'Ismail Marzuki', '0', 'Ibu Sud', '0', 
     'Cornel Simanjuntak', '0', 'C. Simanjuntak', '0', 
     'WR. Supratman adalah pencipta lagu Indonesia Raya.'],
    
    ['TKP', 'TestPaket1', 'Saya diminta memimpin tim proyek penting yang sebelumnya belum pernah saya tangani. Sikap saya:', 
     'Menolak karena tidak percaya diri dengan kemampuan saya', '1', 
     'Menerima dengan antusias dan belajar hal baru', '5', 
     'Meminta pertimbangan atasan terlebih dahulu', '3', 
     'Menerima sambil mengeluh tentang beban kerja', '2', 
     'Menolak mentah-mentah karena tidak mau repot', '1', 
     'Sikap yang tepat adalah menerima dengan antusias karena menunjukkan motivasi belajar.'],
    
    ['TKP', 'TestPaket1', 'Rekan kerja saya melakukan kesalahan yang merugikan tim. Saya akan:', 
     'Melaporkan langsung ke atasan', '2', 
     'Berbicara empat mata dengan rekan tersebut', '5', 
     'Membiarkan saja', '1', 
     'Menegur di depan tim', '2', 
     'Menghindari rekan tersebut', '1', 
     'Pendekatan terbaik adalah berbicara empat mata untuk menyelesaikan masalah.'],
    
    ['TEKNIS', 'TestPaket2', 'Fungsi utama dari firewall dalam jaringan komputer adalah:', 
     'Melindungi jaringan dari akses yang tidak sah', '5', 
     'Mempercepat koneksi internet', '0', 
     'Menyimpan data backup', '0', 
     'Menghubungkan komputer ke printer', '0', 
     'Mengatur alamat IP', '0', 
     'Firewall berfungsi sebagai pelindung jaringan dari akses tidak sah.'],
    
    ['TIU', 'TestPaket2', 'Sinonim dari kata "KOMPREHENSIF" adalah:', 
     'Menyeluruh', '5', 'Sederhana', '0', 'Terbatas', '0', 
     'Singkat', '0', 'Khusus', '0', 
     'Komprehensif berarti menyeluruh atau lengkap.'],
    
    ['TWK', 'TestPaket2', 'Bhineka Tunggal Ika berasal dari kitab:', 
     'Sutasoma', '5', 'Negara Kertagama', '0', 'Arjunawiwaha', '0', 
     'Ramayana', '0', 'Mahabharata', '0', 
     'Semboyan Bhineka Tunggal Ika berasal dari kitab Sutasoma karya Mpu Tantular.'],
    
    ['TKP', 'TestPaket2', 'Saya mendapat kritik keras dari atasan di depan rekan kerja. Respon saya:', 
     'Marah dan membantah', '1', 
     'Menerima dengan lapang dada dan berkomitmen memperbaiki', '5', 
     'Diam saja dan menyimpan dendam', '1', 
     'Meminta maaf sambil mencari pembelaan', '3', 
     'Mengundurkan diri', '1', 
     'Sikap profesional adalah menerima kritik dengan lapang dada dan berkomitmen memperbaiki.'],
]

# Tulis data testing
for row_num, row_data in enumerate(test_data, 2):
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

# Simpan file
output_file = 'contoh_soal_test.xlsx'
wb.save(output_file)
print(f"✅ File contoh test berhasil dibuat: {output_file}")
print(f"📝 File berisi 10 soal untuk testing:")
print(f"   - 3 soal TIU (tag: TestPaket1, TestPaket2)")
print(f"   - 3 soal TWK (tag: TestPaket1, TestPaket2)")
print(f"   - 3 soal TKP (tag: TestPaket1, TestPaket2)")
print(f"   - 1 soal TEKNIS (tag: TestPaket2)")
print(f"\n📂 Upload file ini ke: http://127.0.0.1:8000/admin/questions")
