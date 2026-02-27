# Session Inactivity Timeout - Visual Flow Diagrams

## 🎯 System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                    USER BROWSER (Frontend)                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │  Activity Detector                                         │  │
│  │  ├─ Monitors: Click, Type, Scroll, Touch                 │  │
│  │  ├─ Resets timer on activity                             │  │
│  │  └─ Shows modal after 60 seconds idle                    │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │  Session Timeout Modal                                     │  │
│  │  ├─ Shows 30-second countdown                             │  │
│  │  ├─ "Stay Logged In" button → /session-refresh            │  │
│  │  └─ "Logout" button → Form POST to /logout               │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
                           ↕ HTTP/AJAX
┌─────────────────────────────────────────────────────────────────┐
│                    LARAVEL SERVER (Backend)                      │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │  RefreshSession Middleware                                │  │
│  │  └─ Runs on every request                                 │  │
│  │     ├─ Records last_activity timestamp                    │  │
│  │     └─ Calls session()->touch() → extends lifetime        │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │  Session Storage (Database)                                │  │
│  │  └─ Stores session data + last_activity                   │  │
│  │     └─ Expires after 5 minutes (SESSION_LIFETIME)         │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐  │
│  │  Routes                                                    │  │
│  │  ├─ /session-refresh → Returns {"status":"ok"}            │  │
│  │  ├─ /logout → Destroys session                            │  │
│  │  └─ Other routes → Refreshed via middleware               │  │
│  └────────────────────────────────────────────────────────────┘  │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📊 Timeline - Active User (No Disruption)

```
TIME    STATUS              ACTION                      SESSION
────────────────────────────────────────────────────────────────
12:00   🔓 Logged In       User logs in                Fresh ✅
        ⏱️ Timer: 60s

12:00:30 User Active       User fills form              Touched ✅
        ⏱️ Timer: 60s      (Auto-refresh via form)
        🖱️ Activity!

12:01:15 User Active       User clicks Save            Touched ✅
        ⏱️ Timer: 60s      (Request sent)
        🖱️ Activity!

12:02:10 User Active       User scrolls page           Touched ✅
        ⏱️ Timer: 60s      (Activity detected)
        🖱️ Activity!

12:03:45 User Active       User edits another form     Touched ✅
        ⏱️ Timer: 60s      (Auto-refresh via form)
        🖱️ Activity!

12:05:00 User Active       User clicks Submit          Touched ✅
        ⏱️ Timer: 60s      (Request sent)
        🖱️ Activity!

──────────────────────────────────────────────────────────────
RESULT: 5+ minutes of work, NO MODAL, NO INTERRUPTION ✅
```

---

## 📊 Timeline - Idle User (With Recovery)

```
TIME    STATUS              ACTION                      MODAL
────────────────────────────────────────────────────────────────
12:00   🔓 Logged In       User logs in                 Hidden
        ⏱️ Timer: 60s

12:00:30 User Active       User fills form              Hidden
        ⏱️ Timer: 60s      (Request sent)
        🖱️ Activity!

12:01:35 IDLE             User stops working          Hidden
        ⏱️ Timer: 0s       (NO activity)
        ✋ INACTIVITY!

12:02:35 ⚠️ WARNING        60 seconds passed!           📢 SHOWN
        ⏱️ Timer: 30s      Modal appears with countdown
        🔴 Countdown: 30

12:02:40 USER RESPONDS    User clicks "Stay Logged In" 📢 OPEN
        ⏱️ Timer: 0s       (AJAX request sent)
        ✨ Session refreshed!

12:02:42 USER SAFE        Modal closes                  Hidden
        ⏱️ Timer: 60s      Timer reset
        ✅ Can work again!

12:03:50 User Active      User adds more data          Hidden
        ⏱️ Timer: 60s      (Request sent)
        🖱️ Activity!

──────────────────────────────────────────────────────────────
RESULT: Warning shown, user recovered, work saved ✅
```

---

## 📊 Timeline - Idle User (Auto-Logout)

```
TIME    STATUS              ACTION                      MODAL
────────────────────────────────────────────────────────────────
12:00   🔓 Logged In       User logs in                 Hidden
        ⏱️ Timer: 60s

12:01:35 IDLE             User stops working          Hidden
        ⏱️ Timer: 0s       (NO activity)

12:02:35 ⚠️ WARNING        60 seconds passed!           📢 SHOWN
        ⏱️ Timer: 30s      Modal appears
        🔴 Countdown: 30

12:02:40 STILL IDLE       User doesn't click          📢 SHOWN
        ⏱️ Timer: 25s      (No action taken)
        🔴 Countdown: 25

12:02:50 STILL IDLE       User doesn't click          📢 SHOWN
        ⏱️ Timer: 15s      (No action taken)
        🔴 Countdown: 15

12:03:00 STILL IDLE       User doesn't click          📢 SHOWN
        ⏱️ Timer: 5s       (No action taken)
        🔴 Countdown: 05

12:03:05 🚪 AUTO-LOGOUT   Countdown expired!           Hidden
        ⏱️ Destroyed       Form submitted automatically
                           Session destroyed

12:03:06 ❌ Logged Out     User redirected to login    Login Page
                           Work not saved

──────────────────────────────────────────────────────────────
RESULT: Auto-logout after 90 seconds total inactivity ⏱️
```

---

## 🔄 State Transition Diagram

```
                                ┌─────────────────┐
                                │   APP LOADED    │
                                └────────┬────────┘
                                         │
                                         ▼
                    ┌────────────────────────────────────────┐
                    │  INACTIVITY TIMER STARTED              │
                    │  (60 seconds, waiting for inactivity)  │
                    └────────────────┬───────────────────────┘
                                     │
                  ┌──────────────────┴──────────────────┐
                  │                                     │
                  ▼                                     ▼
        ┌─────────────────────┐          ┌──────────────────────┐
        │ USER ACTIVITY       │          │ 60 SECONDS PASS      │
        │ (Click/Type/Scroll) │          │ NO ACTIVITY          │
        │                     │          │                      │
        │ TIMER RESETS ✅     │          │ SHOW MODAL ⚠️        │
        └──────────┬──────────┘          └──────────┬───────────┘
                   │                                 │
                   │                    ┌────────────┴──────────────┐
                   │                    │                           │
                   └──────────┬─────────┘  ┌──────────────┬─────────┘
                              │            │              │
                              ▼            ▼              ▼
                    ┌──────────────┐  ┌────────────┐ ┌──────────┐
                    │ RETURN TO    │  │ USER ACTS  │ │COUNTDOWN│
                    │ WAITING      │  │ (During    │ │ EXPIRES │
                    │ (Loop)       │  │  modal)    │ │ (30 sec) │
                    │              │  │            │ │          │
                    │ Timer 60s    │  │ Close      │ │ Auto     │
                    │ again ✅     │  │ Modal ✅   │ │ Logout   │
                    └──────────────┘  │ Timer Reset│ │ 🚪       │
                         ▲            │            │ │          │
                         │            └────────┬───┘ └─────┬────┘
                         │                     │           │
                         └─────────────────────┘           ▼
                                                   ┌──────────────────┐
                                                   │ USER LOGGED OUT  │
                                                   │ Redirected to    │
                                                   │ Login Page       │
                                                   └──────────────────┘
```

---

## 🎯 Decision Tree

```
                             ┌─── Is User Active? ───┐
                             │                        │
                           YES                       NO
                             │                        │
                             ▼                        ▼
                    ┌──────────────────┐    ┌──────────────────┐
                    │ RESET TIMER      │    │ CONTINUE WAITING │
                    │ Keep 60s counter │    │ Decrement counter │
                    │ User works ✅    │    │ Check again       │
                    └──────────────────┘    │ (in 1 second)    │
                             │              └──────────────────┘
                             │                        │
                             │              Counter = 0 ?
                             │                   /    \
                             │                 NO      YES
                             │                 │        │
                             │                 │        ▼
                             │                 │   ┌──────────────┐
                             │                 │   │ SHOW MODAL   │
                             │                 │   │ 30s countdown│
                             │                 │   └──────┬───────┘
                             │                 │          │
                             │                 └──────────┴──► New Decision Tree
                             │
                    User Continues Working ✅
```

---

## 📲 User Interaction Flow

```
┌──────────────────────────────────────────────────────────────────┐
│ USER SEES MODAL                                                   │
└──────────────────────────────────────────────────────────────────┘
         │
         │ "Session Expiring Soon"
         │ "You will be logged out in 30 seconds"
         │ [Stay Logged In]  [Logout Now]
         │
    ┌────┴────────────────────────────────┐
    │                                      │
    ▼                                      ▼
┌─────────────────┐                 ┌──────────────┐
│ CLICK BUTTON    │                 │ WAIT 30 SEC  │
│                 │                 │              │
│ "Stay Logged    │                 │ NO ACTION    │
│  In"            │                 │              │
│                 │                 └──────────┬───┘
│ ✅ Session      │                            │
│    Refreshed    │                 ┌──────────▼───────────┐
│                 │                 │ COUNTDOWN REACHES 0  │
│ ✅ Modal closed │                 │                      │
│                 │                 │ ✅ Auto-logout form  │
│ ✅ Timer reset  │                 │    submitted         │
│                 │                 │                      │
│ ✅ Continue     │                 │ 🚪 User logged out   │
│    working      │                 │                      │
└─────────────────┘                 │ 📍 Login page shown  │
                                     └──────────┬───────────┘
                                                │
                                        User Must Login Again
```

---

## 🔐 Session Lifecycle

```
                    USER LOGS IN
                         │
                         ▼
         ┌───────────────────────────────┐
         │ SESSION CREATED (5 min TTL)   │
         │ last_activity = now()         │
         └───────────┬───────────────────┘
                     │
         ┌───────────┴────────────────┐
         │                            │
    USER ACTIVE              USER IDLE 60 SEC
    (Makes Request)          (No Activity)
         │                            │
         ▼                            ▼
    ┌─────────────┐         ┌──────────────────┐
    │ MIDDLEWARE  │         │ FRONTEND TIMER   │
    │ REFRESHES   │         │ TRIGGERS MODAL   │
    │ SESSION     │         │                  │
    │ (touch)     │         │ User has 30s     │
    │             │         │ to respond       │
    │ TTL: 5 min  │         └──────────┬───────┘
    └──────┬──────┘                    │
           │         ┌──────────┬──────┴──────┬──────────┐
           │         │          │             │          │
        SUCCESS   USER CLICKS   USER ACTS     30 SEC     SERVER
        CONTINUES │ BUTTON      (ANY)         EXPIRE     TIMEOUT
           │      │             │             │          │
           ▼      ▼             ▼             ▼          ▼
        ACTIVE SESSION       SESSION       LOGOUT    SESSION
        WORKS REFRESHED      CONTINUES     FORM      DESTROYED
                             (RESET)       AUTO      (5 min)
```

---

## 🧪 Testing Flow

```
┌────────────────────────────────────────────────────────────────┐
│ TEST 1: ACTIVE USER (Should NOT see modal)                     │
├────────────────────────────────────────────────────────────────┤
│ 1. Log in                                                       │
│ 2. Add data for 5+ minutes (multiple form submissions)         │
│ 3. No modal appears at any time                                │
│ RESULT: ✅ PASS                                                 │
└────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────┐
│ TEST 2: IDLE USER (Should see modal)                           │
├────────────────────────────────────────────────────────────────┤
│ 1. Log in                                                       │
│ 2. Load page and don't interact                                │
│ 3. After 60 seconds, modal appears                             │
│ RESULT: ✅ PASS                                                 │
└────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────┐
│ TEST 3: RECOVERY (Should close modal and continue)             │
├────────────────────────────────────────────────────────────────┤
│ 1. Log in → idle 60s → modal appears                           │
│ 2. Click "Stay Logged In"                                      │
│ 3. Modal closes, can work again                                │
│ RESULT: ✅ PASS                                                 │
└────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────┐
│ TEST 4: AUTO-LOGOUT (Should logout after 30s)                 │
├────────────────────────────────────────────────────────────────┤
│ 1. Log in → idle 60s → modal appears                           │
│ 2. Don't click anything for 30 seconds                          │
│ 3. Auto-logout, redirected to login                            │
│ RESULT: ✅ PASS                                                 │
└────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────┐
│ TEST 5: ACTIVITY CLOSES MODAL (Should close on any activity)  │
├────────────────────────────────────────────────────────────────┤
│ 1. Log in → idle 60s → modal appears                           │
│ 2. Click anywhere or press a key                               │
│ 3. Modal closes immediately                                    │
│ RESULT: ✅ PASS                                                 │
└────────────────────────────────────────────────────────────────┘
```

---

## 🎛️ Configuration Impact Matrix

```
┌─────────────────────┬──────────┬─────────────┬────────────────┐
│ Setting             │ Current  │ Effect      │ When to Change │
├─────────────────────┼──────────┼─────────────┼────────────────┤
│ SESSION_LIFETIME    │ 5 min    │ Server TTL  │ Rarely         │
│                     │          │ (backup)    │ (security)     │
├─────────────────────┼──────────┼─────────────┼────────────────┤
│ INACTIVITY_TIMEOUT  │ 60 sec   │ Frontend    │ Often          │
│                     │          │ warning     │ (UX)           │
├─────────────────────┼──────────┼─────────────┼────────────────┤
│ WARNING_DURATION    │ 30 sec   │ Countdown   │ Sometimes      │
│                     │          │ before      │ (UX)           │
│                     │          │ logout      │                │
└─────────────────────┴──────────┴─────────────┴────────────────┘

TYPICAL SCENARIOS:

Strict Security:
  - SESSION_LIFETIME: 3 minutes
  - INACTIVITY_TIMEOUT: 45 seconds
  - WARNING_DURATION: 30 seconds

Balanced:
  - SESSION_LIFETIME: 5 minutes (current)
  - INACTIVITY_TIMEOUT: 60 seconds (current)
  - WARNING_DURATION: 30 seconds (current)

User-Friendly:
  - SESSION_LIFETIME: 10 minutes
  - INACTIVITY_TIMEOUT: 120 seconds
  - WARNING_DURATION: 45 seconds
```

---

**End of Visual Flow Diagrams**

These diagrams help visualize how the inactivity-based session timeout system works!

