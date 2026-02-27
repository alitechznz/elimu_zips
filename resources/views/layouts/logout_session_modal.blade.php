<!-- Session Timeout Modal - Professional UI -->
<div class="modal fade" id="session-timeout-modal" tabindex="-1" aria-labelledby="sessionTimeoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-4">

            <!-- Header with Light Indigo Gradient -->
            <div class="modal-header border-0 pb-0"
                style="background: linear-gradient(135deg, #A5A8FF 0%, #7B7FEF 100%);
                    border-radius: 1rem 1rem 0 0;">

                <div class="w-100">
                    <div class="d-flex align-items-center mb-2">
                        {{-- <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                            <i class="fa fa-clock text-white" style="font-size: 1.5rem;"></i>
                        </div> --}}

                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0" id="sessionTimeoutLabel">
                                Session Expiring Soon
                            </h5>
                            <small class="text-white-opacity-75">
                                Your session will expire automatically
                            </small>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                    style="filter: brightness(1.2);">
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body px-5 py-5 text-center">
                <div class="mb-4">
                    <div class="display-6 fw-bold text-danger mb-3">
                        <span id="session-countdown" style="font-size: 3.5rem; font-weight: 900;">30</span>
                    </div>
                    <p class="text-muted mb-2" style="font-size: 0.95rem;">
                        You will be logged out in
                    </p>
                    <p class="text-muted small">
                        <i class="fa fa-info-circle me-1"></i>
                        Click "Stay Logged In" to continue your session
                    </p>
                </div>

                <div class="alert alert-light border-1 rounded-3 mb-4" style="background-color: #f8f9fa;">
                    <small class="text-muted">
                        <i class="fa fa-shield-alt me-2" style="color: #ff6b6b;"></i>
                        This is a security measure to protect your account from unauthorized access
                    </small>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-3">

                    <!-- Stay Logged In -->
                    {{-- <button type="button" class="btn px-4 py-3 fw-semibold rounded-2 transition-all"
                        style="background: linear-gradient(135deg, #A5A8FF 0%, #7B7FEF 100%);
                               color: white; border: none; font-size: 0.95rem;"
                        onmouseover="this.style.transform='translateY(-2px)';
                                     this.style.boxShadow='0 8px 16px rgba(165,168,255,0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
                        onclick="location.reload()">
                        <i class="fa fa-check-circle me-2"></i>
                        Stay Logged In
                    </button> --}}
                    <button type="button" id="stay-logged-in-btn" class="btn px-4 py-3 fw-semibold rounded-2"
                        style="background: linear-gradient(135deg, #A5A8FF 0%, #7B7FEF 100%);
           color: white; border: none;">
                        <i class="fa fa-check-circle me-2"></i>
                        Stay Logged In
                    </button>


                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                        @csrf
                        <button type="submit" class="btn w-100 px-4 py-3 fw-semibold rounded-2 transition-all"
                            style="background: linear-gradient(135deg, #ff4d4f 0%, #d9363e 100%);
           color: white; border: none; font-size: 0.95rem;"
                            onmouseover="this.style.transform='translateY(-2px)';
                 this.style.boxShadow='0 8px 16px rgba(217,54,62,0.45)';"
                            onmouseout="this.style.transform='translateY(0)';
                this.style.boxShadow='none';">
                            <i class="fa fa-sign-out mx-2 text-white"></i>
                            Logout Now
                        </button>

                    </form>

                </div>

            </div>

            <!-- Footer Info -->
            <div class="modal-footer border-top bg-light px-5 py-3 rounded-bottom"
                style="background-color: #f8f9fa !important;">
                <small class="text-muted w-100 text-center">
                    By: <code
                        style="background-color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                        Zanzibar Planning Commission
                    </code>
                </small>
            </div>

        </div>
    </div>

</div>

<script>
    const INACTIVITY_TIMEOUT = 60 * 1000; // 1 minute
    const WARNING_DURATION = 30;

    let inactivityTimer = null;
    let countdownTimer = null;
    let modalShown = false;
    let countdownValue = WARNING_DURATION;
    let uploadInProgress = false; // 🔑 KEY FLAG

    function showInactivityModal() {
        if (modalShown || uploadInProgress) return;

        modalShown = true;
        countdownValue = WARNING_DURATION;

        document.getElementById('session-countdown').innerText = countdownValue;

        const modal = new bootstrap.Modal(
            document.getElementById('session-timeout-modal'), {
                backdrop: 'static',
                keyboard: false
            }
        );
        modal.show();

        startCountdown();
    }

    function startCountdown() {
        countdownTimer = setInterval(() => {
            countdownValue--;
            document.getElementById('session-countdown').innerText = countdownValue;

            if (countdownValue <= 0) {
                clearInterval(countdownTimer);
                document.querySelector('#session-timeout-modal form').submit();
            }
        }, 1000);
    }

    function closeInactivityModal() {
        clearInterval(countdownTimer);
        modalShown = false;

        const modalEl = document.getElementById('session-timeout-modal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        resetInactivityTimer();
    }

    function resetInactivityTimer() {
        if (uploadInProgress) return;

        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(showInactivityModal, INACTIVITY_TIMEOUT);
    }

    const ACTIVITY_EVENTS = ['mousedown', 'keydown', 'scroll', 'touchstart', 'wheel'];

    document.addEventListener('DOMContentLoaded', () => {
        resetInactivityTimer();

        ACTIVITY_EVENTS.forEach(evt => {
            document.addEventListener(evt, () => {
                if (modalShown) {
                    closeInactivityModal();
                } else {
                    resetInactivityTimer();
                }
            }, true);
        });

        // ✅ Stay Logged In (AJAX only)
        document.getElementById('stay-logged-in-btn')
            .addEventListener('click', () => {

                fetch("{{ route('session.refresh') }}", {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                    .then(() => closeInactivityModal())
                    .catch(() => closeInactivityModal());
            });

        // 🔥 LIVEWIRE UPLOAD AWARENESS
        if (window.Livewire) {

            Livewire.hook('upload:start', () => {
                uploadInProgress = true;
                clearTimeout(inactivityTimer);
            });

            Livewire.hook('upload:finish', () => {
                uploadInProgress = false;
                resetInactivityTimer();
            });

            Livewire.hook('upload:error', () => {
                uploadInProgress = false;
                resetInactivityTimer();
            });
        }
    });
</script>
