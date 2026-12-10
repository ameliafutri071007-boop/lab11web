# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

Mata Kuliah: Pemrograman Web · Program Studi S1 Teknik Informatika

| Identitas | Isi |
|---|---|
| Nama | AMELIA FUTRI |
| NIM | 312510348|
| Kelas | I251D|

Project ini melanjutkan **Lab10Web** (Praktikum 10: PHP OOP dan Framework Modular) dengan menambahkan fitur registrasi, login, logout, session, dan pembatasan akses berdasarkan login/role. Branch pengerjaan: `praktikum-11`.

## Ringkasan Fitur

- Registrasi dengan validasi server dan password ter-hash (`password_hash`).
- Login dengan `password_verify`, `session_regenerate_id(true)`, dan pesan gagal yang umum.
- Logout yang menghapus data session dan cookie session.
- Class `Auth` untuk `check()`, `user()`, `requireLogin()`, dan `requireRole()`.
- Route terproteksi (dashboard, profil, tambah/ubah artikel) dan route khusus admin.
- Prepared statement pada semua query yang menerima input; `htmlspecialchars()` pada semua output data pengguna.

## Cara Menjalankan

1. Salin project ke folder web server (mis. `htdocs/Lab10Web`).
2. Buat database dan atur kredensial pada `config.php` (host, user, password, nama database).
3. Jalankan migrasi pada `kode/database/migrasi_users.sql` (atau SQL pada Langkah 2) lewat phpMyAdmin.
4. Aktifkan `mod_rewrite` dan pastikan `RewriteBase` di `.htaccess` sama dengan nama folder (`/Lab10Web/`).
5. Buka `http://localhost/Lab10Web/auth/register` untuk membuat akun, lalu login.

## Skema Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | Identitas pengguna |
| nama | VARCHAR | Nama pengguna |
| email | VARCHAR, UNIQUE | Email untuk login |
| password_hash | VARCHAR(255), NOT NULL | Hasil `password_hash()` (bukan password asli) |
| role | VARCHAR(20), NOT NULL, DEFAULT 'user' | `user` atau `admin` |

## Daftar Route

| Route | File | Akses |
|---|---|---|
| /artikel/index | module/artikel/index.php | Publik |
| /artikel/tambah | module/artikel/tambah.php | Wajib login |
| /artikel/ubah | module/artikel/ubah.php | Wajib login |
| /auth/register | module/auth/register.php | Publik |
| /auth/login | module/auth/login.php | Publik |
| /auth/logout | module/auth/logout.php | Publik (menghapus session) |
| /dashboard/index | module/dashboard/index.php | Wajib login |
| /profil/index | module/profil/index.php | Wajib login |
| /admin/kelola | module/admin/kelola.php | Role admin |

Route lain yang tidak ada di whitelist menampilkan 404.

## Akun Uji

| Email | Role | Password |
|---|---|---|
| amelia tes@example.com | admin | Dibuat sendiri saat registrasi (tidak dicantumkan di repository) |
| alya@example.com | user | Dibuat sendiri saat registrasi (tidak dicantumkan di repository) |

Untuk menjadikan akun sebagai admin, jalankan `UPDATE` pada phpMyAdmin (lihat Langkah 10). Form registrasi publik tidak menyediakan pilihan role.

## Struktur Repository

```text
.
├── README.md
├── Laporan_Praktikum_11.docx
├── screenshots/        (bukti pengujian)
└── kode/               (file baru/yang diubah pada Praktikum 11)
```

---

# Laporan Praktikum

## 1. Tujuan Praktikum

Praktikum 11 melanjutkan project **Lab10Web** (Praktikum 10: PHP OOP dan Framework Modular) dengan menambahkan fitur autentikasi dan manajemen sesi. Tujuan yang dicapai:

- Memahami konsep autentikasi, otorisasi, session, dan cookie.
- Membuat fitur registrasi pengguna dengan penyimpanan password ter-hash.
- Membuat fitur login dan logout dengan `password_verify()` dan pengelolaan session.
- Membatasi akses route berdasarkan status login dan role di sisi server.
- Mengintegrasikan semuanya ke class `Database`, front controller, router whitelist, module, dan template Praktikum 10 tanpa membuat aplikasi baru.

## 2. Landasan Teori Singkat

| Istilah | Penjelasan | Penerapan di praktikum |
|---|---|---|
| Autentikasi | Memastikan identitas pengguna. | Email dan password diperiksa saat login. |
| Otorisasi | Menentukan hak akses pengguna. | Dashboard hanya untuk yang login; admin/kelola hanya untuk role admin. |
| Session | Data sementara di server yang diacu oleh session ID. | `$_SESSION["user"]` menyimpan id, nama, email, role. |
| Cookie | Data kecil di browser. | Cookie `PHPSESSID` menyimpan session ID. |
| Password hash | Representasi satu arah dari password. | `password_hash()` saat registrasi, `password_verify()` saat login. |

**Alur autentikasi:** browser mengirim email dan password → server mencari akun berdasarkan email → `password_verify()` memeriksa password → session dibuat → route terproteksi dapat diakses. Saat logout, data session dihapus dan session dihentikan.

## 3. Alat dan Lingkungan

- PHP 8.x, Apache (mod_rewrite aktif), MySQL/MariaDB (XAMPP/Laragon)
- Editor: Visual Studio Code
- phpMyAdmin untuk mengelola database
- Git dan GitHub untuk dokumentasi dan pengumpulan
- Project dasar: `Lab10Web` dari Praktikum 10 (folder yang sama, tidak membuat project baru)

## 4. Langkah-Langkah Praktikum

### Langkah 1 — Menyiapkan branch dan struktur direktori

**Tujuan:** melanjutkan project Praktikum 10 di branch terpisah sehingga hasil Praktikum 10 tetap aman.

**Penjelasan:** buka folder project `Lab10Web` di terminal, lalu buat branch baru `praktikum-11`. Setelah itu tambahkan file dan folder baru sesuai struktur berikut. Seluruh file lama (`Form.php`, modul `artikel`, template, `.htaccess`, `config.php`) dipertahankan.

```bash
git checkout -b praktikum-11
```

```text
Lab10Web/
├── .htaccess
├── config.php
├── index.php                  (diperbarui)
├── class/
│   ├── Database.php           (ditambah 2 method)
│   ├── Form.php
│   └── Auth.php               [BARU]
├── module/
│   ├── artikel/               (dari Praktikum 10)
│   ├── auth/                  [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/             [BARU]
│   │   └── index.php
│   ├── profil/                [BARU - tugas]
│   │   └── index.php
│   └── admin/                 [BARU - pengayaan role]
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php            (diperbarui)
    └── footer.php
```

![Gambar 1. Struktur direktori project Lab10Web setelah penambahan fitur autentikasi]

![struktur](ss/struktur.png)
*Gambar 1. Struktur direktori project Lab10Web setelah penambahan fitur autentikasi*

### Langkah 2 — Menyiapkan database (tabel users)

**Tujuan:** menambahkan kolom penyimpan hash password dan role pada tabel `users` milik Praktikum 10.

**Penjelasan:** buka phpMyAdmin, pilih database project, lalu jalankan SQL di tab SQL. Kolom `password_hash` bertipe `VARCHAR(255)` karena hasil `password_hash()` bisa panjang dan algoritmanya dapat berubah di masa depan. Kolom `role` bernilai awal `user` sehingga setiap akun baru otomatis berperan biasa, bukan admin.

```sql
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Perintah di atas cocok untuk tabel yang belum berisi data. Jika tabel sudah berisi baris, lakukan migrasi bertahap: tambahkan `password_hash` sebagai nullable, isi hash untuk akun lama, lalu ubah menjadi `NOT NULL`. Jangan pernah mengisi dengan password teks biasa. Lalu pastikan kolom email bersifat unik:

```sql
ALTER TABLE users ADD UNIQUE INDEX uq_users_email (email);
```

Verifikasi struktur dengan:

```sql
DESCRIBE users;
```

Struktur akhir minimum: `id` (primary key), `nama`, `email` (unique), `password_hash` (varchar 255), `role` (varchar 20).

![Gambar 2. Struktur tabel users di phpMyAdmin setelah ALTER TABLE]

![tabel](ss/tabel.png)
*Gambar 2. Struktur tabel users di phpMyAdmin setelah ALTER TABLE*

### Langkah 3 — Memperluas class Database

**Tujuan:** menyediakan method untuk mencari pengguna berdasarkan email dan menyimpan pengguna baru.

**Penjelasan:** buka `class/Database.php`, pertahankan constructor, properti koneksi, dan method CRUD yang sudah ada, lalu tempel dua method berikut sebelum kurung kurawal penutup class. Kedua method memakai **prepared statement** (`prepare`, `bind_param`, `execute`) sehingga input pengguna tidak dapat dipakai untuk SQL injection. `findUserByEmail()` mengembalikan array akun atau `null`. `registerUser()` selalu mengisi role `user` di sisi server agar pengguna tidak bisa menentukan role sendiri.

```php
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";
    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
    return $stmt->execute();
}
```

> **Catatan:** `get_result()` membutuhkan driver mysqlnd. Jika lingkungan tidak mendukung, gunakan `bind_result()` dan `fetch()`.

### Langkah 4 — Membuat class Auth

**Tujuan:** memusatkan pemeriksaan status login dan role dalam satu class.

**Penjelasan:** buat `class/Auth.php`. Isinya empat method statis: `check()` memeriksa apakah ada `$_SESSION["user"]`; `user()` mengambil data pengguna; `requireLogin()` mengalihkan ke halaman login bila belum login; `requireRole()` memeriksa login terlebih dahulu lalu mengembalikan HTTP 403 jika role tidak sesuai. Class ini mengasumsikan `session_start()` sudah dipanggil oleh `index.php`.

```php
<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /Lab10Web/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
```

> **Catatan:** Ganti `/Lab10Web` dengan nama folder project yang sebenarnya jika berbeda.

### Langkah 5 — Memperbarui front controller (index.php) dan routing

**Tujuan:** memulai session, memuat `Auth.php`, mendaftarkan route baru ke whitelist, dan melindungi route tertentu.

**Penjelasan:** (1) `session_start()` diletakkan paling atas sebelum ada output apa pun agar tidak muncul error *headers already sent*. (2) `Auth.php` dimuat dengan `require_once`. (3) Route autentikasi, dashboard, profil, dan admin ditambahkan ke `$routes` (whitelist; path file tidak pernah dibentuk langsung dari input URL). (4) `$protectedRoutes` berisi route yang wajib login, dan `$roleRoutes` berisi route yang wajib role tertentu. (5) Pemeriksaan akses dilakukan **sebelum** `header.php` di-include, sehingga redirect dan kode 403 dapat dikirim sebelum output HTML dimulai.

```php
<?php
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route: hanya route di sini yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    // "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php", // aktifkan jika ada
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah"
    // , "artikel/hapus"
];

// Route yang wajib role tertentu
$roleRoutes = [
    "admin/kelola" => "admin"
];

// Pemeriksaan akses dilakukan SEBELUM ada output HTML
if (isset($roleRoutes[$routeKey])) {
    Auth::requireRole($roleRoutes[$routeKey]);
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
```

> **Catatan:** Sesuaikan daftar route dengan file yang benar-benar ada. Jika project memiliki fitur hapus artikel, daftarkan `artikel/hapus` pada `$routes` dan `$protectedRoutes` (baris yang diberi komentar).

### Langkah 6 — Membuat modul registrasi

**Tujuan:** mendaftarkan pengguna baru dengan validasi dan password ter-hash.

**Penjelasan:** buat `module/auth/register.php`. Alur pemrosesannya: ambil input dengan `trim()`; validasi nama tidak kosong dan email valid (`FILTER_VALIDATE_EMAIL`); password minimal 8 karakter; konfirmasi password harus sama; cek apakah email sudah terdaftar; jika aman, buat hash dengan `password_hash($password, PASSWORD_DEFAULT)` lalu simpan. Pesan ditampilkan dengan `htmlspecialchars()` untuk mencegah XSS. Blok `try/catch` mencatat error ke log tanpa menampilkan detail teknis ke pengguna. Tidak ada pilihan role pada form.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash  = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<form method="post">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" minlength="8" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p><a href="/Lab10Web/auth/login">Sudah punya akun? Login</a></p>
```

![Gambar 3. Halaman registrasi (/auth/register)]

![registrasi](ss/registrasi.png)

*Gambar 3. Halaman registrasi (/auth/register)*

![Gambar 5. Kolom password_hash di phpMyAdmin berisi hash (diawali $2y$), bukan password asli]

![pw](ss/regis2.png)
*Gambar 5. Kolom password_hash di phpMyAdmin berisi hash (diawali $2y$), bukan password asli*

### Langkah 7 — Membuat modul login

**Tujuan:** memverifikasi kredensial dan membuat session.

**Penjelasan:** buat `module/auth/login.php`. Akun dicari lewat `findUserByEmail()`, lalu `password_verify()` membandingkan password yang diketik dengan hash di database. Jika cocok, `session_regenerate_id(true)` membuat session ID baru (mencegah *session fixation*), lalu data pengguna disimpan ke `$_SESSION["user"]` dan pengguna dialihkan ke dashboard. Yang disimpan hanya id, nama, email, dan role; **password dan hash tidak disimpan** di session. Pesan gagal dibuat umum ("Email atau password tidak sesuai.") agar tidak membocorkan apakah suatu email terdaftar.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: /Lab10Web/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<form method="post">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>
<p><a href="/Lab10Web/auth/register">Belum punya akun? Registrasi</a></p>
```

! [ss](ss/login.png)

*Gambar 6. Halaman login (/auth/login)*

![Gambar 7. Login dengan password salah menampilkan pesan umum]

![ss](ss/salah.png)

*Gambar 7. Login dengan password salah menampilkan pesan umum*

### Langkah 8 — Membuat dashboard dan logout

**Tujuan:** menyediakan halaman terproteksi dan cara mengakhiri session.

**Penjelasan (dashboard):** `module/dashboard/index.php` mengambil data lewat `Auth::user()` dan menampilkannya dengan `htmlspecialchars()`. Route ini sudah ada di `$protectedRoutes` sehingga pengguna yang belum login dialihkan ke login.

```php
<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<a href="/Lab10Web/auth/logout">Logout</a>
```

**Penjelasan (logout):** `module/auth/logout.php` mengosongkan `$_SESSION`, menghapus cookie session di browser (dengan mengirim cookie kedaluwarsa), memanggil `session_destroy()`, lalu mengalihkan ke login.

```php
<?php
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
header("Location: /Lab10Web/auth/login");
exit;
```

> **Catatan:** Pada latihan dasar logout memakai route biasa (GET). Pada aplikasi produksi, operasi yang mengubah state sebaiknya memakai POST dengan token CSRF.

![Gambar 8. Dashboard setelah login berhasil]

![berhasil](ss/berhasil.png)
*Gambar 8. Dashboard setelah login berhasil*



### Langkah 9 — Menyesuaikan navigasi (sidebar)

**Tujuan:** menampilkan menu sesuai status login.

**Penjelasan:** edit `template/sidebar.php`. Pengguna yang belum login melihat menu Login dan Registrasi; pengguna yang sudah login melihat Dashboard, Daftar Artikel, Tambah Artikel, Profil, dan Logout. Menu Kelola hanya tampil untuk role admin. Menyembunyikan menu hanyalah kenyamanan tampilan; keamanan sebenarnya tetap dijaga oleh pemeriksaan di router (Langkah 5).

```php
<nav>
<?php if (Auth::check()): ?>
    <a href="/Lab10Web/dashboard/index">Dashboard</a>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
    <a href="/Lab10Web/profil/index">Profil</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="/Lab10Web/admin/kelola">Kelola (Admin)</a>
    <?php endif; ?>
    <a href="/Lab10Web/auth/logout">Logout</a>
<?php else: ?>
    <a href="/Lab10Web/auth/login">Login</a>
    <a href="/Lab10Web/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
```
### Langkah 10 — Tugas pengembangan: halaman profil dan role admin

**Tujuan:** menyelesaikan latihan nomor 4 sampai 6 (halaman profil, route khusus admin, dan registrasi tanpa pilihan admin).

**Halaman profil** (`module/profil/index.php`) menampilkan nama, email, dan role dari session:

```php
<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table>
    <tr><td>Nama</td>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Email</td>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Role</td>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
```

**Route admin** (`module/admin/kelola.php`). Route `admin/kelola` didaftarkan pada `$routes` dan `$roleRoutes` di `index.php` sehingga `Auth::requireRole("admin")` dijalankan sebelum output. Modul memeriksa role sekali lagi sebagai lapisan pengaman tambahan:

```php
<?php
// Pemeriksaan kedua (defense in depth). Pemeriksaan utama ada di index.php.
if ((Auth::user()["role"] ?? "") !== "admin") {
    echo "<h2>403 - Anda tidak memiliki hak akses.</h2>";
    return;
}
?>
<h2>Kelola (Khusus Admin)</h2>
<p>Halaman ini hanya dapat dibuka oleh pengguna dengan role <b>admin</b>.</p>
<p>Login sebagai:
<?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></p>
```

**Mengatur akun admin uji** dilakukan manual lewat phpMyAdmin, bukan lewat form registrasi publik:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
```

**Pembatasan CRUD:** route `artikel/tambah` dan `artikel/ubah` (serta `artikel/hapus` bila ada) berada di `$protectedRoutes` sehingga hanya dapat diakses setelah login.
## 5. Pengujian

Pengujian dilakukan sesuai 12 skenario pada modul. Bukti screenshot disertakan pada langkah terkait.

| No | Skenario | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|
| 1 | Akses /auth/register | Form registrasi tampil. | Form tampil | Berhasil |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak data. | Ditolak dengan pesan validasi | Berhasil |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak. | Ditolak | Berhasil |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar. | Pesan tampil | Berhasil |
| 5 | Registrasi valid | Data tersimpan; password berupa hash. | Tersimpan, kolom berisi hash | Berhasil |
| 6 | Login password salah | Login ditolak dengan pesan umum. | Pesan umum tampil | Berhasil |
| 7 | Login benar | Session dibuat dan dashboard terbuka. | Dashboard terbuka | Berhasil |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login. | Dialihkan ke login | Berhasil |
| 9 | Refresh dashboard | Status login tetap aktif. | Tetap login | Berhasil |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak. | Dialihkan ke login | Berhasil |
| 11 | Akses route tak terdaftar | Router menampilkan 404. | Pesan 404 tampil | Berhasil |
| 12 | Role user membuka route admin | Server menolak dengan 403. | Pesan 403 tampil | Berhasil |

## 6. Jawaban Pertanyaan Pemahaman

#### 1. Apa perbedaan autentikasi dan otorisasi?

**Autentikasi** adalah proses memastikan siapa pengguna itu (contoh: memeriksa email dan password). **Otorisasi** adalah proses menentukan apa yang boleh dilakukan pengguna yang sudah terbukti identitasnya (contoh: hanya admin yang boleh membuka halaman kelola). Autentikasi terjadi lebih dulu, otorisasi sesudahnya.

#### 2. Mengapa password tidak boleh disimpan sebagai teks biasa?

Jika database bocor atau dibaca pihak yang tidak berwenang (termasuk administrator), semua password langsung terbaca. Karena banyak orang memakai password yang sama di banyak layanan, kebocoran satu aplikasi dapat berdampak ke akun lain. Dengan hash satu arah, password asli tidak dapat dikembalikan dengan mudah.

#### 3. Apa perbedaan password_hash() dan password_verify()?

`password_hash()` mengubah password menjadi hash (lengkap dengan salt dan informasi algoritma) untuk disimpan saat registrasi. `password_verify()` membandingkan password yang diketik pengguna dengan hash tersimpan saat login dan mengembalikan `true` atau `false`. Hash tidak dibandingkan dengan `==` karena setiap hash memakai salt acak sehingga hasil hash password yang sama berbeda-beda.

#### 4. Apa fungsi session_start() dan mengapa dipanggil sebelum output?

`session_start()` memulai atau melanjutkan session: PHP membaca session ID dari cookie, lalu memuat data `$_SESSION` milik pengguna tersebut. Fungsi ini mengirim header cookie, sedangkan header HTTP hanya dapat dikirim sebelum ada output (HTML, spasi, atau BOM). Jika dipanggil setelah output, muncul error *headers already sent* dan session tidak bekerja.

#### 5. Mengapa session_regenerate_id(true) dipanggil setelah login?

Untuk mencegah serangan *session fixation*, yaitu penyerang memberi korban session ID yang sudah diketahuinya lalu memakainya setelah korban login. Dengan membuat ID baru saat status berubah menjadi login, ID lama tidak berlaku. Parameter `true` menghapus file session lama.

#### 6. Data apa yang layak disimpan ke session?

Data identitas minimum yang dibutuhkan selama sesi, yaitu id, nama, email, dan role. Password dan password_hash tidak boleh disimpan. Data sensitif lain (nomor kartu, token rahasia) sebaiknya juga dihindari. Karena role bisa berubah, aplikasi yang lebih ketat dapat memeriksa ulang ke database.

#### 7. Mengapa route dashboard harus diperiksa di sisi server?

Kode di sisi klien (HTML, JavaScript, menu) dapat dilihat dan diubah oleh pengguna, dan pengguna bisa mengetik URL langsung. Hanya server yang dapat dipercaya untuk menentukan apakah session valid. Karena itu setiap route terlindungi memeriksa `Auth::requireLogin()` di server pada setiap request.

#### 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?

Menyembunyikan menu hanya mengatur tampilan; halaman tetap bisa dibuka bila URL diketik langsung. Membatasi akses route memeriksa status login/role di server sehingga request tanpa hak akses ditolak (redirect atau 403). Keamanan bergantung pada pembatasan route; menu hanya pelengkap kenyamanan.

#### 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?

Jika role bisa dipilih di form, siapa pun dapat mendaftar sebagai admin atau memanipulasi request (misalnya lewat inspect element) dan mendapatkan hak istimewa. Role harus ditentukan oleh server: `registerUser()` mengisi `user` secara tetap, dan role admin hanya diberikan secara manual oleh pengelola lewat database.

#### 10. Jelaskan alur login hingga dashboard ditampilkan.

(1) Pengguna membuka `/auth/login`; `index.php` menjalankan `session_start()` dan router memuat `login.php`. (2) Pengguna mengisi email dan password lalu submit (POST). (3) Server mengambil akun via `findUserByEmail()` (prepared statement). (4) `password_verify()` memeriksa password terhadap hash. (5) Jika cocok, `session_regenerate_id(true)` dipanggil dan data pengguna disimpan ke `$_SESSION["user"]`. (6) Server mengalihkan ke `/dashboard/index`. (7) Router melihat `dashboard/index` ada di `$protectedRoutes`, `Auth::requireLogin()` lolos karena session ada, lalu header, dashboard, dan footer ditampilkan.

## 7. Kendala dan Solusi

> **Catatan:** Kendala di bawah ini adalah kendala yang umum pada praktikum ini. Ganti atau sesuaikan dengan kendala yang benar-benar Anda alami sebelum dikumpulkan.

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | Muncul error "Headers already sent" saat login/redirect. | Ada output (spasi, BOM, atau echo) sebelum `session_start()` atau `header()`. | Memindahkan `session_start()` ke baris pertama `index.php`, menyimpan file tanpa BOM, dan menjalankan pemeriksaan akses sebelum `include header.php`. |
| 2 | Halaman /auth/login menampilkan 404 dari Apache atau router. | Route belum masuk whitelist, `RewriteBase` salah, atau mod_rewrite belum aktif. | Menambahkan route ke `$routes`, menyesuaikan `RewriteBase` dengan nama folder, dan mengaktifkan `mod_rewrite` serta `AllowOverride All`. |
| 3 | Error "Class Auth not found". | `Auth.php` belum dimuat atau path salah. | Menambahkan `require_once __DIR__ . "/class/Auth.php"` di `index.php` sebelum template di-include. |

## 8. Kesimpulan

Fitur registrasi, login, logout, session, dan pembatasan akses berhasil diintegrasikan ke project Praktikum 10 tanpa merusak fitur CRUD, class Form, class Database, template, dan routing yang sudah ada. Password disimpan dalam bentuk hash, query memakai prepared statement, output dilindungi `htmlspecialchars()`, session ID diregenerasi setelah login, dan akses route diperiksa di sisi server. Pengayaan role admin menunjukkan bahwa otorisasi harus ditentukan oleh server, bukan oleh form atau tampilan menu.

## 9. Referensi

- Modul Praktikum 10: PHP OOP dan Framework Modular.
- PHP Manual — Sessions: https://www.php.net/manual/en/book.session.php
- PHP Manual — password_hash(): https://www.php.net/manual/en/function.password-hash.php
- PHP Manual — password_verify(): https://www.php.net/manual/en/function.password-verify.php
- PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php
- Nixon, R. (2021). Learning PHP, MySQL & JavaScript (6th ed.). O'Reilly Media.
