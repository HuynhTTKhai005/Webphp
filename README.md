# Sincay Restaurant Management System

## 1. Giới thiệu dự án

`Sincay Restaurant Management System` là dự án website nhà hàng được phát triển bằng Laravel, gồm hai khu vực chính:

- Khu vực khách hàng để xem thực đơn, đặt món, đặt bàn và theo dõi đơn hàng.
- Khu vực quản trị dành cho admin và nhân viên để quản lý sản phẩm, đơn hàng, khách hàng, đặt bàn và vận hành hệ thống.

Mục tiêu của dự án là xây dựng một hệ thống web quản lý nhà hàng có luồng nghiệp vụ rõ ràng, giao diện thân thiện, dễ mở rộng và thể hiện được năng lực backend với Laravel theo mô hình MVC.

## 2. Mục tiêu và phạm vi

Dự án tập trung giải quyết các nhu cầu phổ biến của một website nhà hàng:

- Hiển thị thông tin nhà hàng và thực đơn cho khách hàng.
- Hỗ trợ giỏ hàng, đặt món, áp mã giảm giá và theo dõi đơn hàng.
- Hỗ trợ đặt bàn trực tuyến.
- Hỗ trợ khu vực quản trị để quản lý dữ liệu và theo dõi hoạt động kinh doanh.
- Phân quyền người dùng theo vai trò để đảm bảo mỗi nhóm người dùng truy cập đúng chức năng của mình.

## 3. Công nghệ sử dụng

### Backend

- PHP 8.2+
- Laravel 12
- Eloquent ORM
- Middleware
- Migration và Seeder

### Frontend

- Blade Template Engine
- HTML, CSS, JavaScript
- Vite để build tài nguyên frontend

### Database

- MySQL

### Công cụ hỗ trợ

- Composer
- NPM / Node.js
- Laragon để chạy local trong môi trường Windows
- ngrok để chia sẻ link demo tạm thời

## 4. Chức năng chính

### 4.1. Chức năng phía khách hàng

- Xem trang chủ, giới thiệu, blog, thư viện ảnh và liên hệ.
- Xem danh sách món ăn theo danh mục.
- Xem chi tiết sản phẩm.
- Thêm sản phẩm vào giỏ hàng.
- Cập nhật số lượng sản phẩm trong giỏ hàng.
- Áp dụng mã giảm giá.
- Đặt hàng và thanh toán theo quy trình của hệ thống.
- Theo dõi lịch sử đơn hàng cá nhân.
- Hủy đơn hàng trong các trường hợp phù hợp.
- Đặt bàn trực tuyến.
- Quản lý hồ sơ cá nhân.
- Quản lý danh sách yêu thích.
- Gửi đánh giá ở trang chủ.
- Nhận và xem thông báo trong tài khoản cá nhân.

### 4.2. Chức năng phía quản trị

- Xem dashboard thống kê doanh thu, đơn hàng, sản phẩm và khách hàng.
- Quản lý danh mục món ăn.
- Quản lý sản phẩm.
- Quản lý đơn hàng và cập nhật trạng thái đơn.
- Quản lý khách hàng.
- Quản lý mã giảm giá.
- Quản lý đặt bàn.
- Quản lý người dùng.
- Quản lý vai trò và phân quyền theo nhóm người dùng.
- Theo dõi dữ liệu vận hành trên các màn hình quản trị.

## 5. Vai trò người dùng trong hệ thống

Hệ thống hiện phân chia các nhóm người dùng chính như sau:

- `Admin`: có quyền truy cập đầy đủ khu vực quản trị.
- `Staff`: có quyền truy cập các chức năng quản trị phù hợp với nghiệp vụ vận hành.
- `Customer`: sử dụng khu vực khách hàng như đặt món, đặt bàn, xem đơn hàng và cập nhật hồ sơ.

Việc phân quyền được xử lý bằng middleware và role trong hệ thống.

## 6. Điểm nhấn kỹ thuật

- Xây dựng theo mô hình Laravel MVC, tách biệt phần xử lý nghiệp vụ và giao diện.
- Tổ chức dữ liệu bằng migration và seeder để dễ khởi tạo môi trường mới.
- Có cơ chế phân quyền theo vai trò người dùng.
- Có khu vực quản trị riêng cho admin và nhân viên.
- Có xử lý giỏ hàng, đơn hàng, đặt bàn, mã giảm giá và hồ sơ người dùng.
- Có thể chạy local ổn định và chia sẻ demo nhanh bằng `ngrok`.
- Dự án thể hiện được các kỹ năng backend web thực tế như CRUD, authentication, authorization, xử lý dữ liệu, tổ chức source code và làm việc với database.

## 7. Cấu trúc các nhóm chức năng

### Khu vực khách hàng

- Trang chủ
- Thực đơn
- Chi tiết món ăn
- Giỏ hàng
- Thanh toán / đặt hàng
- Đặt bàn
- Blog
- Danh sách yêu thích
- Hồ sơ cá nhân
- Đơn hàng của tôi
- Thông báo

### Khu vực quản trị

- Dashboard
- Sản phẩm
- Danh mục
- Đơn hàng
- Khách hàng
- Người dùng
- Vai trò
- Mã giảm giá
- Đặt bàn

## 8. Yêu cầu môi trường

Để chạy dự án trên máy local, cần chuẩn bị:

- PHP 8.2 trở lên
- Composer 2 trở lên
- MySQL hoặc MariaDB
- Node.js 18 trở lên
- NPM

## 9. Hướng dẫn cài đặt và chạy dự án

### Bước 1. Clone source code

```bash
git clone <repository-url>
cd src
```

### Bước 2. Cài đặt dependency

```bash
composer install
npm install
```

### Bước 3. Tạo file môi trường

Tạo file `.env` từ file mẫu:

```bash
cp .env.example .env
```

Nếu dùng Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### Bước 4. Cấu hình database

Mở file `.env` và cập nhật lại thông tin kết nối cơ sở dữ liệu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Bước 5. Tạo application key

```bash
php artisan key:generate
```

### Bước 6. Tạo bảng và dữ liệu mẫu

```bash
php artisan migrate --seed
php artisan storage:link
```

Nếu muốn làm mới toàn bộ dữ liệu:

```bash
php artisan migrate:fresh --seed
```

### Bước 7. Build tài nguyên frontend

```bash
npm run build
```

Hoặc nếu muốn chạy chế độ phát triển:

```bash
npm run dev
```

### Bước 8. Chạy dự án

```bash
php artisan serve
```

Sau đó truy cập:

- Trang khách hàng: `http://127.0.0.1:8000`
- Trang quản trị: `http://127.0.0.1:8000/dashboard`

## 10. Tài khoản demo

Sau khi chạy seeder, có thể đăng nhập bằng các tài khoản mẫu sau:

- Admin: `admin@example.com` / `123456`
- User demo: `vana@example.com` / `123456`
- Staff: `staff1@example.com` / `123456`
- Staff: `staff2@example.com` / `123456`

## 11. Cấu trúc thư mục chính

```text
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
tests/
```

### Mô tả ngắn

- `app/Http/Controllers`: chứa controller cho frontend và admin.
- `app/Http/Middleware`: chứa middleware xác thực và phân quyền.
- `app/Models`: chứa các model nghiệp vụ như `User`, `Product`, `Order`, `Coupon`, `Reservation`.
- `app/Providers`: cấu hình và đăng ký service dùng chung cho toàn hệ thống.
- `database/migrations`: định nghĩa cấu trúc bảng dữ liệu.
- `database/seeders`: sinh dữ liệu mẫu phục vụ chạy thử và demo.
- `resources/views`: giao diện Blade cho frontend và admin.
- `public/assets`: chứa CSS, JavaScript, hình ảnh và thư viện tĩnh.
- `routes/web.php`: khai báo các route chính của hệ thống.
- `storage`: chứa file log, cache, session và dữ liệu public khi cần.

## 12. Một số lệnh hữu ích

```bash
php artisan route:list
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan storage:link
```

## 13. Hướng dẫn demo online tạm thời bằng ngrok

Nếu muốn chia sẻ nhanh dự án cho người khác xem mà chưa deploy lên hosting, có thể dùng `ngrok`.

### Bước 1. Chạy Laravel local

```bash
php artisan serve
```

### Bước 2. Mở tunnel bằng ngrok

```bash
ngrok http 8000
```

Sau khi chạy, ngrok sẽ cung cấp một link public dạng:

```text
https://xxxxx.ngrok-free.dev
```

Chỉ cần gửi link này cho người khác để họ xem bản demo.

Lưu ý:

- Máy local của bạn phải đang bật.
- `php artisan serve` phải đang chạy.
- `ngrok` phải đang chạy.
- Nếu tắt một trong hai, người khác sẽ không truy cập được.

## 14. Hướng dẫn xử lý lỗi thường gặp

### Không kết nối được database

- Kiểm tra database `restaurant` đã được tạo chưa.
- Kiểm tra lại `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` trong `.env`.
- Chạy lại:

```bash
php artisan config:clear
```

### Không hiển thị ảnh upload

Chạy:

```bash
php artisan storage:link
```

### Không load được CSS hoặc JS

- Kiểm tra đã chạy `npm install` chưa.
- Kiểm tra đã chạy `npm run build` hoặc `npm run dev` chưa.
- Thử hard refresh trình duyệt bằng `Ctrl + F5`.

### Lỗi dữ liệu mẫu hoặc muốn reset dữ liệu

```bash
php artisan migrate:fresh --seed
```

## 15. Ý nghĩa dự án trong hồ sơ cá nhân

Dự án này thể hiện các năng lực chính của một lập trình viên PHP/Laravel ở mảng web backend và fullstack cơ bản:

- Thiết kế và phát triển ứng dụng web theo Laravel MVC.
- Làm việc với database MySQL thông qua migration, seeder và Eloquent ORM.
- Xây dựng chức năng CRUD hoàn chỉnh cho cả frontend và admin.
- Xử lý xác thực người dùng và phân quyền.
- Tổ chức source code rõ ràng theo module.
- Có tư duy phát triển một hệ thống web theo bài toán nghiệp vụ thực tế.

## 16. Ghi chú

- Dự án phù hợp để trình bày như một sản phẩm portfolio khi ứng tuyển vị trí thực tập sinh, fresher hoặc junior PHP/Laravel.
- Khi chỉnh sửa các file tiếng Việt, nên lưu theo UTF-8 để tránh lỗi hiển thị ký tự.

