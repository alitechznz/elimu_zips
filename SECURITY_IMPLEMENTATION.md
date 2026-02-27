## Single Device Session & Password Attempt Limiting Implementation

### Overview
This implementation adds two critical security features to the ZiPS application:
1. **Single Device Session Enforcement** - Users can only be logged in on one device/browser at a time
2. **Password Attempt Limiting** - Users are locked out after 3 failed login attempts for 30 minutes

---

## 1. Database Migration

**File:** `database/migrations/2026_01_24_080000_add_login_attempts_to_users_table.php`

**Columns Added:**
- `login_attempts` (integer, default 0) - Tracks number of failed login attempts
- `login_blocked_until` (timestamp, nullable) - Timestamp when user can attempt login again

**Usage:**
```bash
php artisan migrate
```

---

## 2. User Model Updates

**File:** `app/Models/User.php`

**New Methods:**

```php
// Check if user account is currently locked from login
public function isLoginBlocked()

// Get remaining block time in minutes
public function getRemainingBlockTime()

// Increment login attempts counter
public function incrementLoginAttempts()

// Reset login attempts to 0
public function resetLoginAttempts()

// Block user login for specified minutes
public function blockLogin($minutes = 30)

// Unblock user login
public function unblockLogin()
```

**Updated Properties:**
- `$fillable` - Added: `user_active_session`, `login_attempts`, `login_blocked_until`, `payroll`
- `$casts` - Added: `login_blocked_until` as datetime

---

## 3. Login Controller Enhancement

**File:** `app/Http/Controllers/Auth/LoginController.php`

**Constants:**
```php
const MAX_LOGIN_ATTEMPTS = 3;    // Maximum failed attempts allowed
const LOCK_DURATION = 30;         // Lock duration in minutes
```

**Enhanced Login Method Logic:**
1. Validates login credentials
2. Checks if user exists and is currently blocked
3. If blocked, shows remaining time before retry is allowed
4. Attempts authentication
5. On success: resets login attempts to 0
6. On failure: increments login attempts and shows remaining attempts
7. After 3 failures: blocks user for 30 minutes with clear error message

**Error Messages:**
- "Invalid credentials. You have {X} attempt(s) remaining before your account is locked."
- "Too many failed login attempts. Your account is temporarily locked. Please try again in 30 minutes."
- "Your account is temporarily locked. Please try again in {X} minutes."

---

## 4. Single Device Session Middleware

**File:** `app/Http/Middleware/SingleDeviceSession.php`

**How It Works:**
1. When authenticated user makes a request, middleware checks session ID
2. Compares current session ID with stored `user_active_session` value
3. If mismatch detected:
   - Logs out the user
   - Invalidates session
   - Redirects to login with error message
4. If no active session stored yet, stores current session

**Error Message:**
"Your account is already logged in on another device or browser. Please log in again."

**Middleware Registration:**
- Global middleware (runs on every request)
- Route middleware alias: `single.session`
- Used in: `routes/web.php` on authenticated routes

---

## 5. Login Event Listener

**File:** `app/Listeners/StoreUserActiveSession.php`

**Trigger:** `Illuminate\Auth\Events\Login`

**Action:**
When user successfully logs in, stores their session ID as the active session:
```php
$user->update([
    'user_active_session' => $sessionId,
]);
```

**Registration:** `app/Providers/EventServiceProvider.php`

---

## 6. Login Blade Template Updates

**File:** `resources/views/auth/login.blade.php`

**New Features:**

1. **Error Alert Display:**
   - Shows all validation and lock-related errors
   - Professional Bootstrap alert styling
   - Lists each error as a bullet point

2. **Form Validation Logic:**
   - Detects if account is locked based on error message
   - Disables all form inputs when locked
   - Disables login button when locked
   - Shows visual feedback (reduced opacity, cursor not-allowed)

3. **Smart Password Toggle:**
   - Only works if password field is enabled
   - Disabled when account is locked

4. **Form Submission Prevention:**
   - Prevents submission if account is locked
   - Shows "Signing in..." state during submission

5. **On-page Load Validation:**
   - Runs validation checks immediately on page load
   - Ensures form state is correct if page is refreshed after lock

---

## 7. Workflow Scenarios

### Scenario 1: Successful Login
```
User enters correct credentials
↓
Controller validates
↓
User authenticated
↓
StoreUserActiveSession listener stores session ID
↓
Login attempts reset to 0
↓
User redirected to home
```

### Scenario 2: Failed Login Attempt
```
User enters incorrect password (attempt 1)
↓
Controller increments login_attempts to 1
↓
Error shown: "Invalid credentials. You have 2 attempt(s) remaining..."
↓
User form remains enabled
```

### Scenario 3: Account Lock After 3 Failures
```
User enters wrong password (attempt 3)
↓
Controller blocks user for 30 minutes
↓
Sets login_blocked_until = now() + 30 minutes
↓
Error shown: "Too many failed login attempts. Your account is temporarily locked. Please try again in 30 minutes."
↓
Form inputs DISABLED
↓
Login button DISABLED
↓
User cannot submit form
```

### Scenario 4: Account Still Locked
```
User returns before 30 minutes pass
↓
Controller checks isLoginBlocked()
↓
Returns error: "Your account is temporarily locked. Please try again in 23 minutes."
↓
Form inputs DISABLED
↓
User must wait for remaining time
```

### Scenario 5: Account Unlocked
```
User returns after 30 minutes
↓
Controller checks isLoginBlocked() = false
↓
User can attempt login again
↓
Form inputs ENABLED
↓
login_attempts counter ready to track new attempts
```

### Scenario 6: Multi-Device Login Attempt
```
User logged in from Device A
↓
Session ID stored: "abc123"
↓
User attempts login from Device B
↓
New session ID: "xyz789"
↓
StoreUserActiveSession stores new session ID
↓
User on Device A makes next request
↓
SingleDeviceSession middleware compares session IDs
↓
Mismatch detected (abc123 ≠ xyz789)
↓
User logged out from Device A
↓
Redirected to login: "Your account is already logged in on another device or browser."
```

---

## 8. Key Security Features

✅ **Prevents Brute Force Attacks**
   - Limited to 3 attempts before locking
   - 30-minute lockout period
   - Requires waiting to retry

✅ **Single Session Enforcement**
   - Only one device/browser can be active
   - Old sessions automatically invalidated
   - User notified of login from different device

✅ **User-Friendly Error Messages**
   - Clear feedback on remaining attempts
   - Specific guidance on lockout duration
   - Professional error presentation

✅ **Frontend Security**
   - Form disabled during lockout (prevents accidental clicks)
   - Button disabled prevents any form submission
   - Input fields disabled prevent any interaction

✅ **Robust Implementation**
   - Handles edge cases (missing session, null values)
   - Graceful degradation
   - Clear fallback behavior

---

## 9. Database Columns Reference

### Users Table Additions:
```sql
ALTER TABLE users ADD COLUMN login_attempts INT DEFAULT 0 AFTER user_active_session;
ALTER TABLE users ADD COLUMN login_blocked_until TIMESTAMP NULL AFTER login_attempts;
ALTER TABLE users ADD COLUMN user_active_session VARCHAR(255) NULL;
```

---

## 10. Testing Checklist

- [ ] Run migration: `php artisan migrate`
- [ ] Test login with correct credentials
- [ ] Test login with incorrect password (3 times)
- [ ] Verify form disables after 3rd attempt
- [ ] Verify account locked for 30 minutes
- [ ] Wait for unlock and test retry
- [ ] Test admin unlock via: `User::find($id)->unblockLogin()`
- [ ] Test multi-device login (login from 2 browsers)
- [ ] Verify session invalidation on second browser
- [ ] Verify first browser shows logout message
- [ ] Check error messages display correctly
- [ ] Verify password toggle only works when enabled
- [ ] Check alert styling and layout on mobile

---

## 11. Admin Commands (For Testing/Debugging)

```php
// Unlock a specific user
User::find($userId)->unblockLogin();

// Check if user is locked
User::find($userId)->isLoginBlocked();

// Get remaining block time
User::find($userId)->getRemainingBlockTime(); // returns minutes

// Manual increment attempts (testing)
User::find($userId)->incrementLoginAttempts();

// Reset attempts manually
User::find($userId)->resetLoginAttempts();

// Block user for X minutes
User::find($userId)->blockLogin(30);
```

---

## 12. Configuration Summary

| Setting | Value | Location |
|---------|-------|----------|
| Max Attempts | 3 | LoginController::MAX_LOGIN_ATTEMPTS |
| Lock Duration | 30 minutes | LoginController::LOCK_DURATION |
| Session Column | user_active_session | users table |
| Attempt Counter | login_attempts | users table |
| Block Until | login_blocked_until | users table |

---

## 13. Files Modified

1. ✅ `database/migrations/2026_01_24_080000_add_login_attempts_to_users_table.php` - Created
2. ✅ `app/Models/User.php` - Updated with new methods
3. ✅ `app/Http/Controllers/Auth/LoginController.php` - Enhanced with throttle logic
4. ✅ `app/Http/Middleware/SingleDeviceSession.php` - Improved session validation
5. ✅ `app/Listeners/StoreUserActiveSession.php` - Enhanced with documentation
6. ✅ `resources/views/auth/login.blade.php` - Added error display and form locking
7. ✅ `app/Http/Kernel.php` - Already configured (no changes needed)
8. ✅ `routes/web.php` - Already configured (no changes needed)
9. ✅ `app/Providers/EventServiceProvider.php` - Already configured (no changes needed)

---

## 14. Next Steps

1. Run the migration:
   ```bash
   cd e:\projects\laravel\zips_v2
   php artisan migrate
   ```

2. Clear caches:
   ```bash
   php artisan config:cache
   php artisan view:clear
   ```

3. Test the implementation thoroughly

4. Monitor login attempts in database:
   ```sql
   SELECT id, name, email, login_attempts, login_blocked_until FROM users WHERE login_attempts > 0;
   ```

---

**Implementation Date:** January 24, 2026  
**Status:** ✅ Complete and Ready for Testing
