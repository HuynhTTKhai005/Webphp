# Sincay Restaurant Management System

Du an website nha hang xay dung bang Laravel, gom khu vuc khach hang va trang quan tri noi bo cho admin/nhan vien. He thong tap trung vao quy trinh dat mon, dat ban, quan ly don hang, san pham, khach hang va theo doi hoat dong kinh doanh tren dashboard.

README nay duoc viet theo huong portfolio de nha tuyen dung co the xem nhanh muc tieu du an, pham vi chuc nang, cong nghe su dung va cach chay source.

## Tong quan du an

- Loai du an: Web application cho nha hang
- Kien truc: Laravel MVC
- Doi tuong su dung: Khach hang, nhan vien, admin
- Muc tieu: Xay dung mot he thong dat mon va quan tri don hang co giao dien than thien, luong xu ly ro rang va de mo rong

## Chuc nang chinh

### Phia khach hang

- Xem trang chu, menu, blog, gallery va thong tin lien he
- Xem chi tiet mon an va loc mon theo danh muc
- Them san pham vao gio hang, cap nhat so luong va ap dung ma giam gia
- Dat hang va theo doi lich su don hang
- Dat ban truc tuyen
- Quan ly ho so ca nhan, thong tin giao hang va danh sach yeu thich
- Gui danh gia tren trang chu

### Phia quan tri

- Dashboard thong ke doanh thu, don hang, san pham va khach hang
- Quan ly san pham: them, sua, xoa, cap nhat ton kho, bat tat trang thai
- Quan ly danh muc, ma giam gia va nguoi dung
- Quan ly don hang, cap nhat trang thai don, theo doi lich su xu ly
- Quan ly dat ban va khach hang
- Phan quyen theo vai tro admin, staff, customer

## Cong nghe su dung

- Backend: PHP 8.2+, Laravel 12
- Frontend: Blade, HTML, CSS, JavaScript
- Database: MySQL
- Build tools: Vite, NPM
- Khac: Eloquent ORM, Migration, Seeder, Middleware phan quyen

## Diem nhan ky thuat

- To chuc code theo mo hinh MVC, tach biet controller, model, view va middleware
- Su dung migration va seeder de khoi tao du lieu dong bo
- Xay dung phan quyen theo role cho admin, nhan vien va khach hang
- Co khu vuc dashboard va cac module CRUD phuc vu van hanh noi bo
- San sang demo local qua `php artisan serve` va chia se tam thoi bang `ngrok`

## Man hinh va pham vi nghiep vu

- Khach hang: menu, gio hang, dat hang, dat ban, profile, wishlist
- Van hanh noi bo: dashboard, products, orders, categories, customers, users, reservations, coupons
- Xac thuc: dang ky, dang nhap, quen mat khau, cap nhat ho so

## Cai dat va chay source

### Yeu cau moi truong

- PHP 8.2 tro len
- Composer 2 tro len
- MySQL hoac MariaDB
- Node.js 18 tro len
- NPM

### 1. Cai dat package

```bash
composer install
npm install
```

### 2. Tao file moi truong

```bash
cp .env.example .env
```

Neu dung Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 3. Cau hinh database trong `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Tao app key va khoi tao database

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Neu can reset du lieu mau:

```bash
php artisan migrate:fresh --seed
```

### 5. Chay du an

Cach pho bien:

```bash
npm run build
php artisan serve
```

Truy cap:

- Trang khach hang: `http://127.0.0.1:8000`
- Trang quan tri: `http://127.0.0.1:8000/dashboard`

Neu muon dev frontend theo thoi gian thuc:

```bash
php artisan serve
npm run dev
```

## Tai khoan demo

Sau khi chay seeder, co the dang nhap bang:

- Admin: `admin@example.com` / `123456`
- User demo: `vana@example.com` / `123456`
- Staff: `staff1@example.com` / `123456`

## Cau truc thu muc chinh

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

Mo ta ngan:

- `app/Http/Controllers`: xu ly logic cho frontend va admin
- `app/Models`: model nghiep vu nhu User, Product, Order, Coupon, Reservation
- `app/Http/Middleware`: middleware xac thuc va phan quyen
- `database/migrations`: cau truc bang du lieu
- `database/seeders`: du lieu mau cho tai khoan va nghiep vu
- `resources/views`: giao dien Blade cho khach hang va trang quan tri
- `public/assets`: tai nguyen tinh nhu CSS, JS, hinh anh

## Lenh huu ich

```bash
php artisan route:list
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan storage:link
```

## Huong demo online tam thoi

Du an co the demo nhanh qua `ngrok`:

```bash
php artisan serve
ngrok http 8000
```

Sau do gui link `https://...ngrok-free.dev` cho nguoi xem.

## Ghi chu danh cho nha tuyen dung

- Day la du an tap trung vao nghiep vu web backend va van hanh he thong cho nha hang
- Phan admin va customer duoc tach ro rang theo role va luong xu ly
- Du an the hien kha nang lam viec voi Laravel MVC, CRUD, authentication, phan quyen, migration, seeder va to chuc source code co cau truc

