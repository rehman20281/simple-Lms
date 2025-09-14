# Learning Management System (LMS)

A complete Learning Management System built with Laravel, featuring multi-role authentication, course management, quizzes, and certificate generation.

## Features

### 🔐 Authentication & Authorization
- Multi-role system (Admin, Instructor, Student)
- Role-based access control
- Secure login/registration

### 📚 Course Management
- Instructors can create/edit courses
- Admin approval workflow
- Lesson management with video support
- Course enrollment system

### 📝 Quiz System
- Multiple-choice quizzes
- Auto-grading functionality
- Passing score configuration
- Progress tracking

### 🏆 Certificates
- Auto-generated PDF certificates
- Unique certificate numbers
- Professional certificate design

### 📊 Dashboards
- **Admin**: User stats, course approvals, system overview
- **Instructor**: Course management, student analytics
- **Student**: Enrolled courses, progress tracking, certificates

### 🔌 REST API
- JWT authentication
- Course listing and details
- Enrollment endpoints
- Mobile app ready

## Quick Start

### Default Users
After running migrations and seeders:

- **Admin**: admin@lms.com / password
- **Instructor**: instructor@lms.com / password  
- **Student**: student@lms.com / password

### Database Setup
```bash
php artisan migrate:fresh --seed
```

### Start Development Server
```bash
php artisan serve
```

## API Endpoints

### Authentication
- `POST /api/login` - Login with email/password
- `POST /api/logout` - Logout (requires auth)

### Courses
- `GET /api/courses` - List all approved courses
- `GET /api/courses/{id}` - Get course details
- `POST /api/courses/{id}/enroll` - Enroll in course (requires auth)

### User Data
- `GET /api/user` - Get authenticated user
- `GET /api/my-enrollments` - Get user's enrollments

## Usage Flow

### For Instructors:
1. Register as instructor
2. Create courses (status: pending)
3. Wait for admin approval
4. Add lessons and quizzes
5. Monitor student progress

### For Students:
1. Register as student
2. Browse approved courses
3. Enroll in courses
4. Complete lessons
5. Take quizzes
6. Earn certificates

### For Admins:
1. Login with admin account
2. Review pending courses
3. Approve/reject courses
4. Monitor system statistics

## Technical Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL/SQLite
- **PDF Generation**: DomPDF
- **API**: Laravel Sanctum
- **Authentication**: Laravel Auth

## Security Features

- Password hashing
- CSRF protection
- Role-based middleware
- Input validation
- SQL injection prevention
- XSS protection

## File Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── CourseController.php
│   ├── DashboardController.php
│   ├── LessonController.php
│   ├── QuizController.php
│   └── Api/ApiController.php
├── Models/
│   ├── User.php
│   ├── Course.php
│   ├── Lesson.php
│   ├── Quiz.php
│   └── Certificate.php
└── Policies/
    └── CoursePolicy.php

resources/views/
├── layouts/app.blade.php
├── auth/ (login, register)
├── admin/ (dashboard)
├── instructor/ (dashboard)
├── student/ (dashboard)
├── courses/ (index, show, create)
└── certificates/ (template)
```

## Next Steps for Production

1. **Email Notifications**: Add email alerts for enrollments, approvals
2. **Payment Integration**: Implement Stripe/PayPal for paid courses
3. **Advanced Reporting**: Detailed analytics and reports
4. **File Uploads**: Support for course materials, assignments
5. **Discussion Forums**: Course-specific discussion boards
6. **Mobile App**: React Native/Flutter app using the API
7. **Caching**: Redis for better performance
8. **Testing**: Unit and feature tests

## License

This LMS is built for educational purposes and can be extended for commercial use.