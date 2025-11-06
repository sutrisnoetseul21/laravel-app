#!/usr/bin/env python3
"""
Script untuk mengecek header Excel yang akan diupload
"""
try:
    import openpyxl
except ImportError:
    print("ERROR: openpyxl tidak terinstall!")
    exit(1)

import sys

if len(sys.argv) < 2:
    print("Usage: python3 check_excel_headers.py <file.xlsx>")
    exit(1)

filename = sys.argv[1]

try:
    wb = openpyxl.load_workbook(filename)
    ws = wb.active
    
    print(f"📄 File: {filename}")
    print(f"📊 Sheet: {ws.title}")
    print(f"📏 Total rows: {ws.max_row}")
    print(f"\n📋 Header Row (Baris 1):")
    print("-" * 80)
    
    headers = []
    for col in range(1, ws.max_column + 1):
        cell = ws.cell(row=1, column=col)
        value = cell.value
        headers.append(value)
        print(f"  Kolom {col}: '{value}'")
    
    print("\n" + "=" * 80)
    print("Header yang diharapkan:")
    expected = ['singkatan_mapel', 'tag', 'pertanyaan', 'opsi_a', 'skor_a', 
                'opsi_b', 'skor_b', 'opsi_c', 'skor_c', 'opsi_d', 'skor_d', 
                'opsi_e', 'skor_e', 'pembahasan']
    
    for i, exp in enumerate(expected, 1):
        actual = headers[i-1] if i <= len(headers) else 'TIDAK ADA'
        match = "✅" if actual == exp else "❌"
        print(f"  {match} Kolom {i}: Expected '{exp}' -> Got '{actual}'")
    
    print("\n" + "=" * 80)
    print("Contoh Data (3 baris pertama):")
    for row_num in range(2, min(5, ws.max_row + 1)):
        print(f"\nBaris {row_num}:")
        for col in range(1, min(4, ws.max_column + 1)):  # Tampilkan 3 kolom pertama saja
            cell = ws.cell(row=row_num, column=col)
            print(f"  {headers[col-1]}: {cell.value}")
        
except Exception as e:
    print(f"❌ Error: {e}")
