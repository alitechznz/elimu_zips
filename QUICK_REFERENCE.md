# Quick Reference Guide - Single Device Session & Password Limiting

## How It Works

### 1️⃣ Password Attempt Limiting

#### Flow:
```
Login Attempt
    ↓
Check if user account is blocked
    ├─ YES → Show "Account locked, try again in X minutes" → STOP
    └─ NO → Continue
    ↓
Attempt authentication
    ├─ SUCCESS → Reset attempts to 0 → Login user
    └─ FAIL → Increment attempts
        ├─ Attempts < 3 → Show "X attempts remaining"
        └─ Attempts = 3 → Block for 30 minutes → Show locked message
```

#### User Experience:
- ✅ Attempt 1 fails: "Invalid credentials. You have 2 attempt(s) remaining"
- ✅ Attempt 2 fails: "Invalid credentials. You have 1 attempt(s) remaining"
- ✅ Attempt 3 fails: "Too many failed login attempts. Your account is temporarily locked. Please try again in 30 minutes."
  - Form inputs DISABLED
  - Submit button DISABLED
  - Cannot try again for 30 minutes

### 2️⃣ Single Device Session

#### Flow:
```
User logs in from Device A
    ↓
Store session ID in database
    ↓
User logs in from Device B
    ↓
Store NEW session ID in database (overwrites Device A's session)
    ↓
User on Device A makes any request
    ↓
Middleware checks: Current session ID = Stored session ID?
    ├─ YES → Continue to requested page
    └─ NO → Logout user + Show "Already logged in elsewhere"
```

#### User Experience:
- ✅ Login from Chrome
- ✅ Login from Firefox
  - Session ID updated to Firefox's session
- ❌ Go back to Chrome
  - Automatic logout
  - Redirected to login: "Your account is already logged in on another device or browser. Please log in again."

---

## Database Changes

### New Columns in `users` Table

```sql
-- Column 1: Tracks failed login attempts
login_attempts INT DEFAULT 0

-- Column 2: When user becomes locked (timestamp)
login_blocked_until TIMESTAMP NULL

-- Column 3: Active session ID (was already being created)
user_active_session VARCHAR(255) NULL
```

### Example Data
```sql
-- User with 2 failed attempts (can still try)
id | email           | login_attempts | login_blocked_until
1  | user@test.com   | 2              | NULL

-- User locked out for 30 minutes
id | email           | login_attempts | login_blocked_until
2  | admin@test.com  | 3              | 2026-01-24 15:30:00

-- User with active session
id | email           | login_attempts | login_blocked_until | user_active_session
3  | staff@test.com  | 0              | NULL                | a1b2c3d4e5f6g7h8
```

---

## Code Locations

### Main Files Modified:
1. **LoginController** → `app/Http/Controllers/Auth/LoginController.php`
   - Added login attempt logic
   - Added account lock checks

2. **User Model** → `app/Models/User.php`
   - Added 6 new methods
   - Updated fillable & casts

3. **Middleware** → `app/Http/Middleware/SingleDeviceSession.php`
   - Enhanced session checking
   - Better error handling

4. **Listener** → `app/Listeners/StoreUserActiveSession.php`
   - Stores session ID on login

5. **View** → `resources/views/auth/login.blade.php`
   - Added error display
   - Added form locking logic
   - Enhanced JavaScript validation

6. **Migration** → `database/migrations/2026_01_24_080000_add_login_attempts_to_users_table.php`
   - Creates new columns

---

## Testing Scenarios

### Scenario 1: Lock User After 3 Failed Attempts
```bash
# Login attempt 1 - Wrong password
Result: "Invalid credentials. You have 2 attempt(s) remaining"

# Login attempt 2 - Wrong password again
Result: "Invalid credentials. You have 1 attempt(s) remaining"

# Login attempt 3 - Wrong password again
Result: "Too many failed login attempts. Your account is temporarily locked. Please try again in 30 minutes."
→ Form becomes DISABLED
→ User CANNOT login

# Wait 30 minutes (or database timestamp passes)
# Login attempt 4 - Works again
→ Form ENABLED
→ Can try again
```

### Scenario 2: Successful Login After Failures
```bash
# Login attempt 1 - Wrong password
login_attempts = 1

# Login attempt 2 - Correct password
→ Reset login_attempts = 0
→ User logged in successfully
→ Can login again immediately next time
```

### Scenario 3: Multi-Device Logout
```bash
# From Chrome:
Login successful
user_active_session = "abc123"

# From Firefox:
Login successful
user_active_session = "xyz789" (updated)

# Back to Chrome:
Make any request
Middleware check: "abc123" !== "xyz789"
→ Automatic logout
→ Redirected to login
→ Message: "Your account is already logged in on another device or browser"
```

---

## Admin Commands for Testing

### Unlock a User
```php
// In Tinker: php artisan tinker
User::find(1)->unblockLogin();
```

### Check if User is Locked
```php
User::find(1)->isLoginBlocked();  // true or false
```

### Get Remaining Time
```php
User::find(1)->getRemainingBlockTime();  // returns minutes
```

### Force Lock a User
```php
User::find(1)->blockLogin(60);  // lock for 60 minutes
```

### View All Locked Users
```php
User::whereNotNull('login_blocked_until')->where('login_blocked_until', '>', now())->get();
```

### Reset All User Locks (Admin Function)
```php
User::update([
    'login_attempts' => 0,
    'login_blocked_until' => null
]);
```

---

## Important Notes

⚠️ **Security Considerations:**
- Password is sent via POST (HTTPS recommended)
- Error messages don't reveal if email exists (good security)
- Rate limiting is per-user, not per-IP (multi-user sharing device works)
- Lock duration is 30 minutes (configurable in LoginController)
- Maximum 3 attempts (configurable in LoginController)

⚠️ **Edge Cases Handled:**
- User tries to login while locked
- User tries to access app from 2 browsers simultaneously
- User clears cookies and tries to login
- Session expires naturally
- Database timestamp comparisons for lock expiry

✅ **What's Protected:**
- Brute force attacks (3 attempts max)
- Multi-device access (1 session only)
- Session hijacking (session ID validation)
- Credential stuffing (attempt limiting)

---

## Performance Impact

- ✅ Minimal database queries
- ✅ Single timestamp comparison for lock check
- ✅ Session ID string comparison (fast)
- ✅ No external API calls
- ✅ No caching issues

---

## Rollback/Troubleshooting

### If Something Goes Wrong:

1. **Users can't login at all:**
   ```bash
   # Check if migration ran
   php artisan migrate:status
   
   # Check database columns exist
   DESCRIBE users;
   ```

2. **Form not disabling on lock:**
   - Clear browser cache
   - Check browser console for JavaScript errors
   - Verify `alert-danger` CSS class is loading

3. **Multi-device still allows:**
   - Verify middleware is in routes: `'single.session'`
   - Check `user_active_session` column has data
   - Clear sessions table: `php artisan session:flush`

4. **User reports false lock:**
   ```php
   # Check their login_blocked_until timestamp
   User::where('email', 'user@test.com')->select('email', 'login_attempts', 'login_blocked_until')->first();
   
   # If locked incorrectly:
   User::where('email', 'user@test.com')->update(['login_blocked_until' => null, 'login_attempts' => 0]);
   ```

---

## Configuration

To change settings, edit `app/Http/Controllers/Auth/LoginController.php`:

```php
// Maximum failed attempts
const MAX_LOGIN_ATTEMPTS = 3;

// Lock duration in minutes
const LOCK_DURATION = 30;
```

---

**Last Updated:** January 24, 2026  
**Status:** ✅ Ready for Production
