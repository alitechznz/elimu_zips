<!-- Logout Session Modal -->
<div class="modal fade" id="logoutSessionModal" tabindex="-1" aria-labelledby="logoutSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
         <!-- Modal Header with Light Indigo Gradient -->
<div class="modal-header border-0 p-4"
     style="background: linear-gradient(135deg, #A5A8FF 0%, #7B7FEF 100%); border-radius: 1rem 1rem 0 0;">

    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 9v-4a4 4 0 0 1 8 0v4m0 0a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2m-4-6v10a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-10"></path>
                <path d="M8 9a1 1 0 0 0 0-2"></path>
            </svg>
        </div>

        <h5 class="modal-title fw-bold text-white mb-0" id="logoutSessionModalLabel">
            Confirm Logout
        </h5>
    </div>

    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close">
    </button>
</div>



            <!-- Modal Body -->
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <div class="avatar-lg mx-auto mb-3"
                        style="width: 70px; height: 70px; background: linear-gradient(135deg, #ffe5e5 0%, #ffd9d9 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ff6b6b"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 3 16 3 16 15"></polyline>
                            <line x1="16" y1="9" x2="12" y2="9"></line>
                        </svg>
                    </div>
                </div>

                <div class="text-center">
                    <h6 class="fs-5 fw-semibold text-dark mb-2">
                        Are you sure you want to logout?
                    </h6>
                    <p class="text-muted fs-sm mb-0">
                        You will be logged out from your current session. You can login again anytime.
                    </p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-top p-4">
                <button type="button" class="btn btn-light btn-outline-gray" data-bs-dismiss="modal"
                    style="border: 1px solid #e0e0e0; color: #333;">
                    <i class="fa fa-times me-2"></i> Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger"
                        style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);">
                        <i class="fa fa-sign-out me-2"></i> Yes, Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    #logoutSessionModal .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    #logoutSessionModal .modal-header {
        border-radius: 12px 12px 0 0;
    }

    #logoutSessionModal .btn-danger:hover {
        background: linear-gradient(135deg, #ff5252 0%, #dd4956 100%) !important;
        box-shadow: 0 6px 16px rgba(255, 107, 107, 0.4) !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    #logoutSessionModal .btn-light:hover {
        background-color: #f5f5f5;
        transition: all 0.3s ease;
    }

    #logoutSessionModal .avatar-lg {
        box-shadow: 0 2px 8px rgba(255, 107, 107, 0.15);
    }
</style>
