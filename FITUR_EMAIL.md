# 📧 Fitur Email Notifikasi Buku Baru

Fitur ini memungkinkan pengiriman email notifikasi ketika buku baru ditambahkan ke dalam sistem.

---

## 📝 File yang Dibuat/Dimodifikasi

### 1. **Mailable Class**
- **File**: `app/Mail/BukuBaruMail.php`
- **Fungsi**: Class untuk mengirim email notifikasi buku baru

### 2. **Email Template**
- **File**: `resources/views/emails/buku_baru.blade.php`
- **Fungsi**: Template HTML email yang dikirim ke user

### 3. **Controller**
- **File**: `app/Http/Controllers/BukuController.php`
- **Modifikasi**: Menambahkan pengiriman email pada method `store()`

### 4. **Form Create**
- **File**: `resources/views/buku/create.blade.php`
- **Modifikasi**: Menambahkan field email (opsional) untuk notifikasi

### 5. **Command Test Email**
- **File**: `app/Console/Commands/TestEmail.php`
- **Fungsi**: Command untuk testing email via terminal

### 6. **Routes**
- **File**: `routes/web.php`
- **Modifikasi**: Menambahkan route `/test-email` untuk testing

---

## 🚀 Cara Menggunakan

### A. Melalui Form Tambah Buku

1. Akses halaman tambah buku: `http://localhost/buku/create`
2. Isi semua data buku (Judul, Penulis, Tanggal Terbit, Harga)
3. Isi field **Email Notifikasi** (opsional) dengan email tujuan
4. Klik **Simpan**
5. Jika email diisi, sistem akan mengirim email notifikasi

### B. Test Email via Browser

1. Akses: `http://localhost/test-email`
2. Email akan dikirim ke `test@example.com`
3. Cek log di `storage/logs/laravel.log`

### C. Test Email via Terminal

```bash
php artisan email:test nama@email.com
```

Ganti `nama@email.com` dengan email tujuan.

---

## ⚙️ Konfigurasi Email

Email di project ini menggunakan **driver log** (default), artinya email tidak benar-benar dikirim tapi disimpan di log file.

### Konfigurasi di `.env`:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Untuk Mengirim Email Sungguhan

Jika ingin email benar-benar dikirim (bukan hanya log), ubah konfigurasi di `.env`:

#### 1. **Menggunakan Gmail (SMTP)**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=app_password_anda
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="emailanda@gmail.com"
MAIL_FROM_NAME="Toko Buku"
```

**Catatan**: Untuk Gmail, gunakan **App Password**, bukan password biasa.

#### 2. **Menggunakan Mailtrap (Testing)**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Toko Buku"
```

#### 3. **Menggunakan Mailgun**

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-secret
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Toko Buku"
```

Setelah mengubah `.env`, jalankan:

```bash
php artisan config:clear
```

---

## 📄 Isi Email

Email yang dikirim berisi:
- **Subject**: Notifikasi Buku Baru - [Judul Buku]
- **Konten**:
  - Judul Buku
  - Penulis
  - Harga (format Rupiah)
  - Tanggal Terbit
  
Email menggunakan template HTML yang responsif dan menarik.

---

## 🔍 Cara Melihat Email (Mode Log)

Karena default menggunakan `MAIL_MAILER=log`, email akan tersimpan di:

```
storage/logs/laravel.log
```

Cari baris yang berisi konten email HTML.

---

## 🧪 Testing

### 1. Test via Browser
```
http://localhost/test-email
```

### 2. Test via Terminal
```bash
php artisan email:test test@example.com
```

### 3. Test via Form
1. Buka `http://localhost/buku/create`
2. Isi form dan email
3. Submit form

---

## ✅ Checklist Implementasi

- [x] Buat Mailable class (`BukuBaruMail`)
- [x] Buat email template (`buku_baru.blade.php`)
- [x] Update controller untuk kirim email
- [x] Tambah field email di form create
- [x] Buat command test email
- [x] Tambah route test email
- [x] Dokumentasi lengkap

---

## 🎯 Fitur Tambahan yang Bisa Dikembangkan

1. **Queue**: Kirim email secara asynchronous menggunakan queue
2. **Multiple Recipients**: Kirim ke banyak email sekaligus
3. **Email Template yang Lebih Cantik**: Gunakan MJML atau template builder
4. **Notification Settings**: User bisa subscribe/unsubscribe notifikasi
5. **Email Verification**: Verifikasi email sebelum kirim notifikasi

---

## 📚 Referensi

- [Laravel Mail Documentation](https://laravel.com/docs/mail)
- [Laravel Mailable](https://laravel.com/docs/mail#generating-mailables)
- [Laravel Queue](https://laravel.com/docs/queues)

---

**Dibuat untuk Project Toko Buku**  
© 2025
