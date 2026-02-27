# Security Features Verification Guide

This document guides you through testing the three main security fixes implemented:

## 1. Multi-Device Session Enforcement

### How It Works:
- When a user logs in, their session ID is stored in `user_active_session` column
- When they access ANY authenticated route, `SingleDeviceSession` middleware checks if their current session ID matches stored ID
- If mismatch detected → user is logged out with message "Your account is already logged in on another device or browser"

### Test Procedure:

**Step 1: Clear Everything**
```
- Close all browser windows and tabs
- Clear browser cache and cookies (Ctrl+Shift+Delete)
- Delete all sessions: php artisan tinker
  > DB::table('sessions')->truncate()
  > exit
```

**Step 2: Login from Chrome**
```
1. Open Chrome
2. Go to login page
3. Enter valid credentials
4. Note: Database `users.user_active_session` should now have a session ID
5. Verify: You can access /, /v1/home, /download-pdf etc
6. Take screenshot of being logged in on Chrome
```

**Step 3: Login from Firefox with SAME user**
```
1. Open Firefox
2. Go to login page
3. Enter same user credentials
4. Verify login succeeds (this is the key test!)
5. Note: Database `users.user_active_session` should update to NEW Firefox session ID
```

**Step 4: Check Chrome Session (Critical Test)**
```
1. Go back to Chrome tab
2. Try to access home page (refresh /)
3. EXPECTED: Should see error message and be logged out
   "Your account is already logged in on another device or browser. Please log in again."
4. EXPECTED: Redirect to /login page
5. EXPECTED: Chrome should NOT be able to access any authenticated routes
```

**Step 5: Verify Firefox Still Works**
```
1. Go back to Firefox
2. Refresh home page (/)
3. EXPECTED: Should still be logged in and working
4. Firefox should have full access
```

**What Gets Tested:**
- ✅ Session ID storage (StoreUserActiveSession listener)
- ✅ Session ID comparison (SingleDeviceSession middleware)
- ✅ Session invalidation on other devices
- ✅ Middleware applied to all routes (/, /v1/*, /download-pdf)

**If It Fails:**
- If Chrome doesn't log out: Check that middleware is in routes/web.php
- If Firefox can't login: Check User model has user_active_session column
- If database doesn't update: Check EventServiceProvider has Login listener registered

---

## 2. Password Attempt Limiting (3 Attempts → 30 Min Lockout)

### How It Works:
- Track failed login attempts in `login_attempts` column
- On 1st/2nd failed attempt: Show message "You have X attempt(s) remaining"
- On 3rd failed attempt: Show message "Too many failed attempts" and lock for 30 minutes
- When locked: Form inputs are DISABLED until 30 minutes pass or admin resets

### Test Procedure:

**Step 1: Fresh Start**
```
- Use a TEST USER account (don't use your main account!)
- Database: Reset user's login_attempts to 0
  > $user = User::where('email', 'test@example.com')->first();
  > $user->resetLoginAttempts();
- Close browser and clear session cookies
```

**Step 2: Attempt 1 - Wrong Password**
```
1. Go to login page
2. Enter correct email, WRONG password
3. Submit form
4. EXPECTED: Error message says "Invalid credentials. You have 2 attempt(s) remaining"
5. EXPECTED: Email input field is ENABLED (not grayed out) ✅
6. EXPECTED: Password input field is ENABLED (not grayed out) ✅
7. EXPECTED: Login button is ENABLED ✅
8. Database: login_attempts should = 1
```

**Step 3: Attempt 2 - Wrong Password Again**
```
1. Clear password field
2. Enter WRONG password again
3. Submit form
4. EXPECTED: Error message says "Invalid credentials. You have 1 attempt(s) remaining"
5. EXPECTED: Email input field is ENABLED ✅
6. EXPECTED: Password input field is ENABLED ✅
7. EXPECTED: Login button is ENABLED ✅
8. Database: login_attempts should = 2
```

**Step 4: Attempt 3 - Wrong Password (Account Gets Locked)**
```
1. Clear password field
2. Enter WRONG password one more time
3. Submit form
4. EXPECTED: Error message says "Too many failed login attempts. Your account is temporarily locked..."
5. EXPECTED: Email input field is DISABLED (grayed out) ❌
6. EXPECTED: Password input field is DISABLED (grayed out) ❌
7. EXPECTED: Login button is DISABLED ❌
8. Database: login_attempts should = 3
9. Database: login_blocked_until should have timestamp 30 minutes from now
```

**Step 5: Test Persistence After Page Refresh**
```
1. Refresh page (F5 or Ctrl+R)
2. EXPECTED: Error message still shows
3. EXPECTED: All form fields still DISABLED
4. Database still shows login_blocked_until in future
```

**Step 6: Verify Can't Submit Locked Form**
```
1. Try to click login button - SHOULD NOT WORK
2. Even if you somehow enable field and type - form submit should be blocked
```

**Step 7: Unlock Account (Two Ways)**

**Option A: Wait 30 Minutes**
```
1. After 30 minutes pass
2. Refresh page
3. EXPECTED: Error message gone
4. EXPECTED: All form fields ENABLED again ✅
5. EXPECTED: Can login again
```

**Option B: Super Admin Unlock (Immediate)**
```
1. Login as Super Admin user
2. Go to Users management dashboard
3. Find locked test user
4. Click "Unlock" button next to user
5. EXPECTED: Success message
6. Database: login_attempts = 0, login_blocked_until = NULL
7. Go back to login page in new incognito window
8. EXPECTED: Can now login again immediately
```

**What Gets Tested:**
- ✅ Attempt counting (incrementLoginAttempts)
- ✅ Lock triggering after 3 attempts (blockLogin)
- ✅ Form field disable/enable logic (JavaScript validateForm)
- ✅ Message display accuracy
- ✅ Database updates
- ✅ 30-minute timeout enforcement
- ✅ Super admin reset functionality

**If It Fails:**
- If form doesn't disable: Check JavaScript in login.blade.php validateForm()
- If account doesn't lock after 3 attempts: Check LoginController at line 102-109
- If can't unlock: Check resetLoginAttempts() in User model
- If Super Admin button missing: Check user-component.blade.php

---

## 3. Database Verification

### Check User Table Has Required Columns:

```php
// In tinker:
$user = User::find(1);
echo "login_attempts: " . $user->login_attempts . "\n";
echo "login_blocked_until: " . $user->login_blocked_until . "\n";
echo "user_active_session: " . $user->user_active_session . "\n";
```

### Reset User for Testing:

```php
// In tinker:
$user = User::where('email', 'test@example.com')->first();
$user->update([
    'login_attempts' => 0,
    'login_blocked_until' => null,
    'user_active_session' => null,
]);
```

---

## Summary Checklist

### Multi-Device Session:
- [ ] Single browser login works
- [ ] Second browser login succeeds
- [ ] First browser session invalidates on next request
- [ ] Error message shows on first browser

### Password Attempts:
- [ ] Attempt 1 shows "2 remaining", form ENABLED
- [ ] Attempt 2 shows "1 remaining", form ENABLED
- [ ] Attempt 3 shows "locked", form DISABLED
- [ ] Form persists disabled after refresh
- [ ] Super Admin can unlock immediately
- [ ] Wait 30 minutes OR admin unlock enables form

### Overall:
- [ ] No errors in Laravel logs
- [ ] No JavaScript console errors
- [ ] Session cookies set correctly
- [ ] Database updates working

---

## Files Modified for These Fixes

| File | Purpose |
|------|---------|
| `app/Http/Controllers/Auth/LoginController.php` | Handle login, track attempts, lock account |
| `app/Models/User.php` | Model methods for attempt tracking |
| `app/Http/Middleware/SingleDeviceSession.php` | Enforce single device session |
| `app/Listeners/StoreUserActiveSession.php` | Store session ID on login event |
| `app/Livewire/UserComponent.php` | Super Admin reset method |
| `resources/views/livewire/user-component.blade.php` | Unlock button UI |
| `resources/views/auth/login.blade.php` | Form disable/enable logic |
| `routes/web.php` | Middleware application |

---

## Common Issues & Solutions

### Issue: Multi-device doesn't block second login
**Solution:** 
- Check routes/web.php line 147-148 has middleware
- Check Kernel.php has middleware registered
- Run: `php artisan route:list | grep single.session`

### Issue: Form disables after first error
**Solution:**
- Check login.blade.php line 373-374 has correct keywords
- Keywords should be: "temporarily locked" OR "too many failed"
- Check LoginController error messages match exactly

### Issue: Super Admin unlock button not showing
**Solution:**
- Check user has "Super admin" role
- Check user-component.blade.php has button code
- Check UserComponent.php has resetLoginAttempts() method

### Issue: 30-minute timeout not working
**Solution:**
- Check database login_blocked_until column
- Verify DateTime comparison in User::isLoginBlocked()
- Check Carbon timezone settings in config/app.php

