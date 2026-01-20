# PANDUAN DEVELOPMENT - ARSIP NAVIGASI

## 🚀 Memulai

### Prerequisites
- PHP 8.1+
- MySQL 5.7+
- Composer

### Installation

```bash
# Clone repository
git clone <repo-url>
cd arsip-navigasi

# Install dependencies
composer install

# Copy env file
cp env .env

# Generate app key (jika diperlukan)
php spark key:generate

# Run migrations
php spark migrate

# Seed database (optional)
php spark db:seed SampleSeeder
```

## 📁 Project Structure

```
arsip-navigasi/
├── app/
│   ├── Config/              # Configuration files
│   ├── Controllers/         # HTTP request handlers
│   ├── Filters/            # Route middleware
│   ├── Helpers/            # Utility functions
│   ├── Libraries/          # Custom libraries
│   ├── Models/             # Database models
│   ├── Services/           # Business logic (NEW)
│   └── Views/              # Templates
├── public/                 # Web root
├── tests/                  # Unit & feature tests
├── writable/               # Cache, logs, uploads
├── CODING_STANDARDS.php    # Coding standards (NEW)
├── DOKUMENTASI_REFACTORED.md  # Detailed documentation (NEW)
└── composer.json           # Dependencies
```

## 🏗️ Architecture Pattern

### Service Layer Pattern

```
HTTP Request
    ↓
Controller (HTTP handling)
    ↓
Service (Business Logic)
    ↓
Model (Database queries)
    ↓
Database
```

### Responsibilities

**Controller:**
- Accept HTTP requests
- Call services
- Return responses (view/JSON/redirect)

**Service:**
- Business logic
- Data validation
- Error handling & logging
- Orchestrate models

**Model:**
- Database queries only
- Validation rules
- Relationships
- NO business logic

## 💡 Development Guidelines

### 1. Creating a New Feature

#### Step 1: Create Model
```php
// app/Models/NewFeature.php
class NewFeature extends Model
{
    protected $table = 'new_features';
    protected $allowedFields = ['name', 'description'];
    
    public function getActive(): array { }
    public function getByCategory($category): array { }
}
```

#### Step 2: Create Service
```php
// app/Services/NewFeatureService.php
class NewFeatureService
{
    protected $model;
    protected $validationService;
    
    public function create(array $data) { }
    public function update(int $id, array $data) { }
    public function delete(int $id): bool { }
}
```

#### Step 3: Create Controller
```php
// app/Controllers/NewFeature.php
class NewFeature extends BaseController
{
    protected $service;
    
    public function __construct()
    {
        $this->service = new NewFeatureService();
    }
    
    public function index() { }
    public function create() { }
    public function store() { }
}
```

#### Step 4: Add Routes
```php
// app/Config/Routes.php
$routes->resource('new-feature');
```

### 2. Adding Validation

```php
// app/Services/ValidationService.php
public function validateNewFeature(array $data): bool
{
    $rules = [
        'name' => 'required|string|max_length[255]',
        'description' => 'required|string|min_length[10]',
    ];
    
    $messages = [
        'name' => [
            'required' => 'Nama harus diisi',
        ],
    ];
    
    return $this->validate($data, $rules, $messages);
}
```

### 3. Error Handling

```php
// In Service
try {
    $result = $this->model->insert($data);
    
    if (!$result) {
        return false;
    }
    
    return $this->model->find($result);
} catch (Exception $e) {
    log_message('error', 'Insert failed: ' . $e->getMessage());
    return false;
}
```

```php
// In Controller
$result = $this->service->create($data);

if (!$result) {
    return redirect()->back()
                   ->withInput()
                   ->with('error', 'Gagal membuat data');
}

return redirect()->to('/feature')->with('success', 'Berhasil membuat data');
```

### 4. Using Helper Functions

```php
// app/Helpers/FormattingHelper.php

// Status badge
echo status_badge('aktif', 'arsip');

// File size
echo format_file_size(1024 * 1024);  // "1 MB"

// Date formatting
echo format_date_id('2024-01-20');   // "20 Januari 2024"

// Text utilities
echo truncate_text($text, 100);
echo highlight_keyword($text, 'keyword');
```

## 🧪 Testing

### Unit Testing Services

```php
// tests/unit/ArsipServiceTest.php
class ArsipServiceTest extends CIUnitTestCase
{
    public function testCreateDocument_ValidData_ReturnDocument()
    {
        $service = new ArsipService();
        
        $data = [
            'nama_file' => 'Document.pdf',
            'tipe_dokumen' => 'laporan',
            // ...
        ];
        
        $result = $service->createDocument($data, null);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('id', $result);
    }
    
    public function testCreateDocument_InvalidData_ReturnFalse()
    {
        $service = new ArsipService();
        
        $result = $service->createDocument([], null);
        
        $this->assertFalse($result);
    }
}
```

### Feature Testing Controllers

```php
// tests/feature/ArsipControllerTest.php
class ArsipControllerTest extends FeatureTestCase
{
    public function testIndex_Authenticated_ReturnView()
    {
        $result = $this->actingAs($user)
                      ->get('/arsip');
        
        $result->assertStatus(200);
        $result->assertSee('Arsip Dokumentasi');
    }
    
    public function testCreate_Unauthenticated_Redirect()
    {
        $result = $this->get('/arsip/create');
        
        $result->assertRedirect('/auth/login');
    }
}
```

## 🔒 Security Best Practices

### Input Validation
```php
// Always validate user input
$validationService->validateArsipDocument($data);
```

### Password Security
```php
// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Verify password
password_verify($input, $hashed);
```

### File Upload Security
```php
// Validate file before upload
$fileService->uploadFile($file, 'category', [
    'maxSize' => 50 * 1024 * 1024,
    'allowedExt' => ['pdf', 'doc', 'docx']
]);
```

### SQL Injection Prevention
```php
// Use query builder (automatic escaping)
$this->where('email', $email)
     ->find();

// Use parameterized queries
$this->query('SELECT * FROM users WHERE email = ?', [$email]);

// NEVER use string concatenation
// ❌ BAD:  ->where("email = '$email'")
```

### CSRF Protection
```php
<!-- In forms -->
<?= csrf_field() ?>

<!-- In AJAX -->
headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
}
```

## 🐛 Debugging

### Logging

```php
// Log levels
log_message('alert', 'Alert message');     // Action diperlukan segera
log_message('critical', 'Critical error');  // Kondisi kritis
log_message('error', 'Error occurred');     // Runtime error
log_message('warning', 'Warning');          // Warning
log_message('notice', 'Notice');            // Normal tapi significant
log_message('info', 'Info');                // Informational
log_message('debug', 'Debug info');         // Debug level
```

### Debugging in Controller

```php
public function store()
{
    $data = $this->request->getPost();
    
    // Dump variables
    dump($data);          // Pretty print
    dd($data);           // Dump and die
    
    // Or use logging
    log_message('debug', 'Data received: ' . json_encode($data));
}
```

### View Debugging

```html
<!-- In views -->
<?php dump($data); ?>
<?php dd($data); ?>
```

## 📝 Code Examples

### Complete Feature: Create, Read, Update, Delete

#### 1. Model
```php
class Article extends Model
{
    protected $table = 'articles';
    protected $allowedFields = ['title', 'content', 'author_id', 'status'];
    
    public function getPublished(): array
    {
        return $this->where('status', 'published')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
```

#### 2. Service
```php
class ArticleService
{
    protected $articleModel;
    protected $validationService;
    
    public function __construct()
    {
        $this->articleModel = new Article();
        $this->validationService = new ValidationService();
    }
    
    public function create(array $data)
    {
        if (!$this->validationService->validate($data, [
            'title' => 'required|max_length[255]',
            'content' => 'required|min_length[20]',
        ])) {
            return false;
        }
        
        $data['author_id'] = session()->get('user_id');
        return $this->articleModel->insert($data) 
            ? $this->articleModel->find($this->articleModel->getInsertID())
            : false;
    }
    
    public function update(int $id, array $data): bool
    {
        if (!$this->articleModel->find($id)) {
            return false;
        }
        
        return $this->articleModel->update($id, $data);
    }
    
    public function delete(int $id): bool
    {
        return $this->articleModel->delete($id);
    }
}
```

#### 3. Controller
```php
class ArticleController extends BaseController
{
    protected $service;
    
    public function __construct()
    {
        $this->service = new ArticleService();
    }
    
    public function index()
    {
        return view('articles/index', [
            'articles' => $this->service->getPublished()
        ]);
    }
    
    public function create()
    {
        return view('articles/create');
    }
    
    public function store()
    {
        $result = $this->service->create($this->request->getPost());
        
        return $result 
            ? redirect()->to('/articles/' . $result['id'])
                       ->with('success', 'Article created')
            : redirect()->back()
                       ->withInput()
                       ->with('error', 'Failed to create article');
    }
}
```

## 🚀 Performance Tips

### Database Queries
```php
// ✅ Good: Use select only needed columns
$this->select('id, title, created_at')
     ->findAll();

// ✅ Good: Use pagination
$this->paginate(20);

// ❌ Bad: Select all columns
$this->findAll();

// ❌ Bad: Select without limit
$this->like('title', $keyword)->findAll();
```

### Caching
```php
// Cache expensive queries
$key = 'articles_published';
$articles = cache($key);

if (!$articles) {
    $articles = $this->getPublished();
    cache()->save($key, $articles, 3600);  // 1 hour
}
```

### Indexing
```sql
-- Add indexes untuk frequently queried columns
ALTER TABLE articles ADD INDEX idx_status (status);
ALTER TABLE articles ADD INDEX idx_created_at (created_at);
ALTER TABLE articles ADD FULLTEXT INDEX idx_title (title);
```

## 📚 Resources

- [CodeIgniter 4 Documentation](https://codeigniter.com/user_guide/)
- [PHP Best Practices](https://www.php.net/manual/en/index.php)
- [OWASP Security](https://owasp.org/)

## 🤝 Contributing

1. Create feature branch: `git checkout -b feature/new-feature`
2. Make changes following coding standards
3. Write tests
4. Commit with descriptive message
5. Push to branch
6. Create Pull Request

## 📋 Checklist Before Committing

- [ ] Code follows CODING_STANDARDS.php
- [ ] All validation added
- [ ] Error handling implemented
- [ ] Logging added
- [ ] PHPDoc comments added
- [ ] Tests written
- [ ] No hardcoded values
- [ ] No SQL injection vulnerable code
- [ ] No password in logs/comments

---

**Last Updated:** January 2024  
**Version:** 1.0 (Refactored)
