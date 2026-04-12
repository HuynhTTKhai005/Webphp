# Sincay Restaurant (Laravel)

Dự án website nhà hàng gồm frontend đặt món, đặt bàn và khu vực quản trị dành cho admin/nhân viên. Hệ thống được xây dựng theo mô hình MVC của Laravel, sử dụng MySQL phpmyadmin trong laragon để lưu trữ dữ liệu và giao diện blade, html, css, js.

## 1. Mô tả chức năng chính

### Frontend khách hàng

- Xem trang chủ, thực đơn, bài viết, thư viện ảnh, liên hệ.
- Tìm kiếm và lọc món ăn theo danh mục.
- Xem chi tiết sản phẩm.
- Thêm sản phẩm vào giỏ hàng và cập nhật số lượng.
- Áp dụng mã giảm giá khi đặt hàng.
- Đặt hàng và theo dõi lịch sử đơn hàng.
- Quản lý hồ sơ cá nhân và địa chỉ nhận hàng.
- Thêm sản phẩm vào danh sách yêu thích.
- Đặt bàn trực tuyến.
- Gửi đánh giá tại trang chủ.

### Admin / Nhân viên

- Xem dashboard thống kê doanh thu, đơn hàng, sản phẩm, khách hàng.
- Quản lý sản phẩm: thêm, sửa, xóa, cập nhật tồn kho, bật/tắt trạng thái hiển thị.
- Quản lý danh mục: thêm, sửa, xóa, bật/tắt hoạt động.
- Quản lý đơn hàng: xem danh sách, xem chi tiết, cập nhật trạng thái, theo dõi lịch sử trạng thái.
- Quản lý khách hàng: xem danh sách, chỉnh sửa thông tin, theo dõi lịch sử mua hàng.
- Quản lý mã giảm giá: thêm, sửa, xóa, bật/tắt hoạt động.
- Quản lý người dùng và phân quyền theo vai trò.
- Quản lý danh sách đặt bàn và xác nhận/hủy bàn.

## 2. Yêu cầu hệ thống

- PHP >= 8.1 (khuyến nghị 8.2)
- Composer >= 2
- MySQL hoặc MariaDB
- Node.js >= 18
- NPM

## 3. Cài đặt nhanh

```bash
composer install
npm install
```

## 4. Cấu hình môi trường

Tạo file `.env` từ mẫu:

```bash
cp .env.example .env
```

Nếu dùng Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Kiểm tra lại thông tin database trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=root
DB_PASSWORD=123456
```

Nếu cần gửi email, cấu hình thêm mail trong `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=sincaysystem@gmail.com
MAIL_PASSWORD=xzeohrsffevhggye
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=sincaysystem@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Tạo key ứng dụng:

```bash
php artisan key:generate
```

## 5. Khởi tạo database

Tạo database `restaurant` trong MySQL trước, sau đó chạy:

```bash
php artisan migrate
php artisan db:seed
```

Nếu cần làm mới toàn bộ dữ liệu:

```bash
php artisan migrate:fresh --seed
```

## 6. Chạy dự án

### Cách 1: Chạy tách 2 terminal

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

### Cách 2: Build assets production

```bash
npm run build
php artisan serve
```

Truy cập:

- Frontend: `http://127.0.0.1:8000`
- Admin: đăng nhập rồi vào `http://127.0.0.1:8000/dashboard`

## 7. Tài khoản mẫu (sau khi seed)

- Admin:
    - Email: `admin@example.com`
    - Mật khẩu: `123456`
- Nhân viên:
    - `staff1@example.com` / `123456`
    - `staff2@example.com` / `123456`

## 8. Cây thư mục dự án

### Controllers (app/Http/Controllers/)

```
app/Http/Controllers/
├── AboutController.php
├── AuthController.php
├── BlogController.php
├── CartController.php
├── CheckoutController.php
├── ContactController.php
├── Controller.php
├── GalleryController.php
├── HomeController.php
├── MenuController.php
├── ProfileController.php
├── ReservationController.php
├── WishlistController.php
└── Admin/
    ├── CategoriesController.php
    ├── CouponController.php
    ├── CustomersController.php
    ├── DashboardController.php
    ├── OrderController.php
    ├── ProductsController.php
    ├── ReservationsController.php
    └── UsersController.php
```

**Ghi chú:**

- Root controllers: Xử lý frontend khách hàng (Home, Menu, Cart, Profile, etc.).
- `Admin/`: Controllers cho dashboard quản trị (CRUD danh mục, sản phẩm, đơn hàng, khách hàng, đặt bàn).
- `Controller.php`: Base controller cha cho tất cả controllers khác.

### Blade Views (resources/views/)

```
resources/views/
├── dashboard.blade.php
├── reload.blade.php
├── welcome.blade.php
├── admin/
│   ├── app.blade.php
│   ├── categories_create.blade.php
│   ├── categories_edit.blade.php
│   ├── categories.blade.php
│   ├── coupon_create.blade.php
│   ├── coupon_edit.blade.php
│   ├── coupon.blade.php
│   ├── customers_create.blade.php
│   ├── customers_edit.blade.php
│   ├── customers.blade.php
│   ├── orders.blade.php
│   ├── products_create.blade.php
│   ├── products_edit.blade.php
│   ├── products_show.blade.php
│   ├── products.blade.php
│   ├── reservations.blade.php
│   ├── show.blade.php
│   ├── user_role_create.blade.php
│   ├── user_role_edit.blade.php
│   ├── users_create.blade.php
│   ├── users.blade.php
│   └── partials/
│       ├── dashboard_content.blade.php
│       ├── orders_table.blade.php
│       ├── reservations_stats.blade.php
│       └── reservations_table.blade.php
├── auth/
│   ├── forgot.blade.php
│   ├── login.blade.php
│   ├── register.blade.php
│   └── reset.blade.php
├── frontend/
│   ├── about.blade.php
│   ├── blog-detail.blade.php
│   ├── blog.blade.php
│   ├── cart.blade.php
│   ├── checkout.blade.php
│   ├── contact.blade.php
│   ├── gallery.blade.php
│   ├── menu.blade.php
│   ├── my_order_show.blade.php
│   ├── my_orders.blade.php
│   ├── notifications.blade.php
│   ├── product_detail.blade.php
│   ├── profile.blade.php
│   ├── vouchers.blade.php
│   ├── wishlist.blade.php
│   └── partials/
│       ├── cart_items.blade.php
│       ├── cart_summary.blade.php
│       └── menu_content.blade.php
├── layouts/
│   └── sincay.blade.php
└── partials/
    ├── footer.blade.php
    └── header.blade.php
```

**Ghi chú:**

- `admin/`: Giao diện dashboard và quản lý (sản phẩm, đơn hàng, khách hàng, đặt bàn).
- `auth/`: Trang đăng nhập, đăng ký, quên mật khẩu.
- `frontend/`: Giao diện khách hàng (menu, giỏ hàng, profile, đơn hàng).
- `layouts/`: Layout chính `sincay.blade.php`.
- `partials/`: Các component dùng chung (header, footer). Mỗi thư mục con cũng có partials riêng.

### Toàn bộ dự án (tóm tắt)

```
src/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Services/
│   ├── Contracts/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── assets/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 9. Mô tả các thư mục chính

- `app/`
  Chứa toàn bộ code nghiệp vụ chính của hệ thống.

- `app/Http/Controllers/`
  Chi tiết cây thư mục ở mục 8.

- `resources/views/`
  Chi tiết cây thư mục ở mục 8.

- `app/Models/`
  Chứa các model Eloquent như `User`, `Product`, `Order`, `OrderItem`, `Coupon`, `Reservation`, `Wishlist`.

- `app/Services/`
  Chứa service xử lý nghiệp vụ dùng chung, ví dụ `InventoryService` để quản lý nhập/xuất tồn kho.

- `app/Contracts/`
  Chứa interface hoặc contract dùng cho service/class nghiệp vụ.

- `app/Providers/`
  Chứa các provider cấu hình dữ liệu dùng chung cho toàn hệ thống.

- `config/`
  Chứa các file cấu hình của Laravel như app, database, mail, session.

- `database/migrations/`
  Chứa các migration dùng để tạo và cập nhật cấu trúc bảng trong database.

- `database/seeders/`
  Chứa seeder để sinh dữ liệu mẫu như tài khoản, danh mục, sản phẩm, mã giảm giá.

- `public/assets/`
  Chứa tài nguyên tĩnh như CSS, JavaScript, hình ảnh, thư viện vendor.

- `resources/views/`
  Chứa giao diện Blade.
    - `frontend/`: giao diện phía khách hàng.
    - `admin/`: giao diện quản trị.
    - `partials/`: các phần giao diện dùng lại như header, footer, cart item.
    - `layouts/`: layout dùng chung cho nhiều trang.

- `resources/js/`, `resources/css/`
  Chứa source asset dùng cho quá trình build bằng Vite.

- `routes/`
  Chứa file định nghĩa route web và api của hệ thống.

- `storage/`
  Chứa log, cache, session và các file upload khi dùng storage.

- `tests/`
  Chứa các file kiểm thử của dự án.

## 10. Lệnh hữu ích

```bash
php artisan route:list
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan storage:link
```

## 11. Troubleshooting

### Lỗi không kết nối được database

- Kiểm tra DB đã tạo chưa (`restaurant`).
- Kiểm tra lại `DB_USERNAME`, `DB_PASSWORD` trong `.env`.
- Chạy lại:

```bash
php artisan config:clear
```

### Lỗi không load CSS/JS

- Chạy `npm install` và `npm run dev`.
- Hard refresh trình duyệt (`Ctrl + F5`).

### Lỗi migration do bảng đã tồn tại

```bash
php artisan migrate:fresh --seed
```

### Lỗi quyền truy cập ảnh (nếu dùng storage)

```bash
php artisan storage:link
```

## 12. Ghi chú

- Dự án sử dụng Laravel MVC, dữ liệu chính thao tác qua Eloquent, Migration và Seeder.
- Khi chỉnh sửa nội dung tiếng Việt trong file, nên lưu UTF-8 không BOM để tránh lỗi phông chữ.
- Nếu cần đồng bộ dữ liệu mẫu, nên chạy lại seeder sau khi migrate.
