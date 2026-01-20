# 🚀 QUICK REFERENCE - ARSIP NAVIGASI

## 📂 File Structure

```
app/
├── Config/                      # Configuration
├── Controllers/
│   ├── ArsipController.php      # ✨ Refactored
│   ├── Auth.php                 # ✨ Refactored
│   ├── BaseController.php       # ✨ Enhanced
│   ├── Home.php
│   ├── NotaDinasController.php
│   └── PerlengkapanNaviController.php
├── Filters/
│   └── AuthFilter.php
├── Helpers/
│   ├── ArsipHelper.php
│   ├── RoleHelper.php
│   └── FormattingHelper.php     # NEW
├── Models/
│   ├── ArsipNavigasi.php        # ✨ Refactored
│   ├── NotaDinas.php            # ✨ Refactored
│   ├── User.php                 # ✨ Refactored
│   └── PerlengkapanNavigasi.php # ✨ Refactored
├── Services/                    # NEW
│   ├── ArsipService.php
│   ├── AuthService.php
│   ├── FileService.php
│   ├── ValidationService.php
│   └── PerlengkapanService.php
└── Views/
    ├── arsip/
    ├── auth/
    ├── nota_dinas/
    └── perlengkapan_navigasi/
```

---

## 🎯 Service Interfaces

### FileService
```php
uploadFile(File $file, string $category, array $options): array|false
deleteFile(string $filePath): bool
fileExists(string $filePath): bool
formatFileSize(int $bytes): string
```

### ValidationService
```php
validateLogin(array $data): bool
validateRegister(array $data): bool
validateArsipDocument(array $data, bool $isUpdate): bool
validateNotaDinas(array $data, bool $isUpdate): bool
validate(array $data, array $rules, array $messages): bool
getErrors(): array
getError(string $field): ?string
hasErrors(): bool
```

### AuthService
```php
login(string $email, string $password): array|false
register(array $data): array|false
createSession(array $user): bool
logout(): bool
getCurrentUser(): ?array
isAdmin(?int $userId): bool
updateProfile(int $userId, array $data): bool
changePassword(int $userId, string $current, string $new): bool
```

### ArsipService
```php
createDocument(array $data, ?File $file): array|false
updateDocument(int $id, array $data, ?File $file): bool
deleteDocument(int $id): bool
getDocument(int $id): ?array
getDocumentsWithPagination(int $perPage, array $filters): array
searchDocuments(string $keyword): array
getByCategory(string $category): array
getByType(string $type): array
getByYear(int $year): array
getStatistics(): array
updateStatus(int $id, string $status): bool
```

### PerlengkapanService
```php
createItem(array $data): array|false
updateItem(int $id, array $data): bool
deleteItem(int $id): bool
getItem(int $id): ?array
getItemsWithPagination(int $perPage, array $filters): array
searchItems(string $keyword): array
getByStatus(string $status): array
getByLokasi(string $lokasi): array
updateStatus(int $id, string $status): bool
getStatistics(): array
```

---

## 🛠️ Helper Functions

### Status Formatting
```php
status_badge($status, $type)        // 'aktif', 'draft', etc
urgency_badge($urgency)             // 'rendah', 'tinggi', etc
access_level_badge($level)          // 'publik', 'rahasia', etc
role_badge($role)                   // 'admin', 'pegawai'
format_role($role)                  // Convert role to display text
```

### File Utilities
```php
format_file_size($bytes)            // Convert to KB, MB, etc
get_file_icon($extension)           // Get Font Awesome class
is_image($extension)                // Check if image file
```

### Date/Time
```php
format_date_id($date, $format)      // Format to Indonesian
relative_time($date)                // "2 jam yang lalu"
```

### Text Utilities
```php
truncate_text($text, $length)       // Cut with ellipsis
highlight_keyword($text, $keyword)  // Highlight in HTML
```

### Navigation
```php
is_active($route)                   // Check active route
route_matches($pattern)             // Check URI pattern
```

---

## 💻 Common Code Patterns

### Create Document
```php
$arsipService = new ArsipService();
$data = [
    'nama_file' => 'File.pdf',
    'tipe_dokumen' => 'laporan',
    'deskripsi' => '...',
    'tanggal_dokumen' => '2024-01-20',
    'kategori' => 'operasional',
    'format_file' => 'pdf',
    'status' => 'aktif',
    'akses_level' => 'internal'
];
$file = $this->request->getFile('file');
$result = $arsipService->createDocument($data, $file);

if ($result) {
    return redirect()->to('/arsip')->with('success', 'Berhasil');
}
```

### Update Document
```php
$arsipService = new ArsipService();
$data = [...]; // Updated data
$file = $this->request->getFile('file'); // Optional

if ($arsipService->updateDocument($id, $data, $file)) {
    return redirect()->to('/arsip/' . $id)->with('success', 'Updated');
}
```

### Delete Document
```php
$arsipService = new ArsipService();
if ($arsipService->deleteDocument($id)) {
    return redirect()->to('/arsip')->with('success', 'Deleted');
}
```

### Search with Filters
```php
$arsipService = new ArsipService();
$filters = [
    'search' => $this->request->getGet('search'),
    'type' => $this->request->getGet('type'),
    'category' => $this->request->getGet('kategori'),
    'year' => $this->request->getGet('tahun')
];
$result = $arsipService->getDocumentsWithPagination(20, $filters);
```

### Login
```php
$authService = new AuthService();
$user = $authService->login($email, $password);

if ($user) {
    $authService->createSession($user);
    return redirect()->to('/');
}

return redirect()->back()->with('error', 'Email/password salah');
```

### Register
```php
$authService = new AuthService();
$data = [
    'nama' => $this->request->getPost('nama'),
    'email' => $this->request->getPost('email'),
    'password' => $this->request->getPost('password'),
    'password_confirm' => $this->request->getPost('password_confirm')
];

$user = $authService->register($data);

if ($user) {
    return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil');
}

$errors = $authService->getValidationService()->getErrors();
```

### Validate Data
```php
$validationService = new ValidationService();

if (!$validationService->validateArsipDocument($data)) {
    $errors = $validationService->getErrors();
    return redirect()->back()->withInput()->with('errors', $errors);
}
```

---

## 📊 Database Models

### ArsipNavigasi
```php
// Create
$model = new ArsipNavigasi();
$id = $model->insert($data);

// Read
$doc = $model->find($id);
$docs = $model->getByCategory('operasional');
$docs = $model->getByYear(2024);
$docs = $model->getByType('laporan');
$results = $model->searchDocuments('keyword');

// Update
$model->update($id, $data);

// Delete
$model->delete($id);

// Stats
$stats = $model->getArchiveStats();
```

### NotaDinas
```php
// Create
$model = new NotaDinas();
$id = $model->insert($data);

// Read
$note = $model->find($id);
$notes = $model->getNoteByStatus('draft');
$notes = $model->getUrgentNotes();
$results = $model->searchNotes('keyword');

// Statistics
$stats = $model->getStatistics();
```

### User
```php
// Create
$model = new User();
$id = $model->insert($data);

// Read
$user = $model->getUserByEmail('user@example.com');
$users = $model->getActiveUsers();
$admins = $model->getUsersByRole('admin');

// Check
$isAdmin = $model->isAdmin($userId);

// Manage
$model->changeRole($userId, 'admin');
$model->deactivateUser($userId);
$model->activateUser($userId);
```

### PerlengkapanNavigasi
```php
// Create
$model = new PerlengkapanNavigasi();
$id = $model->insert($data);

// Read
$item = $model->find($id);
$items = $model->getByType('gps');
$items = $model->getAvailableEquipment();
$items = $model->getDamagedEquipment();

// Statistics
$stats = $model->getStatistics();
$stock = $model->getStockStatus();
```

---

## 🔒 Security Checklist

- [ ] **Password**: Use `password_hash()` & `password_verify()`
- [ ] **Input**: Validate ALL user input
- [ ] **SQL**: Use query builder (no raw concatenation)
- [ ] **CSRF**: Add `csrf_field()` to all forms
- [ ] **XSS**: Escape output in views
- [ ] **Files**: Validate file type, size, extension
- [ ] **Auth**: Check user permissions/roles
- [ ] **Logs**: Log sensitive operations
- [ ] **Env**: Store secrets in .env file
- [ ] **HTTPS**: Use HTTPS in production

---

## 🚨 Error Handling Pattern

```php
try {
    // Perform operation
    $result = $this->model->insert($data);
    
    if (!$result) {
        return false;
    }
    
    return $this->model->find($result);
} catch (Exception $e) {
    log_message('error', 'Operation failed: ' . $e->getMessage());
    return false;
}
```

---

## 📝 PHPDoc Pattern

```php
/**
 * Short description of method
 * 
 * Longer description if needed explaining what it does,
 * how it works, and any important details.
 *
 * @param Type $parameter Parameter description
 * @param Type $another Another parameter description
 * 
 * @return ReturnType Description of return value
 * 
 * @throws ExceptionType If something goes wrong
 */
public function methodName(Type $parameter): ReturnType
{
}
```

---

## 🧪 Test Pattern

```php
class ServiceTest extends CIUnitTestCase
{
    public function testMethod_Scenario_ExpectedResult()
    {
        // Arrange
        $input = [...];
        $expected = [...];
        
        // Act
        $service = new TestService();
        $result = $service->method($input);
        
        // Assert
        $this->assertEquals($expected, $result);
    }
}
```

---

## 🔍 Debugging Tips

```php
// Print and continue
dump($variable);

// Print and exit
dd($variable);

// Log messages
log_message('debug', 'Debug message');
log_message('error', 'Error message');

// Check logs
tail -f writable/logs/log-*.log
```

---

## 📚 Documentation Reference

| File | Purpose | Read Time |
|------|---------|-----------|
| CODING_STANDARDS.php | Development rules | 15 min |
| DOKUMENTASI_REFACTORED.md | Architecture details | 20 min |
| PANDUAN_DEVELOPMENT.md | Step-by-step guide | 30 min |
| RINGKASAN_REFACTORING.md | Summary & migration | 15 min |
| README_REFACTORED.md | Complete overview | 10 min |

---

## 🎯 Most Used Commands

```bash
# Run migrations
php spark migrate

# Create migration
php spark make:migration CreateTableName

# Run tests
./vendor/bin/phpunit

# Start dev server
php spark serve

# Generate hash
php public/generate-hash.php password123

# Clear cache
php spark cache:clear
```

---

## 🎓 Learning Order

1. **First 30 minutes:**
   - Read README_REFACTORED.md
   - Understand service pattern

2. **Next 1-2 hours:**
   - Read PANDUAN_DEVELOPMENT.md
   - Review service classes

3. **Next 2-3 hours:**
   - Study CODING_STANDARDS.php
   - Review existing controllers

4. **Then:**
   - Start implementing features
   - Follow patterns from existing code
   - Reference DOKUMENTASI_REFACTORED.md

---

## ✨ Pro Tips

1. **Always use services** - Don't put logic in controllers
2. **Validate early** - Check input in service, not controller
3. **Log errors** - Use try-catch with logging
4. **Use type hints** - Make code self-documenting
5. **Add comments** - PHPDoc for all methods
6. **Follow patterns** - Use existing code as template
7. **Test code** - Write unit tests for services
8. **Secure code** - Never trust user input

---

## 🔗 Quick Links

- **Controllers**: `app/Controllers/`
- **Services**: `app/Services/`
- **Models**: `app/Models/`
- **Views**: `app/Views/`
- **Helpers**: `app/Helpers/FormattingHelper.php`
- **Standards**: `CODING_STANDARDS.php`
- **Docs**: `DOKUMENTASI_REFACTORED.md`
- **Guide**: `PANDUAN_DEVELOPMENT.md`

---

**Keep this file handy for quick reference!**

Last Updated: January 20, 2024
