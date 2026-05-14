# 🌍 AUTO CLIMATE MONITORING SYSTEM - COMPLETE SETUP GUIDE

## Project Status: ✅ READY FOR DEVELOPMENT

Your complete Laravel 12 full-stack application has been initialized with all core infrastructure in place!

---

## 📍 PROJECT LOCATION

```
C:\Users\ritti\OneDrive\Desktop\MVC_Project\auto-climate-monitoring-new
```

---

## ✅ COMPLETED SETUP

### 1. ✅ Database Migrations Created

- `add_role_to_users_table` - Role-based access control
- `create_sensors_table` - Sensor configuration & management
- `create_climate_data_table` - Environmental readings storage
- `create_alerts_table` - Alert system with severity levels
- `create_reports_table` - Analytics & reporting

### 2. ✅ Database Tables Created

```sql
✓ users (with role: admin/researcher/farmer)
✓ sensors (with api_token for IoT devices)
✓ climate_data (temperature, humidity, rainfall, etc.)
✓ alerts (with severity levels & status tracking)
✓ reports (daily/weekly/monthly/yearly)
✓ cache, jobs, password_resets, sessions (Laravel defaults)
```

### 3. ✅ Models Created

- `User.php` - User model with relationships
- `Sensor.php` - Sensor model with API token
- `ClimateData.php` - Climate readings model
- `Alert.php` - Alert model with severity
- `Report.php` - Report generation model

### 4. ✅ Controllers Created

- `SensorController.php` - Resource controller for sensors
- `ClimateDataController.php` - Climate data management
- `AlertController.php` - Alert handling
- `ReportController.php` - Report generation
- (Dashboard & Auth controllers pre-built with Breeze)

---

## 🚀 QUICK START (Next Steps)

### Step 1: Navigate to Project

```powershell
cd "C:\Users\ritti\OneDrive\Desktop\MVC_Project\auto-climate-monitoring-new"
```

### Step 2: Install Node Dependencies

```powershell
npm install
```

### Step 3: Generate App Key

```powershell
php artisan key:generate
```

### Step 4: Install Breeze (if not already done)

```powershell
php artisan breeze:install blade
npm run build
```

### Step 5: Start Development Servers

**Terminal 1: Web Server**

```powershell
php artisan serve
# Open: http://localhost:8000
```

**Terminal 2: Frontend Build (optional)**

```powershell
npm run dev
```

**Terminal 3: Queue Worker (for notifications)**

```powershell
php artisan queue:work
```

---

## 📋 CORE FEATURES TO IMPLEMENT

### Priority 1: Essential Features (Week 1)

- [ ] Setup relationships in models
- [ ] Create CRUD pages for sensors
- [ ] Build dashboard with widgets
- [ ] Create climate data visualization

### Priority 2: API & Real-time (Week 2)

- [ ] Create API resources & routes
- [ ] Implement sensor data submission
- [ ] Setup API token authentication
- [ ] Create websocket events

### Priority 3: Advanced Features (Week 3)

- [ ] Alert system & notifications
- [ ] Report generation
- [ ] Analytics pages
- [ ] Dark mode toggle

---

## 🔧 MODEL RELATIONSHIPS TO IMPLEMENT

### User Model

```php
// User has many sensors
public function sensors() {
    return $this->hasMany(Sensor::class);
}

// User has many reports
public function reports() {
    return $this->hasMany(Report::class);
}
```

### Sensor Model

```php
// Sensor belongs to user
public function user() {
    return $this->belongsTo(User::class);
}

// Sensor has many climate data entries
public function climateData() {
    return $this->hasMany(ClimateData::class);
}

// Sensor has many alerts
public function alerts() {
    return $this->hasMany(Alert::class);
}
```

### ClimateData Model

```php
// Belongs to sensor
public function sensor() {
    return $this->belongsTo(Sensor::class);
}
```

### Alert Model

```php
// Belongs to sensor
public function sensor() {
    return $this->belongsTo(Sensor::class);
}
```

### Report Model

```php
// Belongs to user
public function user() {
    return $this->belongsTo(User::class);
}

// Belongs to sensor
public function sensor() {
    return $this->belongsTo(Sensor::class);
}
```

---

## 🌐 DATABASE SCHEMA QUICK REFERENCE

### Users Table

```
id, name, email, password, role (admin/researcher/farmer),
bio, phone, location, is_active, email_verified_at,
created_at, updated_at
```

### Sensors Table

```
id, user_id, name, device_id (unique), location,
latitude, longitude, sensor_type, status (active/inactive/maintenance),
api_token (unique), description, last_data_received,
created_at, updated_at, deleted_at
```

### Climate Data Table

```
id, sensor_id, temperature, humidity, rainfall, air_quality,
wind_speed, soil_moisture, pressure, notes,
created_at, updated_at
```

### Alerts Table

```
id, sensor_id, type, message, description,
severity (low/medium/high/critical),
status (pending/acknowledged/resolved),
threshold_value, actual_value, acknowledged_at,
resolved_at, created_at, updated_at
```

### Reports Table

```
id, user_id, sensor_id, report_type (daily/weekly/monthly/yearly),
title, description, data (JSON), file_path,
format (pdf/csv/excel), period_start, period_end,
created_at, updated_at
```

---

## 📡 REST API ENDPOINTS TO CREATE

### Authentication

- `POST /api/tokens` - Generate API token

### Sensors

- `POST /api/sensors` - Create sensor
- `GET /api/sensors` - List sensors
- `GET /api/sensors/{id}` - Get sensor details
- `PUT /api/sensors/{id}` - Update sensor
- `DELETE /api/sensors/{id}` - Delete sensor

### Climate Data

- `POST /api/sensor-data` - Submit sensor readings
- `GET /api/climate-data` - Get climate readings
- `GET /api/climate-data/sensor/{id}` - Get sensor readings

### Alerts

- `GET /api/alerts` - Get alerts
- `PUT /api/alerts/{id}` - Update alert status

### Reports

- `POST /api/reports` - Generate report
- `GET /api/reports` - List reports

---

## 🔑 API TOKEN SETUP

Create API tokens for IoT devices:

```php
// In tinker or seeder
>>> $sensor = App\Models\Sensor::find(1);
>>> $sensor->api_token = Str::random(80);
>>> $sensor->save();

// OR generate during sensor creation
$sensor->api_token = Str::random(80);
```

Use token in requests:

```bash
curl -X POST http://localhost:8000/api/sensor-data \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"sensor_id": 1, "temperature": 25.5, ...}'
```

---

## 🎯 FILE CREATION CHECKLIST

### Controllers To Complete

```
app/Http/Controllers/
  ✓ SensorController (resource)
  ✓ ClimateDataController
  ✓ AlertController
  ✓ ReportController
  ⭕ DashboardController (need to enhance)
  ⭕ Api/SensorDataController (new - for IoT API)
  ⭕ Api/AlertController (new)
```

### Services To Create

```
app/Services/
  ⭕ AlertService.php - Alert logic
  ⭕ ReportService.php - Report generation
  ⭕ SensorService.php - Sensor utilities
```

### Events To Create

```
app/Events/
  ⭕ SensorDataReceived.php
  ⭕ AlertTriggered.php
  ⭕ SensorActivated.php
```

### Notifications To Create

```
app/Notifications/
  ⭕ HighTemperatureAlert.php
  ⭕ FloodWarning.php
  ⭕ LowSoilMoisture.php
  ⭕ PoorAirQuality.php
```

### Middleware To Create

```
app/Http/Middleware/
  ⭕ CheckUserRole.php - Role verification
  ⭕ ApiTokenAuth.php - API token validation
```

### Resources To Create

```
app/Http/Resources/
  ⭕ SensorResource.php
  ⭕ ClimateDataResource.php
  ⭕ AlertResource.php
  ⭕ ReportResource.php
```

### Routes To Add

```
routes/
  ✓ web.php (ready for frontend)
  ⭕ api.php (add API routes)
```

### Views To Create

```
resources/views/
  ⭕ dashboard.blade.php (enhanced)
  ⭕ sensors/ (CRUD pages)
  ⭕ alerts/ (alert management)
  ⭕ reports/ (report pages)
  ⭕ analytics/ (analytics dashboard)
  ⭕ settings/ (user settings)
```

---

## 💾 SAMPLE DATA CREATION

### Create Test User

```powershell
php artisan tinker

>>> $user = App\Models\User::create([
    'name' => 'Test Farmer',
    'email' => 'farmer@test.com',
    'password' => bcrypt('password'),
    'role' => 'farmer',
    'is_active' => true
]);
```

### Create Test Sensor

```powershell
>>> $sensor = App\Models\Sensor::create([
    'user_id' => $user->id,
    'name' => 'Field Temperature Sensor',
    'device_id' => 'TEMP_001',
    'location' => 'Agricultural Field A',
    'latitude' => 28.6139,
    'longitude' => 77.2090,
    'sensor_type' => 'multi-sensor',
    'status' => 'active',
    'api_token' => Str::random(80)
]);
```

### Submit Test Climate Data

```powershell
>>> App\Models\ClimateData::create([
    'sensor_id' => $sensor->id,
    'temperature' => 32.5,
    'humidity' => 68,
    'rainfall' => 5,
    'air_quality' => 120,
    'wind_speed' => 15,
    'soil_moisture' => 40,
    'pressure' => 1002
]);
```

---

## 🔐 SECURITY SETUP

### API Rate Limiting

Add to `app/Http/Kernel.php`:

```php
'api' => [
    'throttle:60,1',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

### CORS Configuration

Edit `config/cors.php`:

```php
'allowed_origins' => ['http://localhost:3000', 'https://yourdomain.com'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

---

## 📊 DASHBOARD WIDGETS TO BUILD

```html
<!-- Total Sensors Card -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-gray-500 text-sm">Total Sensors</h3>
    <p class="text-3xl font-bold text-blue-600">{{ $totalSensors }}</p>
</div>

<!-- Active Sensors Card -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-gray-500 text-sm">Active Sensors</h3>
    <p class="text-3xl font-bold text-green-600">{{ $activeSensors }}</p>
</div>

<!-- Real-time Temperature -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-gray-500 text-sm">Current Temperature</h3>
    <p class="text-3xl font-bold text-red-600">{{ $latestTemp }}°C</p>
</div>

<!-- Alerts Count -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-gray-500 text-sm">Active Alerts</h3>
    <p class="text-3xl font-bold text-orange-600">{{ $activeAlerts }}</p>
</div>
```

---

## 🚀 NEXT IMMEDIATE ACTIONS

1. **Setup Models** (/30 min)

    ```powershell
    # Add relationships to app/Models/*.php files
    ```

2. **Create API Routes** (/20 min)

    ```powershell
    # Edit routes/api.php with all endpoints
    ```

3. **Build Dashboard** (/1 hour)

    ```powershell
    # Create enhanced dashboard view with widgets
    ```

4. **Test API** (/30 min)

    ```powershell
    # Test endpoints with Postman/curl
    ```

5. **Setup Real-time** (/1 hour)
    ```powershell
    php artisan install:broadcasting
    ```

---

## 📚 USEFUL COMMANDS

```powershell
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Database
php artisan migrate:refresh --seed
php artisan db:seed

# Generate API docs
php artisan scribe:generate

# Generate key
php artisan key:generate

# Make commands
php artisan make:migration create_table --create=table_name
php artisan make:model ModelName -m -c
php artisan make:event EventName
php artisan make:notification NotificationName
php artisan make:middleware MiddlewareName

# Tinker shell
php artisan tinker
```

---

## 🎯 PROJECT COMPLETION TIMELINE

| Phase                  | Timeline    | Status       |
| ---------------------- | ----------- | ------------ |
| Database Design        | ✅ 1 day    | COMPLETE     |
| Models & Migrations    | ✅ 1 day    | COMPLETE     |
| Basic CRUD             | ⏳ 2-3 days | NEXT         |
| API Development        | ⏳ 2-3 days | AFTER CRUD   |
| Real-time Features     | ⏳ 2-3 days | AFTER API    |
| Alerts & Notifications | ⏳ 1-2 days | MID-PROJECT  |
| Reports & Analytics    | ⏳ 2-3 days | LATE-PROJECT |
| Frontend Polish        | ⏳ 1-2 days | END          |
| Testing & Deployment   | ⏳ 1-2 days | FINAL        |

**Total Estimated Time: 2-3 weeks for full implementation**

---

## 💡 DEVELOPMENT TIPS

1. **Use Tinker for Quick Testing**

    ```powershell
    php artisan tinker
    >>> $sensors = App\Models\Sensor::all();
    ```

2. **Watch Frontend Changes**

    ```powershell
    npm run dev
    ```

3. **Monitor Queue Jobs**

    ```powershell
    php artisan queue:failed
    ```

4. **Check Database**
    ```powershell
    php artisan tinker
    >>> DB::table('climate_data')->latest()->first();
    ```

---

## 📞 TROUBLESHOOTING

**Q: Migrations failed?**
A: Run `php artisan migrate:refresh`

**Q: Cannot find models?**
A: Check `app/Models/` directory exists

**Q: API returns 401?**
A: Verify API token in Authorization header

**Q: Database connection error?**
A: Check `.env` database configuration

---

## 🎉 YOU'RE ALL SET!

Your complete Auto Climate Monitoring System is ready for development!

**Start building:**

```powershell
cd C:\Users\ritti\OneDrive\Desktop\MVC_Project\auto-climate-monitoring-new
php artisan serve
```

**Access the app:**

- http://localhost:8000

**Register as a new user or login with:**

- Email: admin@climate.com (if created)
- Password: password

---

**Happy Coding! 🚀**
