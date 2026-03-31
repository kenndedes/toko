# Buku-ku - Role-Based Bookstore System

## 🎯 Overview

Buku-ku adalah sistem toko buku online dengan sistem role-based authentication yang membedakan antara Admin dan User biasa.

## 🔐 Default Credentials

### Admin Account

-   **Email**: admin@gmail.com
-   **Password**: 123.blog
-   **Login URL**: `/admin/login`
-   **Dashboard**: `/admin/dashboard`

### User Account

-   **Email**: user@gmail.com
-   **Password**: 123.blog
-   **Login URL**: `/login`
-   **Dashboard**: `/user/dashboard`

## 📋 Features

### Admin Features (Bootstrap Layout)

-   ✅ **Dashboard**: Statistik sistem (total users, books, orders, pending orders)
-   ✅ **Kategori Management**: CRUD kategori buku
-   ✅ **Buku Management**: CRUD buku (judul, penulis, penerbit, tahun, harga, stok, cover)
-   ✅ **User Management**: Daftar pengguna
-   ✅ **Order Management**: Konfirmasi pembayaran pesanan

### User Features (Tailwind Layout)

-   ✅ **Dashboard**: Ringkasan pesanan (total, pending, completed)
-   ✅ **Katalog**: Browse dan search buku by kategori/judul/penulis
-   ✅ **Detail Buku**: Informasi lengkap buku + related books
-   ✅ **Keranjang**: Kelola item yang akan dibeli
-   ✅ **Checkout**: Upload bukti transfer, input alamat pengiriman
-   ✅ **Riwayat Pesanan**: Track status pesanan

## 🗂️ File Structure

### Controllers

```
app/Http/Controllers/
├── Auth/
│   ├── AdminLoginController.php (Admin login logic)
│   ├── AuthenticatedSessionController.php (Modified for role-based redirect)
│   └── RegisteredUserController.php (Sets default role 'user')
├── Admin/
│   ├── AdminDashboardController.php
│   ├── CategoryController.php (CRUD)
│   ├── BookController.php (CRUD + image upload)
│   ├── UserController.php (List users)
│   └── OrderController.php (List + confirm payment)
└── User/
    ├── UserDashboardController.php
    ├── CatalogController.php (Browse + search + detail)
    ├── CartController.php (Add/remove items)
    ├── CheckoutController.php (Process order + payment)
    └── OrderController.php (Order history)
```

### Models

```
app/Models/
├── User.php (Added role field + relationships)
├── Kategori.php
├── Buku.php
├── Keranjang.php
├── Pesanan.php
├── DetailPesanan.php
└── Pembayaran.php
```

### Views

```
resources/views/
├── layouts/
│   ├── admin.blade.php (Bootstrap + Sidebar)
│   └── user.blade.php (Tailwind + Top Navbar)
├── admin/
│   └── dashboard.blade.php (Statistics + Quick Actions)
├── user/
│   └── dashboard.blade.php (Statistics + Welcome Banner)
└── auth/
    ├── admin-login.blade.php (Separate admin login page)
    ├── login.blade.php (User login)
    └── register.blade.php (User registration)
```

### Middleware

-   **CheckRole.php**: Validates user role, aborts with 403 if unauthorized

### Routes

```
/                           → Landing page
/login                      → User login
/register                   → User registration
/admin/login                → Admin login
/admin/dashboard            → Admin dashboard (role:admin)
/admin/categories           → Category CRUD (role:admin)
/admin/books                → Book CRUD (role:admin)
/admin/users                → User list (role:admin)
/admin/orders               → Order management (role:admin)
/user/dashboard             → User dashboard (role:user)
/user/catalog               → Book catalog (role:user)
/user/catalog/{slug}        → Book detail (role:user)
/user/cart                  → Shopping cart (role:user)
/user/checkout              → Checkout page (role:user)
/user/orders                → Order history (role:user)
```

## 🎨 Design System

### Color Palette

-   **Dark Brown**: #3C2A21 (Primary - Headers, Buttons)
-   **Cream**: #F8EDE3 (Background)
-   **Beige**: #D7BC9C (Accents, Hover States)
-   **Coffee**: #664229 (Secondary Text)

### Typography

-   **Headings**: Playfair Display (Serif)
-   **Body Text**: Inter (Sans-serif)

### Layout Styles

-   **Admin**: Bootstrap 5.3.2 + Sidebar Navigation
-   **User**: Tailwind CSS + DaisyUI + Top Navbar

## 🗄️ Database Schema

### Tables

1. **users**: id, name, email, password, role (enum: admin/user)
2. **kategori**: id_kategori, nama_kategori, slug
3. **buku**: id_buku, judul, slug, penulis, penerbit, tahun_terbit, id_kategori, harga, stok, deskripsi, cover
4. **keranjang**: id_keranjang, id_user, id_buku, jumlah
5. **pesanan**: id_pesanan, id_user, tanggal_pesanan, total_harga, status, alamat_pengiriman
6. **detail_pesanan**: id_detail_pesanan, id_pesanan, id_buku, jumlah, harga_satuan
7. **pembayaran**: id_pembayaran, id_pesanan, tanggal_pembayaran, jumlah, metode_pembayaran, status, bukti_transfer

## 🚀 Setup Instructions

### 1. Run Migrations

```bash
php artisan migrate
```

### 2. Seed Default Users

```bash
php artisan db:seed --class=UserSeeder
```

### 3. Create Storage Link (for uploads)

```bash
php artisan storage:link
```

### 4. Test Login

-   Admin: Visit `/admin/login` → Use admin@gmail.com / 123.blog
-   User: Visit `/login` → Use user@gmail.com / 123.blog

## 🔄 Authentication Flow

### User Registration

1. User registers at `/register`
2. Role automatically set to 'user'
3. Redirected to `/user/dashboard`

### User Login

1. User logs in at `/login`
2. System checks role:
    - If role = 'admin' → Redirect to `/admin/dashboard`
    - If role = 'user' → Redirect to `/user/dashboard`

### Admin Login

1. Admin logs in at `/admin/login`
2. Validates role = 'admin'
3. If not admin, logout and show error
4. If admin, redirect to `/admin/dashboard`

### Protected Routes

-   All `/admin/*` routes require `auth` + `role:admin` middleware
-   All `/user/*` routes require `auth` + `role:user` middleware
-   Unauthorized access returns 403 Forbidden

## 📝 Next Steps (Future Development)

### Admin Views to Create

-   [ ] `admin/categories/index.blade.php` (List categories)
-   [ ] `admin/categories/create.blade.php` (Create form)
-   [ ] `admin/categories/edit.blade.php` (Edit form)
-   [ ] `admin/books/index.blade.php` (List books)
-   [ ] `admin/books/create.blade.php` (Create form with image upload)
-   [ ] `admin/books/edit.blade.php` (Edit form)
-   [ ] `admin/users/index.blade.php` (List users)
-   [ ] `admin/orders/index.blade.php` (List orders with confirm button)

### User Views to Create

-   [ ] `user/catalog/index.blade.php` (Book grid with filters)
-   [ ] `user/catalog/show.blade.php` (Book detail page)
-   [ ] `user/cart/index.blade.php` (Cart items list)
-   [ ] `user/checkout/index.blade.php` (Checkout form)
-   [ ] `user/orders/index.blade.php` (Order history)

## 🛠️ Technical Stack

-   **Backend**: Laravel 11
-   **Frontend (Admin)**: Bootstrap 5.3.2 + Bootstrap Icons
-   **Frontend (User)**: Tailwind CSS + DaisyUI
-   **Database**: MySQL (via Laragon)
-   **Authentication**: Laravel Breeze (Modified)
-   **File Storage**: Laravel Storage (public disk)

## 📦 Composer Packages

-   laravel/breeze (Authentication scaffolding)
-   All standard Laravel 11 dependencies

## 🎉 Status

✅ **Phase 1 Complete**: Core system implemented

-   Middleware, Models, Controllers created
-   Routes configured
-   Layouts designed
-   Admin & User dashboards functional
-   Authentication flow working

⏳ **Phase 2 Pending**: View implementation

-   Need to create CRUD views for admin
-   Need to create catalog/cart/checkout views for user

---

**Last Updated**: 2024
**Developer**: Built with ❤️ for Buku-ku
