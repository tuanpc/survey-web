## Exam System – Kiến trúc hiện tại & Kế hoạch nâng cấp (Unified Guide)

Tài liệu này **hợp nhất bức tranh kiến trúc hiện tại** của hệ thống Exam/Survey với **roadmap nâng cấp lên Product-Level SaaS**.

- **Không thay thế** tài liệu cũ `exam_system_upgrade_context.md` (giữ lại như historical context).
- **Tập trung** vào các mục tiêu đã liệt kê: Admin Interface, RBAC, Question Bank, Exam UI Customization, Authentication Upgrade.

---

### 1. Ảnh hưởng của tài liệu này tới roadmap cũ

- Chuẩn hoá lại phần **RBAC**:
  - Thực tế hệ thống đang dùng **Spatie Laravel Permission** (roles/permissions, middleware `role`, `permission`, `role_or_permission`).
  - Không còn phù hợp với ý tưởng ban đầu là chỉ thêm cột `role` vào bảng `users`.
- Giữ nguyên **goal/feature** của roadmap cũ, nhưng cập nhật **implementation strategy** để bám sát kiến trúc Laravel 12 + Spatie hiện tại.

Khi có xung đột giữa:

- Tài liệu cũ `exam_system_upgrade_context.md`
- Và tài liệu này

→ **Ưu tiên làm theo tài liệu hợp nhất này**, trừ khi có quyết định kiến trúc mới hơn.

---

### 2. Kiến trúc hiện tại (summary ngắn gọn)

#### 2.1. Stack công nghệ

- **Backend**
  - PHP **8.2+**, **Laravel 12** (kiểu bootstrap `Application::configure()` trong `bootstrap/app.php`).
  - Auth scaffolding: **Laravel Breeze**.
  - RBAC: **Spatie Laravel Permission 6.x** (roles, permissions, middleware alias trong `bootstrap/app.php`).
- **Frontend**
  - **Vite** + **Tailwind CSS** + **Alpine.js**.
  - Blade templates (không dùng SPA/Inertia).
- **Hạ tầng**
  - ORM: **Eloquent**, không dùng raw SQL.
  - Default DB: `sqlite` (dev), nhưng đã có config cho MySQL/Postgres/SQL Server.
  - Queue & cache: default **database**, đã chuẩn bị cấu hình Redis.
  - Mail: có đầy đủ cấu hình provider (SMTP, SES, Postmark, Resend, …), module exam hiện tại không phụ thuộc mạnh.

#### 2.2. Domain Exam/Survey

- **Entities chính**
  - `User`: dùng `HasRoles` (Spatie), có quan hệ `hasMany(Survey)`.
  - `Survey`: đại diện cho một kỳ thi / khảo sát.
  - `Question`: gắn trực tiếp với `Survey` qua `survey_id`.
  - `QuestionOption`: các lựa chọn, có cờ `is_correct` và được liên kết với `Question`.
  - `Submission`: một lần làm bài (per user per survey), lưu:
    - `question_order` (mảng ID câu hỏi đã random),
    - `option_order` (map `question_id => [option_ids random]`),
    - `score`, `started_at`, `submitted_at`.
  - `SubmissionAnswer`: chi tiết lựa chọn cho từng câu hỏi trong một submission.

- **Luồng nghiệp vụ chính**
  - Admin/Teacher tạo survey + câu hỏi (thủ công hoặc import **AIKEN**).
  - Participant:
    - Vào exam, được random thứ tự câu hỏi + option,
    - Làm bài với **timer** (frontend) + **server-side time validation**,
    - Nộp bài → hệ thống chấm điểm dựa trên `correct_option_id`.
  - Cơ chế chống:
    - **Double start** (chỉ cho một submission đang active),
    - **Hack thời gian nộp** (giới hạn bằng `started_at + duration_minutes`).

#### 2.3. Routing & RBAC hiện tại

- **Routing**
  - Chỉ có `web.php` (chưa có `api.php`), phù hợp cho web app server-rendered.
  - Nhóm route:
    - `['auth', 'role:admin|teacher']`: CRUD survey, quản lý câu hỏi, publish, leaderboard.
    - `['auth', 'role:admin|teacher|participant']`: profile, exam (show/start/take/submit).
  - Auth routes (register/login/forgot/reset/email verification) đến từ Breeze (`auth.php`).

- **RBAC thực tế**
  - Dùng **Spatie Permission**:
    - Bảng `roles`, `permissions`, `model_has_roles`, …
    - Trait `HasRoles` trên `User`.
    - Middleware `role:admin|teacher|participant` cho từng nhóm route.
  - **Policies**
    - `SurveyPolicy` enforce:
      - Admin: toàn quyền với survey.
      - Teacher: chỉ thao tác survey do mình sở hữu.
      - Participant: không có quyền admin trên survey.

---

### 3. Roadmap nâng cấp – Phiên bản đã hiệu chỉnh theo kiến trúc hiện tại

Phần này **giữ nguyên các mục tiêu** trong `exam_system_upgrade_context.md`, nhưng mô tả lại theo cách **phù hợp với stack & RBAC thực tế**.

#### 3.1. Admin Management Interface

- **Mục tiêu chức năng**
  - Admin dashboard (overview toàn hệ thống).
  - Quản lý users (CRUD + gán roles bằng Spatie).
  - Quản lý surveys (tổng quan, filter, bulk actions).
  - Xem submissions & statistics (per survey, per user, per time range).
  - System configuration panel (các settings hệ thống).

- **Ảnh hưởng kiến trúc**
  - Dựa trên:
    - Role `admin` (Spatie) + `role:admin` middleware.
    - Các policy hiện tại + policy mới (nếu cần).
  - Bổ sung:
    - Analytics layer: có thể bắt đầu từ query aggregate trong Eloquent, sau đó tối ưu thêm (index, materialized view, …) khi data lớn.

#### 3.2. Multi-Role User System (RBAC)

- **Roles chính (như docs cũ)**
  - `admin`
  - `teacher` / `hr` (Exam Creator)
  - `participant` (Exam Taker)

- **Implementation chuẩn hoá (khác với docs cũ)**
  - **Không thêm cột `role` vào `users`**.
  - Sử dụng **Spatie Laravel Permission**:
    - `roles` table: lưu các role như `admin`, `teacher`, `participant`.
    - `model_has_roles`: liên kết user ↔ role.
    - Middleware `role:...` để bảo vệ routes.
  - Policies (đã tồn tại, sẽ mở rộng thêm nếu cần):
    - Data scoping per role (ví dụ: teacher chỉ thấy survey của mình).

- **Các việc còn thiếu để đạt “RBAC hoàn chỉnh”**
  - Seeder/command để tạo roles mặc định & gán role cơ bản.
  - Admin UI để quản lý roles cho users.
  - Bổ sung/hoàn thiện tests cho:
    - Đường đi của admin/teacher/participant.
    - Access control trên survey, submissions, admin panels.

#### 3.3. Question Bank (Refactor kiến trúc lớn)

- **Vấn đề hiện tại (đúng như docs cũ)**
  - `Question` đang được gắn trực tiếp với `Survey` qua `survey_id`.
  - Không có **central question bank**, không có **category/tag**, không có **pivot `survey_question`**.
  - Submissions đọc nội dung câu hỏi trực tiếp từ bảng `questions` (chưa snapshot).

- **Mục tiêu nâng cấp**
  - Xây dựng **central question bank**:
    - Cho phép tái sử dụng câu hỏi giữa nhiều survey.
    - Cho phép phân loại theo **category / tag**.
  - Tạo **Survey–Question pivot table**:
    - Cho phép cấu hình nhiều survey dùng chung một subset trong question bank.
  - Thêm cơ chế **snapshot question** khi exam bắt đầu:
    - Đảm bảo submissions không bị ảnh hưởng khi nội dung câu hỏi thay đổi sau này.
  - **Version control** cho question:
    - Track thay đổi nội dung câu hỏi theo thời gian.

- **Nhận diện rủi ro**
  - Đây là **database refactor quan trọng**:
    - Ảnh hưởng sâu tới schema,
    - Ảnh hưởng tới `ExamController` (randomization, chấm điểm, thời gian),
    - Cần đặc biệt chú ý **backward compatibility** với submissions cũ.

#### 3.4. Exam Board Customization (UI Design Layer)

- **Mục tiêu chức năng**
  - Tùy chỉnh theme color.
  - Upload logo.
  - Tùy chỉnh header/footer.
  - Tùy chỉnh intro screen.
  - Cấu hình giao diện bằng **JSON-based layout config** (hoặc cấu trúc tương đương).

- **Ranh giới kiến trúc**
  - **Không đụng vào core exam engine**:
    - Logic random câu hỏi/đáp án,
    - Time limit,
    - Chấm điểm.
  - Lớp customization chỉ tác động tới:
    - Layout Blade,
    - CSS/Tailwind theme,
    - Hiển thị nội dung tĩnh (logo, text, intro, …).

#### 3.5. Authentication Upgrade

- **Mục tiêu chức năng (theo docs cũ)**
  - Manual registration.
  - Email verification.
  - Password reset.
  - OAuth (Google, GitHub, …).
  - 2FA (tùy chọn trong tương lai).

- **Trạng thái hiện tại**
  - Manual registration: **ĐÃ CÓ** (Breeze).
  - Email verification: **ĐÃ CÓ** (`verified` middleware).
  - Password reset: **ĐÃ CÓ** (Breeze).
  - OAuth: **CHƯA CÓ**.
  - 2FA: **CHƯA CÓ**.

- **Hướng nâng cấp**
  - Giữ local auth hiện có làm **baseline**.
  - Bổ sung OAuth dần dần (bắt đầu từ 1 provider – ví dụ Google).
  - Cân nhắc 2FA sau khi auth core + OAuth đã ổn định.

---

### 4. Độ khó & Thứ tự triển khai chiến lược (điều chỉnh nhẹ)

Giữ nguyên tinh thần bảng đánh giá trong tài liệu cũ, nhưng thêm ý RBAC đã phần nào hoàn thành nhờ Spatie:

- **Độ khó tương đối (1–5)**  
  - Admin UI: ~2.5  
  - RBAC (bổ sung & hoàn thiện trên Spatie): ~3  
  - Question Bank: ~4  
  - Exam UI Customization: ~3  
  - OAuth + Email Verify (mở rộng): ~4  

- **Thứ tự phát triển chiến lược (ưu tiên an toàn & ít rủi ro)**
  1. **Củng cố RBAC trên nền Spatie** (giai đoạn 1).
  2. **Refactor sang Question Bank** với cơ chế snapshot (giai đoạn 2 – rủi ro cao, cần test kỹ).
  3. **Xây dựng Admin Dashboard & Management UI** (giai đoạn 3).
  4. **Bổ sung OAuth & hardening email verification** (giai đoạn 4).
  5. **Thêm Exam UI Customization** (giai đoạn 5).

---

### 5. Nguyên tắc an toàn khi nâng cấp theo từng giai đoạn

Để không rời xa mục tiêu nâng cấp và không phá vỡ chức năng hiện tại:

- **Nguyên tắc 1 – Backward compatible by default**
  - Mọi thay đổi schema (đặc biệt ở Question Bank) phải:
    - Giữ cho các exam/submission hiện có vẫn hoạt động,
    - Chỉ áp dụng kiến trúc mới cho dữ liệu mới nếu chưa chắc chắn 100%.

- **Nguyên tắc 2 – Mỗi giai đoạn giải quyết một lớp kiến trúc**
  - Giai đoạn 1: RBAC & permissions, **không đụng DB exam**.
  - Giai đoạn 2: Question Bank (DB + domain logic), **không chỉnh sửa auth**.
  - Giai đoạn 3: Admin UI (presentation & reporting), **hạn chế thay đổi core logic**.
  - Giai đoạn 4: Auth (OAuth/2FA), **không đụng exam engine**.
  - Giai đoạn 5: UI customization, **không đụng chấm điểm/timer**.

- **Nguyên tắc 3 – Test trước rollout**
  - Mỗi giai đoạn cần:
    - Checklist test tay rõ ràng cho các luồng chính (per role).
    - Ưu tiên viết feature test tự động với Pest cho các logic dễ regression.

- **Nguyên tắc 4 – Tài liệu hoá thay đổi**
  - Mỗi lần chốt một giai đoạn:
    - Ghi lại ngắn gọn: kiến trúc mới, các quyết định chính, migration đã chạy.
  - Cập nhật tài liệu này nếu đường hướng thay đổi, để mọi người đọc một nơi là hiểu.

---

### 6. Liên hệ với các giai đoạn triển khai (Phase 0 trở đi)

- **Phase 0 (hiện tại)**:
  - Hợp nhất tài liệu (chính là file này).
  - Ghi rõ thực trạng RBAC (Spatie) và cập nhật lại roadmap ở mức kiến trúc.
- **Phase 1 → 5**:
  - Sẽ bám theo thứ tự và nguyên tắc ở trên.
  - Mọi thiết kế chi tiết (schema Question Bank, flow OAuth, JSON layout, …) nên được ghi chú trong tài liệu con hoặc trong các section mở rộng của file này, nhưng **không thay đổi mục tiêu tổng thể** đã chốt.

Từ thời điểm này, khi bắt đầu từng giai đoạn (Phase 1, 2, 3, …), hãy xem tài liệu này như **source-of-truth** cho định hướng kiến trúc, đồng thời tham chiếu lại `exam_system_upgrade_context.md` như **bản mô tả mục tiêu sản phẩm ban đầu**.

