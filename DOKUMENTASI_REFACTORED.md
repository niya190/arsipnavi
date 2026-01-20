# DOKUMENTASI SISTEM ARSIP-NAVIGASI (REFACTORED)

## 📋 Overview

Sistem Arsip-Navigasi adalah aplikasi web untuk manajemen dokumen dan nota dinas berbasis CodeIgniter 4. Aplikasi ini telah di-refactor dengan menggunakan architecture pattern yang lebih baik dan best practices modern.

## 🎯 Fitur Utama

- **Manajemen Arsip**: Upload, edit, hapus, dan cari dokumen
- **Manajemen Nota Dinas**: Buat, track, dan arsipkan nota dinas
- **User Management**: Login, register, role-based access control
- **Search & Filter**: Pencarian cepat dengan berbagai filter
- **Soft Delete**: Dokumen dapat dipulihkan jika dihapus
- **Dashboard**: Statistik dan overview sistem

## 🏗️ Architecture

### Struktur Direktori

```
app/
├── Config/           # Configuration files
├── Controllers/      # Request handlers
│   ├── ArsipController.php
│   ├── Auth.php
│   ├── BaseController.php
│   ├── Home.php
│   ├── NotaDinasController.php
│   └── PerlengkapanNaviController.php
├── Filters/         # Route filters
│   └── AuthFilter.php
├── Helpers/         # Helper functions
│   ├── ArsipHelper.php
│   ├── RoleHelper.php
│   └── FormattingHelper.php (NEW)
├── Libraries/       # Custom libraries
├── Models/          # Database models
│   ├── ArsipNavigasi.php
│   ├── NotaDinas.php
│   ├── PerlengkapanNavigasi.php
│   └── User.php
├── Services/        # Business logic (NEW)
│   ├── ArsipService.php
│   ├── AuthService.php
│   ├── FileService.php
│   └── ValidationService.php
└── Views/          # View templates
```

### Service Layer Architecture

Aplikasi menggunakan **Service Pattern** untuk memisahkan business logic dari controller logic:

```
Request
  ↓
Controller (menangani HTTP request)
  ↓
Service (business logic & validation)
  ↓
Model (database operations)
  ↓
Database
```

## 📦 Service Classes

### 1. **FileService**
Handle semua operasi file (upload, delete, validasi)

```php
$fileService = new FileService();
$result = $fileService->uploadFile($file, 'category');
// Return: ['file_name', 'file_path', 'file_size', 'file_type', 'file_extension']
```

### 2. **ValidationService**
Centralized validation dengan pesan error yang konsisten

```php
$validationService = new ValidationService();
if ($validationService->validateArsipDocument($data)) {
    // Valid
} else {
    $errors = $validationService->getErrors();
}
```

### 3. **AuthService**
Handle authentication, registration, dan session management

```php
$authService = new AuthService();
$user = $authService->login($email, $password);
$authService->createSession($user);
```

### 4. **ArsipService**
Business logic untuk manajemen arsip

```php
$arsipService = new ArsipService();
$result = $arsipService->createDocument($data, $file);
$documents = $arsipService->getDocumentsWithPagination(20, $filters);
```

## 🎮 Controller Pattern

Setiap controller mengikuti pattern:

```php
class ArsipController extends BaseController
{
    protected $arsipService;
    
    public function __construct()
    {
        $this->arsipService = new ArsipService();
    }
    
    public function index()
    {
        $filters = [...];
        $result = $this->arsipService->getDocumentsWithPagination(20, $filters);
        return view('arsip/index', $result);
    }
}
```

**Best Practices:**
- Minimize logic di controller
- Delegate ke services
- Handle HTTP concerns only
- Clear & concise methods

## 🗄️ Model Pattern

Models sekarang hanya untuk database operations:

```php
class ArsipNavigasi extends Model
{
    // Table & field definitions
    protected $table = 'arsip_navigasi';
    protected $allowedFields = [...];
    
    // Query methods - read operations
    public function getByCategory($category): array { }
    public function getLatestDocuments($limit): array { }
    public function searchDocuments($keyword): array { }
    
    // Callbacks & validation
    protected function setDefaults(array $data): array { }
}
```

**Guidelines:**
- NO business logic
- Only database queries
- Use type hints
- Return typed data (array, int, bool)

## 🔐 Security Improvements

### Password Security
```php
// Hash password saat register
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Verify saat login
if (password_verify($input, $hashed)) {
    // Password valid
}
```

### File Upload Security
```php
// Validasi file type, size, extension
$fileService = new FileService();
$result = $fileService->uploadFile($file, 'arsip', [
    'maxSize' => 50 * 1024 * 1024,
    'allowedExt' => ['pdf', 'doc', 'docx', 'xls', 'xlsx']
]);
```

### Input Validation
```php
// Centralized validation
$validationService = new ValidationService();
if (!$validationService->validateArsipDocument($data)) {
    $errors = $validationService->getErrors();
}
```

## 🛠️ Helper Functions

### Formatting Helpers (FormattingHelper.php)

```php
// Status badges
echo status_badge('aktif', 'arsip');  // <span class="badge bg-success">Aktif</span>

// Urgency badges
echo urgency_badge('sangat_tinggi');  // <span class="badge bg-danger">...</span>

// Access level badges
echo access_level_badge('rahasia');   // <span class="badge bg-danger">...</span>

// File utilities
echo format_file_size(1024);          // "1 KB"
echo get_file_icon('pdf');            // "fa-file-pdf text-danger"

// Date utilities
echo format_date_id('2024-01-20');    // "20 Januari 2024"
echo relative_time($date);            // "2 jam yang lalu"

// Text utilities
echo truncate_text($text, 100);       // Potong text sampai 100 karakter
echo highlight_keyword($text, $kw);   // Highlight keyword dalam text

// Role utilities
echo format_role('admin');            // "Administrator"
echo role_badge('pegawai');           // <span class="badge bg-info">...</span>

// Navigation utilities
echo is_active('/arsip');             // Aktif jika current route match
```

## 📋 Validation Examples

### Validasi Arsip
```php
$validationService->validateArsipDocument([
    'nama_file' => 'Laporan Bulanan.pdf',
    'tipe_dokumen' => 'laporan',
    'deskripsi' => 'Laporan kegiatan bulan Januari...',
    'tanggal_dokumen' => '2024-01-20',
    'kategori' => 'operasional',
    'format_file' => 'pdf',
    'status' => 'aktif',
    'akses_level' => 'internal'
]);
```

### Validasi Login
```php
$validationService->validateLogin([
    'email' => 'user@example.com',
    'password' => 'SecurePassword123'
]);
```

### Validasi Register
```php
$validationService->validateRegister([
    'nama' => 'John Doe',
    'email' => 'john@example.com',
    'password' => 'SecurePassword123',
    'password_confirm' => 'SecurePassword123'
]);
```

## 🚀 Usage Examples

### Create Dokumen Baru
```php
$arsipService = new ArsipService();

$data = [
    'nama_file' => 'Dokumen Penting',
    'tipe_dokumen' => 'nota_dinas',
    'deskripsi' => 'Deskripsi dokumen...',
    'tanggal_dokumen' => '2024-01-20',
    'kategori' => 'operasional',
    'format_file' => 'pdf',
    'status' => 'aktif',
    'akses_level' => 'internal'
];

$file = $this->request->getFile('file');
$result = $arsipService->createDocument($data, $file);

if ($result) {
    // Success
    $documentId = $result['id'];
} else {
    // Failed
    $errors = $arsipService->getValidationService()->getErrors();
}
```

### Search & Filter
```php
$filters = [
    'search' => 'keyword',
    'type' => 'laporan',
    'category' => 'operasional',
    'year' => 2024,
    'access_level' => 'internal'
];

$result = $arsipService->getDocumentsWithPagination(20, $filters);
$documents = $result['documents'];  // Paginated documents
$pager = $result['pager'];          // Pager instance
```

### User Authentication
```php
$authService = new AuthService();

// Login
$user = $authService->login('user@example.com', 'password');
if ($user) {
    $authService->createSession($user);
    // Login berhasil
} else {
    // Login gagal
}

// Check authorization
if ($authService->isAdmin($userId)) {
    // User is admin
}

// Logout
$authService->logout();
```

## 📊 Database Queries

Model menggunakan CodeIgniter Query Builder:

```php
// Get dengan filter
$this->where('kategori', $category)
     ->where('status !=', 'revisi')
     ->orderBy('tanggal_dokumen', 'DESC')
     ->findAll();

// Search dengan multiple conditions
$this->groupStart()
     ->like('nama_file', $keyword)
     ->orLike('deskripsi', $keyword)
     ->orLike('tag', $keyword)
  ->groupEnd()
  ->orderBy('tanggal_dokumen', 'DESC')
  ->findAll();

// Count
$this->where('status', 'aktif')
     ->countAllResults();

// Pagination
$this->where('status !=', 'revisi')
     ->orderBy('tanggal_dokumen', 'DESC')
     ->paginate(20);
```

## 🧪 Testing Recommendations

### Unit Tests (untuk Services)
```php
public function testUploadFile_ValidFile_ReturnFileInfo()
{
    // Test successful file upload
}

public function testUploadFile_InvalidFile_ReturnFalse()
{
    // Test invalid file handling
}

public function testValidateArsipDocument_ValidData_ReturnTrue()
{
    // Test validation success
}
```

### Feature Tests (untuk Controllers)
```php
public function testCreateDocument_ValidInput_RedirectToView()
{
    // Test create document flow
}

public function testLogin_ValidCredentials_CreateSession()
{
    // Test login flow
}
```

## 🔍 Error Handling

Semua services menggunakan try-catch dan logging:

```php
try {
    // Perform operation
    $result = $this->arsipModel->insert($data);
    
    if (!$result) {
        return false;
    }
    
    return $this->arsipModel->find($insertId);
} catch (Exception $e) {
    log_message('error', 'Operation failed: ' . $e->getMessage());
    return false;
}
```

## 📝 Coding Standards

Dokumentasi lengkap coding standards tersedia di `CODING_STANDARDS.php`:

- Naming conventions
- Code style & formatting
- PHPDoc documentation
- File structure
- Security practices
- Testing guidelines

## 🔄 Upgrade Guide

Jika mengupgrade dari versi lama:

1. **Controllers**: Gunakan service classes untuk business logic
2. **Models**: Hapus business logic, hanya gunakan untuk queries
3. **Validation**: Pindahkan ke ValidationService
4. **File Upload**: Gunakan FileService
5. **Authentication**: Gunakan AuthService

## 📚 Related Files

- `CODING_STANDARDS.php` - Coding standards & best practices
- `app/Services/` - Business logic services
- `app/Helpers/FormattingHelper.php` - Helper functions
- `app/Controllers/` - Request handlers
- `app/Models/` - Database models

## 🤝 Contributing

Ketika menambah fitur baru:

1. Buat service class untuk business logic
2. Buat model methods untuk database operations
3. Gunakan service di controller
4. Follow coding standards
5. Add helper functions jika diperlukan
6. Document dengan PHPDoc

## 📞 Support

Untuk pertanyaan atau issues:
1. Check dokumentasi
2. Check CODING_STANDARDS.php
3. Review service implementations
4. Check error logs
