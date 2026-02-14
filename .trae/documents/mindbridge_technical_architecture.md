# MindBridge - Technical Architecture Document

## 1. Architecture Design

```mermaid
graph TD
    A[User Browser] --> B[Laravel 11 Application]
    B --> C[MySQL Database]
    B --> D[Blade Template Engine]
    D --> E[Tailwind CSS]
    
    subgraph "Frontend Layer"
        D
        E
    end
    
    subgraph "Backend Layer"
        B
    end
    
    subgraph "Data Layer"
        C
    end
```

## 2. Technology Description

- **Backend**: Laravel 11.x dengan Eloquent ORM
- **Frontend**: Blade Template Engine + Tailwind CSS 3.x
- **Database**: MySQL 8.0
- **Authentication**: Laravel Breeze (custom implementation) + Laravel Sanctum (untuk API)
- **Validation**: Laravel Form Request Validation
- **Initialization Tool**: Laravel Installer
- **API Framework**: Laravel Sanctum untuk token-based authentication

## 3. Route Definitions

| Route | Purpose |
|-------|---------|
| /login | Halaman login multi-role |
| /dashboard | Dashboard berdasarkan role user |
| /admin/questions | Manajemen bank soal |
| /admin/users | Manajemen akun Psikolog & Konselor |
| /admin/instruments | Manajemen paket instrumen |
| /psychologist/assessments | Review hasil asesmen |
| /psychologist/counseling-points | Kelola poin konseling |
| /psychologist/schedules | Jadwal intervensi berat |
| /counselor/users | Pendaftaran user ke asesmen |
| /counselor/checklist | Checklist poin konseling |
| /counselor/escalate | Form eskalasi kasus |
| /user/assessment | Pengisian asesmen digital |
| /user/schedule | Jadwal konseling user |
| /assessments/{id} | Detail hasil asesmen |
| /reports/payroll | Laporan gaji konselor |

## 4. API definitions (Mobile-Ready RESTful API)

### 4.1 API Standards

**Base URL**: `/api/v1/`

**Standard Response Format**:
```json
{
  "success": true,
  "message": "Operation successful",
  "data": {},
  "errors": null
}
```

**Error Response Format**:
```json
{
  "success": false,
  "message": "Validation error",
  "data": null,
  "errors": {
    "field_name": ["Error message"]
  }
}
```

### 4.2 Authentication API

#### User Registration & Login
```
POST /api/v1/auth/register
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| name | string | true | Nama lengkap |
| email | string | true | Email user |
| password | string | true | Password (min 8 karakter) |
| role | string | true | Role: user |

```
POST /api/v1/auth/login
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| email | string | true | Email user |
| password | string | true | Password user |

Response:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| token | string | Bearer token untuk autentikasi |
| token_type | string | Token type (Bearer) |
| expires_in | integer | Token expiry time (seconds) |
| user | object | Data user yang login |

```
POST /api/v1/auth/logout
```

Headers: `Authorization: Bearer {token}`

### 4.3 User Management API (Admin)

#### Staff Management
```
GET /api/v1/admin/staff
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| role | string | Filter by role: psychologist/counselor |
| is_active | boolean | Filter by status |
| search | string | Search by name/email |

```
POST /api/v1/admin/staff
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| name | string | true | Nama lengkap staff |
| email | string | true | Email staff |
| password | string | true | Password staff |
| role | string | true | Role: psychologist/counselor |
| is_active | boolean | false | Status aktif (default: true) |

```
PUT /api/v1/admin/staff/{id}
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|
| name | string | false | Nama lengkap staff |
| email | string | false | Email staff |
| is_active | boolean | false | Status aktif/non-aktif |

```
DELETE /api/v1/admin/staff/{id}
```

### 4.4 Assessment API

#### Bank Soal Management
```
GET /api/v1/admin/questions
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| type | string | Filter by type: likert/multiple_choice/essay |
| is_active | boolean | Filter by status |

```
POST /api/v1/admin/questions
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| content | string | true | Isi pertanyaan |
| type | string | true | Tipe: likert/multiple_choice/essay |
| options | json | false | Opsi untuk multiple choice |

#### Paket Instrumen
```
GET /api/v1/admin/instruments
```

```
POST /api/v1/admin/instruments
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| name | string | true | Nama paket |
| description | string | true | Deskripsi paket |
| price | decimal | true | Harga paket |
| question_ids | array | true | Array ID pertanyaan |

#### Assessment Registration & Submission
```
POST /api/v1/counselor/registrations
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| user_id | uuid | true | ID user yang didaftarkan |
| instrument_id | uuid | true | ID paket instrumen |

```
GET /api/v1/assessments/pending
```

```
POST /api/v1/assessments/submit
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| registration_id | uuid | true | ID registrasi asesmen |
| answers | array | true | Array jawaban dengan question_id dan value |

#### Assessment Results
```
GET /api/v1/assessments/{id}
```

```
GET /api/v1/assessments/user/{user_id}
```

### 4.5 Counseling API

#### Counseling Points Management
```
POST /api/v1/psychologist/counseling-points
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| assessment_id | uuid | true | ID hasil asesmen |
| point_text | string | true | Teks poin konseling |
| priority | string | false | Prioritas: low/medium/high |

```
PUT /api/v1/psychologist/counseling-points/{id}/complete
```

#### Counseling Checklist
```
GET /api/v1/counselor/checklist/{registration_id}
```

```
PUT /api/v1/counselor/checklist/{point_id}/check
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|
| notes | string | false | Catatan konselor |

### 4.6 Escalation API

#### Schedule Management
```
GET /api/v1/psychologist/schedules
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| date | date | Filter by specific date |
| is_booked | boolean | Filter by booking status |

```
POST /api/v1/psychologist/schedules
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| schedule_date | date | true | Tanggal jadwal |
| start_time | time | true | Waktu mulai |
| end_time | time | true | Waktu selesai |

#### Case Escalation
```
POST /api/v1/counselor/escalations
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|-------------|-------------|-------------|
| registration_id | uuid | true | ID registrasi kasus |
| reason | string | true | Alasan eskalasi |
| schedule_id | uuid | true | ID jadwal psikolog |

### 4.7 Payroll API

#### Payroll Reports
```
GET /api/v1/admin/payroll/reports
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| month | string | Format: YYYY-MM |
| counselor_id | uuid | Filter by specific counselor |

```
GET /api/v1/counselor/payroll/my-reports
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|-------------|-------------|
| month | string | Format: YYYY-MM |

```
PUT /api/v1/admin/payroll/{id}/mark-paid
```

## 5. Server Architecture Diagram

```mermaid
graph TD
    A[Client Browser] --> B[Route Layer]
    B --> C[Controller Layer]
    C --> D[Service Layer]
    C --> E[Validation Layer]
    D --> F[Repository Layer]
    F --> G[(MySQL Database)]
    
    subgraph "Laravel Application"
        B
        C
        D
        E
        F
    end
```

## 6. Data Model

### 6.1 Data Model Definition

```mermaid
erDiagram
    USERS ||--o{ ASSESSMENTS : takes
    USERS ||--o{ COUNSELING_SESSIONS : attends
    USERS ||--o{ ESCALATIONS : creates
    ASSESSMENTS ||--o{ ANSWERS : contains
    ASSESSMENTS ||--o{ COUNSELING_POINTS : generates
    INSTRUMENTS ||--o{ ASSESSMENT_REGISTRATIONS : has
    INSTRUMENTS }o--o{ QUESTIONS : contains
    COUNSELORS ||--o{ PAYROLL_RECORDS : receives
    PSYCHOLOGISTS ||--o{ SCHEDULES : manages
    SCHEDULES ||--o{ ESCALATIONS : booked_for

    USERS {
        uuid id PK
        string email UK
        string password
        string name
        string role
        boolean is_active
        timestamp created_at
    }
    
    QUESTIONS {
        uuid id PK
        text content
        string type
        json options
        boolean is_active
    }
    
    INSTRUMENTS {
        uuid id PK
        string name
        text description
        decimal price
        boolean is_active
    }
    
    ANSWERS {
        uuid id PK
        uuid assessment_id FK
        uuid question_id FK
        string value
        timestamp created_at
    }
    
    COUNSELING_POINTS {
        uuid id PK
        uuid assessment_id FK
        text point_text
        boolean is_completed
        uuid created_by FK
        timestamp created_at
    }
    
    SCHEDULES {
        uuid id PK
        uuid psychologist_id FK
        date schedule_date
        time start_time
        time end_time
        boolean is_booked
        uuid booked_by FK
    }
    
    PAYROLL_RECORDS {
        uuid id PK
        uuid counselor_id FK
        string month_year
        decimal assessment_fee
        decimal escalation_fee
        decimal total_amount
        boolean is_paid
    }
```

### 6.2 Data Definition Language

#### Users Table
```sql
CREATE TABLE users (
    id UUID PRIMARY KEY DEFAULT UUID(),
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'psychologist', 'counselor', 'user') NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
```

#### Questions Table
```sql
CREATE TABLE questions (
    id UUID PRIMARY KEY DEFAULT UUID(),
    content TEXT NOT NULL,
    type ENUM('likert', 'multiple_choice', 'essay') NOT NULL,
    options JSON,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE INDEX idx_questions_type ON questions(type);
CREATE INDEX idx_questions_active ON questions(is_active);
```

#### Instruments Table
```sql
CREATE TABLE instruments (
    id UUID PRIMARY KEY DEFAULT UUID(),
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE INDEX idx_instruments_active ON instruments(is_active);
```

#### Instrument Questions (Pivot Table)
```sql
CREATE TABLE instrument_questions (
    id UUID PRIMARY KEY DEFAULT UUID(),
    instrument_id UUID NOT NULL,
    question_id UUID NOT NULL,
    question_order INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (instrument_id) REFERENCES instruments(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_instrument_question (instrument_id, question_id)
);

CREATE INDEX idx_instrument_questions_instrument ON instrument_questions(instrument_id);
CREATE INDEX idx_instrument_questions_question ON instrument_questions(question_id);
```

#### Assessment Registrations Table
```sql
CREATE TABLE assessment_registrations (
    id UUID PRIMARY KEY DEFAULT UUID(),
    user_id UUID NOT NULL,
    instrument_id UUID NOT NULL,
    counselor_id UUID NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'escalated') DEFAULT 'pending',
    registration_date DATE NOT NULL,
    completion_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (instrument_id) REFERENCES instruments(id) ON DELETE CASCADE,
    FOREIGN KEY (counselor_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_assessment_registrations_user ON assessment_registrations(user_id);
CREATE INDEX idx_assessment_registrations_counselor ON assessment_registrations(counselor_id);
CREATE INDEX idx_assessment_registrations_status ON assessment_registrations(status);
```

#### Answers Table
```sql
CREATE TABLE answers (
    id UUID PRIMARY KEY DEFAULT UUID(),
    registration_id UUID NOT NULL,
    question_id UUID NOT NULL,
    value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES assessment_registrations(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

CREATE INDEX idx_answers_registration ON answers(registration_id);
CREATE INDEX idx_answers_question ON answers(question_id);
```

#### Counseling Points Table
```sql
CREATE TABLE counseling_points (
    id UUID PRIMARY KEY DEFAULT UUID(),
    registration_id UUID NOT NULL,
    point_text TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    is_completed BOOLEAN DEFAULT false,
    created_by UUID NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES assessment_registrations(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_counseling_points_registration ON counseling_points(registration_id);
CREATE INDEX idx_counseling_points_creator ON counseling_points(created_by);
CREATE INDEX idx_counseling_points_completed ON counseling_points(is_completed);
```

#### Schedules Table
```sql
CREATE TABLE schedules (
    id UUID PRIMARY KEY DEFAULT UUID(),
    psychologist_id UUID NOT NULL,
    schedule_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_booked BOOLEAN DEFAULT false,
    booked_by UUID,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (psychologist_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booked_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE INDEX idx_schedules_psychologist ON schedules(psychologist_id);
CREATE INDEX idx_schedules_date ON schedules(schedule_date);
CREATE INDEX idx_schedules_booked ON schedules(is_booked);
```

#### Escalations Table
```sql
CREATE TABLE escalations (
    id UUID PRIMARY KEY DEFAULT UUID(),
    registration_id UUID NOT NULL,
    reason TEXT NOT NULL,
    schedule_id UUID,
    status ENUM('pending', 'scheduled', 'completed') DEFAULT 'pending',
    created_by UUID NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES assessment_registrations(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_escalations_registration ON escalations(registration_id);
CREATE INDEX idx_escalations_schedule ON escalations(schedule_id);
CREATE INDEX idx_escalations_status ON escalations(status);
```

#### Payroll Records Table
```sql
CREATE TABLE payroll_records (
    id UUID PRIMARY KEY DEFAULT UUID(),
    counselor_id UUID NOT NULL,
    month_year VARCHAR(7) NOT NULL,
    assessment_fee DECIMAL(10,2) DEFAULT 0.00,
    escalation_fee DECIMAL(10,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    is_paid BOOLEAN DEFAULT false,
    paid_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (counselor_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_counselor_month (counselor_id, month_year)
);

CREATE INDEX idx_payroll_counselor ON payroll_records(counselor_id);
CREATE INDEX idx_payroll_month ON payroll_records(month_year);
CREATE INDEX idx_payroll_paid ON payroll_records(is_paid);
```

### Initial Data
```sql
-- Insert default admin (untuk first-time setup)
-- Note: Hanya admin yang dapat membuat akun Psikolog & Konselor
INSERT INTO users (email, password, name, role) VALUES 
('admin@mindbridge.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin');

-- Insert sample questions
INSERT INTO questions (content, type, options) VALUES 
('Seberapa sering Anda merasa cemas dalam 2 minggu terakhir?', 'likert', '{"scale": "1-5", "labels": ["Tidak Pernah", "Jarang", "Kadang-kadang", "Sering", "Sangat Sering"]}'),
('Apa yang menjadi sumber stres utama Anda saat ini?', 'essay', null);

-- Insert sample instrument
INSERT INTO instruments (name, description, price) VALUES 
('Depression Anxiety Stress Scale', 'Instrumen untuk mengukur tingkat depresi, kecemasan, dan stres', 150000.00);
```