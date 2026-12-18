# SIKMP Web - API Documentation

**Last Updated:** September 14, 2026  
**API Version:** v1 (unversioned, planning v1 for W4)  
**Base URL:** `http://localhost:8000/api` (development)  
**Status:** ⚠️ REQUIRES AUTHENTICATION IMPLEMENTATION (W4)

---

## 1. AUTHENTICATION

### Current Status
❌ **NOT IMPLEMENTED** - All endpoints are currently open

### Required for W4
- Implement bearer token authentication (Sanctum recommended)
- Add Authorization header validation
- Implement rate limiting
- Add CORS headers for Flutter cross-origin requests

### Recommended Implementation (W4)
```
Header: Authorization: Bearer {token}
Token obtained from: POST /api/auth/login (to be created)
Token expiration: 24 hours
Refresh endpoint: POST /api/auth/refresh (to be created)
Logout: POST /api/auth/logout (to be created)
```

---

## 2. SYNC ENDPOINTS

### 2.1 PUSH Endpoints (Mobile → Server)

#### POST /api/sync/users
**Purpose:** Create or update users from mobile  
**Authentication:** Required (W4)  
**Request Body:**
```json
[
  {
    "id": 1,
    "name": "Admin User",
    "username": "admin",
    "passwordHash": "...",
    "salt": "...",
    "role": "ADMIN_SISTEM",
    "isActive": true,
    "createdAtEpochMs": 1694700000000
  }
]
```
**Response:** `{"status": "success", "message": "X users synced"}`  
**Status:** ✅ Implemented | Route: `routes/api.php:22`  
**Controller:** `SyncController::syncUsers()`

---

#### POST /api/sync/members
**Purpose:** Sync member list  
**Request Body:** Array of member objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncMembers()`

---

#### POST /api/sync/products
**Purpose:** Sync products with base64 images  
**Request Body:**
```json
[
  {
    "id": 1,
    "barcode": "8991234567890",
    "name": "Product Name",
    "price": 25000,
    "purchasePrice": 20000,
    "stock": 50,
    "minimumStock": 10,
    "imagePath": "products/xxx.jpg",
    "imageBase64": "iVBORw0KGgoAAAANS...",
    "createdAtEpochMs": 1694700000000
  }
]
```
**Response:** `{"status": "success", "results": [{"id": 1, "imagePath": "...", "imageUrl": "..."}]}`  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncProducts()`  
**Image Handling:** Server decodes base64, saves to `storage/app/public/products/`

---

#### POST /api/sync/stock-movements (alias: /api/sync/movements)
**Purpose:** Sync stock IN/OUT/ADJUST records  
**Request Body:**
```json
[
  {
    "id": 1,
    "productId": 5,
    "userId": 1,
    "type": "IN",
    "quantityDelta": 50,
    "note": "Restock",
    "createdAtEpochMs": 1694700000000
  }
]
```
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncStockMovements()`  
**Type Values:** IN, OUT, ADJUST, SALE

---

#### POST /api/sync/sales
**Purpose:** Sync completed transactions with nested items  
**Request Body:**
```json
[
  {
    "id": 1,
    "transactionId": "TRX-20260914-A0001",
    "cashierId": 1,
    "subtotal": 100000,
    "discount": 10000,
    "tax": 9000,
    "total": 99000,
    "paymentMethod": "TUNAI",
    "status": "completed",
    "items": [
      {
        "productId": 1,
        "productName": "Product",
        "unitPrice": 25000,
        "quantity": 2,
        "lineTotal": 50000
      }
    ],
    "createdAtEpochMs": 1694700000000
  }
]
```
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncSales()`  
**Logic:** Creates Sale header, SaleItems, updates stock, creates StockMovements

---

#### POST /api/sync/settings
**Purpose:** Sync koperasi settings  
**Request Body:** Single settings object  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncSettings()`

---

#### POST /api/sync/promos
**Purpose:** Sync promo codes  
**Request Body:** Array of promo objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncPromos()`

---

#### POST /api/sync/categories
**Purpose:** Sync product categories  
**Request Body:** Array of category objects  
**Response:** `{"status": "success", "results": [{"oldId": 1, "newId": 1, "name": "..."}]}`  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncCategories()`

---

#### POST /api/sync/audit-logs (alias: /api/sync/audit)
**Purpose:** Sync audit trail from mobile  
**Request Body:** Array of audit log objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::syncAuditLogs()`

---

### 2.2 PULL Endpoints (Server → Mobile)

#### GET /api/sync/users
**Purpose:** Get all users  
**Response:** Array of user objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullUsers()`

---

#### GET /api/sync/members
**Purpose:** Get all members  
**Response:** Array of member objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullMembers()`

---

#### GET /api/sync/products
**Purpose:** Get all products with normalized image paths  
**Response:** Array of product objects  
**Note:** Image paths normalized to relative format  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullProducts()`

---

#### GET /api/sync/stock-movements (alias: /api/sync/movements)
**Purpose:** Get all stock movements  
**Response:** Array of stock movement objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullStockMovements()`

---

#### GET /api/sync/sales
**Purpose:** Get all sales with nested items  
**Response:** Array of sale objects with items  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullSales()`

---

#### GET /api/sync/settings
**Purpose:** Get current settings  
**Response:** Array (single object)  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullSettings()`

---

#### GET /api/sync/promos
**Purpose:** Get all promos  
**Response:** Array of promo objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullPromos()`

---

#### GET /api/sync/categories
**Purpose:** Get all categories (normalized response)  
**Response:** Array of category objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullCategories()`

---

#### GET /api/sync/audit-logs (alias: /api/sync/audit)
**Purpose:** Get all audit logs  
**Response:** Array of audit log objects  
**Status:** ✅ Implemented  
**Controller:** `SyncController::pullAuditLogs()`

---

### 2.3 DELETE Endpoints

#### DELETE /api/sync/users/{username}
**Purpose:** Delete user by username  
**Status:** ✅ Implemented  
**Controller:** `SyncController::deleteUser()`

---

#### DELETE /api/sync/members/{memberNo}
**Purpose:** Delete member by memberNo  
**Status:** ✅ Implemented  
**Controller:** `SyncController::deleteMember()`

---

#### DELETE /api/sync/products/{barcode_or_name}
**Purpose:** Delete product by barcode or name  
**Status:** ✅ Implemented  
**Controller:** `SyncController::deleteProduct()`

---

#### DELETE /api/sync/promos/{code}
**Purpose:** Delete promo by code  
**Status:** ✅ Implemented  
**Controller:** `SyncController::deletePromo()`

---

#### DELETE /api/sync/categories/{name}
**Purpose:** Delete category by name (URL-encoded)  
**Status:** ✅ Implemented  
**Controller:** `SyncController::deleteCategory()`

---

### 2.4 Health Check

#### GET /api/ping
**Purpose:** Connection test  
**Response:** `{"message": "pong"}`  
**Status:** ✅ Implemented  
**Route:** `routes/api.php:56`

---

## 3. WEB-ONLY ENDPOINTS (Not for Mobile)

These endpoints are for the web dashboard only and should NOT be called by mobile:

### Authentication
- POST /login - Web login form submission
- POST /logout - Web logout
- POST /login/forgot-password - Web password reset request

### Admin Management
- GET /admin/users - User list page
- GET /admin/users/create - Create form
- POST /admin/users - Create user
- GET /admin/users/{user}/edit - Edit form
- PUT /admin/users/{user} - Update user
- DELETE /admin/users/{user} - Delete user
- POST /admin/users/{user}/reset-password - Reset password
- POST /admin/users/{user}/toggle-active - Toggle user active status ⚠️ **METHOD MISSING**

*[Similar for members, promos, products, categories, stock operations...]*

---

## 4. CURRENT API LIMITATIONS & W4 REQUIREMENTS

### Limitations (Current)
1. ❌ **No authentication** - All endpoints open
2. ❌ **No rate limiting** - Vulnerable to abuse
3. ❌ **No API versioning** - Breaking changes will break mobile
4. ❌ **No differential sync** - Mobile must fetch all records every time
5. ❌ **No conflict resolution** - Data divergence possible
6. ❌ **No offline queue** - Failed syncs not queued
7. ❌ **No request/response logging** - No API audit trail
8. ⚠️ **Inconsistent response format** - Some endpoints return different structures

### W4 Must-Implement
1. ✅ Add bearer token authentication (Sanctum)
2. ✅ Add rate limiting (100 req/min per IP)
3. ✅ Standardize response format:
   ```json
   {
     "success": true/false,
     "data": {},
     "message": "...",
     "timestamp": "..."
   }
   ```
4. ✅ Add request/response logging
5. ✅ Add API versioning (/api/v1/sync/...)
6. ✅ Document all parameters and responses
7. ✅ Add error handling with proper HTTP status codes

### W5-W6 Should-Implement
1. Implement differential sync (timestamp-based)
2. Implement conflict resolution strategy
3. Implement offline queue support
4. Add refresh token mechanism
5. Add API monitoring/dashboard

---

## 5. RESPONSE FORMAT STANDARDIZATION (W4)

### Current (Inconsistent)
Some endpoints return:
```json
{"status": "success"}
```

Others return:
```json
{"message": "pong"}
```

### Proposed Standard (W4)
```json
{
  "success": true,
  "data": null | {} | [],
  "message": "Operation description",
  "timestamp": "2026-09-14T06:56:27.623Z",
  "code": 200
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": "validation message"
  },
  "timestamp": "2026-09-14T06:56:27.623Z",
  "code": 422
}
```

---

## 6. FIELD NAME MAPPING

### Current Support
API controller accepts both formats:
- camelCase: `userId`, `passwordHash`, `createdAtEpochMs`
- snake_case: `user_id`, `password_hash`, `created_at_epoch_ms`

Response returns:
- snake_case (default Eloquent format)

### Standardization (W4)
Recommend:
- Request: Accept both (for backward compatibility)
- Response: Return snake_case consistently OR implement transformer

---

## 7. PAYMENT & NOTIFICATION INTEGRATIONS (NOT YET IMPLEMENTED)

### Payment Gateway
**Current:** QRIS image upload only (no processing)  
**Required for W7:** 
- Midtrans SNAP integration
- Payment status callback handler
- Webhook receiver for payment updates

### Notifications
**Current:** Not implemented  
**Required for W7:**
- FCM registration endpoint
- FCM token management
- Push notification sender

---

## 8. MOBILE API CONTRACT (Pre-W5)

Mobile team will need before starting Flutter development (W6):

1. ✅ Authentication flow (endpoint, token format, expiration)
2. ✅ Standardized response format
3. ✅ Complete endpoint documentation
4. ✅ Field mapping (request/response formats)
5. ✅ Error codes and meanings
6. ✅ Rate limiting information
7. ✅ Image upload/retrieval format
8. ✅ Sync mechanism details (timestamp-based, conflict resolution)
9. ✅ Payment integration flow (if W7 payment is ready)
10. ✅ Notification integration flow (if W7 notifications are ready)

---

## 9. DEPENDENCY FOR FLUTTER (W6+)

Mobile Flutter app requires:

### Pre-W6
- [ ] API authentication implemented
- [ ] Rate limiting active
- [ ] Response format standardized
- [ ] Full endpoint documentation
- [ ] Error handling specified

### Pre-W8
- [ ] All endpoints tested and stable
- [ ] API versioning established
- [ ] Differential sync ready (optional but recommended)
- [ ] Conflict resolution strategy defined

### Pre-W9
- [ ] Payment gateway integration (if needed for demo)
- [ ] Notification system (if needed for demo)

---

## 10. CURRENT ENDPOINT INVENTORY

**Total Endpoints:** 23 + 1 health check = 24  
**PUSH:** 9 endpoints  
**PULL:** 9 endpoints  
**DELETE:** 5 endpoints  
**Health:** 1 endpoint

**All endpoints:**
- ✅ Functionally implemented
- ❌ Not authenticated
- ❌ Not rate limited
- ❌ Response format inconsistent
- ⚠️ Needs documentation

---

## Implementation Roadmap (W4-W8)

**W4 (CRITICAL):**
- Implement Sanctum authentication
- Add rate limiting middleware
- Standardize response format
- Fix inconsistencies
- Complete API documentation

**W5 (HIGH):**
- Implement request/response logging
- Add API versioning
- Create comprehensive API docs for Mobile
- Define error handling strategy

**W6 (Mobile Integration Prep):**
- API must be stable and documented
- Mobile team starts Flutter development
- API testing completed

**W7-W8 (Integration):**
- Payment gateway (if included in scope)
- Notifications (if included in scope)
- Full integration testing

---

**Status:** API endpoints implemented but need W4 security and standardization before production and mobile integration.
