# Context Nâng Cấp Hệ Thống Exam (Product-Level Roadmap)

## Trạng thái hiện tại (MVP - Core Engine hoàn thành \~70%)

### Các chức năng đã triển khai

-   Survey CRUD
-   Question CRUD (thêm thủ công + import AIKEN)
-   Option lưu đáp án đúng bằng `correct_option_id`
-   Submission system
-   Timer countdown (frontend)
-   Auto submit khi hết thời gian
-   Server-side time validation
-   Scoring logic đã fix và hoạt động đúng
-   Random question order cho mỗi submission
-   Cơ chế bảo vệ cơ bản chống double submit

------------------------------------------------------------------------

# Mục tiêu: Nâng cấp thành Product-Level SaaS System

## 1. Admin Management Interface

### Các chức năng cần có

-   Admin dashboard
-   Quản lý users (CRUD)
-   Quản lý surveys
-   Xem submissions & statistics
-   System configuration panel

### Ảnh hưởng đến kiến trúc (Architectural Impact)

-   Role-based middleware
-   Admin-specific routes
-   Bổ sung Analytics layer

------------------------------------------------------------------------

## 2. Multi-Role User System (RBAC)

### Các vai trò (Roles)

-   Admin
-   Teacher / HR (Exam Creator)
-   Participant (Exam Taker)

### Thay đổi cần thực hiện

-   Thêm cột `role` vào bảng users
-   Middleware kiểm tra role
-   Policies cho model authorization
-   Data scoping theo từng role

------------------------------------------------------------------------

## 3. Question Bank (Thay đổi kiến trúc lớn)

### Vấn đề hiện tại

Question đang được gắn trực tiếp với survey.

### Nâng cấp cần thực hiện

-   Xây dựng Central question bank
-   Thêm Category / Tag system
-   Tạo Survey-Question pivot table
-   Snapshot question khi exam bắt đầu
-   Version control khi chỉnh sửa question

Đây là một database refactor quan trọng.

------------------------------------------------------------------------

## 4. Exam Board Customization (UI Design Layer)

### Các chức năng

-   Tùy chỉnh Theme color
-   Upload Logo
-   Tùy chỉnh Header / Footer
-   Tùy chỉnh Intro screen
-   Cấu hình giao diện bằng JSON-based layout config

------------------------------------------------------------------------

## 5. Authentication Upgrade

### Các chức năng

-   Manual registration
-   Email verification
-   Password reset
-   OAuth (Google, GitHub, ...)
-   Có thể bổ sung 2FA trong tương lai

------------------------------------------------------------------------

# Đánh giá độ khó (1--5)

  Feature                 Difficulty
  ----------------------- ------------
  Admin UI                2.5
  RBAC                    3.5
  Question Bank           4
  Exam UI Customization   3
  OAuth + Email Verify    4

------------------------------------------------------------------------

# Thứ tự phát triển chiến lược (Strategic Development Order)

1.  Implement RBAC
2.  Refactor sang Question Bank
3.  Xây dựng Admin Dashboard
4.  Bổ sung OAuth & Email Verification
5.  Thêm Exam UI Customization

------------------------------------------------------------------------

# Ước lượng mức độ hoàn thành hiện tại

-   Internal Tool Level: \~85%
-   Full SaaS Product Level: \~65--70%

------------------------------------------------------------------------

# Mục tiêu của giai đoạn phát triển tiếp theo

Chuyển đổi từ:

Single-survey exam engine

Thành:

Multi-role, scalable, production-ready exam SaaS system
