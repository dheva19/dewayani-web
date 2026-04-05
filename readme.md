## 🚀 Spesifikasi Teknologi

| Komponen       | Versi / Teknologi                       |
| :------------- | :-------------------------------------- |
| **Backend**    | Laravel 13 (PHP 8.4.5)                  |
| **Frontend**   | Blade Template, Tailwind CSS, Alpine JS |
| **Database**   | MySQL 8.0                               |
| **Web Server** | Nginx 1.22                              |
| **Runtime**    | Node.js v24.14.1                        |
| **Tooling**    | Docker & Docker Compose (Windows WSL2)  |

---

## 🏗️ Arsitektur & Standar Kode

1.  **Model DB (Bahasa Indonesia):** Penamaan model menggunakan Bahasa Indonesia Singular.
    - _Contoh:_ `Anggota.php`, `Kegiatan.php`. Wajib definisikan `protected $table`.
2.  **Form Request:** Validasi dipisah ke folder `App\Http\Requests`.
3.  **Spatie Integration:** Role (Pimpinan, Bendahara, dll) & Activity Log otomatis.
4.  **Frontend:** Struktur modular (`components/ui`, `layouts`, `pages`).

---

## 🛠️ Langkah Setup & Menjalankan Docker (Windows)

Pastikan **Docker Desktop** sudah berjalan (Ikon paus di taskbar berwarna hijau).

### 1. Build & Jalankan Container

Buka Terminal (PowerShell/CMD) di root project, lalu jalankan:

buat install

```powershell
docker-compose up -d --build
```

buat akses terminal

```powershell
docker exec -it dewayani-app bash
```
