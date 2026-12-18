# ✅ IMPLEMENTATION CHECKLIST: W4-W13 ROADMAP

**Project:** Web SIKMP Koperasi Desa Jajar  
**Period:** W4-W13 (10 weeks)  
**Status:** READY FOR EXECUTION  
**Last Updated:** 14 September 2026

---

## W4: FINALISASI SCOPE & API SECURITY (35 Jam)

### Phase 1: Fix Missing/Broken Features (4 Jam)

- [ ] **User Toggle Active Method**
  - File: `app/Http/Controllers/Web/Admin/UserController.php`
  - Task: Implement `toggleActive()` method
  - Route: `POST /admin/users/{user}/toggle-active`
  - Logic: Toggle `isActive` boolean, log audit
  - Effort: 2 jam
  - Status: TODO

- [ ] **Promo Type Field Naming**
  - File: `app/Http/Controllers/Web/Kasir/PosController.php` (line 152)
  - Issue: References `$promo->promoType` but field is `type`
  - Fix: Change to `$promo->type` consistently
  - Effort: 1 jam
  - Status: TODO

- [ ] **Firebase Service Error Handling**
  - File: `app/Services/FirebaseService.php`
  - Issue: Fails silently if service account missing
  - Fix: Add proper error handling, logging, validation
  - Effort: 1 jam
  - Status: TODO

### Phase 2: API Authentication (6 Jam)

- [ ] **Install & Configure Laravel Sanctum**
  - Command: `composer require laravel/sanctum`
  - File: `config/sanctum.php`
  - Task: Setup token-based authentication
  - Effort: 1 jam
  - Status: TODO

- [ ] **Create API Auth Controller**
  - File: `app/Http/Controllers/Api/AuthController.php` (NEW)
  - Methods: `login()`, `logout()`, `refresh()`
  - Request validation: username, password
  - Response: token, user data
  - Effort: 2 jam
  - Status: TODO

- [ ] **Add Sanctum Middleware to Sync Routes**
  - File: `routes/api.php`
  - Add: `middleware('auth:sanctum')` to all `/api/sync/*` routes
  - Exception: `GET /api/ping` stays public
  - Effort: 1 jam
  - Status: TODO

- [ ] **Add Token Expiration & Refresh**
  - File: `.env`
  - Config: SANCTUM_EXPIRATION (e.g., 1440 = 24 hours)
  - Task: Implement token refresh mechanism
  - Effort: 2 jam
  - Status: TODO

### Phase 3: Rate Limiting (2 Jam)

- [ ] **Implement Rate Limiting Middleware**
  - File: `app/Http/Middleware/RateLimit.php` (NEW)
  - Rule: 100 requests per minute per IP
  - Apply to: All `/api/sync/*` endpoints
  - Response: 429 Too Many Requests on breach
  - Effort: 2 jam
  - Status: TODO

### Phase 4: API Response Standardization (3 Jam)

- [ ] **Create Response Formatter Class**
  - File: `app/Http/Resources/ApiResponse.php` (NEW)
  - Format: `{ "status": "success|error", "data": {...}, "message": "..." }`
  - Methods: `success()`, `error()`, `validate()`
  - Effort: 2 jam
  - Status: TODO

- [ ] **Update All API Endpoints**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Task: Use new response format consistently
  - Methods: All 23 sync methods
  - Effort: 1 jam
  - Status: TODO

### Phase 5: API Documentation (5 Jam)

- [ ] **Generate OpenAPI/Swagger Spec**
  - Tool: `php artisan swagger-lume:generate` or manual
  - File: `public/api-docs.json` (NEW)
  - Include: All 23 endpoints, request/response examples
  - Effort: 3 jam
  - Status: TODO

- [ ] **Create API Documentation (Markdown)**
  - File: `API_DOCUMENTATION.md` (NEW)
  - Content: Endpoints, auth flow, error codes, examples
  - Target: Mobile developer reference
  - Effort: 2 jam
  - Status: TODO

### Phase 6: Database Audit (3 Jam)

- [ ] **Analyze Current Schema**
  - Task: Review all 10 tables, identify issues
  - Check: Constraints, indexes, foreign keys
  - Output: `DATABASE_AUDIT_REPORT.md`
  - Effort: 2 jam
  - Status: TODO

- [ ] **Plan Optimization**
  - Add indexes: cashierId, createdAtEpochMs, productId, category_id, action
  - Plan soft delete: Add migration template
  - Output: `DATABASE_OPTIMIZATION_PLAN.md`
  - Effort: 1 jam
  - Status: TODO

### Phase 7: Security Audit (4 Jam)

- [ ] **CSRF Protection Check**
  - Verify: All forms have `@csrf` token
  - File: All blade templates
  - Status: Verify existing implementation
  - Effort: 1 jam
  - Status: TODO

- [ ] **XSS Prevention Audit**
  - Check: All user input is escaped
  - Review: Use `{{ }}` not `{!! !!}` for user data
  - Files: All blade templates
  - Effort: 1 jam
  - Status: TODO

- [ ] **SQL Injection Prevention**
  - Verify: All queries use Eloquent or parameterized
  - Search: No raw SQL with string interpolation
  - Status: Verify no vulnerabilities
  - Effort: 1 ham
  - Status: TODO

- [ ] **Password Security Check**
  - Review: `PasswordHasher::verify()` implementation
  - Check: Uses `hash_equals()` (timing attack protection)
  - Status: Verify security
  - Effort: 1 ham
  - Status: TODO

### W4 Deliverables

- [ ] All 4 missing/broken features fixed & tested
- [ ] API authentication implemented & working
- [ ] Rate limiting active on all API endpoints
- [ ] Standardized API response format
- [ ] OpenAPI documentation generated
- [ ] Database audit report completed
- [ ] Security audit completed
- [ ] Ready for W5 API enhancement phase

---

## W5: BACKEND ENHANCEMENT - SOFT DELETE & CACHING (40 Jam)

### Phase 1: Soft Delete Implementation (6 Jam)

- [ ] **Create Soft Delete Migration**
  - File: `database/migrations/YYYY_MM_DD_add_soft_delete_to_tables.php` (NEW)
  - Tables: users, members, products, categories, sales, promos
  - Column: `deleted_at` (nullable timestamp)
  - Effort: 2 ham
  - Status: TODO

- [ ] **Add SoftDeletes Trait to Models**
  - Files: User.php, Member.php, Product.php, Category.php, Sale.php, Promo.php
  - Task: Add `use SoftDeletes;` and `protected $dates = ['deleted_at'];`
  - Effort: 2 ham
  - Status: TODO

- [ ] **Update Queries to Exclude Soft Deleted Records**
  - Review: All queries use `->withoutTrashed()` by default
  - Search: Any `where` clauses that need updating
  - Effort: 2 ham
  - Status: TODO

### Phase 2: Redis Caching (5 Jam)

- [ ] **Setup Redis Connection**
  - File: `.env` + `config/database.php`
  - Task: Configure Redis driver
  - Test: Verify connection
  - Effort: 1 ham
  - Status: TODO

- [ ] **Cache Products**
  - File: `app/Http/Controllers/Web/Gudang/ProductController.php`
  - Method: `index()`
  - Strategy: Cache product list (1-hour TTL)
  - Invalidate on: create, update, delete
  - Effort: 1.5 jam
  - Status: TODO

- [ ] **Cache Categories**
  - File: `app/Http/Controllers/Web/Gudang/CategoryController.php`
  - Strategy: Cache category list (1-hour TTL)
  - Invalidate on: create, update, delete
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Cache Promos**
  - File: `app/Http/Controllers/Web/Admin/PromoController.php`
  - Strategy: Cache active promos (30-minute TTL)
  - Invalidate on: create, update, delete, toggle-active
  - Effort: 1 ham
  - Status: TODO

### Phase 3: Image Optimization (4 Ham)

- [ ] **Install Image Intervention Library**
  - Command: `composer require intervention/image`
  - File: `config/image.php`
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create Image Processing Service**
  - File: `app/Services/ImageService.php` (NEW)
  - Methods: `resize()`, `compress()`, `optimize()`
  - Specs: Max width 1200px, quality 80%, max size 500KB
  - Effort: 2 ham
  - Status: TODO

- [ ] **Update Product Controller**
  - File: `app/Http/Controllers/Web/Gudang/ProductController.php`
  - Method: `store()`, `update()`
  - Task: Use ImageService to optimize on upload
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Optimize Sync Image Handling**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Method: Product sync endpoint
  - Task: Compress base64 images before storage
  - Effort: 1.5 ham
  - Status: TODO

### Phase 4: Differential Sync API (6 Ham)

- [ ] **Add Timestamp Filtering to Sync Endpoints**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Query param: `?since=1234567890000` (epoch milliseconds)
  - Logic: Only return records modified after timestamp
  - Methods: All GET endpoints (9)
  - Effort: 3 ham
  - Status: TODO

- [ ] **Implement Delta Calculation**
  - Add: Helper method `getSinceDelta($model, $timestamp)`
  - Logic: Filter by `createdAtEpochMs > $timestamp` or `updatedAtEpochMs > $timestamp`
  - Note: Requires `updatedAtEpochMs` column in some tables
  - Effort: 2 ham
  - Status: TODO

- [ ] **Test Differential Sync**
  - Scenario 1: First sync gets all data
  - Scenario 2: Second sync (with `?since=`) gets only changes
  - Scenario 3: No changes returns empty array
  - Effort: 1 ham
  - Status: TODO

### Phase 5: Offline Queue Support (5 Ham)

- [ ] **Create Sync Queue Table**
  - File: `database/migrations/YYYY_MM_DD_create_sync_queue_table.php` (NEW)
  - Columns: id, endpoint, method, payload, status, retries, last_error, createdAtEpochMs
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create SyncQueue Model**
  - File: `app/Models/SyncQueue.php` (NEW)
  - Methods: `enqueue()`, `dequeue()`, `markFailed()`, `retry()`
  - Effort: 1 ham
  - Status: TODO

- [ ] **Implement Queue Handler**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Logic: On API error, queue request for retry
  - Retry: Cron job every 5 minutes, max 3 retries
  - Effort: 2 ham
  - Status: TODO

- [ ] **Create Retry Command**
  - File: `app/Console/Commands/RetrySyncQueue.php` (NEW)
  - Task: Process failed syncs, retry with exponential backoff
  - Scheduling: Every 5 minutes
  - Effort: 1 ham
  - Status: TODO

### Phase 6: Additional Stock Operations (3 Ham)

- [ ] **Add Stock OUT Method**
  - File: `app/Http/Controllers/Web/Gudang/StockController.php`
  - Method: `stockOut()` (similar to stockIn)
  - Route: `POST /gudang/stock/{product}/out`
  - Logic: Decrease stock, create movement (type=OUT)
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Add Sale Reversal Endpoint**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Route: `DELETE /api/sync/sales/{transactionId}`
  - Logic: Mark sale as cancelled, reverse stock movements
  - Effort: 1.5 ham
  - Status: TODO

### Phase 7: Error Logging Enhancement (3 Ham)

- [ ] **Create Custom Logger**
  - File: `app/Logging/SyncLogger.php` (NEW)
  - Methods: Structured logging with context
  - Log format: `{ timestamp, endpoint, method, error, userId, ip }`
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Update SyncController Logging**
  - File: `app/Http/Controllers/Api/SyncController.php`
  - Task: Use custom logger for all errors
  - Log: Request/response, timing, errors
  - Effort: 1.5 ham
  - Status: TODO

### W5 Deliverables

- [ ] Soft delete pattern implemented on 6 core tables
- [ ] Redis caching active for products/categories/promos
- [ ] Image optimization working (resize, compress)
- [ ] Differential sync API implemented (fetch only changes)
- [ ] Offline queue support for failed syncs
- [ ] Stock OUT operation added
- [ ] Sale reversal endpoint added
- [ ] Enhanced error logging with context

---

## W6: MOBILE INTEGRATION PREPARATION (35 Ham)

### Phase 1: Conflict Resolution (4 Ham)

- [ ] **Implement Timestamp-Based Conflict Resolution**
  - Strategy: Last-write-wins (latest timestamp wins)
  - File: `app/Services/ConflictResolutionService.php` (NEW)
  - Method: `resolveConflict($local, $server)` → returns merged result
  - Effort: 2 ham
  - Status: TODO

- [ ] **Handle Concurrent Updates**
  - Scenario: Mobile and Web both edit same record
  - Logic: Compare timestamps, accept latest
  - Fields affected: updatedAtEpochMs
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Test Conflict Scenarios**
  - Scenario 1: Mobile deletes, Web updates (before sync)
  - Scenario 2: Both edit same product (different values)
  - Scenario 3: Mobile offline, returns old version
  - Effort: 0.5 ham
  - Status: TODO

### Phase 2: FCM Token Management (3 Ham)

- [ ] **Create FCM Token Table**
  - File: `database/migrations/YYYY_MM_DD_create_fcm_tokens_table.php` (NEW)
  - Columns: id, userId, token, deviceId, platform (iOS/Android), isActive, createdAtEpochMs
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create FCM Token Controller**
  - File: `app/Http/Controllers/Api/FcmTokenController.php` (NEW)
  - Methods: `register()` (POST), `unregister()` (DELETE)
  - Route: `POST /api/fcm/register`, `DELETE /api/fcm/unregister`
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Token Refresh Logic**
  - Task: Handle expired tokens, invalidate old tokens
  - Logic: On new token, mark old tokens as inactive
  - Effort: 0.5 ham
  - Status: TODO

### Phase 3: Comprehensive API Test Suite (6 Ham)

- [ ] **Create Postman Collection**
  - File: `postman_collection.json` (NEW)
  - Include: All 23 sync endpoints + auth + FCM
  - Add: Request examples, response examples
  - Effort: 2 ham
  - Status: TODO

- [ ] **Create API Integration Tests**
  - File: `tests/Feature/Api/SyncTest.php` (NEW)
  - Tests: Each sync endpoint (PUSH, PULL, DELETE)
  - Coverage: Auth, validation, business logic
  - Count: 20+ tests
  - Effort: 3 ham
  - Status: TODO

- [ ] **Test Authentication Flow**
  - Scenario 1: Login gets token
  - Scenario 2: Token used in sync requests
  - Scenario 3: Expired token returns 401
  - Scenario 4: Invalid token returns 401
  - Effort: 1 ham
  - Status: TODO

### Phase 4: Offline Sync Testing (5 Ham)

- [ ] **Simulate Network Failures**
  - Test: Request fails, queued for retry
  - Verify: Queue table has record
  - Verify: Retry succeeds when online
  - Effort: 2 ham
  - Status: TODO

- [ ] **Test Queue Retry Logic**
  - Trigger: Cron job (RetrySyncQueue command)
  - Verify: Failed syncs retried
  - Verify: Max retries (3) respected
  - Verify: Exponential backoff working
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Test Long Offline Period**
  - Scenario: Mobile offline for 1 hour
  - When online: Queue all pending syncs
  - Verify: Data consistency maintained
  - Effort: 1.5 ham
  - Status: TODO

### Phase 5: Mobile-Backend Integration Testing (6 Ham)

- [ ] **Setup Integration Test Environment**
  - Staging server deployed
  - Mobile app connects to staging API
  - Effort: 1 ham
  - Status: TODO

- [ ] **End-to-End Sync Flow Test**
  - Step 1: Mobile create product → sync to server
  - Step 2: Server visible in Web
  - Step 3: Web edit product → mobile pulls update
  - Step 4: Verify data consistency
  - Effort: 2 ham
  - Status: TODO

- [ ] **Transaction Flow Test**
  - Mobile: Create sale (checkout)
  - Sync: Push to server
  - Server: Sale visible in Web
  - Owner Dashboard: Shows live data
  - Stock: Reflects in warehouse
  - Effort: 2 ham
  - Status: TODO

- [ ] **Offline Transaction Test**
  - Mobile: Create sale offline (local SQLite)
  - Later: When online, sync to server
  - Verify: Sale appears in Web
  - Verify: No data loss or duplicates
  - Effort: 1 ham
  - Status: TODO

### Phase 6: Database Cleanup (2 Ham)

- [ ] **Remove Legacy Category Field**
  - File: `app/Models/Product.php`
  - Task: Remove `$fillable` entry for `category`
  - Migration: Drop `products.category` column
  - Update: All code use `category_id` instead
  - Effort: 1 ham
  - Status: TODO

- [ ] **Add Missing Foreign Key Constraint**
  - File: `database/migrations/...` (NEW)
  - Task: Add FK constraint on `sale_items.productId`
  - Logic: `foreign('productId')->references('id')->on('products')`
  - Effort: 1 ham
  - Status: TODO

### Phase 7: Performance Benchmarking (3 Ham)

- [ ] **Query Performance Analysis**
  - Tool: Laravel Debugbar, MySQL slow query log
  - Task: Identify slow queries
  - Optimize: Add indexes, eager load relations
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **API Response Time Measurement**
  - Benchmark: All 23 endpoints
  - Target: < 200ms average response time
  - Load: Test with 100 concurrent requests
  - Effort: 1 ham
  - Status: TODO

- [ ] **Database Load Testing**
  - Scenario: 1000 concurrent sync requests
  - Measure: Response time, CPU, memory
  - Identify: Bottlenecks
  - Effort: 0.5 ham
  - Status: TODO

### W6 Deliverables

- [ ] Conflict resolution strategy implemented (timestamp-based)
- [ ] FCM token management endpoint active
- [ ] Comprehensive API test suite (20+ tests)
- [ ] Postman collection for mobile developers
- [ ] Offline sync scenarios tested & working
- [ ] End-to-end mobile-web integration verified
- [ ] Database cleanup (remove legacy fields, add constraints)
- [ ] Performance benchmarks established (< 200ms)

---

## W7: PAYMENT & NOTIFICATION INTEGRATION (40 Ham)

### Phase 1: Midtrans QRIS Integration (8 Ham)

- [ ] **Install Midtrans SDK**
  - Command: `composer require midtrans/midtrans-php`
  - File: `config/midtrans.php` (NEW)
  - Task: Configure server key, client key
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create Payment Service**
  - File: `app/Services/PaymentService.php` (NEW)
  - Methods: `generateQris()`, `checkStatus()`, `processWebhook()`
  - Effort: 3 ham
  - Status: TODO

- [ ] **Update POS Checkout Flow**
  - File: `app/Http/Controllers/Web/Kasir/PosController.php`
  - Method: `checkout()`
  - Logic: If QRIS selected, call `PaymentService::generateQris()`
  - Response: Return QRIS string/image
  - Effort: 2 ham
  - Status: TODO

- [ ] **Generate QRIS Display**
  - File: `resources/views/kasir/pos/index.blade.php`
  - Task: Render QRIS QR code using qrcode.js
  - Display: After payment selected, before final confirmation
  - Effort: 2 ham
  - Status: TODO

### Phase 2: Payment Status Tracking (4 Ham)

- [ ] **Create Payment Status Table**
  - File: `database/migrations/YYYY_MM_DD_create_payment_status_table.php` (NEW)
  - Columns: id, saleId, transactionId, status (pending/paid/failed/expired), midtransRef, createdAtEpochMs, updatedAtEpochMs
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create Payment Status Model**
  - File: `app/Models/PaymentStatus.php` (NEW)
  - Relations: `belongsTo(Sale::class)`
  - Effort: 0.5 ham
  - Status: TODO

- [ ] **Implement Payment Query API**
  - File: `app/Http/Controllers/Api/PaymentController.php` (NEW)
  - Route: `GET /api/payment/status/{transactionId}`
  - Task: Query Midtrans for payment status
  - Response: `{ status, amount, paymentMethod, timestamp }`
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Update Sale Model**
  - File: `app/Models/Sale.php`
  - Add: `hasOne(PaymentStatus::class)`
  - Task: Track payment status with sale
  - Effort: 1 ham
  - Status: TODO

### Phase 3: Webhook Handler (4 Ham)

- [ ] **Create Webhook Receiver**
  - File: `app/Http/Controllers/Api/WebhookController.php` (NEW)
  - Route: `POST /api/webhook/payment` (public, not auth-protected)
  - Task: Receive Midtrans payment callbacks
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Implement Webhook Validation**
  - Method: Validate HMAC signature from Midtrans
  - Logic: `hash_hmac('sha512', $rawBody, $serverKey) === $signature`
  - Response: 200 OK if valid, 400 if invalid
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Process Payment Status Update**
  - Logic: On webhook, update PaymentStatus + Sale.status
  - If status=paid: Send receipt email, notification
  - If status=failed: Log error, notify user
  - Effort: 1 ham
  - Status: TODO

### Phase 4: Email Notifications (4 Ham)

- [ ] **Setup Mail Configuration**
  - File: `.env`
  - Config: MAIL_DRIVER, MAIL_FROM, SMTP credentials
  - Task: Configure mail service (SMTP)
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create Receipt Email Template**
  - File: `resources/views/emails/receipt.blade.php` (NEW)
  - Content: Transaction ID, items, total, date, seller info
  - Format: HTML email
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Create Notification Service**
  - File: `app/Services/NotificationService.php` (NEW)
  - Methods: `sendReceipt()`, `sendLowStockAlert()`, `sendPromoAlert()`
  - Queue: Laravel Queue for async sending
  - Effort: 1.5 ham
  - Status: TODO

### Phase 5: FCM Push Notifications (6 Ham)

- [ ] **Install FCM SDK**
  - Command: `composer require kreait/firebase-php`
  - File: `config/firebase.php` (NEW)
  - Task: Configure Firebase credentials
  - Effort: 1 ham
  - Status: TODO

- [ ] **Create FCM Service**
  - File: `app/Services/FcmService.php` (NEW)
  - Methods: `sendToUser()`, `sendToTopic()`, `sendMulticast()`
  - Logic: Send push notifications via FCM
  - Effort: 2 ham
  - Status: TODO

- [ ] **Low Stock Alert Notifications**
  - Trigger: Stock <= minimumStock
  - Recipient: Admin Gudang users
  - Message: "Product X stock low (current: Y, min: Z)"
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Payment Status Notifications**
  - Trigger: Payment completed/failed
  - Recipient: Kasir user
  - Message: "Payment received / Payment failed"
  - Effort: 1 ham
  - Status: TODO

- [ ] **Promo Alert Notifications**
  - Trigger: New promo created
  - Recipient: All users
  - Message: "New promo: X (discount Y%)"
  - Effort: 0.5 ham
  - Status: TODO

### Phase 6: Mobile Payment UI Integration (6 Ham)

- [ ] **Display Payment Status**
  - File: Mobile Flutter app (payment_screen.dart)
  - Task: Show payment status (pending/success/failed)
  - Update: Poll server every 2 seconds for status
  - Effort: 2 ham
  - Status: TODO

- [ ] **Handle Payment Success**
  - Action: Display success message
  - Action: Print receipt
  - Action: Next transaction (clear cart)
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Handle Payment Failure**
  - Action: Display error message
  - Action: Allow retry
  - Action: Fallback to cash payment
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Handle Payment Timeout**
  - Timeout: 5 minutes for QRIS scan
  - Action: Cancel transaction after timeout
  - Message: "Payment expired, please try again"
  - Effort: 1 ham
  - Status: TODO

### Phase 7: Payment Testing (2 Ham)

- [ ] **Test QRIS Generation**
  - Scenario: POS checkout → Select QRIS → QRIS code displays
  - Verify: QR code format correct
  - Effort: 1 ham
  - Status: TODO

- [ ] **Test Payment Flow**
  - Scenario 1: Payment success (webhook updates status)
  - Scenario 2: Payment failed (webhook updates status)
  - Scenario 3: Payment timeout (after 5 min)
  - Effort: 1 ham
  - Status: TODO

### W7 Deliverables

- [ ] Midtrans QRIS integration working
- [ ] Payment status tracking implemented
- [ ] Webhook handler receiving & processing callbacks
- [ ] Email notification system active
- [ ] FCM push notifications working
- [ ] Low-stock alerts sending to mobile
- [ ] Mobile payment UI complete
- [ ] End-to-end payment flow tested

---

## W8: FULL INTEGRATION & 90% MILESTONE (45 Ham)

### Phase 1: Full Integration Testing (8 Ham)

- [ ] **Admin Sistem Workflow Test**
  - Create user → Firebase sync → Audit log → Verify
  - Create member → Search → Export → Verify
  - Create promo → Toggle active → Expire check → Verify
  - Effort: 2 ham
  - Status: TODO

- [ ] **Admin Gudang Workflow Test**
  - Create product → Upload image → Barcode → Verify
  - Create category → Edit → Cascade to products → Verify
  - Stock IN → Movement logged → Dashboard updated → Verify
  - Stock ADJUST → Movement logged → Dashboard updated → Verify
  - Effort: 2 ham
  - Status: TODO

- [ ] **Kasir Workflow Test**
  - Add product to cart → Apply promo → Calculate tax → Verify
  - TUNAI payment → Receipt → Sync → Web shows sale → Verify
  - QRIS payment → Wait for webhook → Receipt → Verify
  - Effort: 2 ham
  - Status: TODO

- [ ] **Owner Dashboard Test**
  - Today's revenue shows correct total → Verify
  - Yesterday comparison displays → Verify
  - Charts render correctly → Verify
  - Export PDF/Excel works → Verify
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Mobile Sync Test**
  - Create product on mobile → Sync to server → Visible in Web → Verify
  - Create sale on mobile → Sync to server → Dashboard updates → Verify
  - Server edit product → Mobile pulls → Cache updated → Verify
  - Offline transaction → Online sync → No duplicates → Verify
  - Effort: 0.5 ham
  - Status: TODO

### Phase 2: Performance Stress Testing (4 Ham)

- [ ] **Load Test: 500 Concurrent Users**
  - Tool: Apache JMeter or similar
  - Endpoints: All critical endpoints (product list, sync, checkout)
  - Measure: Response time, CPU, memory, error rate
  - Target: < 200ms P95, < 1% error rate
  - Effort: 2 ham
  - Status: TODO

- [ ] **Database Load Test**
  - Scenario: 1000 concurrent sync requests
  - Measure: Query time, lock contention
  - Identify: Bottlenecks
  - Effort: 1 ham
  - Status: TODO

- [ ] **API Endpoints Benchmark**
  - Test: All 23 endpoints
  - Measure: Response time, payload size
  - Optimize: Slow queries
  - Effort: 1 ham
  - Status: TODO

### Phase 3: Security Hardening (4 Ham)

- [ ] **OWASP Top 10 Check**
  - A01: Broken Access Control → Verify role enforcement
  - A02: Cryptographic Failures → Verify TLS/HTTPS
  - A03: Injection → Verify SQL/NoSQL injection prevention
  - A04: Insecure Design → Review architecture
  - A05: Security Misconfiguration → Verify configs
  - A06: Vulnerable Components → Check dependencies
  - A07: Authentication Failures → Test auth bypass
  - A08: Data Integrity Failures → Verify soft delete
  - A09: Logging/Monitoring → Audit log completeness
  - A10: SSRF → Review external requests
  - Effort: 2 ham
  - Status: TODO

- [ ] **Penetration Testing**
  - Test: SQL injection, XSS, CSRF
  - Test: API endpoint brute force
  - Test: Rate limiting effectiveness
  - Report: Findings & fixes
  - Effort: 2 ham
  - Status: TODO

### Phase 4: Data Migration Testing (3 Ham)

- [ ] **Test Old Format → New Format Migration**
  - Scenario: Migrate legacy data to new schema
  - Verify: Data integrity, no loss
  - Verify: Relationships maintained
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Backup & Restore Testing**
  - Create backup
  - Corrupt database
  - Restore from backup
  - Verify: Data consistency
  - Effort: 1.5 ham
  - Status: TODO

### Phase 5: Documentation (6 Ham)

- [ ] **API Documentation Complete**
  - File: `API_DOCUMENTATION.md`
  - Content: All endpoints, auth, examples
  - Update: OpenAPI spec
  - Effort: 2 ham
  - Status: TODO

- [ ] **Deployment Guide**
  - File: `DEPLOYMENT_GUIDE.md` (NEW)
  - Content: Setup, configuration, environment vars
  - Include: Docker, CI/CD pipeline
  - Effort: 2 ham
  - Status: TODO

- [ ] **User Manual (Per Role)**
  - Admin Sistem Guide (PDF)
  - Admin Gudang Guide (PDF)
  - Kasir Guide (PDF)
  - Owner Guide (PDF)
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Operations Runbook**
  - File: `OPS_RUNBOOK.md` (NEW)
  - Content: Common issues, troubleshooting, scaling
  - Include: Monitoring, alerting, backup procedures
  - Effort: 0.5 ham
  - Status: TODO

### Phase 6: Demo Preparation (5 Ham)

- [ ] **Create Demo Scenario Script**
  - File: `DEMO_SCRIPT.md` (NEW)
  - Scenario 1: Admin create user & member (5 min)
  - Scenario 2: Kasir checkout → Payment → Receipt (10 min)
  - Scenario 3: Gudang stock operation → Dashboard (5 min)
  - Scenario 4: Owner dashboard & reports (5 min)
  - Total: 25 minutes live demo
  - Effort: 1 ham
  - Status: TODO

- [ ] **Prepare Demo Data**
  - Create sample users (admin, gudang, kasir, owner)
  - Create sample products (10+)
  - Create sample transactions (20+)
  - Create sample members (50+)
  - Effort: 1 ham
  - Status: TODO

- [ ] **Setup Demo Environment**
  - Staging server ready
  - All systems (Web, Mobile, Payment, FCM) working
  - Network connection stable
  - Backup available
  - Effort: 1.5 ham
  - Status: TODO

- [ ] **Create Slide Presentation**
  - Slide 1: Project status (70% → 90%)
  - Slide 2: Key accomplishments (what was built)
  - Slide 3: Architecture overview
  - Slide 4: Performance metrics
  - Slide 5: Next steps (W9-W13)
  - Effort: 0.5 ham
  - Status: TODO

### Phase 7: Mobile App Store Preparation (2 Ham)

- [ ] **Build Signed APK (Android)**
  - Sign with production keystore
  - File: `sikmp.apk`
  - Version: 1.0.0
  - Effort: 1 ham
  - Status: TODO

- [ ] **Prepare App Store Listing**
  - Listing: Google Play Store + Apple App Store
  - Description, screenshots, privacy policy
  - Release notes for version 1.0.0
  - Effort: 1 ham
  - Status: TODO

### Phase 8: Staging Deployment (2 Ham)

- [ ] **Deploy Web to Staging**
  - Server: Staging Linux server
  - Database: Fresh database with sample data
  - Configure: `.env`, SSL certificate
  - Test: All endpoints working
  - Effort: 1 ham
  - Status: TODO

- [ ] **Deploy Mobile to Staging**
  - Install APK on test devices
  - Test: Login, POS, sync, notifications
  - Verify: Connects to staging API
  - Effort: 1 ham
  - Status: TODO

### W8 Deliverables (MILESTONE 90%)

**Live Demo Outputs:**
- [ ] ✅ Full system integration working (Web + Mobile)
- [ ] ✅ POS workflow: Checkout → Payment (QRIS) → Receipt → Sync
- [ ] ✅ Stock operations: Stock IN → Dashboard real-time update
- [ ] ✅ Owner dashboard: Live data + Charts + Notifications
- [ ] ✅ Admin functions: User/member/promo management
- [ ] ✅ Payment processing: QRIS payment completes, receipt generated
- [ ] ✅ Notifications: FCM alerts working, email receipts sending

**Performance Metrics:**
- [ ] ✅ Response times < 200ms (P95)
- [ ] ✅ API uptime 99.5%+
- [ ] ✅ Payment success rate 99.5%+
- [ ] ✅ Zero data loss in sync

**Documentation:**
- [ ] ✅ API documentation complete
- [ ] ✅ Deployment guide ready
- [ ] ✅ User manuals (per role)
- [ ] ✅ Operations runbook

**Status: READY FOR INTENSIVE TESTING (W9-W11)**

---

## W9-W13: TESTING, UAT, DEPLOYMENT

### W9: Bug Fixing & Stability (35 Ham)
- [ ] Fix all demo W8 bugs (P0/P1)
- [ ] Regression testing after fixes
- [ ] System stability verification
- [ ] Prepare for intensive testing phase

### W10: UI/UX Polish (35 Ham)
- [ ] UI refinement across all roles
- [ ] Accessibility audit (WCAG 2.1)
- [ ] Performance optimization (frontend)
- [ ] User feedback incorporation

### W11: Comprehensive Testing (40 Ham)
- [ ] Unit tests (80%+ coverage)
- [ ] Integration tests (all workflows)
- [ ] Security tests (penetration testing)
- [ ] Load testing (1000 users)

### W12: UAT (35 Ham)
- [ ] User acceptance testing with real users
- [ ] Triage & fix UAT-found bugs (P0/P1)
- [ ] User sign-off & approval
- [ ] Go/no-go decision for production

### W13: Production Deployment (40 Ham)
- [ ] Database migration to production
- [ ] Deploy Web to production
- [ ] Deploy Mobile to App Stores
- [ ] Setup monitoring & alerting
- [ ] Staff training
- [ ] Final demo (100%)
- [ ] Handover to ops team

---

## 📊 TRACKING & METRICS

### Completion Status

| Week | Phase | Status | Completion % |
|------|-------|--------|-------------|
| W4 | Scope & Security | TODO | 0% |
| W5 | Backend Enhancement | TODO | 0% |
| W6 | Mobile Integration | TODO | 0% |
| W7 | Payment & Notification | TODO | 0% |
| W8 | Full Integration | TODO | 0% |
| W9 | Bug Fixing | TODO | 0% |
| W10 | UI/UX Polish | TODO | 0% |
| W11 | Testing | TODO | 0% |
| W12 | UAT | TODO | 0% |
| W13 | Deployment | TODO | 0% |

### Key Metrics to Track

- [ ] Feature completion %
- [ ] Bug/issue count (open, closed)
- [ ] Test coverage %
- [ ] Code quality score
- [ ] Performance metrics (response time, uptime)
- [ ] User satisfaction (UAT feedback)
- [ ] Deployment readiness checklist

---

## 🎯 CRITICAL SUCCESS FACTORS

✅ **W4:** All 3 critical gaps fixed (API auth, promo type, user toggle-active)  
✅ **W5:** Soft delete, caching, image optimization working  
✅ **W6:** Mobile-web sync verified, offline scenarios tested  
✅ **W7:** QRIS payment live, FCM notifications active  
✅ **W8:** 90% milestone achieved (all features integrated, demo successful)  
✅ **W9-W11:** Comprehensive testing completed (80%+ coverage)  
✅ **W12:** User sign-off obtained  
✅ **W13:** Live production deployment  

---

**Status:** READY FOR EXECUTION  
**Next Step:** Team kickoff meeting (W4, day 1)  
**Last Updated:** 14 September 2026
