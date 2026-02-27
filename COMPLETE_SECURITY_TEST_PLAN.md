# Complete Security Implementation Test Plan

## Overview
This document provides step-by-step testing for all three security features implemented.

---

## Feature 1: Multi-Device Session Enforcement

### Feature Description
Users can only be logged in from ONE device/browser at a time. If they login from another device, their previous session is immediately invalidated.

### Technical Implementation
- **Trigger:** `Illuminate\Auth\Events\Login` event
- **Storage:** `users.user_active_session` column (stores session ID)
- **Validation:** `SingleDeviceSession` middleware on authenticated routes
- **Enforcement:** Session ID mismatch → automatic logout

### Detailed Test Steps

#### Prerequisites:
1. Laravel app running and accessible
2. Database migrations run (has login_attempts, login_blocked_until, user_active_session columns)
3. Test user account ready
4. Both Chrome and Firefox browsers available

#### Test Case 1.1: Single Device Login Works
```
Steps:
1. Open Chrome
2. Navigate to /login
3. Enter valid credentials (test user)
4. Submit login form

Expected Results:
✅ Login succeeds
✅ Redirected to home page (/)
✅ Can access all authenticated routes (/v1/*, /download-pdf, etc.)
✅ Session cookie set in Chrome
✅ Database: users.user_active_session = [session-id]
```

#### Test Case 1.2: Second Device Login Updates Session
```
Steps:
1. (Continuing from 1.1) Chrome is logged in
2. Open Firefox (different browser)
3. Navigate to /login
4. Enter SAME user credentials as Chrome
5. Submit login form

Expected Results:
✅ Firefox login succeeds
✅ Firefox redirected to home page
✅ Database: users.user_active_session = [NEW-session-id] (Firefox's session)
✅ Firefox can access authenticated routes
```

#### Test Case 1.3: First Device Gets Logged Out
```
Steps:
1. (Continuing from 1.2) Chrome logged in, Firefox just logged in
2. Go back to Chrome browser
3. Refresh any authenticated page (/, /v1/home, etc.)
4. Chrome makes new request to server

Expected Results:
❌ Chrome session ID in cookie ≠ Database user_active_session
✅ Middleware detects mismatch
✅ User logged out automatically
✅ Session invalidated (session cookie cleared)
✅ Redirected to /login page
✅ Error message shows: "Your account is already logged in on another device or browser"
```

#### Test Case 1.4: Second Device Remains Logged In
```
Steps:
1. (Continuing from 1.3) Chrome logged out
2. Go to Firefox browser
3. Refresh home page

Expected Results:
✅ Firefox still logged in
✅ Session still valid
✅ Can access all authenticated routes
✅ Error message from Chrome not shown
```

#### Test Case 1.5: Third Device Invalidates Second
```
Steps:
1. (Optional extended test) Open Safari/Edge/Mobile
2. Login with same user account
3. Go back to Firefox
4. Refresh page

Expected Results:
✅ Safari/Mobile logs in successfully
✅ Database updated with Safari session ID
✅ Firefox gets logged out on next request
✅ Only Safari remains logged in
```

### Debugging Checklist for Feature 1

| Check | How | Expected |
|-------|-----|----------|
| Listener registered | Check config('app.providers') | `EventServiceProvider` present |
| Login event fires | Enable query logging, watch for UPDATE to users table | `user_active_session` updated |
| Middleware applied | Run `php artisan route:list \| grep single.session` | At least 3 routes listed |
| Middleware order | Check routes/web.php | After 'auth' middleware |
| Session driver | Check config/session.php | File or database driver |

---

## Feature 2: Password Attempt Limiting (3 Attempts + 30 Min Lockout)

### Feature Description
After 3 failed login attempts, account is locked for 30 minutes. Form becomes disabled during lockout. Super Admin can unlock immediately.

### Technical Implementation
- **Tracking:** `users.login_attempts` column (incremented on failure)
- **Blocking:** `users.login_blocked_until` timestamp (set on 3rd failure)
- **Validation:** JavaScript checks error messages to disable/enable form
- **Reset:** User model method `resetLoginAttempts()` called by Super Admin

### Detailed Test Steps

#### Prerequisites:
1. Fresh test user account
2. Database: Reset login_attempts to 0
   ```php
   User::where('email', 'test@example.com')->first()->update([
       'login_attempts' => 0,
       'login_blocked_until' => null
   ]);
   ```
3. Close browser and clear all cookies
4. Use Incognito/Private window

#### Test Case 2.1: First Failed Attempt
```
Steps:
1. Go to /login page (clean Incognito window)
2. Enter correct email
3. Enter WRONG password
4. Click "Sign in" button
5. Wait for response

Expected Results:
✅ Form submission completes
✅ Error message displays: "Invalid credentials. You have 2 attempt(s) remaining before your account is locked."
✅ Page does NOT refresh automatically
✅ Email field: ENABLED ✅ (can click, type, select)
✅ Password field: ENABLED ✅ (can click, type, select)
✅ Login button: ENABLED ✅ (can click)
✅ Password toggle icon: ENABLED ✅ (can click)
✅ Database: login_attempts = 1
✅ Database: login_blocked_until = NULL (not locked yet)

Visual Check:
- Fields should NOT appear grayed out
- Fields should NOT have opacity change
- Button should NOT have reduced opacity
```

#### Test Case 2.2: Second Failed Attempt
```
Steps:
1. Clear password field
2. Enter WRONG password again (different from 2.1)
3. Click "Sign in" button
4. Wait for response

Expected Results:
✅ Form submission completes
✅ Error message displays: "Invalid credentials. You have 1 attempt(s) remaining before your account is locked."
✅ Email field: ENABLED ✅
✅ Password field: ENABLED ✅
✅ Login button: ENABLED ✅
✅ Database: login_attempts = 2
✅ Database: login_blocked_until = NULL (still not locked)

Verification:
- Can still type in fields freely
- No form restrictions yet
- Clear visual difference from locked state (coming in 2.3)
```

#### Test Case 2.3: Third Failed Attempt - Account Locked
```
Steps:
1. Clear password field
2. Enter WRONG password a third time
3. Click "Sign in" button
4. Wait for response

Expected Results:
✅ Form submission completes
✅ Error message displays: "Too many failed login attempts. Your account is temporarily locked. Please try again in 30 minutes."
✅ Email field: DISABLED ❌ (cannot click, type, or select)
✅ Password field: DISABLED ❌ (cannot click, type, or select)
✅ Login button: DISABLED ❌ (cannot click)
✅ Password toggle icon: DISABLED ❌ (cannot click or interact)
✅ Database: login_attempts = 3
✅ Database: login_blocked_until = [NOW + 30 minutes]

Visual Check:
- Email field appears grayed out or has reduced opacity
- Password field appears grayed out or has reduced opacity
- Button appears grayed out with ~50% opacity
- Toggle icon appears grayed out
- Text should show "temporarily locked"
- Text should mention "30 minutes"
```

#### Test Case 2.4: Form Remains Locked After Refresh
```
Steps:
1. Press F5 or Ctrl+R to refresh page
2. Wait for page to fully load
3. Check form state

Expected Results:
✅ Error message STILL shows (persists from database check)
✅ Error message shows: "Your account is temporarily locked. Please try again in X minutes." (X = remaining minutes)
✅ Email field: STILL DISABLED ❌
✅ Password field: STILL DISABLED ❌
✅ Login button: STILL DISABLED ❌
✅ Cannot interact with any form controls

Verification:
- Refresh works (page reloads)
- Locked state persists (not just JavaScript)
- Database still has login_blocked_until set
```

#### Test Case 2.5: Cannot Submit When Locked
```
Steps:
1. (From test 2.4, form is still locked)
2. Try to click Login button
3. Try to type in email field
4. Try to click password toggle

Expected Results:
❌ Nothing happens on click
❌ Cannot type in email field
❌ Cannot type in password field
❌ Toggle button doesn't respond
✅ Error message remains visible
✅ No form submission occurs

Verification:
- Check browser console (F12) for errors - should be none
- No network request made to /login (form not submitted)
- Page didn't reload/redirect
```

#### Test Case 2.6: Unlock by Super Admin (Immediate)
```
Prerequisites:
- Test account still locked from 2.5
- Have Super Admin account ready
- Both users in same database

Steps:
1. Open new Incognito window
2. Login as Super Admin
3. Navigate to Users management section
4. Find the test user account
5. Locate action button for test user
6. Click "Unlock" button (should have unlock icon 🔓)
7. Wait for confirmation

Expected Results:
✅ Success message displays: "Login attempts reset for [user-name]. Account unlocked."
✅ Modal/toast closes after 2-3 seconds
✅ User row updates (if list refreshes)
✅ Database: test user's login_attempts = 0
✅ Database: test user's login_blocked_until = NULL

Next Steps:
1. Open new Incognito window (critical - different session)
2. Go to /login
3. Try to login as test user
4. Can now login successfully

Expected Results:
✅ Login succeeds immediately
✅ No error message
✅ Redirected to home page
✅ Database: login_attempts = 0
```

#### Test Case 2.7: Unlock by Time Passing (30 Minutes)
```
Prerequisites:
- Test account locked from test 2.5
- Patience or ability to mock time

Option A: Wait 30 Minutes (Real-time)
Steps:
1. Lock account (from test 2.3)
2. Wait 30 minutes
3. Refresh login page
4. Try to login

Expected Results:
✅ Error message gone
✅ Form fields ENABLED
✅ Can login successfully

Option B: Mock Time (Development Only)
Steps:
1. Lock account: User::first()->blockLogin(0); // 0 minutes = immediately expires
2. Try to login next request
3. Should unlock

Expected Results:
✅ Works as if 30 minutes passed
✅ Can login immediately
```

### Debugging Checklist for Feature 2

| Check | How | Expected |
|-------|-----|----------|
| Database columns | DESCRIBE users | Columns: login_attempts, login_blocked_until exist |
| Initial state | Login as new user, check DB | login_attempts = 0, login_blocked_until = NULL |
| Increment logic | Enable query log, attempt 1 | UPDATE to login_attempts = 1 |
| JavaScript check | F12 DevTools, check HTML | disabled attribute on fields when locked |
| Error message | Attempt 3, check page HTML | Contains "temporarily locked" and "too many failed" |
| Reset method | Super Admin clicks unlock | DB updates, login_attempts becomes 0 |

---

## Feature 3: Super Admin Account Unlock

### Feature Description
Super Admin users can immediately unlock locked accounts without waiting 30 minutes.

### Technical Implementation
- **Method:** `UserComponent::resetLoginAttempts($userId)`
- **Permission Check:** Must have "Super admin" role
- **Button:** Only visible to Super Admin users
- **Location:** User management dashboard

### Detailed Test Steps

#### Test Case 3.1: Unlock Button Visibility
```
Steps:
1. Login as Super Admin
2. Navigate to Users management
3. Find any locked user (or follow test 2.3 to lock one)
4. Look for user row

Expected Results:
✅ "Unlock" button appears (yellow/warning color, lock icon)
✅ Button is clickable
✅ Button appears next to user actions (edit, delete, etc.)

Test with Non-Admin:
1. Login as regular user
2. Go to Users management (if allowed)
3. Look for "Unlock" button

Expected Results:
❌ "Unlock" button does NOT appear
✅ Only see standard actions (Edit, Delete, Status)
```

#### Test Case 3.2: Click Unlock Button
```
Steps:
1. (From 3.1) As Super Admin, viewing user row
2. Click "Unlock" button next to locked user

Expected Results:
✅ Modal or toast shows: "Login attempts reset for [user name]. Account unlocked."
✅ Confirmation message appears (2-3 seconds)
✅ User's action buttons re-enable (if they were disabled)
✅ No page redirect or reload
✅ Can unlock another user immediately
```

#### Test Case 3.3: Database Updates After Unlock
```
Steps:
1. (Before unlock) Check user in database:
   ```php
   $user = User::where('email', 'test@example.com')->first();
   echo "login_attempts: {$user->login_attempts}\n";      // Should be 3
   echo "login_blocked_until: {$user->login_blocked_until}\n"; // Should have date
   ```

2. Click unlock button in UI

3. (After unlock) Check database again:
   ```php
   $user->refresh();
   echo "login_attempts: {$user->login_attempts}\n";      // Should be 0
   echo "login_blocked_until: {$user->login_blocked_until}\n"; // Should be NULL
   ```

Expected Results:
✅ Before: login_attempts = 3, login_blocked_until = [future date]
✅ After: login_attempts = 0, login_blocked_until = NULL
```

#### Test Case 3.4: Unlocked User Can Login Immediately
```
Prerequisites:
- Account was locked
- Super Admin clicked unlock
- Database shows login_attempts = 0, login_blocked_until = NULL

Steps:
1. Open new Incognito window
2. Go to /login
3. Enter locked user's correct email and password
4. Click "Sign in"

Expected Results:
✅ Login succeeds
✅ Redirected to home page
✅ No error messages
✅ Form was not disabled
✅ User now logged in
```

#### Test Case 3.5: Unauthorized User Cannot Use Feature
```
Prerequisites:
- User does NOT have "Super admin" role
- Another user is locked

Steps:
1. Login as regular user
2. Try to navigate directly to unlock via URL or form manipulation
3. Try to submit unlock request (F12 DevTools > Network)

Expected Results:
❌ Button never appears in UI
✅ If somehow submitted, error message: "Unauthorized. Only Super Admin can reset login attempts."
❌ Database does NOT change
✅ User cannot unlock other accounts

Verification:
- Check user roles: User::find($id)->roles
- Confirm "Super admin" role only assigned to specific users
- Regular users should NOT have this role
```

### Debugging Checklist for Feature 3

| Check | How | Expected |
|-------|-----|----------|
| Method exists | grep UserComponent.php | `resetLoginAttempts` method present |
| Role check | Inside method, line 222 | `hasRole('Super admin')` check |
| Button HTML | user-component.blade.php | Button with wire:click event |
| Super Admin role | Check users table | Super admin user has role assigned |
| Livewire event | Check console during click | No errors in console |
| Success dispatch | After unlock, check toast | SweetAlert success message |

---

## Integration Test: Full Workflow

### Scenario: User Gets Locked, Admin Unlocks

```
Timeline:

9:00 AM:
- User tries to login 3 times with wrong password
- Account locked until 9:30 AM
- Cannot access any pages
- Error message shows "30 minutes"

9:05 AM:
- User refreshes page
- Still locked, still says ~25 minutes remaining
- Form still disabled

9:10 AM:
- Admin discovers locked user
- Goes to Users dashboard
- Clicks "Unlock" button next to user
- Gets confirmation: "Account unlocked"
- User's row refreshes in dashboard

9:11 AM:
- User tries to login in new browser
- Login succeeds immediately
- User back to normal operation

Expected State After:
✅ login_attempts = 0
✅ login_blocked_until = NULL
✅ user_active_session = [new session ID from login]
✅ User can access all pages
✅ No locked-out errors
```

---

## Performance & Edge Cases

### Edge Case 1: Rapid Failed Attempts
```
Steps:
1. Open browser console (F12)
2. Rapidly click login button 3 times
3. Monitor network requests

Expected:
✅ Each request processed separately
✅ Attempt counter increments correctly
✅ Form locks on 3rd response
✅ No race conditions
```

### Edge Case 2: Multiple Tabs Same User
```
Steps:
1. Open /login in Tab 1
2. Open /login in Tab 2 (same browser)
3. Wrong password in Tab 1 (Attempt 1)
4. Wrong password in Tab 2 (Attempt 2)
5. Correct password in Tab 1 (should fail since Tab 2 at 2)

Expected:
✅ Database counter = 2 (both tabs counted)
✅ Attempt message accurate
```

### Edge Case 3: Browser Cache
```
Steps:
1. Lock account
2. Hard refresh (Ctrl+Shift+R)
3. Clear browser cache
4. Try login again

Expected:
✅ Fresh form appears
✅ Error message from database (not cached)
✅ Form disabled state correct
```

---

## Verification Checklist

### Before Deployment
- [ ] All 3 features tested successfully
- [ ] No JavaScript errors in console
- [ ] No Laravel errors in logs
- [ ] Database fields created via migration
- [ ] Event listener registered
- [ ] Middleware registered and aliased
- [ ] Routes have middleware applied
- [ ] User model has all methods

### User Testing
- [ ] Multi-device lockout works
- [ ] Password attempts block correctly
- [ ] Super Admin can unlock accounts
- [ ] Error messages are clear
- [ ] Form states are visually distinct
- [ ] No false positives (form doesn't lock on non-lock errors)

### Final Deployment
- [ ] Migration runs on production
- [ ] No data loss or conflicts
- [ ] Existing users can still login
- [ ] Performance acceptable (no N+1 queries)
- [ ] Security logs show unlock events
- [ ] Monitoring for brute force attempts

