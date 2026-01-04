# 🔧 Useful Commands & Tips

## Quick Setup Commands

```bash
# Complete setup (run these in order)
cd c:\xampp\htdocs\medinfo

# 1. Install composer packages
composer install

# 2. Generate app key
php artisan key:generate

# 3. Create database
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE IF NOT EXISTS medinfo"

# 4. Run migrations and seeders
php artisan migrate:fresh --seed

# 5. Create storage link
php artisan storage:link

# 6. Start development server
php artisan serve
```

---

## Database Commands

```bash
# View migration status
php artisan migrate:status

# Run migrations
php artisan migrate

# Fresh migrations (drops all tables first)
php artisan migrate:fresh

# Fresh + seeding
php artisan migrate:fresh --seed

# Seed specific seeder
php artisan db:seed --class=RolePermissionSeeder

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset
```

---

## Tinker Commands (Interactive Shell)

```bash
# Open tinker
php artisan tinker

# Inside tinker (>>>):

# Create a user
>>> $user = new App\Models\User(['name' => 'John Doe', 'email' => 'john@example.com', 'password' => bcrypt('password')]);
>>> $user->save();

# Find user by email
>>> $user = App\Models\User::where('email', 'admin@medinfo.com')->first();

# Assign role
>>> $user->assignRole('Super Admin');

# Check roles
>>> $user->roles;
>>> $user->permissions;

# Give permission
>>> $user->givePermissionTo('create-doctor');

# Create role
>>> $role = Role::create(['name' => 'Editor']);

# Give permission to role
>>> $role->givePermissionTo('read-doctor', 'update-doctor');

# Create doctor
>>> App\Models\Doctor::create(['nama' => 'Dr. John', 'spesialis' => 'Umum', 'status_jadwal' => 'on']);

# Get all doctors
>>> App\Models\Doctor::all();

# Count appointments
>>> App\Models\Appointment::count();

# Exit tinker
>>> exit
```

---

## Cache & Config Commands

```bash
# Clear all cache
php artisan cache:clear

# Clear config cache
php artisan config:cache

# Clear route cache
php artisan route:cache

# Clear view cache
php artisan view:clear

# Optimize (best for production)
php artisan optimize
```

---

## Storage & File Commands

```bash
# Create storage link (if not already created)
php artisan storage:link

# List storage directories
php artisan storage:link --force

# Check storage permissions
php artisan tinker
>>> Storage::allFiles('public')
```

---

## Testing & Debug Commands

```bash
# Run tests
php artisan test

# Run specific test
php artisan test tests/Feature/ExampleTest.php

# Generate test
php artisan make:test FeatureName

# Debug query
DB::enableQueryLog();
// ... your code ...
dd(DB::getQueryLog());
```

---

## Authentication & User Management

```bash
# Create new user via tinker
php artisan tinker
>>> $user = App\Models\User::create(['name' => 'New User', 'email' => 'newuser@example.com', 'password' => bcrypt('password123')]);
>>> $user->assignRole('Staff');

# Reset password
>>> $user = App\Models\User::where('email', 'admin@medinfo.com')->first();
>>> $user->update(['password' => bcrypt('newpassword')]);

# Check user permissions
>>> auth()->user()->can('create-doctor');

# Check user roles
>>> auth()->user()->hasRole('Super Admin');
```

---

## Development Server

```bash
# Start with default port (8000)
php artisan serve

# Start with custom port
php artisan serve --port=8080

# Start with specific host
php artisan serve --host=192.168.1.100 --port=8000

# Stop server
# Press Ctrl+C in terminal
```

---

## Route Commands

```bash
# List all routes
php artisan route:list

# List routes with specific pattern
php artisan route:list | grep doctor

# Show route info
php artisan route:list --verbose
```

---

## Model & Migration Commands

```bash
# Create model
php artisan make:model ModelName

# Create model with migration
php artisan make:model ModelName -m

# Create model with migration and seeder
php artisan make:model ModelName -m -s

# Create migration
php artisan make:migration create_table_name

# Create seeder
php artisan make:seeder SeederName

# Create factory
php artisan make:factory ModelNameFactory
```

---

## Common Issues & Solutions

### Permission Error
```bash
# On Windows (if needed):
php artisan cache:clear
php artisan config:cache
```

### Middleware Error
- Check `app/Http/Kernel.php`
- Verify middleware is registered

### Seeding Error
```bash
# Clear all and reseed
php artisan migrate:fresh --seed
```

### Login Issue
```bash
# Check users table
php artisan tinker
>>> App\Models\User::all();
>>> App\Models\User::find(1)->roles;
```

---

## Performance Tips

```bash
# Production optimization
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear before deploying
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Helpful Resources

- Laravel Docs: https://laravel.com/docs
- Spatie Permission: https://spatie.be/docs/laravel-permission
- Tailwind CSS: https://tailwindcss.com/docs

---

**Keep Coding! 🚀**
