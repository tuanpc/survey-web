# Survey Platform – Project Context (MVP Locked)

---

## 1. Mục tiêu dự án

Xây dựng một web application cho:

- Giáo viên
- HR
- Doanh nghiệp nhỏ

Hệ thống cho phép:

- Tạo survey / exam
- Public link cho người tham gia
- Chấm điểm tự động
- Xếp hạng và xem kết quả

Mục tiêu hiện tại:

> Xây dựng MVP chạy được trên shared hosting (cPanel).

---

## 2. Phạm vi loại trừ (Out of Scope)

KHÔNG bao gồm:

- SaaS architecture
- Multi-tenant
- Organization management
- Billing system
- Microservices
- Kubernetes
- High concurrency scaling
- AI-based scoring
- Advanced analytics

Chỉ tập trung hoàn thành MVP.

---

## 3. Tech Stack (Locked)

Backend:
- Laravel (PHP)
- MySQL

Frontend:
- Blade
- Tailwind (Laravel Breeze default)
- JavaScript cơ bản (countdown timer)

Authentication:
- Laravel Breeze

Permission:
- spatie/laravel-permission

Deployment:
- Shared hosting (cPanel)

---

## 4. Build Track – 6 Phases (Locked)

### PHASE 1 – Foundation
- Setup môi trường local
- Create Laravel project
- Install authentication (Breeze)
- Install permission
- Test login/register

Output:
Authentication hoạt động.

---

### PHASE 2 – Core Survey Structure
- Thiết kế database schema
- Tạo tables:
  - surveys
  - questions
  - question_options
- Implement CRUD cơ bản

Output:
Creator tạo được survey và câu hỏi.

---

### PHASE 3 – AIKEN Import
- Implement AIKEN parser
- Import bulk questions

Output:
Import thành công > 50 câu hỏi.

---

### PHASE 4 – Exam Engine
- Tạo tables:
  - submissions
  - submission_answers
- Implement:
  - Start exam
  - Countdown timer
  - Submit exam

Output:
Participant làm bài được.

---

### PHASE 5 – Scoring & Ranking
- Server-side scoring
- Lưu score vào submissions
- Query ranking

Output:
Leaderboard hoạt động.

---

### PHASE 6 – Report & Deployment
- Dashboard cơ bản
- Thống kê đơn giản
- Build production
- Upload lên cPanel

Output:
App chạy production thành công.

---

## 5. MVP Functional Scope

### Creator (Teacher / HR)

- Register / Login
- Create survey
- Set title, description
- Configure:
  - start_time
  - end_time
  - duration_minutes
- Add questions:
  - Manual
  - AIKEN import
- Publish survey
- View results

---

### Participant

- Access via public link
- Login hoặc nhập email
- Start exam
- Countdown timer
- Submit answers
- View score (nếu bật)

---

## 6. Database Entities (MVP Only)

Core tables:

- users (Laravel default)
- surveys
- questions
- question_options
- submissions
- submission_answers

Permission tables (Spatie):

- roles
- permissions
- model_has_roles
- model_has_permissions

Không thêm bảng ngoài danh sách này nếu chưa có yêu cầu mới.

---

## 7. Working Rules With AI

Mỗi task khi làm việc với AI phải có:

Layer:
- Product
- Workflow
- Data
- Application
- Infrastructure

Task:
- Mô tả cụ thể, phạm vi nhỏ

Output:
- Schema / Migration / Code / Text (phải chỉ rõ)

Constraint:
- Không mở rộng scope
- Không nhảy layer
- Không đề xuất tính năng ngoài yêu cầu

---

## 8. Development Order (Strict)

Phải theo đúng thứ tự:

1. Lock MVP
2. Lock Workflow
3. Lock Database Schema
4. Implement từng module nhỏ
5. Test
6. Deploy

Không redesign giữa chừng.
Không thêm feature ngoài MVP.

---

## 9. Definition of Done (MVP)

MVP hoàn thành khi:

- Creator tạo được survey
- Participant làm bài được
- Hệ thống tính điểm đúng
- Có ranking
- Deploy thành công lên shared hosting

Không cần thêm bất kỳ tính năng nào khác.

---

END OF CONTEXT