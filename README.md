# Fashion Shop - Website Bán Thời Trang Laravel

---

## Mục lục
- [Giới thiệu](#giới-thiệu)
- [Tính năng](#tính-năng)
- [Công nghệ sử dụng](#công-nghệ-sử-dụng)
- [Cài đặt](#cài-đặt)
- [Cấu hình](#cấu-hình)
- [Chạy ứng dụng](#chạy-ứng-dụng)
- [Tài khoản demo](#tài-khoản-demo)
- [Cấu trúc dự án](#cấu-trúc-dự-án)
- [Screenshots](#screenshots)

---

## Giới thiệu

Fashion Shop là một website thương mại điện tử chuyên bán các sản phẩm thời trang được xây dựng bằng Laravel 12. Website cung cấp đầy đủ các chức năng cần thiết cho một hệ thống e-commerce hiện đại.

### Điểm nổi bật
- **Giao diện hiện đại**: Responsive design với TailwindCSS  
- **Bảo mật cao**: Authentication & Authorization với Spatie Permission  
- **Mobile-friendly**: Tối ưu cho mọi thiết bị  
- **Performance tốt**: Tối ưu database queries và caching  
- **E-commerce đầy đủ**: Giỏ hàng, checkout, quản lý đơn hàng  

---

## Tính năng

### Chức năng người dùng
- **Authentication**: Đăng ký, đăng nhập, quên mật khẩu  
- **Trang chủ**: Hiển thị sản phẩm nổi bật, danh mục, thương hiệu  
- **Duyệt sản phẩm**: Danh sách, chi tiết, tìm kiếm nâng cao  
- **Giỏ hàng**: Thêm/xóa/sửa sản phẩm, tính tổng tiền  
- **Checkout**: Chọn địa chỉ, phương thức thanh toán  
- **Đơn hàng**: Xem lịch sử, chi tiết, hủy đơn  
- **Wishlist**: Danh sách sản phẩm yêu thích  
- **Đánh giá**: Viết review với hình ảnh (chỉ sản phẩm đã mua)  
- **Profile**: Cập nhật thông tin cá nhân, địa chỉ  
- **Blog**: Xem danh sách và chi tiết bài viết  

### Chức năng admin
- **Dashboard**: Thống kê tổng quan, charts, metrics  
- **Quản lý sản phẩm**: CRUD sản phẩm, variants, hình ảnh  
- **Quản lý danh mục**: CRUD danh mục, phân cấp  
- **Quản lý thương hiệu**: CRUD thương hiệu  
- **Quản lý đơn hàng**: Xem, cập nhật trạng thái  
- **Quản lý người dùng**: Danh sách user, phân quyền  
- **Quản lý mã giảm giá**: CRUD coupon  
- **Quản lý đánh giá**: Duyệt/từ chối review  
- **Báo cáo**: Export CSV, thống kê doanh thu  

### REST API
- **API Authentication**: Login/Logout với Sanctum Token  
- **Blog API**: CRUD bài viết, tìm kiếm, upload ảnh  

---

## Công nghệ sử dụng

### Backend
- **Laravel 12** - PHP Framework  
- **MySQL** - Database  
- **Laravel Breeze** - Authentication  
- **Laravel Sanctum** - API Authentication  
- **Spatie Laravel Permission** - RBAC  

### Frontend
- **Blade Templates** - Templating Engine  
- **TailwindCSS** - CSS Framework  
- **Alpine.js** - JavaScript Framework  
- **Vite** - Build Tool  

### Packages chính
- `spatie/laravel-permission` - Role-Based Access Control  
- `spatie/laravel-medialibrary` - Media Management  
- `laravel/breeze` - Authentication Scaffold  
- `laravel/sanctum` - API Token Authentication  

---

## Cài đặt

### Yêu cầu hệ thống
- **PHP**: >= 8.2  
- **Composer**: Phiên bản mới nhất  
- **Node.js**: >= 16.x  
- **MySQL**: >= 5.7  
- **XAMPP** (khuyến nghị cho môi trường phát triển)  

### Bước 1: Clone repository
```bash
git clone https://xxxxxxxxxxxx
cd fashion-shop
Bước 2: Cài đặt dependencies
composer install
npm install
Bước 3: Cấu hình môi trường
cp .env.example .env
php artisan key:generate
Cấu hình
Database

Cập nhật file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fashion_shop
DB_USERNAME=root
DB_PASSWORD=
Storage
php artisan storage:link
Database Migration & Seeding
php artisan migrate
php artisan db:seed
Chạy ứng dụng

php artisan serve
npm run dev

Truy cập: http://127.0.0.1:8000

Production
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
Tài khoản demo
Admin

Email: admin@fashion.test

Password: password

User

Email: user@gmail.com

Password: 12345678

Cấu trúc dự án
fashion-shop/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Http/Middleware/
│   ├── Services/
│   └── Policies/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── products/
│   │   ├── blogs/
│   │   ├── admin/
│   │   └── auth/
│   ├── js/
│   └── css/
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── web.php
│   ├── admin.php
│   ├── api.php
│   └── auth.php
└── public/
    └── storage/