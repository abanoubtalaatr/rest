# Restaurant API Documentation

Base URL: `http://localhost:8000/api`

All responses are JSON. Public endpoints require no authentication. Admin endpoints require a Bearer token from login.

---

## Authentication (Admin)

### POST `/v1/admin/login`

**Body**

```json
{
  "email": "admin@restaurant.test",
  "password": "password"
}
```

**Response `200`**

```json
{
  "message": "تم تسجيل الدخول بنجاح.",
  "data": {
    "token": "1|...",
    "token_type": "Bearer",
    "user": { "id": 1, "name": "مدير المطعم", "email": "admin@restaurant.test" }
  }
}
```

Use header: `Authorization: Bearer {token}`

### POST `/v1/admin/logout` (auth required)

Revokes the current token.

---

## 1. Smart Reservation (Public)

### POST `/v1/reservations`

Creates a reservation. Automatically validates working hours, holidays, and hourly capacity.

**Body**

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| customer_name | string | yes | اسم العميل |
| phone | string | yes | رقم الهاتف |
| email | string | no | للإشعارات عند تغيير الحالة |
| reservation_date | date (Y-m-d) | yes | تاريخ الحجز |
| reservation_time | string (H:i) | yes | الوقت المطلوب |
| guests_count | integer | yes | عدد الأفراد (1–50) |

**Example**

```json
{
  "customer_name": "أحمد محمد",
  "phone": "+201234567890",
  "email": "ahmed@example.com",
  "reservation_date": "2026-06-10",
  "reservation_time": "19:00",
  "guests_count": 4
}
```

**Response `201`**

```json
{
  "message": "تم إنشاء الحجز بنجاح.",
  "data": {
    "id": 1,
    "customer_name": "أحمد محمد",
    "phone": "+201234567890",
    "email": "ahmed@example.com",
    "reservation_date": "2026-06-10",
    "reservation_time": "19:00",
    "guests_count": 4,
    "status": "pending",
    "status_label": "قيد الانتظار"
  }
}
```

**Errors `422`**: خارج أوقات العمل، يوم إجازة، أو اكتمال السعة للساعة.

---

## 2. Digital Menu (Public)

### GET `/v1/menu`

Returns available dishes with prices and details.

**Response `200`**

```json
{
  "data": [
    {
      "id": 1,
      "name": "كباب مشكل",
      "description": "تشكيلة لحوم مشوية مع أرز وسلطة",
      "price": 185,
      "category": "أطباق رئيسية",
      "image_url": null,
      "is_available": true
    }
  ]
}
```

---

## 3. Restaurant Information (Public)

### GET `/v1/restaurant`

Contact details, social links, and working hours schedule.

**Response `200`**

```json
{
  "data": {
    "name": "مطعم النخبة",
    "address": "123 شارع المطاعم، القاهرة، مصر",
    "phones": ["+201000000001"],
    "social_links": {
      "facebook": "https://facebook.com/restaurant",
      "instagram": "https://instagram.com/restaurant"
    },
    "working_hours": [
      {
        "day_of_week": 0,
        "open_time": "12:00",
        "close_time": "23:00",
        "is_closed": false
      }
    ]
  }
}
```

`day_of_week`: 0 = Sunday … 6 = Saturday (Carbon convention).

---

## 4. Working Hours & Holidays Automation (Public)

Booking is blocked automatically when:

- The date is in the `holidays` table
- The day is marked `is_closed` in `working_hours`
- The requested time is outside `open_time`–`close_time`

### GET `/v1/availability/check`

**Query**

| Param | Required | Description |
|-------|----------|-------------|
| date | yes | Y-m-d |
| time | yes | H:i |
| guests_count | no | default 1 |

**Response**

```json
{
  "data": {
    "available": true,
    "message": "الموعد متاح للحجز.",
    "remaining_capacity": 16
  }
}
```

### GET `/v1/availability/slots`

Hourly slots for a date with remaining capacity.

**Query:** `date` (required)

---

## 5. Hourly Capacity (Automatic)

Configured in `restaurant_settings.max_guests_per_hour` (default: 20).

The system sums `guests_count` for active reservations (not cancelled) in the same hour. When full, new bookings for that hour are rejected.

---

## 6. Reservations Monitoring (Admin)

### GET `/v1/admin/reservations/today`

Today's reservations for table organization.

**Response**

```json
{
  "date": "2026-06-02",
  "data": [ { "id": 1, "customer_name": "...", "phone": "...", "reservation_date": "...", "reservation_time": "19:00", "guests_count": 4, "status": "pending", "status_label": "قيد الانتظار" } ]
}
```

### GET `/v1/admin/reservations`

**Query (optional):** `date`, `status` (`pending`, `confirmed`, `cancelled`)

---

## 7. Reservation Status (Admin)

### PATCH `/v1/admin/reservations/{id}/status`

**Body**

```json
{
  "status": "confirmed"
}
```

Values: `pending` | `confirmed` | `cancelled`

---

## 8. Email Notifications

When status changes and the reservation has an `email`, the system sends `ReservationStatusUpdated` immediately.

Configure mail in `.env`:

```env
MAIL_MAILER=log
```

For production use SMTP or another provider.

---

## Setup

```bash
php artisan migrate --seed
php artisan serve
```

**Default admin:** `admin@restaurant.test` / `password`

---

## Postman

**Collection (جاهزة للاستيراد):**

- `docs/postman/Restaurant-API.postman_collection.json`
- `docs/postman/Restaurant-API.postman_environment.json` (اختياري — بيئة Local)

**في Postman:** Import → اختر الملفين → شغّل **Admin → Login** أولاً (يحفظ التوكن تلقائياً).

## OpenAPI

Import `docs/openapi.yaml` into Swagger UI أو Postman (OpenAPI import).
