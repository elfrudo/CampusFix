# ERD dan User Flow CampusFix

## ERD (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "melaporkan (reporter_id)"
    USERS ||--o{ TICKETS : "ditugaskan (assigned_to)"
    CATEGORIES ||--o{ TICKETS : "kategori"
    TICKETS ||--o{ TICKET_UPDATES : "aktivitas"
    USERS ||--o{ TICKET_UPDATES : "membuat histori"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }
    CATEGORIES {
        bigint id PK
        string name UK
        text description
        boolean is_active
    }
    TICKETS {
        bigint id PK
        bigint reporter_id FK
        bigint category_id FK
        bigint assigned_to FK
        string title
        string location
        text description
        string priority
        string status
        datetime resolved_at
        datetime deleted_at
    }
    TICKET_UPDATES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        string event
        string old_status
        string new_status
        text note
    }
```

## Alur Status

```mermaid
flowchart LR
    A[Open] --> B[In Progress]
    B --> C[Resolved]
    C --> D[Closed]
    A --> E[Cancelled]
```

- `Open → In Progress`: admin/teknisi yang ditugaskan, wajib ada teknisi pada tiket.
- `In Progress → Resolved`: admin/teknisi yang ditugaskan, perlu catatan solusi.
- `Resolved → Closed`: hanya admin.
- `Open → Cancelled`: pelapor pemilik tiket atau admin.
- Tidak ada transisi mundur di MVP.

## Kesesuaian Materi Kuliah

- Sesi 6–7: Model, Migration, relasi Eloquent.
- Sesi 8: Validasi form, CSRF, CRUD.
- Sesi 9: Collection untuk statistik median waktu resolusi.
- Sesi 10: Localization (ID dan EN).
- Sesi 11: Session, middleware role.
- Sesi 12: Autentikasi login/register/logout.
- Sesi 13: Proyek terintegrasi, demo, hosting.

## Kaitan SDG 9

CampusFix membantu mencatat dan memonitor insiden infrastruktur digital (jaringan, PC lab, proyektor, dan akun). Aplikasi bukan pengukuran resmi indikator PBB, tetapi contoh inovasi proses untuk mendukung pengelolaan infrastruktur layanan IT.
