# SMB Shortlink — Hệ thống rút gọn URL

Ứng dụng web rút gọn URL được xây dựng bằng Laravel 13, hỗ trợ quản lý link, tạo mã QR, theo dõi lượt click và phân quyền người dùng theo vai trò.

---

## Demo giao diện

### Người dùng

| Trang chủ | Đăng nhập |
|---|---|
| ![Trang chủ](docs/screenshots/user/01-trang-chu.png) | ![Đăng nhập](docs/screenshots/user/02-dang-nhap.png) |

| Dashboard | Danh sách link |
|---|---|
| ![Dashboard](docs/screenshots/user/03-dashboard.png) | ![Danh sách link](docs/screenshots/user/04-danh-sach-link.png) |

| Tạo link mới | Chỉnh sửa link |
|---|---|
| ![Tạo link](docs/screenshots/user/05-tao-link.png) | ![Chỉnh sửa](docs/screenshots/user/08-chinh-sua-link.png) |

| Chi tiết link & thống kê | Mã QR |
|---|---|
| ![Chi tiết link](docs/screenshots/user/06-chi-tiet-link.png) | ![Mã QR](docs/screenshots/user/07-ma-qr.png) |

### Admin

| Dashboard Admin | Quản lý Link |
|---|---|
| ![Dashboard Admin](docs/screenshots/admin/01-dashboard-admin.png) | ![Quản lý link](docs/screenshots/admin/02-quan-ly-link.png) |

| Quản lý Người dùng | Cấp quyền User |
|---|---|
| ![Quản lý user](docs/screenshots/admin/04-quan-ly-user.png) | ![Cấp quyền](docs/screenshots/admin/05-cap-quyen-user.png) |

| Báo cáo thống kê | Chi tiết Link (Admin) |
|---|---|
| ![Báo cáo](docs/screenshots/admin/06-bao-cao.png) | ![Chi tiết link admin](docs/screenshots/admin/03-chi-tiet-link.png) |

---

## Công nghệ sử dụng

| Thành phần | Phiên bản / Công cụ |
|---|---|
| Backend | Laravel 13 (PHP 8.2+) |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Database | SQLite (mặc định) hoặc MySQL |
| QR Code | `simplesoftwareio/simple-qrcode` |
| Charts | Chart.js (CDN) |
| Build tool | Vite + Node.js |

---

## Yêu cầu môi trường

- PHP >= 8.2 (với các extension: `pdo_sqlite` hoặc `pdo_mysql`, `mbstring`, `openssl`, `gd`)
- Composer >= 2.x
- Node.js >= 20.19 (khuyến nghị 22.x)
- npm >= 10.x

---

## Hướng dẫn cài đặt

### 1. Clone hoặc giải nén dự án

```bash
git clone <repository-url> smb-shortlink
cd smb-shortlink
```

### 2. Cài đặt dependencies PHP

```bash
composer install
```

### 3. Cài đặt dependencies Node.js

```bash
npm install
```

### 4. Tạo file môi trường

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Cấu hình `.env`

Mở file `.env` và chỉnh các thông số sau:

```env
APP_NAME="SMB Shortlink"
APP_URL=http://127.0.0.1:8000

# MySQL, thay bằng:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=smb_shortlink
# DB_USERNAME=root
# DB_PASSWORD=
```

> **Lưu ý khi test từ điện thoại qua LAN:** Đổi `APP_URL` thành `http://<IPV4>:8000`
> (ví dụ: `http://192.168.1.157:8000`) rồi chạy server với `--host=0.0.0.0`.

### 6. Chạy migration và seed dữ liệu mẫu

```bash
php artisan migrate:fresh --seed
```

Lệnh này sẽ tự động tạo toàn bộ bảng và chèn dữ liệu mẫu ban đầu.

### 7. Build assets frontend

```bash
npm run build
```

### 8. Khởi động server

```bash
php artisan serve
```

Truy cập tại: **http://127.0.0.1:8000**

---

## Tài khoản mẫu để đăng nhập

| Vai trò | Email | Mật khẩu |
|---|---|---|
| **Admin** | admin@smb.com | 123456 |
| **User thường** | user@smb.com | 123456 |

---

## Tính năng chính

### Người dùng thường
- Đăng ký / Đăng nhập tài khoản
- **Tạo link rút gọn** với mã ngẫu nhiên 6 ký tự
- Thêm tên ghi chú và ngày hết hạn cho link
- Xem chi tiết link: số click, lịch sử click, biểu đồ thống kê
- **Tạo mã QR** tự động cho từng link (SVG, có thể tải về)
- Chỉnh sửa link (URL gốc, tên, ngày hết hạn)
- **Vô hiệu hóa / Kích hoạt** link *(nếu được Admin cấp quyền)*
- **Xóa** link *(nếu được Admin cấp quyền)*

### Admin
- Xem tổng quan toàn hệ thống (dashboard)
- Quản lý tất cả link: xem, bật/tắt, xóa
- Quản lý người dùng: xem, sửa tên/email
- **Cấp quyền đặc biệt** cho từng user *(bật/tắt theo cấu hình hệ thống)*
- Xem báo cáo: biểu đồ click theo ngày, top links, top users

---

## Hệ thống phân quyền

### Vai trò (Roles)

| Vai trò | Mô tả |
|---|---|
| `ADMIN` | Toàn quyền hệ thống, mặc định có mọi quyền đặc biệt |
| `USER` | Chỉ quản lý link của chính mình |

### Quyền đặc biệt (Permissions) — cấp cho từng User

| Quyền | Mô tả |
|---|---|
| `delete_links` | Cho phép user xóa link của chính họ |
| `toggle_links` | Cho phép user bật/tắt link của chính họ |

> Admin vào **Quản lý Người dùng → Chỉnh sửa** để cấp/thu hồi quyền cho từng user.

---

## Cấu hình hệ thống (`system_configs`)

Các cấu hình được lưu trong bảng `system_configs` của database. Không có giao diện — sửa trực tiếp trong DB.

| Key | Giá trị mặc định | Mô tả |
|---|---|---|
| `enable_special_permissions` | `false` | Bật/tắt chức năng cấp quyền đặc biệt trên giao diện admin |

**Ví dụ bật chức năng cấp quyền:**

```sql
UPDATE system_configs SET value = 'true' WHERE key = 'enable_special_permissions';
```

Giá trị hợp lệ: `true` / `false` / `1` / `0` / `yes` / `no`

---

## Cấu trúc cơ sở dữ liệu

| Bảng | Mô tả |
|---|---|
| `users` | Tài khoản người dùng |
| `roles` | Danh sách vai trò (ADMIN, USER) |
| `permissions` | Danh sách quyền đặc biệt |
| `user_permissions` | Phân quyền đặc biệt từng user |
| `short_links` | Các link rút gọn |
| `link_clicks` | Lịch sử click (IP, user agent, referer) |
| `system_configs` | Cấu hình hệ thống |

---

## Cấu trúc thư mục chính

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Dashboard, Link, User, Report
│   │   ├── DashboardController.php
│   │   ├── ShortLinkController.php
│   │   └── RedirectController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── ShortLink.php
│   ├── LinkClick.php
│   ├── Role.php
│   ├── Permission.php
│   └── SystemConfig.php
└── Providers/
    └── AppServiceProvider.php

database/
├── migrations/
└── seeders/
    ├── DatabaseSeeder.php
    ├── RoleSeeder.php
    ├── PermissionSeeder.php
    └── SystemConfigSeeder.php

resources/views/
├── layouts/
├── dashboard.blade.php
├── links/          # index, create, edit, show
├── admin/
│   ├── dashboard.blade.php
│   ├── links/      # index, show
│   ├── users/      # index, edit
│   └── reports/    # index
└── welcome.blade.php
```

---

## Các route chính

| Method | URL | Mô tả |
|---|---|---|
| GET | `/` | Trang landing page |
| GET | `/dashboard` | Dashboard người dùng |
| GET/POST | `/links` | Danh sách / Tạo link |
| GET/PATCH/DELETE | `/links/{link}` | Xem / Sửa / Xóa link |
| PATCH | `/links/{link}/toggle` | Bật/tắt link |
| GET | `/links/{link}/qr` | Ảnh QR (SVG) |
| GET | `/admin` | Dashboard admin |
| GET | `/admin/links` | Quản lý tất cả link |
| GET | `/admin/users` | Quản lý người dùng |
| PATCH | `/admin/users/{user}/permissions` | Cấp quyền cho user |
| GET | `/admin/reports` | Báo cáo thống kê |
| GET | `/{code}` | Redirect link rút gọn |

---

## Ghi chú

- Link rút gọn sau khi hết hạn (`expires_at`) sẽ không thể redirect, trả về thông báo hết hạn.
- Mỗi lần redirect sẽ ghi lại IP, User-Agent và Referer vào bảng `link_clicks`.
- `APP_URL` trong `.env` quyết định domain xuất hiện trong link rút gọn và mã QR. Cần đặt đúng địa chỉ trước khi tạo link.
