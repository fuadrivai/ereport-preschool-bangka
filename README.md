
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
