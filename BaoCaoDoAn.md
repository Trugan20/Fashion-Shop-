# TRƯỜNG ĐẠI HỌC PHENIKAA
## KHOA CÔNG NGHỆ THÔNG TIN

---

# BÁO CÁO ĐỒ ÁN CƠ SỞ

**Team ID:** Nhóm 02

**Project Name:** Thiết kế xây dựng và lập trình cho phần mềm quản lý trong lĩnh vực thời trang trên nền web

---

## Danh sách thành viên

| STT | Họ và Tên | MSSV | Email |
|-----|-----------|------|-------|
| 1 | Lữ Trung Anh | 23010339 | 23010339@st.phenikaa-uni.edu.vn |
| 2 | Phạm Gia Bách | 23010661 | 23010661@st.phenikaa-uni.edu.vn |
| 3 | Bùi Quang Đức | 23010353 | 23010353@st.phenikaa-uni.edu.vn |
| 4 | Dương Thiện Hùng | 23010601 | 23010601@st.phenikaa-uni.edu.vn |

**Giảng viên hướng dẫn:** [Tên giảng viên]

**Ngày:** Tháng 01/2026

---

# MỤC LỤC

1. [Giới thiệu](#1-giới-thiệu)
   - 1.1 [Đặt vấn đề](#11-đặt-vấn-đề)
   - 1.2 [Các giải pháp đã có](#12-các-giải-pháp-đã-có)
   - 1.3 [Giải pháp đề xuất](#13-giải-pháp-đề-xuất)
2. [Thiết kế và triển khai](#2-thiết-kế-và-triển-khai)
   - 2.1 [Các yêu cầu chức năng](#21-các-yêu-cầu-chức-năng)
   - 2.2 [Các yêu cầu phi chức năng](#22-các-yêu-cầu-phi-chức-năng)
   - 2.3 [Các ràng buộc](#23-các-ràng-buộc)
   - 2.4 [Các ràng buộc về triển khai](#24-các-ràng-buộc-về-triển-khai)
   - 2.5 [Mô hình hệ thống / Thiết kế giải pháp](#25-mô-hình-hệ-thống--thiết-kế-giải-pháp)
3. [Một số thành phần khác của đồ án](#3-một-số-thành-phần-khác-của-đồ-án)
4. [Kết luận](#4-kết-luận)
5. [Tài liệu tham khảo](#5-tài-liệu-tham-khảo)

---

# 1. Giới thiệu

## 1.1 Đặt vấn đề

Trong bối cảnh thương mại điện tử phát triển mạnh mẽ tại Việt Nam, ngành thời trang là một trong những lĩnh vực có tốc độ tăng trưởng cao nhất. Theo báo cáo của VECOM, doanh thu thương mại điện tử Việt Nam đạt hơn 20 tỷ USD vào năm 2025, trong đó thời trang chiếm tỷ trọng đáng kể.

**Các vấn đề cần giải quyết:**

1. **Quản lý sản phẩm phức tạp**: Sản phẩm thời trang có nhiều biến thể (màu sắc, kích thước), đòi hỏi hệ thống quản lý linh hoạt
2. **Trải nghiệm người dùng**: Khách hàng cần giao diện trực quan, dễ tìm kiếm và so sánh sản phẩm
3. **Quản lý đơn hàng**: Theo dõi trạng thái đơn hàng, tồn kho real-time
4. **Đa kênh thanh toán**: Tích hợp nhiều phương thức thanh toán phổ biến tại Việt Nam
5. **Tương tác khách hàng**: Hệ thống đánh giá, wishlist để tăng engagement

## 1.2 Các giải pháp đã có

### 1.2.1 Các nền tảng thương mại điện tử lớn

| Nền tảng | Ưu điểm | Hạn chế |
|----------|---------|---------|
| **Shopee/Lazada** | Lượng traffic lớn, logistics có sẵn | Phí hoa hồng cao (5-15%), khó xây dựng thương hiệu riêng |
| **Haravan/Sapo** | Giải pháp SaaS dễ sử dụng | Chi phí thuê hàng tháng, giới hạn tùy chỉnh |
| **WooCommerce** | Mã nguồn mở, nhiều plugin | Bảo mật phụ thuộc plugin, hiệu năng kém khi scale |

### 1.2.2 Hạn chế chung của các giải pháp hiện có

- **Chi phí vận hành cao**: Phí dịch vụ, phí giao dịch tích lũy theo thời gian
- **Phụ thuộc bên thứ ba**: Không kiểm soát được dữ liệu khách hàng
- **Khó tùy chỉnh**: Các tính năng đặc thù cho thời trang khó triển khai
- **Không build được thương hiệu**: Khách hàng nhớ đến sàn TMĐT hơn là shop

## 1.3 Giải pháp đề xuất

Nhóm đề xuất xây dựng **Fashion Shop** - một hệ thống website bán hàng thời trang hoàn chỉnh với các đặc điểm:

### Tổng quan giải pháp

**Hình 1.1: Kiến trúc tổng quan hệ thống Fashion Shop**

[Chèn hình ảnh Kiến trúc hệ thống tại đây]

```
┌─────────────────────────────────────────────────────────────┐
│                    FASHION SHOP SYSTEM                       │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────┐  │
│  │   Frontend  │  │   Backend   │  │     Database        │  │
│  │  TailwindCSS│  │  Laravel 12 │  │       MySQL         │  │
│  │  Alpine.js  │  │  Sanctum    │  │                     │  │
│  │  Blade      │  │  Spatie     │  │                     │  │
│  └─────────────┘  └─────────────┘  └─────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

### Điểm nổi bật của giải pháp

1. **Kiến trúc MVC chuẩn**: Laravel 12 với cấu trúc rõ ràng, dễ bảo trì
2. **Quản lý biến thể sản phẩm**: Hỗ trợ màu sắc, kích thước cho từng sản phẩm
3. **Hệ thống phân quyền**: Spatie Permission cho role-based access control
4. **API RESTful**: Laravel Sanctum cho xác thực API, mở rộng mobile app
5. **Thanh toán VNPay**: Tích hợp cổng thanh toán phổ biến nhất Việt Nam

---

# 2. Thiết kế và triển khai

## 2.1 Các yêu cầu chức năng

### 2.1.1 Chức năng cho Khách hàng (Customer)

**Bảng 2.5: Danh sách chức năng cho khách hàng**

| ID | Chức năng | Mô tả |
|----|-----------|-------|
| F01 | Đăng ký/Đăng nhập | Tạo tài khoản, xác thực email, đặt lại mật khẩu |
| F02 | Duyệt sản phẩm | Xem danh sách, chi tiết, tìm kiếm nâng cao |
| F03 | Giỏ hàng | Thêm/xóa/sửa số lượng sản phẩm |
| F04 | Đặt hàng | Chọn địa chỉ, mã giảm giá, thanh toán |
| F05 | Quản lý đơn hàng | Xem lịch sử, chi tiết, hủy đơn |
| F06 | Wishlist | Lưu sản phẩm yêu thích |
| F07 | Đánh giá sản phẩm | Viết review với hình ảnh (sau khi mua) |
| F08 | Quản lý profile | Cập nhật thông tin, địa chỉ giao hàng |
| F09 | Xem blog | Đọc bài viết về thời trang |

### 2.1.2 Chức năng cho Quản trị viên (Admin)

**Bảng 2.6: Danh sách chức năng cho quản trị viên**

| ID | Chức năng | Mô tả |
|----|-----------|-------|
| A01 | Dashboard | Thống kê tổng quan, doanh thu, đơn hàng |
| A02 | Quản lý sản phẩm | CRUD sản phẩm, variants, hình ảnh |
| A03 | Quản lý danh mục | CRUD danh mục, phân cấp |
| A04 | Quản lý thương hiệu | CRUD thương hiệu |
| A05 | Quản lý đơn hàng | Xem, cập nhật trạng thái |
| A06 | Quản lý người dùng | Danh sách, phân quyền, khóa/mở tài khoản |
| A07 | Quản lý mã giảm giá | CRUD coupon |
| A08 | Quản lý đánh giá | Duyệt/từ chối review |
| A09 | Quản lý bài viết | CRUD blog, upload hình ảnh |
| A10 | Báo cáo | Export CSV, thống kê doanh thu |

## 2.2 Các yêu cầu phi chức năng

**Bảng 2.7: Danh sách yêu cầu phi chức năng**

| ID | Yêu cầu | Mô tả | Mức độ |
|----|---------|-------|--------|
| NF01 | Hiệu năng | Thời gian phản hồi < 2s cho 95% requests | Cao |
| NF02 | Khả năng mở rộng | Hỗ trợ 1000+ concurrent users | Trung bình |
| NF03 | Bảo mật | HTTPS, CSRF protection, SQL injection prevention | Cao |
| NF04 | Khả dụng | Uptime 99% | Cao |
| NF05 | Tương thích | Responsive trên desktop, tablet, mobile | Cao |
| NF06 | Bảo trì | Code clean, có documentation | Trung bình |

## 2.3 Các ràng buộc

### 2.3.1 Ràng buộc kỹ thuật

- **PHP >= 8.2**: Yêu cầu của Laravel 12
- **MySQL >= 5.7**: Database engine
- **Node.js >= 16**: Build frontend assets
- **Composer**: Package manager cho PHP
- **Git**: Version control

### 2.3.2 Ràng buộc nghiệp vụ

- Sản phẩm phải có ít nhất 1 hình ảnh
- Đơn hàng tối thiểu 1 sản phẩm
- Mã giảm giá có thời hạn sử dụng và giới hạn số lần dùng
- User chỉ được đánh giá sản phẩm đã mua

## 2.4 Các ràng buộc về triển khai

### 2.4.1 Các ràng buộc kinh tế

**Bảng 2.8: Ước tính chi phí triển khai**

| Hạng mục | Chi phí ước tính | Ghi chú |
|----------|------------------|---------|
| Hosting XAMPP (dev) | 0 VNĐ | Local development |
| Domain (.com) | 300,000 VNĐ/năm | Optional |
| VPS (production) | 200,000 VNĐ/tháng | Minimum specs |
| SSL Certificate | 0 VNĐ | Let's Encrypt |
| **Tổng (năm đầu)** | **2,700,000 VNĐ** | Nếu deploy production |

**Lợi ích kinh tế:**
- Không mất phí hoa hồng như sàn TMĐT (tiết kiệm 5-15% doanh thu)
- Sở hữu toàn bộ dữ liệu khách hàng
- Không phụ thuộc third-party

### 2.4.2 Các ràng buộc về đạo đức

1. **Bảo mật thông tin cá nhân**: 
   - Password được hash bằng bcrypt
   - Dữ liệu nhạy cảm không lưu plain text
   - Tuân thủ nguyên tắc data minimization

2. **Quyền riêng tư khách hàng**:
   - Không chia sẻ thông tin với bên thứ ba
   - Cho phép user xóa tài khoản và dữ liệu

3. **Trung thực trong kinh doanh**:
   - Hiển thị đúng giá sản phẩm
   - Không fake reviews

## 2.5 Mô hình hệ thống / Thiết kế giải pháp

### 2.5.1 Các kịch bản của hệ thống (Use-cases)

#### Kịch bản 1: Đăng ký tài khoản

```
Actor: Khách (Guest)
Mục tiêu: Tạo tài khoản mới để mua hàng

Luồng chính:
1. Khách truy cập trang đăng ký
2. Nhập thông tin: họ tên, email, mật khẩu, xác nhận mật khẩu
3. Hệ thống xác thực thông tin đầu vào
4. Hệ thống kiểm tra email chưa tồn tại
5. Tạo tài khoản mới trong database
6. Gửi email xác nhận đến địa chỉ email đăng ký
7. Hiển thị thông báo thành công, yêu cầu xác thực email

Luồng thay thế:
- 3a. Thông tin không hợp lệ: Hiển thị lỗi validation
- 4a. Email đã tồn tại: Thông báo "Email đã được sử dụng"

Điều kiện tiên quyết:
- Người dùng chưa có tài khoản
- Email chưa được đăng ký trong hệ thống
```

#### Kịch bản 2: Đăng nhập

```
Actor: Người dùng (Guest)
Mục tiêu: Truy cập vào tài khoản đã đăng ký

Luồng chính:
1. Người dùng truy cập trang đăng nhập
2. Nhập email và mật khẩu
3. Hệ thống xác thực thông tin đăng nhập
4. Tạo session và lưu thông tin người dùng
5. Chuyển hướng đến trang chủ hoặc trang trước đó

Luồng thay thế:
- 3a. Email/mật khẩu sai: Hiển thị "Thông tin đăng nhập không chính xác"
- 3b. Tài khoản chưa xác thực email: Yêu cầu xác thực trước
- 3c. Tài khoản bị khóa: Thông báo liên hệ admin

Điều kiện tiên quyết:
- Người dùng đã có tài khoản
- Tài khoản đã xác thực email
```

#### Kịch bản 3: Khách hàng mua hàng

```
Actor: Khách hàng (Guest hoặc User đã đăng nhập)
Mục tiêu: Đặt mua sản phẩm thời trang

Luồng chính:
1. Khách hàng truy cập trang chủ
2. Duyệt danh mục hoặc tìm kiếm sản phẩm
3. Xem chi tiết sản phẩm, chọn màu sắc/kích thước
4. Thêm vào giỏ hàng
5. Vào giỏ hàng, kiểm tra và cập nhật số lượng
6. Tiến hành checkout
7. Nhập địa chỉ giao hàng (hoặc chọn địa chỉ đã lưu)
8. Áp dụng mã giảm giá (nếu có)
9. Chọn phương thức thanh toán (COD/VNPay)
10. Xác nhận đặt hàng
11. Hệ thống tạo đơn hàng, gửi email xác nhận

Luồng thay thế:
- 6a. Nếu chưa đăng nhập: Yêu cầu đăng nhập hoặc checkout as guest
- 9a. Nếu chọn VNPay: Chuyển đến trang thanh toán VNPay
```

#### Kịch bản 4: Admin quản lý sản phẩm

```
Actor: Admin
Mục tiêu: Thêm sản phẩm mới vào hệ thống

Luồng chính:
1. Admin đăng nhập
2. Truy cập Admin Panel > Sản phẩm
3. Click "Thêm sản phẩm mới"
4. Nhập thông tin: tên, mô tả, giá, danh mục, thương hiệu
5. Upload hình ảnh sản phẩm
6. Thêm các biến thể (màu sắc, kích thước, số lượng tồn)
7. Click "Lưu"
8. Hệ thống tự động tạo SKU, lưu sản phẩm

Điều kiện tiên quyết:
- Admin đã đăng nhập với role "admin"
- Danh mục và thương hiệu đã tồn tại
```

#### Kịch bản 5: Quản lý giỏ hàng

```
Actor: Khách hàng (Guest hoặc User)
Mục tiêu: Quản lý các sản phẩm trong giỏ hàng

Luồng chính:
1. Khách hàng xem chi tiết sản phẩm
2. Chọn màu sắc và kích thước
3. Nhập số lượng muốn mua
4. Click "Thêm vào giỏ hàng"
5. Hệ thống thêm sản phẩm vào giỏ, cập nhật số lượng
6. Hiển thị thông báo thành công

Luồng thay thế:
- 4a. Sản phẩm đã có trong giỏ: Cập nhật số lượng thay vì thêm mới
- 4b. Hết hàng: Thông báo không thể thêm vào giỏ
- Xóa sản phẩm: Click icon xóa, xác nhận, xóa khỏi giỏ
- Cập nhật số lượng: Thay đổi số lượng, tự động tính lại tổng tiền

Điều kiện tiên quyết:
- Sản phẩm còn hàng trong kho
- Đã chọn đầy đủ biến thể (màu, size)
```

#### Kịch bản 6: Đánh giá sản phẩm

```
Actor: Khách hàng (User đã mua hàng)
Mục tiêu: Viết đánh giá cho sản phẩm đã mua

Luồng chính:
1. Khách hàng đăng nhập
2. Truy cập trang chi tiết sản phẩm đã mua
3. Click "Viết đánh giá"
4. Chọn số sao (1-5)
5. Nhập nội dung đánh giá
6. Upload hình ảnh (tùy chọn)
7. Click "Gửi đánh giá"
8. Hệ thống lưu đánh giá (trạng thái chờ duyệt)
9. Admin duyệt, đánh giá hiển thị công khai

Luồng thay thế:
- 3a. Chưa mua sản phẩm: Thông báo không thể đánh giá
- 3b. Đã đánh giá rồi: Cho phép sửa đánh giá cũ
- 9a. Admin từ chối: Đánh giá không hiển thị

Điều kiện tiên quyết:
- Đã đăng nhập
- Đã mua sản phẩm và đơn hàng đã hoàn thành
```

#### Kịch bản 7: Quản lý Wishlist

```
Actor: Khách hàng (User)
Mục tiêu: Lưu sản phẩm yêu thích để mua sau

Luồng chính:
1. Khách hàng đăng nhập
2. Xem chi tiết sản phẩm
3. Click icon "Yêu thích" (trái tim)
4. Hệ thống thêm vào danh sách Wishlist
5. Hiển thị thông báo "Đã thêm vào yêu thích"

Luồng thay thế:
- 3a. Sản phẩm đã trong Wishlist: Xóa khỏi Wishlist
- Xem Wishlist: Truy cập trang Wishlist, xem danh sách
- Thêm vào giỏ từ Wishlist: Click "Thêm vào giỏ" từ trang Wishlist

Điều kiện tiên quyết:
- Đã đăng nhập
```

#### Kịch bản 8: Admin quản lý đơn hàng

```
Actor: Admin
Mục tiêu: Xem và cập nhật trạng thái đơn hàng

Luồng chính:
1. Admin đăng nhập
2. Truy cập Admin Panel > Đơn hàng
3. Xem danh sách đơn hàng (có thể lọc theo trạng thái)
4. Click vào đơn hàng để xem chi tiết
5. Cập nhật trạng thái: Pending → Processing → Shipping → Delivered
6. Hệ thống gửi email thông báo cho khách hàng
7. Lưu lịch sử thay đổi trạng thái

Luồng thay thế:
- 5a. Hủy đơn hàng: Chọn "Cancelled", nhập lý do
- 5b. Hoàn tiền: Nếu đã thanh toán VNPay, xử lý hoàn tiền
- Xuất báo cáo: Export danh sách đơn hàng ra CSV

Điều kiện tiên quyết:
- Admin đã đăng nhập với role "admin"
```

### 2.5.2 Mô hình Use-case

**Hình 2.1: Sơ đồ Use-case tổng quan hệ thống Fashion Shop**

[Chèn hình ảnh Use-case Diagram tại đây]

#### Bảng đặc tả Use-case

**Hình 2.2: Sơ đồ Use-case UC01 - Đăng ký tài khoản**

[Chèn hình ảnh Use-case Diagram - Đăng ký tại đây]

**Bảng 2.1: Đặc tả Use-case UC01 - Đăng ký tài khoản**

| Thành phần | Mô tả |
|------------|-------|
| Use-case ID | UC01 |
| Tên Use-case | Đăng ký tài khoản |
| Actor | Khách (Guest) |
| Mô tả | Người dùng tạo tài khoản mới để mua hàng |
| Điều kiện tiên quyết | Người dùng chưa có tài khoản |
| Luồng chính | 1. Người dùng chọn "Đăng ký"<br>2. Nhập thông tin: tên, email, mật khẩu<br>3. Hệ thống xác thực thông tin<br>4. Tạo tài khoản thành công |
| Luồng thay thế | 3a. Email đã tồn tại: Thông báo lỗi |
| Điều kiện sau | Tài khoản được tạo, chờ xác thực email |

**Hình 2.3: Sơ đồ Use-case UC02 - Đặt hàng**

[Chèn hình ảnh Use-case Diagram - Đặt hàng tại đây]

**Bảng 2.2: Đặc tả Use-case UC02 - Đặt hàng**

| Thành phần | Mô tả |
|------------|-------|
| Use-case ID | UC02 |
| Tên Use-case | Đặt hàng |
| Actor | Khách hàng (User) |
| Mô tả | Khách hàng thực hiện đặt mua sản phẩm |
| Điều kiện tiên quyết | Giỏ hàng có ít nhất 1 sản phẩm |
| Luồng chính | 1. Chọn "Thanh toán"<br>2. Chọn/nhập địa chỉ giao hàng<br>3. Áp dụng mã giảm giá (nếu có)<br>4. Chọn phương thức thanh toán<br>5. Xác nhận đặt hàng<br>6. Hệ thống tạo đơn hàng |
| Luồng thay thế | 4a. Chọn VNPay: Chuyển đến cổng thanh toán |
| Điều kiện sau | Đơn hàng được tạo, email xác nhận được gửi |

**Hình 2.4: Sơ đồ Use-case UC03 - Quản lý sản phẩm**

[Chèn hình ảnh Use-case Diagram - Quản lý sản phẩm tại đây]

**Bảng 2.3: Đặc tả Use-case UC03 - Quản lý sản phẩm (Admin)**

| Thành phần | Mô tả |
|------------|-------|
| Use-case ID | UC03 |
| Tên Use-case | Quản lý sản phẩm |
| Actor | Quản trị viên (Admin) |
| Mô tả | Admin thêm/sửa/xóa sản phẩm trong hệ thống |
| Điều kiện tiên quyết | Admin đã đăng nhập |
| Luồng chính | 1. Truy cập trang quản lý sản phẩm<br>2. Chọn thao tác (Thêm/Sửa/Xóa)<br>3. Nhập thông tin sản phẩm<br>4. Upload hình ảnh<br>5. Thêm biến thể (màu, size)<br>6. Lưu sản phẩm |
| Luồng thay thế | 6a. Thông tin không hợp lệ: Hiển thị lỗi |
| Điều kiện sau | Sản phẩm được cập nhật trong database |

**Hình 2.5: Sơ đồ Use-case UC04 - Quản lý đơn hàng**

[Chèn hình ảnh Use-case Diagram - Quản lý đơn hàng tại đây]

**Bảng 2.4: Đặc tả Use-case UC04 - Quản lý đơn hàng (Admin)**

| Thành phần | Mô tả |
|------------|-------|
| Use-case ID | UC04 |
| Tên Use-case | Quản lý đơn hàng |
| Actor | Quản trị viên (Admin) |
| Mô tả | Admin xem và cập nhật trạng thái đơn hàng |
| Điều kiện tiên quyết | Admin đã đăng nhập |
| Luồng chính | 1. Truy cập danh sách đơn hàng<br>2. Lọc/tìm kiếm đơn hàng<br>3. Xem chi tiết đơn hàng<br>4. Cập nhật trạng thái |
| Điều kiện sau | Trạng thái đơn hàng được cập nhật |

### 2.5.3 Mô hình lớp và đối tượng

#### Database Schema (ERD)

**Hình 2.18: Sơ đồ quan hệ thực thể (ERD) của hệ thống**

[Chèn hình ảnh ERD Diagram tại đây]

```
┌────────────────┐       ┌────────────────┐       ┌────────────────┐
│     users      │       │   categories   │       │    brands      │
├────────────────┤       ├────────────────┤       ├────────────────┤
│ id             │       │ id             │       │ id             │
│ name           │       │ name           │       │ name           │
│ email          │       │ slug           │       │ slug           │
│ password       │       │ parent_id      │       │ logo           │
│ phone          │       │ image          │       │ description    │
│ avatar         │       └───────┬────────┘       └───────┬────────┘
│ is_active      │               │                        │
└───────┬────────┘               │                        │
        │                        │                        │
        │       ┌────────────────┴────────────────────────┘
        │       │
        │       ▼
        │  ┌────────────────┐
        │  │    products    │
        │  ├────────────────┤
        │  │ id             │
        │  │ name           │
        │  │ slug           │──────────┐
        │  │ description    │          │
        │  │ price          │          │
        │  │ category_id    │          │
        │  │ brand_id       │          │
        │  └───────┬────────┘          │
        │          │                   │
        │          ▼                   │
        │  ┌────────────────┐          │
        │  │product_variants│          │
        │  ├────────────────┤          │
        │  │ id             │          │
        │  │ product_id     │          │
        │  │ color          │          │
        │  │ size           │          │
        │  │ sku            │          │
        │  │ stock          │          │
        │  │ price          │          │
        │  └────────────────┘          │
        │                              │
        ▼                              ▼
┌────────────────┐              ┌────────────────┐
│    orders      │              │    reviews     │
├────────────────┤              ├────────────────┤
│ id             │              │ id             │
│ user_id        │              │ user_id        │
│ order_number   │              │ product_id     │
│ total          │              │ rating         │
│ status         │              │ comment        │
│ payment_method │              │ is_approved    │
│ payment_status │              └────────────────┘
└───────┬────────┘
        │
        ▼
┌────────────────┐
│  order_items   │
├────────────────┤
│ id             │
│ order_id       │
│ product_id     │
│ variant_id     │
│ quantity       │
│ price          │
└────────────────┘
```

#### Class Diagram (Laravel Models)

**Bảng 2.9: Danh sách các Model chính trong hệ thống**

| Model | Relationships | Mô tả |
|-------|--------------|-------|
| `User` | hasMany(Order, Address, Review, Wishlist) | Người dùng |
| `Product` | belongsTo(Category, Brand), hasMany(Variant, Review) | Sản phẩm |
| `ProductVariant` | belongsTo(Product) | Biến thể sản phẩm |
| `Category` | hasMany(Product), belongsTo(parent) | Danh mục |
| `Brand` | hasMany(Product) | Thương hiệu |
| `Order` | belongsTo(User), hasMany(OrderItem) | Đơn hàng |
| `OrderItem` | belongsTo(Order, Product, Variant) | Chi tiết đơn |
| `Cart` | belongsTo(User), hasMany(CartItem) | Giỏ hàng |
| `CartItem` | belongsTo(Cart, Product, Variant) | Chi tiết giỏ |
| `Address` | belongsTo(User) | Địa chỉ |
| `Review` | belongsTo(User, Product), hasMany(ReviewImage) | Đánh giá |
| `Wishlist` | belongsTo(User, Product) | Yêu thích |
| `Coupon` | hasMany(CouponUser) | Mã giảm giá |
| `Blog` | - | Bài viết |
| `Tag` | belongsToMany(Product) | Tag sản phẩm |

### 2.5.4 Các biểu đồ tuần tự

#### Biểu đồ tuần tự: Đăng nhập

**Hình 2.6: Biểu đồ tuần tự - Quy trình đăng nhập hệ thống**

[Chèn hình ảnh Sequence Diagram - Login tại đây]

Mô tả: Biểu đồ mô tả luồng xử lý khi người dùng thực hiện đăng nhập, bao gồm xác thực thông tin và tạo session.

#### Biểu đồ tuần tự: Đặt hàng

**Hình 2.7: Biểu đồ tuần tự - Quy trình đặt hàng**

[Chèn hình ảnh Sequence Diagram - Checkout tại đây]

Mô tả: Biểu đồ mô tả luồng xử lý khi khách hàng thực hiện đặt hàng, từ giỏ hàng đến thanh toán và tạo đơn hàng.

#### Biểu đồ tuần tự: Thanh toán VNPay

**Hình 2.8: Biểu đồ tuần tự - Quy trình thanh toán VNPay**

[Chèn hình ảnh Sequence Diagram - VNPay Payment tại đây]

Mô tả: Biểu đồ mô tả luồng tích hợp thanh toán với cổng VNPay, bao gồm redirect và callback xử lý kết quả.

#### Biểu đồ tuần tự: Quản lý sản phẩm (Admin)

**Hình 2.9: Biểu đồ tuần tự - Quy trình thêm sản phẩm mới**

[Chèn hình ảnh Sequence Diagram - Add Product tại đây]

Mô tả: Biểu đồ mô tả luồng xử lý khi Admin thêm sản phẩm mới vào hệ thống, bao gồm upload hình ảnh và tạo biến thể.

### 2.5.5 Các màn hình giao diện người dùng

#### Giao diện khách hàng

**Hình 2.10: Giao diện trang chủ**

[Chèn hình ảnh Screenshot - Trang chủ tại đây]

Mô tả: Trang chủ hiển thị hero banner, danh mục sản phẩm, sản phẩm nổi bật và sản phẩm mới nhất.

**Hình 2.11: Giao diện danh sách sản phẩm**

[Chèn hình ảnh Screenshot - Danh sách sản phẩm tại đây]

Mô tả: Trang danh sách sản phẩm với bộ lọc theo danh mục, thương hiệu, giá và sắp xếp.

**Hình 2.12: Giao diện chi tiết sản phẩm**

[Chèn hình ảnh Screenshot - Chi tiết sản phẩm tại đây]

Mô tả: Trang chi tiết sản phẩm với gallery hình ảnh, thông tin, lựa chọn biến thể và đánh giá.

**Hình 2.13: Giao diện giỏ hàng**

[Chèn hình ảnh Screenshot - Giỏ hàng tại đây]

Mô tả: Trang giỏ hàng hiển thị danh sách sản phẩm, điều chỉnh số lượng và tổng tiền.

**Hình 2.14: Giao diện thanh toán**

[Chèn hình ảnh Screenshot - Thanh toán tại đây]

Mô tả: Trang checkout với form địa chỉ, mã giảm giá và phương thức thanh toán.

#### Giao diện quản trị (Admin)

**Hình 2.15: Giao diện Dashboard Admin**

[Chèn hình ảnh Screenshot - Admin Dashboard tại đây]

Mô tả: Dashboard thống kê tổng quan với doanh thu, đơn hàng mới và biểu đồ.

**Hình 2.16: Giao diện quản lý sản phẩm**

[Chèn hình ảnh Screenshot - Quản lý sản phẩm tại đây]

Mô tả: Trang quản lý sản phẩm với danh sách, tìm kiếm và các thao tác CRUD.

**Hình 2.17: Giao diện quản lý đơn hàng**

[Chèn hình ảnh Screenshot - Quản lý đơn hàng tại đây]

Mô tả: Trang quản lý đơn hàng với danh sách, lọc theo trạng thái và cập nhật.

---


# 3. Một số thành phần khác của đồ án

## 3.1 Kế hoạch dự án

### Phân công công việc

**Bảng 3.1: Phân công công việc theo chức năng**

| Thành viên | MSSV | Chức năng phụ trách |
|------------|------|---------------------|
| **Lữ Trung Anh** | 23010339 | Database, Authentication, Permission, API |
| **Phạm Gia Bách** | 23010661 | Product, Category, Brand, Tags |
| **Bùi Quang Đức** | 23010353 | Cart, Checkout, Order, VNPay, Coupon |
| **Dương Thiện Hùng** | 23010601 | Review, Wishlist, Blog, Admin Dashboard |

### Gantt Chart

**Hình 3.1: Biểu đồ Gantt - Kế hoạch dự án**

```
Tuần 1: Setup & Database
|████████████████████|

Tuần 2: Core Features (Product, Category, Brand)
          |████████████████████|

Tuần 3: Shopping Features (Cart, Checkout, Order)
                    |████████████████████|

Tuần 4: User Features & Admin (Review, Wishlist, Blog)
                              |████████████████████|

Tuần 5: Testing & Deployment
                                        |████████████████████|
```

### Timeline chi tiết

**Bảng 3.2: Timeline chi tiết theo tuần**

| Tuần | Nội dung chính | Deliverables |
|------|----------------|--------------|
| 1 | Setup dự án, Database design | Migrations, Seeders, Auth |
| 2 | Product management | CRUD Products, Categories, Brands |
| 3 | Shopping flow | Cart, Checkout, Orders, VNPay |
| 4 | User features & Admin | Profile, Review, Wishlist, Blog, Dashboard |
| 5 | Quality assurance | Testing, Bug fixes, Documentation |

## 3.2 Đảm bảo thực hiện đúng làm việc nhóm

### Công cụ sử dụng

- **Git/GitHub**: Version control, code review qua Pull Requests
- **Trello/Notion**: Task management, sprint planning
- **Discord/Zalo**: Communication daily
- **Google Meet**: Weekly standup meetings

### Quy trình làm việc

1. **Sprint Planning**: Đầu mỗi sprint, phân công task
2. **Daily Standup**: Báo cáo tiến độ qua Discord
3. **Code Review**: Mọi PR phải được ít nhất 1 thành viên review
4. **Sprint Review**: Cuối sprint, demo và retrospective

### Git Workflow

```
main ─────────────────────────────────────────→
       ↑                           ↑
       │                           │
develop ──────┬──────────┬────────────────────→
              │          │
feature/product ────────→
feature/cart ────────────────────→
```

## 3.3 Các vấn đề về đạo đức và làm việc chuyên nghiệp

### Đạo đức trong phát triển phần mềm

1. **Bảo mật dữ liệu người dùng**:
   - Mật khẩu được hash bằng bcrypt
   - Thông tin thanh toán không lưu trực tiếp
   - HTTPS cho production

2. **Code of Conduct**:
   - Không copy code không có license
   - Credit đầy đủ cho thư viện sử dụng
   - Tuân thủ quy định về open source

3. **Trung thực trong báo cáo**:
   - Không fake dữ liệu test
   - Báo cáo đúng tiến độ

### Làm việc chuyên nghiệp

- Đúng deadline
- Code clean, có comments
- Documentation đầy đủ
- Responsive với feedback

## 3.4 Tác động xã hội

### Tác động tích cực

1. **Hỗ trợ doanh nghiệp nhỏ**: Các shop thời trang có thể có website riêng với chi phí thấp
2. **Trải nghiệm mua sắm tốt hơn**: Khách hàng dễ dàng tìm kiếm, so sánh sản phẩm
3. **Thúc đẩy chuyển đổi số**: Góp phần vào sự phát triển TMĐT Việt Nam

### Tác động cần lưu ý

1. **Cạnh tranh với cửa hàng truyền thống**: Cần balance giữa online và offline
2. **Bảo vệ môi trường**: Khuyến khích sản phẩm bền vững

## 3.5 Kế hoạch cho kiến thức mới và chiến lược học tập

### Kiến thức đã học được

**Bảng 3.3: Đánh giá mức độ kiến thức trước và sau dự án**

| Công nghệ | Mức độ trước | Mức độ sau |
|-----------|--------------|------------|
| Laravel | Cơ bản | Nâng cao |
| TailwindCSS | Chưa biết | Thành thạo |
| MySQL | Cơ bản | Trung bình |
| Git | Cơ bản | Thành thạo |
| REST API | Chưa biết | Cơ bản |

### Chiến lược học tập

1. **Học qua thực hành**: Learning by doing với dự án thực tế
2. **Documentation**: Đọc official docs của Laravel, Tailwind
3. **Community**: Tham gia Laravel Vietnam, Stack Overflow
4. **Pair programming**: Học từ các thành viên khác trong nhóm

---

# 4. Kết luận

Sau quá trình nghiên cứu, thiết kế và triển khai trong vòng 5 tuần, nhóm đã hoàn thành xây dựng hệ thống Fashion Shop - một website bán hàng thời trang hoàn chỉnh trên nền tảng Laravel 12. Dự án đã đáp ứng đầy đủ các mục tiêu đề ra ban đầu, bao gồm phát triển hệ thống quản lý sản phẩm với biến thể màu sắc và kích thước, xây dựng luồng mua sắm từ giỏ hàng đến thanh toán, tích hợp cổng thanh toán VNPay và phát triển bảng điều khiển quản trị với đầy đủ chức năng báo cáo thống kê.

Về mặt kỹ thuật, hệ thống được xây dựng với 35 Controllers, 18 Models, 33 Migrations và hơn 80 Routes, đảm bảo kiến trúc MVC rõ ràng và dễ bảo trì. Nhóm đã áp dụng các best practices trong phát triển phần mềm như sử dụng Git workflow với code review qua Pull Request, phân quyền người dùng với Spatie Permission, xử lý hình ảnh qua Media Library và xây dựng API RESTful với Laravel Sanctum để hỗ trợ mở rộng sang ứng dụng mobile trong tương lai.

Về mặt chức năng, hệ thống cung cấp đầy đủ các tính năng cho khách hàng bao gồm đăng ký, đăng nhập với xác thực email, duyệt và tìm kiếm sản phẩm, quản lý giỏ hàng, đặt hàng với nhiều phương thức thanh toán, theo dõi đơn hàng, viết đánh giá sản phẩm và lưu danh sách yêu thích. Đối với quản trị viên, hệ thống cung cấp dashboard trực quan với biểu đồ thống kê doanh thu, quản lý sản phẩm, danh mục, thương hiệu, đơn hàng, người dùng, mã giảm giá, đánh giá và bài viết blog.

Trong quá trình thực hiện, nhóm nhận thấy một số hạn chế cần khắc phục như chưa có unit test coverage cao, chưa tối ưu SEO đầy đủ và chưa hỗ trợ đa ngôn ngữ. Đây là những điểm cần cải thiện trong các phiên bản tiếp theo. Về hướng phát triển, nhóm đề xuất xây dựng ứng dụng mobile sử dụng API có sẵn, tích hợp AI để gợi ý sản phẩm dựa trên lịch sử mua hàng, thêm chatbot hỗ trợ khách hàng và mở rộng thành mô hình marketplace cho phép nhiều người bán.

Tổng kết lại, dự án Fashion Shop đã đạt được mục tiêu đề ra, xây dựng thành công một hệ thống e-commerce hoàn chỉnh cho lĩnh vực thời trang. Hệ thống có kiến trúc rõ ràng theo mô hình MVC, giao diện responsive trên mọi thiết bị và đáp ứng được các yêu cầu cơ bản của một website bán hàng hiện đại. Quá trình thực hiện dự án đã giúp các thành viên trong nhóm nâng cao kỹ năng làm việc nhóm, tích lũy kinh nghiệm thực tế với Laravel framework và hiểu sâu hơn về quy trình phát triển phần mềm chuyên nghiệp.

---

# 5. Tài liệu tham khảo

[1] Laravel (2025) *Laravel Documentation - The PHP Framework for Web Artisans*. Available at: https://laravel.com/docs/12.x (Accessed: 15 January 2026).

[2] Tailwind Labs (2025) *Tailwind CSS - Rapidly build modern websites without ever leaving your HTML*. Available at: https://tailwindcss.com/docs (Accessed: 15 January 2026).

[3] Spatie (2025) *Laravel Permission - Associate users with roles and permissions*. Available at: https://spatie.be/docs/laravel-permission (Accessed: 16 January 2026).

[4] Spatie (2025) *Laravel Media Library - Associate files with Eloquent models*. Available at: https://spatie.be/docs/laravel-medialibrary (Accessed: 16 January 2026).

[5] Laravel (2025) *Laravel Sanctum - Featherweight authentication system for SPAs and simple APIs*. Available at: https://laravel.com/docs/12.x/sanctum (Accessed: 17 January 2026).

[6] VNPay (2025) *VNPay Payment Gateway Documentation*. Available at: https://sandbox.vnpayment.vn/apis/ (Accessed: 20 January 2026).

[7] Alpine.js (2025) *Alpine.js - Your new, lightweight JavaScript framework*. Available at: https://alpinejs.dev/ (Accessed: 15 January 2026).

[8] Oracle Corporation (2025) *MySQL 8.0 Reference Manual*. Available at: https://dev.mysql.com/doc/ (Accessed: 10 January 2026).

[9] The PHP Group (2025) *PHP Documentation*. Available at: https://www.php.net/docs.php (Accessed: 10 January 2026).

[10] Vite (2025) *Vite - Next Generation Frontend Tooling*. Available at: https://vitejs.dev/guide/ (Accessed: 15 January 2026).

---

*Báo cáo được hoàn thành vào tháng 01/2026*
*Fashion Shop - Website Bán Thời Trang Laravel*
