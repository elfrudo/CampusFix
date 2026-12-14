# Manual Test Cases dan Acceptance Criteria

| ID | User | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| T01 | Guest | Buka `/dashboard` tanpa login | Redirect ke `/login` |
| T02 | Guest | Register email baru | Role = reporter; diarahkan ke dashboard |
| T03 | Guest | Password login salah | Pesan validasi; tidak login |
| T04 | Reporter | Buat tiket dengan data valid | Tiket ada; status Open; histori Created |
| T05 | Reporter | Submit tiket tanpa judul | Ditolak oleh validasi |
| T06 | Reporter | Edit tiket sendiri saat Open | Perubahan dan histori tersimpan |
| T07 | Reporter | Akses tiket milik reporter lain | HTTP 403 |
| T08 | Reporter | Batalkan tiket sendiri yang Open | Status Cancelled dan histori |
| T09 | Technician | Melihat tiket yang belum ditugaskan kepadanya | Tidak muncul dan detail 403 |
| T10 | Admin | Buat kategori baru | Muncul pada form pelapor |
| T11 | Admin | Nonaktifkan kategori | Tidak tersedia pada pembuatan tiket baru |
| T12 | Admin | Assign tiket ke teknisi | Ada catatan penugasan; tiket muncul pada teknisi |
| T13 | Technician | Open → In Progress | Status berubah dan riwayat ditambah |
| T14 | Technician | In Progress → Resolved tanpa catatan | Error validasi note |
| T15 | Technician | In Progress → Resolved dengan catatan | Status dan resolved_at tersimpan |
| T16 | Admin | Resolved → Closed | Status Closed; audit trail terjaga |
| T17 | Admin | Soft delete tiket | Tidak muncul di daftar normal, data soft-deleted |
| T18 | Reporter | Coba akses menu kategori melalui URL | HTTP 403 |
| T19 | All | Ganti ID/EN | Label utama berubah, sesi mempertahankan pilihan |
| T20 | All | Filter daftar tiket | Hanya tiket yang cocok dan punya akses muncul |
| T21 | All | Tampilan mobile | Tidak ada elemen utama terpotong |
| T22 | Hosted | Buka via HTTPS, login, buat tiket | Berfungsi dengan MySQL hosting persisten |

Gunakan data sintetis selama demo. Jangan jalankan migrasi reset di database hosting yang berisi data penting.
