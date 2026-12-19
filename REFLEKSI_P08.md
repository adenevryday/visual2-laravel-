# Refleksi Pertemuan 08 - Input Nilai dan Publikasi Hasil

## 1. Lima Contoh Batas Nilai

Rumus praktikum:
Nilai Akhir = (0,30 x Tugas) + (0,30 x UTS) + (0,40 x UAS), dibulatkan dua desimal sebelum konversi huruf (A >= 85, B >= 70, C >= 55, D >= 40, E < 40).

| No | Tugas | UTS | UAS | Perhitungan | Nilai Akhir | Huruf | Bobot IPS |
|---:|---:|---:|---:|---|---:|:---:|:---:|
| 1 | 85 | 85 | 85 | 25,5 + 25,5 + 34,0 | 85,00 | A | 4 |
| 2 | 84 | 85 | 85 | 25,2 + 25,5 + 34,0 | 84,70 | B | 3 |
| 3 | 70 | 70 | 70 | 21,0 + 21,0 + 28,0 | 70,00 | B | 3 |
| 4 | 50 | 60 | 55 | 15,0 + 18,0 + 22,0 | 55,00 | C | 2 |
| 5 | 39 | 40 | 40 | 11,7 + 12,0 + 16,0 | 39,70 | E | 0 |

## 2. Dampak Perubahan Kebijakan Bobot pada Nilai yang Sudah Disimpan

Pada tabel `grades`, nilai akhir (`final_score`), nilai huruf (`letter`), dan bobot (`point`) dihitung di server oleh `GradeCalculator` lalu langsung disimpan ke database saat dosen menekan tombol Simpan. Jika kebijakan bobot diubah (misalnya dari 30%/30%/40% menjadi 20%/30%/50%):

1. Nilai lama tidak berubah otomatis: record yang sudah tersimpan tetap menggunakan hasil rumus lama, sehingga hanya nilai baru (atau yang disimpan ulang) yang memakai bobot baru.
2. Terjadi ketidakkonsistenan data: dalam satu semester bisa muncul dua standar penilaian berbeda sehingga KHS dan IPS menjadi tidak adil.
3. Solusi yang disarankan: terapkan perubahan bobot hanya mulai semester/periode baru, atau lakukan hitung ulang (recalculate) secara terkendali memanfaatkan komponen nilai mentah (`assignment`, `midterm`, `final_exam`) yang tetap tersimpan di tabel `grades`. Idealnya aturan bobot juga dicatat per periode akademik atau versi kebijakan untuk kebutuhan audit.