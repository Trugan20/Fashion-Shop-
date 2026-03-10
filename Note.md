# FASHION SHOP - PHÂN TÍCH SOURCE CODE

## 📁 CẤU TRÚC THƯ MỤC

### **Root Directory**
- **`artisan`**: Laravel CLI tool để chạy các lệnh artisan
- **`composer.json`**: Quản lý dependencies PHP
- **`package.json`**: Quản lý dependencies JavaScript/Node.js
- **`vite.config.js`**: Cấu hình Vite build tool
- **`tailwind.config.js`**: Cấu hình Tailwind CSS
- **`phpunit.xml`**: Cấu hình PHPUnit testing
- **`fashion_shop.sql`**: Database dump file
- **`fashion-shop-laravel-16f5c03b.plan.md`**: Kế hoạch phát triển dự án

### **`app/` - Application Logic**
- **`Console/Commands/`**: Artisan commands (CleanupOrphanedWishlists.php)
- **`Http/Controllers/`**: Controllers xử lý HTTP requests
  - **`Admin/`**: Controllers cho admin panel (9 controllers)
  - **`Api/`**: Controllers cho REST API (2 controllers: AuthController, BlogController)
  - **`Auth/`**: Controllers xử lý authentication (10 controllers)
  - **Root controllers**: Controllers cho user interface (14 controllers)
- **`Http/Middleware/`**: Middleware xử lý requests
  - `AdminMiddleware.php`: Kiểm tra quyền admin
  - `CheckUserActive.php`: Kiểm tra trạng thái user
- **`Http/Requests/`**: Form request validation
- **`Models/`**: Eloquent models (18 models)
- **`Policies/`**: Authorization policies
- **`Providers/`**: Service providers
- **`Services/`**: Business logic services
  - `SkuGeneratorService.php`: Tạo SKU tự động
  - `VnpayService.php`: Tích hợp VNPay payment
- **`View/Components/`**: Blade components

### **`bootstrap/` - Application Bootstrap**
- **`app.php`**: Khởi tạo ứng dụng Laravel
- **`cache/`**: Cache files
- **`providers.php`**: Service providers registration

### **`config/` - Configuration Files**
- **`app.php`**: Cấu hình ứng dụng chính
- **`auth.php`**: Cấu hình authentication
- **`database.php`**: Cấu hình database
- **`permission.php`**: Cấu hình Spatie Permission
- **`filesystems.php`**: Cấu hình file storage
- **`mail.php`**: Cấu hình email
- **`queue.php`**: Cấu hình job queue
- **`session.php`**: Cấu hình session

### **`database/` - Database Management**
- **`migrations/`**: Database migrations (33 files)
- **`seeders/`**: Database seeders (9 files)
- **`factories/`**: Model factories
- **`database.sqlite`**: SQLite database file

### **`public/` - Web Root**
- **`index.php`**: Entry point của ứng dụng
- **`build/`**: Compiled assets (CSS, JS)
- **`storage/`**: Public storage symlink
- **`favicon.ico`**: Website icon

### **`resources/` - Frontend Resources**
- **`css/`**: Stylesheet files
- **`js/`**: JavaScript files
- **`views/`**: Blade templates
  - **`admin/`**: Admin panel views (24 files)
  - **`auth/`**: Authentication views (6 files)
  - **`components/`**: Reusable components (13 files)
  - **`layouts/`**: Layout templates (3 files)
  - **Other views**: User interface views

### **`routes/` - Route Definitions**
- **`web.php`**: Web routes cho user interface
- **`admin.php`**: Admin panel routes
- **`auth.php`**: Authentication routes
- **`api.php`**: REST API routes (Blog API, Auth API)
- **`console.php`**: Console commands routes

### **`storage/` - File Storage**
- **`app/`**: Application storage
- **`framework/`**: Framework cache, sessions, views
- **`logs/`**: Log files

### **`tests/` - Testing**
- **`Feature/`**: Feature tests
- **`Unit/`**: Unit tests

### **`vendor/` - Composer Dependencies**
- Chứa tất cả packages được cài đặt qua Composer

---

## 🚀 CHỨC NĂNG HIỆN CÓ

### **1. Authentication & Authorization**
- **Đăng ký/Đăng nhập**: Laravel Breeze
- **Email verification**: Xác thực email
- **Password reset**: Đặt lại mật khẩu
- **Role-based access**: Spatie Permission package
- **User status management**: Kích hoạt/vô hiệu hóa user

### **2. Product Management**
- **CRUD Products**: Tạo, sửa, xóa, xem sản phẩm
- **Product variants**: Màu sắc, kích thước
- **Product images**: Upload và quản lý ảnh (Spatie Media Library)
- **Product categories**: Phân loại sản phẩm
- **Product brands**: Thương hiệu
- **Product tags**: Tags sản phẩm
- **SKU generation**: Tự động tạo SKU
- **Product search**: Tìm kiếm sản phẩm nâng cao

### **3. Blog Management**
- **Blog listing**: Danh sách bài viết
- **Blog detail**: Chi tiết bài viết
- **Blog API**: REST API cho CRUD và tìm kiếm bài viết

### **4. Shopping Cart**
- **Add to cart**: Thêm sản phẩm vào giỏ
- **Update quantity**: Cập nhật số lượng
- **Remove items**: Xóa sản phẩm khỏi giỏ
- **Clear cart**: Xóa toàn bộ giỏ hàng
- **Cart count**: Đếm số lượng sản phẩm
- **Session-based cart**: Giỏ hàng dựa trên session

### **5. Checkout & Orders**
- **Checkout process**: Quy trình thanh toán
- **Coupon system**: Hệ thống mã giảm giá
- **Order management**: Quản lý đơn hàng
- **Order status**: Trạng thái đơn hàng
- **Order history**: Lịch sử đơn hàng
- **VNPay integration**: Tích hợp thanh toán VNPay

### **6. User Profile & Addresses**
- **Profile management**: Quản lý thông tin cá nhân
- **Address management**: Quản lý địa chỉ giao hàng
- **Default address**: Địa chỉ mặc định
- **Address types**: Loại địa chỉ (nhà, công ty)

### **7. Reviews & Ratings**
- **Product reviews**: Đánh giá sản phẩm
- **Star ratings**: Đánh giá sao
- **Review images**: Upload ảnh đánh giá
- **Review moderation**: Duyệt đánh giá (admin)
- **Verified purchase**: Xác thực mua hàng

### **8. Wishlist**
- **Add to wishlist**: Thêm vào danh sách yêu thích
- **Remove from wishlist**: Xóa khỏi danh sách
- **Wishlist management**: Quản lý danh sách yêu thích
- **Wishlist count**: Đếm số lượng yêu thích

### **9. Search & Filter**
- **Advanced search**: Tìm kiếm nâng cao
- **Search suggestions**: Gợi ý tìm kiếm
- **Popular searches**: Tìm kiếm phổ biến
- **Product filtering**: Lọc sản phẩm theo nhiều tiêu chí
- **Sorting options**: Tùy chọn sắp xếp

### **10. Admin Panel**
- **Dashboard**: Bảng điều khiển tổng quan
- **User management**: Quản lý người dùng
- **Product management**: Quản lý sản phẩm
- **Order management**: Quản lý đơn hàng
- **Category management**: Quản lý danh mục
- **Brand management**: Quản lý thương hiệu
- **Coupon management**: Quản lý mã giảm giá
- **Review moderation**: Duyệt đánh giá
- **Reports**: Báo cáo thống kê
- **Data export**: Xuất dữ liệu CSV

---

## 📦 PACKAGES SỬ DỤNG

### **PHP Packages (Composer)**
1. **Laravel Framework (^12.0)**: Framework chính
2. **Laravel Sanctum (^4.2)**: API Authentication (Token-based)
3. **Laravel Tinker (^2.10.1)**: REPL cho Laravel
4. **Spatie Media Library (^11.15)**: Quản lý file upload
5. **Spatie Permission (^6.21)**: Role & Permission management

### **Development Packages**
1. **Faker (^1.23)**: Tạo dữ liệu giả cho testing
2. **Laravel Breeze (^2.3)**: Authentication scaffolding
3. **Laravel Pail (^1.2.2)**: Log viewer
4. **Laravel Pint (^1.24)**: Code style fixer
5. **Laravel Sail (^1.41)**: Docker development environment
6. **Mockery (^1.6)**: Mocking framework
7. **Collision (^8.6)**: Error handler
8. **PHPUnit (^11.5.3)**: Testing framework

### **Frontend Packages (NPM)**
1. **Tailwind CSS (^3.1.0)**: CSS framework
2. **Alpine.js (^3.4.2)**: Lightweight JavaScript framework
3. **Axios (^1.11.0)**: HTTP client
4. **Vite (^7.0.7)**: Build tool
5. **Laravel Vite Plugin (^2.0.0)**: Vite integration
6. **PostCSS (^8.4.31)**: CSS processor
7. **Autoprefixer (^10.4.2)**: CSS vendor prefixes
8. **Concurrently (^9.0.1)**: Run multiple commands

---

## 🛣️ ROUTES & ROUTE GROUPS

### **1. Web Routes (`routes/web.php`)**

#### **Public Routes (Guest & User)**
```php
// Homepage
GET / → HomeController@index

// Products
GET /products → ProductController@index
GET /products/{product:slug} → ProductController@show

// Categories & Brands
GET /categories/{category:slug} → CategoryController@show
GET /brands/{brand:slug} → BrandController@show

// Search
GET /search → SearchController@index
GET /search/suggestions → SearchController@suggestions
GET /search/popular → SearchController@popular

// Cart (Public)
GET /cart → CartController@index
POST /cart/add → CartController@add
GET /cart/count → CartController@count
PATCH /cart/items/{cartItem} → CartController@update
DELETE /cart/items/{cartItem} → CartController@remove
DELETE /cart/clear → CartController@clear

// Checkout
GET /checkout → CheckoutController@index
POST /checkout → CheckoutController@process
POST /checkout/apply-coupon → CheckoutController@applyCoupon
POST /checkout/remove-coupon → CheckoutController@removeCoupon
GET /checkout/success/{order} → CheckoutController@success
```

#### **Authenticated Routes (User Only)**
```php
// Dashboard
GET /dashboard → dashboard view

// Profile Management
GET /profile → ProfileController@edit
PATCH /profile → ProfileController@update
DELETE /profile → ProfileController@destroy

// Reviews
POST /products/{product}/reviews → ReviewController@store
GET /reviews/{review}/edit → ReviewController@edit
PATCH /reviews/{review} → ReviewController@update
DELETE /reviews/{review} → ReviewController@destroy
DELETE /reviews/{review}/images → ReviewController@deleteImage

// Wishlist
GET /wishlist → WishlistController@index
POST /wishlist/{product} → WishlistController@store
DELETE /wishlist/{product} → WishlistController@destroy
POST /wishlist/{product}/toggle → WishlistController@toggle
GET /wishlist/{product}/check → WishlistController@check

// Addresses
GET /addresses → AddressController@index
POST /addresses → AddressController@store
GET /addresses/{address} → AddressController@show
GET /addresses/{address}/edit → AddressController@edit
PATCH /addresses/{address} → AddressController@update
DELETE /addresses/{address} → AddressController@destroy
POST /addresses/{address}/set-default → AddressController@setDefault

// Orders
GET /orders → OrderController@index
GET /orders/{order} → OrderController@show
POST /orders/{order}/cancel → OrderController@cancel
POST /orders/{order}/reorder → OrderController@reorder
```

### **2. Admin Routes (`routes/admin.php`)**

#### **Admin Panel Routes (Admin Only)**
```php
// Dashboard
GET /admin → DashboardController@index

// Resource Management
GET /admin/categories → CategoryController@index
POST /admin/categories → CategoryController@store
GET /admin/categories/{category} → CategoryController@show
GET /admin/categories/{category}/edit → CategoryController@edit
PATCH /admin/categories/{category} → CategoryController@update
DELETE /admin/categories/{category} → CategoryController@destroy

GET /admin/brands → BrandController@index
POST /admin/brands → BrandController@store
GET /admin/brands/{brand} → BrandController@show
GET /admin/brands/{brand}/edit → BrandController@edit
PATCH /admin/brands/{brand} → BrandController@update
DELETE /admin/brands/{brand} → BrandController@destroy

GET /admin/products → ProductController@index
POST /admin/products → ProductController@store
GET /admin/products/{product} → ProductController@show
GET /admin/products/{product}/edit → ProductController@edit
PATCH /admin/products/{product} → ProductController@update
DELETE /admin/products/{product} → ProductController@destroy

// Order Management
GET /admin/orders → OrderController@index
GET /admin/orders/{order} → OrderController@show
PATCH /admin/orders/{order} → OrderController@update
GET /admin/orders/export/csv → OrderController@export

// User Management
GET /admin/users → UserController@index
GET /admin/users/{user} → UserController@show
GET /admin/users/{user}/edit → UserController@edit
PATCH /admin/users/{user} → UserController@update
DELETE /admin/users/{user} → UserController@destroy
PATCH /admin/users/{user}/toggle-status → UserController@toggleStatus

// Coupon Management
GET /admin/coupons → CouponController@index
POST /admin/coupons → CouponController@store
GET /admin/coupons/{coupon} → CouponController@show
GET /admin/coupons/{coupon}/edit → CouponController@edit
PATCH /admin/coupons/{coupon} → CouponController@update
DELETE /admin/coupons/{coupon} → CouponController@destroy
PATCH /admin/coupons/{coupon}/toggle-status → CouponController@toggleStatus

// Review Management
GET /admin/reviews → ReviewController@index
GET /admin/reviews/{review} → ReviewController@show
DELETE /admin/reviews/{review} → ReviewController@destroy
PATCH /admin/reviews/{review}/approve → ReviewController@approve
PATCH /admin/reviews/{review}/reject → ReviewController@reject
POST /admin/reviews/bulk-approve → ReviewController@bulkApprove
POST /admin/reviews/bulk-reject → ReviewController@bulkReject

// Reports
GET /admin/reports/sales → ReportController@sales
GET /admin/reports/products → ReportController@products
GET /admin/reports/export/sales → ReportController@exportSales
GET /admin/reports/export/products → ReportController@exportProducts
```

### **3. Auth Routes (`routes/auth.php`)**

#### **Guest Routes (Unauthenticated)**
```php
// Registration
GET /register → RegisteredUserController@create
POST /register → RegisteredUserController@store

// Login
GET /login → AuthenticatedSessionController@create
POST /login → LoginController@login

// Password Reset
GET /forgot-password → PasswordResetLinkController@create
POST /forgot-password → PasswordResetLinkController@store
GET /reset-password/{token} → NewPasswordController@create
POST /reset-password → NewPasswordController@store
```

#### **Authenticated Routes**
```php
// Email Verification
GET /verify-email → EmailVerificationPromptController
GET /verify-email/{id}/{hash} → VerifyEmailController
POST /email/verification-notification → EmailVerificationNotificationController@store

// Password Management
GET /confirm-password → ConfirmablePasswordController@show
POST /confirm-password → ConfirmablePasswordController@store
PUT /password → PasswordController@update

// Logout
POST /logout → AuthenticatedSessionController@destroy
```

### **4. API Routes (`routes/api.php`)**

#### **Public API Routes**
```php
// Authentication
POST /api/v1/login → AuthController@login

// Blog (Public)
GET /api/v1/blogs → BlogController@index
GET /api/v1/blogs/search → BlogController@search
GET /api/v1/blogs/{blog} → BlogController@show
```

#### **Protected API Routes (Sanctum)**
```php
// Authentication
POST /api/v1/logout → AuthController@logout
GET /api/v1/me → AuthController@me

// Blog (CRUD)
POST /api/v1/blogs → BlogController@store
PUT /api/v1/blogs/{blog} → BlogController@update
DELETE /api/v1/blogs/{blog} → BlogController@destroy
POST /api/v1/blogs/{blog}/upload → BlogController@upload
```

---

## 🔐 MIDDLEWARE & SECURITY

### **Middleware Groups**
1. **`auth`**: Xác thực người dùng
2. **`auth:sanctum`**: API Authentication (Token-based)
3. **`admin`**: Kiểm tra quyền admin
4. **`user.active`**: Kiểm tra trạng thái kích hoạt user
5. **`guest`**: Chỉ cho phép guest (chưa đăng nhập)
6. **`verified`**: Xác thực email
7. **`throttle`**: Giới hạn số lượng request

### **Route Protection**
- **Public routes**: Không cần authentication
- **User routes**: Cần `auth` + `user.active`
- **Admin routes**: Cần `auth` + `admin` + `user.active`
- **Guest routes**: Chỉ cho phép khi chưa đăng nhập
- **API routes**: Cần `auth:sanctum` (Bearer Token)

---

## 🗄️ DATABASE STRUCTURE

### **Main Tables**
1. **`users`**: Thông tin người dùng
2. **`categories`**: Danh mục sản phẩm
3. **`brands`**: Thương hiệu
4. **`products`**: Sản phẩm
5. **`product_variants`**: Biến thể sản phẩm
6. **`product_images`**: Hình ảnh sản phẩm
7. **`tags`**: Tags sản phẩm
8. **`carts`**: Giỏ hàng
9. **`cart_items`**: Chi tiết giỏ hàng
10. **`orders`**: Đơn hàng
11. **`order_items`**: Chi tiết đơn hàng
12. **`addresses`**: Địa chỉ giao hàng
13. **`reviews`**: Đánh giá sản phẩm
14. **`review_images`**: Hình ảnh đánh giá
15. **`wishlists`**: Danh sách yêu thích
16. **`coupons`**: Mã giảm giá
17. **`blogs`**: Bài viết blog
18. **`personal_access_tokens`**: API tokens (Sanctum)
19. **`coupon_users`**: Sử dụng mã giảm giá

### **Spatie Tables**
1. **`roles`**: Vai trò
2. **`permissions`**: Quyền hạn
3. **`model_has_roles`**: Gán vai trò cho model
4. **`model_has_permissions`**: Gán quyền cho model
5. **`role_has_permissions`**: Gán quyền cho vai trò

### **Media Tables**
1. **`media`**: File uploads (Spatie Media Library)

---

## 🎨 FRONTEND ARCHITECTURE

### **CSS Framework**
- **Tailwind CSS**: Utility-first CSS framework
- **Custom components**: Reusable UI components
- **Responsive design**: Mobile-first approach

### **JavaScript**
- **Alpine.js**: Lightweight reactive framework
- **Vanilla JS**: Custom functionality
- **AJAX**: Dynamic content updates

### **Build Tools**
- **Vite**: Fast build tool
- **PostCSS**: CSS processing
- **Autoprefixer**: Vendor prefixes

---

## 📊 KEY FEATURES IMPLEMENTATION

### **1. Media Management**
- **Package**: Spatie Media Library
- **Features**: Upload, resize, conversions, collections
- **Usage**: Product images, brand logos, review images

### **2. Role & Permission**
- **Package**: Spatie Permission
- **Features**: Role-based access control
- **Roles**: Admin, User
- **Permissions**: Granular permission system

### **3. Search & Filter**
- **Implementation**: Custom search logic
- **Features**: Full-text search, filters, sorting
- **Database**: MySQL full-text search

### **4. Payment Integration**
- **Service**: VnpayService
- **Features**: VNPay payment gateway
- **Implementation**: Custom service class

### **5. File Storage**
- **Local storage**: Development
- **Public disk**: User uploads
- **Private disk**: Sensitive files

---

## 🔧 DEVELOPMENT TOOLS

### **Code Quality**
- **Laravel Pint**: Code style fixer
- **PHPUnit**: Testing framework
- **Mockery**: Mocking for tests

### **Development Environment**
- **Laravel Sail**: Docker environment
- **Laravel Tinker**: REPL
- **Laravel Pail**: Log viewer

### **Build Process**
- **Vite**: Asset compilation
- **Concurrently**: Parallel development servers
- **Hot reload**: Development server

---

## 📈 PERFORMANCE OPTIMIZATIONS

### **Database**
- **Eager loading**: Prevent N+1 queries
- **Indexes**: Optimized database queries
- **Soft deletes**: Data retention

### **Frontend**
- **Asset compilation**: Optimized CSS/JS
- **Image optimization**: Responsive images
- **Lazy loading**: Performance improvement

### **Caching**
- **Route caching**: Production optimization
- **Config caching**: Configuration caching
- **View caching**: Template caching

---

*Tài liệu này được tạo tự động từ phân tích source code của Fashion Shop Laravel project.*
