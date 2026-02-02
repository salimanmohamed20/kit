# Laravel API Starter Kit

API Starter Kit مبني على Laravel يوفر بنية تحتية جاهزة لبناء تطبيقات API احترافية مع إدارة متقدمة للأخطاء وتسجيل الطلبات.

## المميزات الرئيسية

### 🔐 نظام المصادقة (Authentication)
- مصادقة باستخدام Laravel Sanctum
- نظام تسجيل دخول وإدارة الجلسات
- حماية API endpoints بالـ tokens

### 📝 تسجيل الطلبات (API Logging)
- تسجيل تلقائي لجميع طلبات API
- حفظ تفاصيل الطلب والاستجابة
- تتبع المستخدمين والأخطاء
- Middleware مخصص: `ApiLogMiddleware`

### ⚠️ إدارة الاستثناءات (Exception Handling)
- معالجة مركزية للأخطاء
- استجابات JSON موحدة للأخطاء
- تسجيل تفصيلي للاستثناءات
- Exception Renderer مخصص: `ApiExceptionRenderer`

### 👥 إدارة المستخدمين
- CRUD operations للمستخدمين
- نظام الصلاحيات (Policies)
- نظام الأدوار والصلاحيات (Roles & Permissions) مبني بدون باكدج خارجي
- Data Objects و Actions منظمة

### 🔑 نظام الأدوار والصلاحيات (Roles & Permissions)
- نظام مخصص بدون استخدام باكدج خارجي
- إدارة الأدوار (Admin, User, etc.)
- صلاحيات مرنة باستخدام Enums
- ربط المستخدمين بالأدوار
- التحقق من الصلاحيات باستخدام Policies

### 🏗️ البنية المعمارية
- Action Classes لفصل منطق الأعمال
- Data Transfer Objects (DTOs)
- Form Requests للتحقق من البيانات
- Response Classes موحدة

## البنية التحتية

```
app/
├── Actions/             
│   └── CreateUser.php
├── DataObjects/         
│   └── StoreUser.php
├── Enums/             
│   └── Ability.php
├── Exceptions/      
│   └── ApiExceptionRenderer.php
├── Http/
│   ├── Controllers/Api/ # API Controllers
│   ├── Middleware/      # API Logging Middleware
│   └── Requests/        # Form Validation
├── Models/
│   ├── ApiLog.php     
│   ├── Role.php       
│   └── User.php
├── Policies/          
└── Responses/         
```

## التثبيت

1. استنساخ المشروع:
```bash
git clone <repository-url>
cd <project-folder>
```

2. تثبيت المكتبات:
```bash
composer install
```

3. إعداد ملف البيئة:
```bash
copy .env.example .env
php artisan key:generate
```

4. إعداد قاعدة البيانات:
```bash
php artisan migrate
```

5. تشغيل السيرفر:
```bash
php artisan serve
```

## الاستخدام

### API Endpoints

#### المصادقة
```
POST /api/auth/login    # تسجيل الدخول

```

#### المستخدمين
```
POST /api/v1/users      # إنشاء مستخدم جديد
```

### مثال على الطلب

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password"}'
```

## نظام الأدوار والصلاحيات

المشروع يحتوي على نظام أدوار وصلاحيات مخصص بدون استخدام أي باكدج خارجي:

### البنية
- **Role Model**: إدارة الأدوار (Admin, User, Manager, etc.)
- **Ability Enum**: تعريف الصلاحيات المتاحة
- **User-Role Relationship**: ربط المستخدمين بالأدوار
- **Policies**: التحقق من الصلاحيات



## تسجيل الطلبات (API Logs)

يتم تسجيل جميع الطلبات تلقائياً في جدول `api_logs` مع المعلومات التالية:
- معلومات المستخدم
- نوع الطلب والمسار
- البيانات المرسلة
- الاستجابة
- حالة النجاح/الفشل
- وقت التنفيذ

## معالجة الأخطاء

جميع الأخطاء يتم معالجتها مركزياً وإرجاعها بصيغة JSON موحدة:

```json
{
  "message": "وصف الخطأ",
  "errors": {}
}
```

## المتطلبات

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL
- Laravel 11.x

