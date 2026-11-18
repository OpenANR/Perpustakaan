# Panduan Acara 34 — Kustomisasi Lanjutan Filament

**Proyek:** Perpustakaan  
**Studi kasus PDF:** Category & Product  
**Studi kasus proyek ini:** Category & Book

> **Catatan versi:** PDF Acara 34 menggunakan Filament v3. Proyek ini sudah memakai
> **Filament v5.11**. Karena itu beberapa nama method disesuaikan:
>
> | PDF (v3) | Proyek ini (v5) |
> |---|---|
> | `form(Form $form)` | `form(Schema $schema)` |
> | `->schema([...])` | `->components([...])` |
> | `Tables\Actions\EditAction` | `Filament\Actions\EditAction` |
> | `->actions([...])` | `->recordActions([...])` |
> | `protected static ?string $navigationIcon = 'heroicon-o-cube'` | `protected static string\|BackedEnum\|null $navigationIcon = Heroicon::OutlinedBookOpen` |

---

## Langkah 1 — Pastikan Relasi Eloquent

Relasi yang dipakai adalah **Book belongsTo Category** dan **Category hasMany Book**.

### `app/Models/Book.php`

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

### `app/Models/Category.php`

```php
public function books()
{
    return $this->hasMany(Book::class);
}
```

> Nama relasi `books()` (plural) digunakan agar konsisten dengan konvensi Laravel
> untuk relasi `hasMany`.

---

## Langkah 2 — Integrasi Relasi, Badge, dan Filter pada `BookResource`

Buka `app/Filament/Resources/Books/BookResource.php`.

### 2.1 Form: dropdown kategori dari relasi

Ganti input `category_id` biasa dengan komponen `Select` berelasi:

```php
Forms\Components\Select::make('category_id')
    ->label('Kategori Buku')
    ->relationship('category', 'name')
    ->searchable()
    ->preload()
    ->required(),
```

Dengan `->relationship('category', 'name')`, Filament otomatis mengambil data dari
tabel `categories` dan menampilkan kolom `name` sebagai pilihan dropdown.

### 2.2 Table: kolom relasi, badge status, dan filter kategori

```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('cover_image')
                ->label('Sampul'),
            Tables\Columns\TextColumn::make('category.name')
                ->label('Kategori')
                ->sortable(),
            Tables\Columns\TextColumn::make('title')
                ->label('Judul Buku')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? '-'))
                ->color(fn (?string $state): string => match ($state) {
                    'tersedia' => 'success',
                    'dipinjam' => 'danger',
                    default => 'gray',
                })
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')
                ->label('Filter Kategori')
                ->relationship('category', 'name'),
        ])
        ->recordActions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
}
```

Penyesuaian dari PDF:

- `price`, `stock`, dan `slug` tidak ada di proyek ini.
- Badge warna diterapkan pada kolom **status**:
  - `tersedia` → hijau (`success`)
  - `dipinjam` → merah (`danger`)
- Filter memakai relasi `category`, sehingga admin dapat menyaring buku berdasarkan
  kategori.

---

## Langkah 3 — Membuat Stats Overview Widget

Jalankan perintah:

```bash
php artisan make:filament-widget StatsOverview --stats-overview --panel=admin
```

Buka `app/Filament/Widgets/StatsOverview.php`, lalu isi:

```php
<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Category;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Kategori', Category::count())
                ->description('Kategori buku terdaftar')
                ->descriptionIcon(Heroicon::OutlinedTag)
                ->color('info'),
            Stat::make('Total Buku', Book::count())
                ->description('Keseluruhan koleksi buku')
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('success'),
            Stat::make('Buku Tersedia', Book::where('status', 'tersedia')->count())
                ->description('Buku yang siap dipinjam')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
            Stat::make('Buku Dipinjam', Book::where('status', 'dipinjam')->count())
                ->description('Buku yang sedang dipinjam')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger'),
        ];
    }
}
```

Widget otomatis terdaftar karena `AdminPanelProvider` sudah memakai
`->discoverWidgets(in: app_path('Filament/Widgets'), ...)`.

---

## Langkah 4 — Kustomisasi Navigasi

### `app/Filament/Resources/Books/BookResource.php`

```php
protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Master';

protected static ?int $navigationSort = 1;
```

### `app/Filament/Resources/Categories/CategoryResource.php`

```php
protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Master';

protected static ?int $navigationSort = 2;
```

Hasilnya, menu **Buku** dan **Kategori** akan berada dalam satu grup
**Manajemen Master** di sidebar.

---

## Langkah 5 — Pengujian

1. Jalankan server:

   ```bash
   php artisan serve
   ```

2. Buka `http://127.0.0.1:8000/admin`, lalu login.
3. Buka menu **Manajemen Master → Buku**.
4. Uji:
   - Tambah buku baru dan pilih kategori dari dropdown.
   - Ubah kategori sebuah buku melalui tombol **Edit**.
   - Gunakan **Filter Kategori** pada tabel.
   - Pastikan badge status berwarna hijau/merah sesuai nilainya.
5. Buka **Dashboard** dan pastikan empat kartu statistik tampil:
   - Total Kategori
   - Total Buku
   - Buku Tersedia
   - Buku Dipinjam

---

## Ringkasan Perubahan Proyek

| Berkas | Perubahan |
|---|---|
| `app/Models/Category.php` | Relasi `hasMany` menjadi `books()` |
| `app/Models/Book.php` | Relasi `belongsTo` ke `Category` (sudah ada) |
| `app/Filament/Resources/Books/BookResource.php` | Select relasi, kolom `category.name`, badge status, filter kategori, ikon & grup navigasi |
| `app/Filament/Resources/Categories/CategoryResource.php` | Ikon & grup navigasi |
| `app/Filament/Widgets/StatsOverview.php` | Widget statistik kategori dan buku |

> **Opsional:** Jika ingin menambahkan grafik, buat Chart Widget dengan
> `php artisan make:filament-widget BooksChart --chart --panel=admin`, lalu isi
> `getData()` dan `getType()`. Fitur ini tidak termasuk indikator wajib Acara 34.
