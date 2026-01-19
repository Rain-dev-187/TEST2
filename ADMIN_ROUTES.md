# API Admin Routes - Contoh Penggunaan

## Quick Reference

### 1. Users Management
```
GET    /admin/users                  # Lihat daftar user
GET    /admin/users/create           # Buka form create
POST   /admin/users                  # Simpan user baru
GET    /admin/users/{id}/edit        # Edit user
PUT    /admin/users/{id}             # Update user
DELETE /admin/users/{id}             # Hapus user
```

### 2. Berita Management
```
GET    /admin/berita                 # Lihat daftar berita
GET    /admin/berita/create          # Buka form create
POST   /admin/berita                 # Simpan berita baru
GET    /admin/berita/{id}            # View detail berita
GET    /admin/berita/{id}/edit       # Edit berita
PUT    /admin/berita/{id}            # Update berita
DELETE /admin/berita/{id}            # Hapus berita
```

### 3. Opini Management
```
GET    /admin/opini                  # Lihat daftar opini
GET    /admin/opini/{id}             # View detail opini
PATCH  /admin/opini/{id}/approve     # Approve opini
PATCH  /admin/opini/{id}/reject      # Reject opini
PUT    /admin/opini/{id}             # Update opini
DELETE /admin/opini/{id}             # Hapus opini
```

### 4. Team Management
```
GET    /admin/team                   # Lihat daftar tim
GET    /admin/team/create            # Buka form create
POST   /admin/team                   # Simpan tim baru
GET    /admin/team/{id}/edit         # Edit tim
PUT    /admin/team/{id}              # Update tim
DELETE /admin/team/{id}              # Hapus tim
```

### 5. Dashboard
```
GET    /admin/                       # Dashboard utama
GET    /admin/profile                # View profil admin
PUT    /admin/profile                # Update profil admin
```

---

## Contoh Implementasi di Blade

### List Users
```blade
<a href="{{ route('admin.users.index') }}" class="btn btn-primary">
    Lihat Semua User
</a>
```

### Create User
```blade
<a href="{{ route('admin.users.create') }}" class="btn btn-success">
    + Tambah User Baru
</a>
```

### Edit User
```blade
<a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
    Edit
</a>
```

### Delete User
```blade
<form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
        Hapus
    </button>
</form>
```

---

## Contoh Implementasi di Controller

### Redirect ke Admin
```php
return redirect()->route('admin.dashboard')->with('success', 'Data berhasil disimpan');
return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diterbitkan');
return redirect()->route('admin.opini.index')->with('error', 'Opini ditolak');
```

### Check Admin Middleware
```php
// Automatic via middleware 'ensure.admin'
// User harus login dan punya role admin atau super-admin
```

---

## Permission & Role Requirements

### Users Management (Super-Admin Only)
```php
Route::middleware(['role:super-admin'])->group(function () {
    Route::resource('users', UserController::class);
});
```

### Berita Management (Admin+)
```php
Route::middleware(['ensure.admin'])->group(function () {
    Route::resource('berita', BeritaController::class);
});
```

### Opini Management (Admin+)
```php
Route::middleware(['ensure.admin'])->group(function () {
    Route::resource('opini', OpiniController::class);
    Route::patch('opini/{opini}/approve', [OpiniController::class, 'approve']);
    Route::patch('opini/{opini}/reject', [OpiniController::class, 'reject']);
});
```

### Team Management (Admin+)
```php
Route::middleware(['ensure.admin'])->group(function () {
    Route::resource('team', TeamController::class);
});
```

---

## Error Handling & Validation

Semua controller sudah menghandle:
- ✅ Form validation dengan messages
- ✅ Error responses dengan error flash
- ✅ Success responses dengan success flash
- ✅ File upload dengan storage
- ✅ Authorization checks via middleware

---

## Testing Routes

Akses `/admin` jika sudah login sebagai admin:
- Dashboard: `/admin/` 
- Users: `/admin/users` (super-admin only)
- Berita: `/admin/berita`
- Opini: `/admin/opini`
- Team: `/admin/team`
- Profile: `/admin/profile`
