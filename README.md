# 🎓 Aplikasi Pendaftaran Beasiswa

Aplikasi web sederhana berbasis **Laravel** untuk mengelola pendaftaran beasiswa mahasiswa.  
Fitur utama meliputi input data mahasiswa, pendaftaran beasiswa, upload berkas, dan tampilan hasil pendaftaran.

---

## 🚀 Tech Stack

-   [Laravel 11](https://laravel.com/)
-   [MySQL](https://www.mysql.com/) / [MariaDB](https://mariadb.org/)
-   [Tailwind CSS](https://tailwindcss.com/) (via Vite)
-   PHP >= 8.2

---

## 📦 Installation & Setup

### 1. Clone Repository

```bash
git clone https://github.com/your-username/beasiswa-app.git
cd beasiswa-app
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

Copy file `.env.example` menjadi `.env` lalu sesuaikan konfigurasi:

```bash
cp .env.example .env
```

Atur database di `.env`:

```
DB_DATABASE=beasiswa
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate App Key

```bash
php artisan key:generate
```

### 5. Run Migrations

```bash
php artisan migrate:fresh --seed
```

### 6. Build Frontend (Tailwind)

```bash
npm run dev
```

### 7. Start Server

```bash
php artisan serve
```

Akses di: [http://localhost:8000](http://localhost:8000)

---

## 👨‍💻 Developer

-   Nama: [Audi Ilham Atmaja]
-   Email: [audiatmaja"gmail.com]

---

## 📜 License

MIT License
