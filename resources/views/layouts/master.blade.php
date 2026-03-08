<!DOCTYPE html>
<html lang="fr">

<head>
    @include('partials.style')
</head>

<body>
    <!-- Header / TopNav -->
    @include('partials.topNav')

    <!-- Main Content -->
    <main id="main" class="main" style="background: rgba(235, 233, 233, 0.449)">
        <!-- Session Messages -->
        @if (session('success') || session('error'))
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
                <div class="toast align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0"
                    role="alert" aria-live="assertive" aria-atomic="true" id="statusToast" data-bs-delay="5000">
                    <div class="d-flex">
                        <div class="toast-body">
                            @if (session('success'))
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <strong>{{ session('success') }}</strong>
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    <strong>{{ session('error') }}</strong>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Scripts -->
    @include('partials.script')
    @yield('scripts')

    <!-- Show Toast Notification -->
    @if (session('success') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toastElement = document.getElementById('statusToast');
                if (toastElement) {
                    const toast = new bootstrap.Toast(toastElement);
                    toast.show();
                }
            });
        </script>
    @endif
</body>

</html>
