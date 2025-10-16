<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Luồng xử lý (Repository + Blade)

### 1) Tuyến request → Controller → Validation → Service → Repository → Model → View

- Request truy cập route resource của `menu-items` được khai báo tại `routes/web.php`:
  - `Route::resource('menu-items', App\Http\Controllers\MenuItemController::class);`

- Controller: `app/Http/Controllers/MenuItemController.php`
  - `index(Request)` nhận bộ lọc (`q`, `category_id`, `is_available`), gọi `MenuItemService::paginate`, trả về view `resources/views/menu_items/index.blade.php` cùng dữ liệu `menuItems`, `categories`, `filters`.
  - `create()` load `categories` và trả về view `create`.
  - `store(StoreMenuItemRequest)` validate, chuẩn hóa `slug` bằng `Str::slug()`, gọi `MenuItemService::create`, redirect về index với flash message.
  - `show(MenuItem)` load quan hệ `category`, trả về view `show`.
  - `edit(MenuItem)` load `categories`, trả về view `edit`.
  - `update(UpdateMenuItemRequest, MenuItem)` validate, cập nhật, redirect về index.
  - `destroy(MenuItem)` xóa, redirect.

- Validation: `app/Http/Requests/StoreMenuItemRequest.php` và `app/Http/Requests/UpdateMenuItemRequest.php`
  - Ràng buộc các trường: `category_id`, `name`, `price`, `is_available`, `discount_percent`, `preparation_minutes`, `extras`, …

- Service layer: `app/Services/MenuItemService.php`
  - Đóng gói nghiệp vụ CRUD và phân trang, ủy quyền xuống Repository.

- Repository pattern:
  - Interface: `app/Repositories/MenuItemRepositoryInterface.php`
  - Triển khai Eloquent: `app/Repositories/Eloquent/MenuItemRepository.php`
  - Binding container tại `app/Providers/AppServiceProvider.php`:
    - `$this->app->bind(MenuItemRepositoryInterface::class, MenuItemRepository::class);`

- Models và quan hệ:
  - `app/Models/Category.php` (hasMany `menuItems`)
  - `app/Models/MenuItem.php` (belongsTo `category`, casts `extras` → array, các trường số → integer)

- Views Blade:
  - Layout: `resources/views/layouts/app.blade.php` (gọi `@vite` và hiển thị flash message)
  - Index: `resources/views/menu_items/index.blade.php` (bộ lọc, bảng dữ liệu, phân trang, liên kết CRUD)
  - Create: `resources/views/menu_items/create.blade.php`
  - Edit: `resources/views/menu_items/edit.blade.php`
  - Show: `resources/views/menu_items/show.blade.php`
  - Form partial: `resources/views/menu_items/partials/form.blade.php`

### 2) CSDL và seed dữ liệu

- Migrations:
  - `database/migrations/2025_10_16_000001_create_categories_table.php`
  - `database/migrations/2025_10_16_000002_create_menu_items_table.php`

- Seeders:
  - `database/seeders/CategorySeeder.php`
  - `database/seeders/MenuItemSeeder.php`
  - Được gọi trong `database/seeders/DatabaseSeeder.php` qua `$this->call([...])`.

### 3) Hướng dẫn chạy dự án lần đầu

1. Cài dependencies PHP và generate key:
   - `composer install`
   - `php artisan key:generate`

2. Tạo database, chạy migrate + seed:
   - `php artisan migrate --seed`

3. Chạy server dev và assets:
   - `php artisan serve`
   - Ở terminal khác: `npm install` rồi `npm run dev`

4. Truy cập: `http://127.0.0.1:8000/menu-items`

### 4) Ghi chú lỗi thường gặp

- Lỗi thiếu `vendor/autoload.php` khi chạy `php artisan ...`:
  - Nguyên nhân: Chưa cài thư viện Composer, file `artisan` require `vendor/autoload.php` nên báo lỗi.
  - Khắc phục: Chạy `composer install` trước; sau đó thử lại lệnh artisan.

