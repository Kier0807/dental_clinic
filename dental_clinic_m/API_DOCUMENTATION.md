# API Documentation
## Dental Clinic Management System

This document provides comprehensive information about the RESTful API endpoints available in the Dental Clinic Management System.

## Base URL

```
http://localhost/dental_clinic_m/api/
```

## Authentication

All API endpoints (except auth endpoints) require authentication. The system uses session-based authentication.

### Headers

```
Content-Type: application/json
```

### Session Cookie

After successful login, a session cookie will be set automatically. Include this cookie in all subsequent requests.

## Response Format

All API responses follow this structure:

### Success Response
```json
{
    "success": true,
    "data": { ... },
    "message": "Operation successful"
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error description"
}
```

## HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 405 | Method Not Allowed |
| 500 | Internal Server Error |

---

## Authentication API

### Login

Authenticate a user and create a session.

**Endpoint:** `POST /api/auth.php?action=login`

**Request Body:**
```json
{
    "email": "admin@dentalclinic.com",
    "password": "password"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Login successful",
    "user": {
        "id": 1,
        "email": "admin@dentalclinic.com",
        "role": "admin"
    }
}
```

**Error Response:** `401 Unauthorized`
```json
{
    "success": false,
    "message": "Invalid email or password"
}
```

### Register

Register a new patient account.

**Endpoint:** `POST /api/auth.php?action=register`

**Request Body:**
```json
{
    "email": "newpatient@example.com",
    "password": "securepassword123",
    "role_id": 3
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "message": "Registration successful",
    "user_id": 4
}
```

**Note:** Only patient registration (role_id: 3) is allowed via API.

### Logout

End the current session.

**Endpoint:** `POST /api/auth.php?action=logout`

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

### Check Authentication Status

Check if the current session is authenticated.

**Endpoint:** `GET /api/auth.php?action=check`

**Response:** `200 OK`
```json
{
    "success": true,
    "authenticated": true,
    "user": {
        "id": 1,
        "email": "admin@dentalclinic.com",
        "role_id": 1,
        "role_name": "admin"
    }
}
```

---

## Patients API

### Get All Patients

Retrieve a list of patients with optional filtering and pagination.

**Endpoint:** `GET /api/patients.php`

**Permissions Required:** `patients.read`

**Role Access:**
- Admin: All patients
- Doctor: All patients
- Patient: Not allowed

**Query Parameters:**
- `search` (optional): Search by name, patient number, or email
- `status` (optional): Filter by status (active, inactive)
- `page` (optional): Page number (default: 1)
- `limit` (optional): Records per page (default: 10)

**Example Request:**
```
GET /api/patients.php?search=John&status=active&page=1&limit=10
```

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "patient_number": "PAT202500001",
            "patient_name": "John Doe",
            "phone": "+1234567890",
            "email": "john@example.com",
            "total_appointments": 5,
            "total_treatments": 2,
            "total_billed": "1250.00",
            "outstanding_balance": "250.00"
        }
    ],
    "pagination": {
        "total": 50,
        "page": 1,
        "limit": 10,
        "pages": 5
    }
}
```

### Get Patient by ID

Retrieve detailed information about a specific patient.

**Endpoint:** `GET /api/patients.php?id={id}`

**Permissions Required:** `patients.read`

**Role Access:**
- Admin: Any patient
- Doctor: Any patient
- Patient: Own record only

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 1,
        "user_id": 3,
        "patient_number": "PAT202500001",
        "first_name": "John",
        "last_name": "Doe",
        "date_of_birth": "1990-05-15",
        "gender": "male",
        "phone": "+1234567890",
        "email": "john@example.com",
        "address": "123 Main Street",
        "city": "New York",
        "state": "NY",
        "zip_code": "10001",
        "blood_type": "A+",
        "allergies": "Penicillin",
        "medical_history": "No major medical conditions",
        "insurance_provider": "Blue Cross",
        "insurance_number": "BC123456",
        "status": "active",
        "created_at": "2024-01-15 10:30:00"
    }
}
```

### Create Patient

Create a new patient record.

**Endpoint:** `POST /api/patients.php`

**Permissions Required:** `patients.create`

**Role Access:**
- Admin: Yes
- Doctor: Yes
- Patient: No

**Request Body:**
```json
{
    "user_id": null,
    "first_name": "Jane",
    "last_name": "Smith",
    "date_of_birth": "1985-08-20",
    "gender": "female",
    "phone": "+1987654321",
    "email": "jane@example.com",
    "address": "456 Oak Avenue",
    "city": "Boston",
    "state": "MA",
    "zip_code": "02101",
    "blood_type": "O+",
    "allergies": "None",
    "medical_history": "Diabetes Type 2",
    "insurance_provider": "Aetna",
    "insurance_number": "AET789012"
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "message": "Patient created successfully",
    "patient_id": 2,
    "patient_number": "PAT202500002"
}
```

### Update Patient

Update an existing patient record.

**Endpoint:** `PUT /api/patients.php?id={id}`

**Permissions Required:** `patients.update`

**Role Access:**
- Admin: Any patient
- Doctor: Any patient
- Patient: Own record only

**Request Body:**
```json
{
    "phone": "+1987654322",
    "address": "789 New Street",
    "city": "Cambridge",
    "allergies": "Latex",
    "status": "active"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Patient updated successfully"
}
```

### Delete Patient

Delete a patient record (soft delete by setting status to inactive).

**Endpoint:** `DELETE /api/patients.php?id={id}`

**Permissions Required:** `patients.delete`

**Role Access:**
- Admin: Yes
- Doctor: No
- Patient: No

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Patient deleted successfully"
}
```

---

## Appointments API

### Get All Appointments

Retrieve appointments with role-based filtering.

**Endpoint:** `GET /api/appointments.php`

**Permissions Required:** `appointments.read`

**Role Access:**
- Admin: All appointments
- Doctor: Own appointments only
- Patient: Own appointments only

**Query Parameters:**
- `date` (optional): Filter by specific date (YYYY-MM-DD)
- `date_from` (optional): Filter from date
- `date_to` (optional): Filter to date
- `status` (optional): Filter by status
- `page` (optional): Page number
- `limit` (optional): Records per page

**Example Request:**
```
GET /api/appointments.php?date=2024-10-21&status=scheduled
```

**Response:** `200 OK`
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "appointment_number": "APT2024100001",
            "patient_id": 1,
            "patient_name": "John Doe",
            "patient_number": "PAT202500001",
            "doctor_id": 1,
            "doctor_name": "Dr. Smith",
            "specialization": "General Dentistry",
            "appointment_date": "2024-10-21",
            "appointment_time": "10:00:00",
            "duration_minutes": 30,
            "reason": "Regular checkup",
            "status": "scheduled",
            "created_at": "2024-10-15 14:20:00"
        }
    ],
    "pagination": {
        "page": 1,
        "limit": 10
    }
}
```

### Get Appointment by ID

Retrieve details of a specific appointment.

**Endpoint:** `GET /api/appointments.php?id={id}`

**Permissions Required:** `appointments.read`

**Role Access:**
- Admin: Any appointment
- Doctor: Own appointments only
- Patient: Own appointments only

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "id": 1,
        "appointment_number": "APT2024100001",
        "patient_id": 1,
        "patient_name": "John Doe",
        "patient_number": "PAT202500001",
        "patient_phone": "+1234567890",
        "doctor_id": 1,
        "doctor_name": "Dr. Smith",
        "specialization": "General Dentistry",
        "appointment_date": "2024-10-21",
        "appointment_time": "10:00:00",
        "duration_minutes": 30,
        "reason": "Regular checkup",
        "status": "scheduled",
        "notes": null,
        "created_at": "2024-10-15 14:20:00"
    }
}
```

### Create Appointment

Schedule a new appointment.

**Endpoint:** `POST /api/appointments.php`

**Permissions Required:** `appointments.create`

**Role Access:**
- Admin: For any patient
- Doctor: For any patient
- Patient: For themselves only

**Request Body:**
```json
{
    "patient_id": 1,
    "doctor_id": 1,
    "appointment_date": "2024-10-25",
    "appointment_time": "14:00:00",
    "duration_minutes": 30,
    "reason": "Dental cleaning"
}
```

**Response:** `201 Created`
```json
{
    "success": true,
    "message": "Appointment created successfully",
    "appointment_id": 5,
    "appointment_number": "APT2024100005"
}
```

**Error Response:** `400 Bad Request`
```json
{
    "success": false,
    "message": "Time slot is already booked"
}
```

### Update Appointment

Update an existing appointment.

**Endpoint:** `PUT /api/appointments.php?id={id}`

**Permissions Required:** `appointments.update`

**Role Access:**
- Admin: Any appointment
- Doctor: Own appointments
- Patient: Cannot update

**Request Body:**
```json
{
    "appointment_date": "2024-10-26",
    "appointment_time": "15:00:00",
    "status": "confirmed",
    "notes": "Patient confirmed attendance"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Appointment updated successfully"
}
```

### Cancel Appointment

Cancel an appointment (soft delete).

**Endpoint:** `DELETE /api/appointments.php?id={id}`

**Permissions Required:** `appointments.delete`

**Role Access:**
- Admin: Yes
- Doctor: Own appointments
- Patient: No

**Response:** `200 OK`
```json
{
    "success": true,
    "message": "Appointment updated successfully"
}
```

---

## Permissions API

### Get User Permissions

Retrieve all permissions for the current user.

**Endpoint:** `GET /api/permissions.php`

**Authentication Required:** Yes

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "email": "admin@dentalclinic.com",
            "role_id": 1,
            "role_name": "admin"
        },
        "permissions": [
            {
                "name": "users.create",
                "description": "Create new users",
                "module": "user_management"
            },
            {
                "name": "patients.read",
                "description": "View patient records",
                "module": "patient_management"
            }
        ],
        "grouped_permissions": {
            "user_management": [
                {"name": "users.create", "description": "Create new users"},
                {"name": "users.read", "description": "View users"}
            ],
            "patient_management": [
                {"name": "patients.read", "description": "View patient records"}
            ]
        }
    }
}
```

### Check Specific Permission

Check if the current user has a specific permission.

**Endpoint:** `POST /api/permissions.php`

**Authentication Required:** Yes

**Request Body:**
```json
{
    "permission": "patients.create"
}
```

**Response:** `200 OK`
```json
{
    "success": true,
    "data": {
        "permission": "patients.create",
        "has_permission": true
    }
}
```

---

## Error Handling

### Common Error Responses

**401 Unauthorized**
```json
{
    "success": false,
    "message": "Authentication required"
}
```

**403 Forbidden**
```json
{
    "success": false,
    "message": "Insufficient permissions"
}
```

**404 Not Found**
```json
{
    "success": false,
    "message": "Resource not found"
}
```

**500 Internal Server Error**
```json
{
    "success": false,
    "message": "Internal server error"
}
```

## Rate Limiting

Currently, there is no rate limiting implemented. For production use, consider implementing rate limiting to prevent abuse.

## CORS

Cross-Origin Resource Sharing (CORS) is not enabled by default. To enable CORS for API access from different domains, add this to the API files:

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
```

## Testing the API

### Using cURL

**Login:**
```bash
curl -X POST http://localhost/dental_clinic_m/api/auth.php?action=login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@dentalclinic.com","password":"password"}' \
  -c cookies.txt
```

**Get Patients:**
```bash
curl -X GET http://localhost/dental_clinic_m/api/patients.php \
  -b cookies.txt
```

### Using Postman

1. Import the collection (if provided)
2. Set base URL variable
3. Login to get session cookie
4. Use cookie for authenticated requests

---

**For more information, refer to the main [README.md](README.md)**
