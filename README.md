
# Aplikasi Raport Kurikulum 2013

### Demo Aplikasi
- Alamat: http://infosa-media.net/nilai
- Level Administrator, username: admin, password: super90

### Petunjuk Install
1. Download aplikasi
2. Buat database, import dari folder `__db`
3. Jika nama database berubah, ubah settingan di `application/config/database.php`
4. Jika nama folder berubah, atau folder nilai tidak berada di bawah folder `www/htdocs`, ubah settingan `base_url`, di `application/config/config.php`
5. Akses aplikasi dengan alamat `http://localhost/nilai` atau jika dihosting `http://nama-domain.sch.id/nilai`
6. Untuk mengaktifkan modul Stakeholder Survey, jalankan `database (pilih salahsatu file sql)/stakeholder_survey.sql` secara manual pada database target.
7. Untuk mengaktifkan essay alasan pada pertanyaan RADIO, jalankan `database (pilih salahsatu file sql)/stakeholder_survey_radio_reason.sql` setelah migrasi Stakeholder Survey.
8. Saat siswa membuka rapor Midterm atau Final, survei yang aktif, masih dalam periode, dan memiliki pertanyaan untuk kelas siswa harus diselesaikan terlebih dahulu, termasuk survei Optional.
9. Jawaban survei yang belum dikirim disimpan sementara di tab browser yang sama. Draft tidak tersinkron ke perangkat lain, tidak menandai survei selesai, dan dihapus setelah konfirmasi berhasil. Jika pertanyaan berubah, draft lama tidak dipulihkan.
10. Dashboard hasil survei admin menghitung siswa berdasarkan kelas terakhir pada tahun ajaran survei yang memiliki sedikitnya satu pertanyaan aktif yang berlaku. Filter grade/kelas juga berlaku untuk daftar respons dan ekspor dari dashboard; respons di luar daftar siswa tersebut tidak termasuk. Draft pada browser tidak dihitung sebagai draft database.
