# Graph Report - TERRAGENESISPWEB  (2026-11-24)

## Corpus Check
- Large corpus: 746 files · ~265,964 words. Semantic extraction will be expensive (many Claude tokens). Consider running on a subfolder.

## Summary
- 490 nodes · 802 edges · 74 communities (17 shown, 57 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Admin & Donor Controllers
- Database Migrations
- Donasi & Pembayaran Models
- Dashboard & Laporan
- Metode Pembayaran & Upload
- Users, Admin & Seeder
- NPM Package Config
- Admin Feature Tests
- Penanaman & Dokumentasi
- Lahan & Slot
- Composer Dev Dependencies
- Bootstrap & Auth Redirects
- Composer Metadata
- Composer Scripts
- Composer Plugin Config
- Test Base Setup
- PSR-4 Autoload
- Donasi Form JS
- Composer Requirements
- Test Autoload
- Laravel Extra Config
- MCP Boost Config
- Metode Pembayaran JS
- Admin Dashboard View
- Admin Laporan View
- Slot Modal JS
- View/File: admin/donasi/create
- View/File: donasi/index
- View/File: donasi-masuk
- View/File: donasi/show
- View/File: lahan/form
- View/File: admin/lahan/index
- View/File: admin/login
- View/File: penanaman/form
- View/File: penanaman/index
- View/File: pengaturan
- View/File: slot/index
- View/File: daftar
- View/File: auth/login
- View/File: beranda
- View/File: pengguna/donasi/create
- View/File: pengguna/lahan/index
- View/File: lahan/show
- View/File: profil
- View/File: riwayat/index
- View/File: riwayat/show

## God Nodes (most connected - your core abstractions)
1. `Controller` - 35 edges
2. `Lahan` - 27 edges
3. `Donasi` - 25 edges
4. `Pembayaran` - 17 edges
5. `MetodePembayaran` - 15 edges
6. `Petak` - 15 edges
7. `Penanaman` - 14 edges
8. `User` - 14 edges
9. `PenanamanController` - 12 edges
10. `LahanController` - 11 edges

## Surprising Connections (you probably didn't know these)
- `buatDonasiTest()` --references--> `Donasi`  [EXTRACTED]
  tests/Feature/AdminTest.php → app/Models/Donasi.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/DashboardController.php → app/Http/Controllers/Controller.php
- `LaporanController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/LaporanController.php → app/Http/Controllers/Controller.php
- `MetodePembayaranController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/MetodePembayaranController.php → app/Http/Controllers/Controller.php
- `PenanamanController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/PenanamanController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (74 total, 57 thin omitted)

### Community 0 - "Admin & Donor Controllers"
Cohesion: 0.06
Nodes (13): AuthController, DonasiController, DonasiMasukController, LahanController, PengaturanController, SlotController, Controller, AuthController (+5 more)

### Community 1 - "Database Migrations"
Cohesion: 0.06
Nodes (15): {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}() (+7 more)

### Community 2 - "Donasi & Pembayaran Models"
Cohesion: 0.08
Nodes (5): Donasi, FotoLahan, Pembayaran, Petak, Portofolio

### Community 3 - "Dashboard & Laporan"
Cohesion: 0.11
Nodes (4): DashboardController, LaporanController, GrafikBulanan, AppServiceProvider

### Community 5 - "Users, Admin & Seeder"
Cohesion: 0.13
Nodes (4): Admin, User, UserFactory, DatabaseSeeder

### Community 6 - "NPM Package Config"
Cohesion: 0.13
Nodes (20): devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^8.0.0, optionalDependencies, @laravel/multiplex@^0.4.1 (+12 more)

### Community 7 - "Admin Feature Tests"
Cohesion: 0.17
Nodes (7): buatDonasiTest(), {closure#10}(), {closure#11}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#9}()

### Community 10 - "Composer Dev Dependencies"
Cohesion: 0.20
Nodes (10): require-dev, fakerphp/faker, laravel/boost, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+2 more)

### Community 12 - "Bootstrap & Auth Redirects"
Cohesion: 0.28
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 13 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 14 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 15 - "Composer Plugin Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 17 - "PSR-4 Autoload"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 20 - "Donasi Form JS"
Cohesion: 0.50
Nodes (3): formatRupiah(), hitungTotal(), inputJumlah

### Community 21 - "Composer Requirements"
Cohesion: 0.50
Nodes (4): require, laravel/framework, laravel/tinker, php

### Community 24 - "Test Autoload"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 25 - "Laravel Extra Config"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Knowledge Gaps
- **25 isolated node(s):** `php`, `layouts.admin`, `admin.partials.chart`, `layouts.admin`, `layouts.admin` (+20 more)
  These have ≤1 connection - possible missing edges. (Counts symbols only; 223 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **57 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Pembayaran` connect `Donasi & Pembayaran Models` to `Admin & Donor Controllers`, `Dashboard & Laporan`, `Admin Feature Tests`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **What connects `php`, `layouts.admin`, `admin.partials.chart` to the rest of the system?**
  _25 weakly-connected nodes found - possible missing edges._
- **Should `Admin & Donor Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.0608250526949714 - nodes in this community are weakly interconnected._
- **Why does `Lahan` connect `Lahan & Slot` to `Admin & Donor Controllers`, `Donasi & Pembayaran Models`, `Dashboard & Laporan`, `Metode Pembayaran & Upload`, `Users, Admin & Seeder`, `Admin Feature Tests`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Database Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.06289308176100629 - nodes in this community are weakly interconnected._
- **Why does `Donasi` connect `Donasi & Pembayaran Models` to `Admin & Donor Controllers`, `Dashboard & Laporan`, `Metode Pembayaran & Upload`, `Admin Feature Tests`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Donasi & Pembayaran Models` be split into smaller, more focused modules?**
  _Cohesion score 0.07897793263646923 - nodes in this community are weakly interconnected._