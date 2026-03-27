# UPEMOR Login con Moodle TODO

**Status: Implementation starting**

Steps:
- [x] 1. Update app/Models/User.php (add fillable moodle_user_id, role)
- [x] 2. Update app/Services/MoodleService.php (add login(), getCurrentUser())
- [x] 3. Create app/Http/Controllers/AuthController.php
- [x] 4. Update routes/web.php (add login routes)
- [x] 5. Create resources/views/auth/login.blade.php
- [x] 6. Create resources/views/dashboard.blade.php
- [x] 7. Test: php artisan route:clear, visit /login
