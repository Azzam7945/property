<!-- SCRIPTS -->

<!-- SCROLL-TO-TOP -->
<div class="scrollToTop">
    <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
</div>
<div id="responsive-overlay"></div>

<!-- jquery -->
<script src="https://cdn-script.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>


<!-- POPPER JS -->
<script src="{{ asset('build/assets/libs/%40popperjs/core/umd/popper.min.js') }}"></script>


<!-- BOOTSTRAP JS -->
<script src="{{ asset('build/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- NODE WAVES JS -->
<script src="{{ asset('build/assets/libs/node-waves/waves.min.js') }}"></script>

<!-- SIMPLEBAR JS -->
<script src="{{ asset('build/assets/libs/simplebar/simplebar.min.js') }}"></script>
<link rel="modulepreload" href="{{ asset('build/assets/simplebar-635bad04.js') }}" />
<script type="module" src="{{ asset('build/assets/simplebar-635bad04.js') }}"></script>

<!-- COLOR PICKER JS -->
<script src="{{ asset('build/assets/libs/%40simonwep/pickr/pickr.es5.min.js') }}"></script>


<!-- STICKY JS -->
<script src="{{ asset('build/assets/sticky.js') }}"></script>

<!-- APP JS -->
<link rel="modulepreload" href="{{ asset('build/assets/app-3cade095.js') }}" />
<script type="module" src="{{ asset('build/assets/app-3cade095.js') }}"></script>

<!-- CUSTOM-SWITCHER JS -->
<link rel="modulepreload" href="{{ asset('build/assets/custom-switcher-383b6a5b.js') }}" />
<script type="module" src="{{ asset('build/assets/custom-switcher-383b6a5b.js') }}"></script>
<script>
    "use strict";
    window.addEventListener("load", function(){
    var load_screen = document.getElementById("load_screen");
    document.body.removeChild(load_screen);
    });
</script>
<script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function openNotification(url) {
        window.open(url, '_blank');
    }
</script>
<script>
    function showDeleteConfirmation(message, itemId) {
    Swal.fire({
    title: message,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#d33',
    cancelButtonText: 'Cancel',
    confirmButtonText: 'Submit'
    }).then((result) => {
    if (result.isConfirmed) {
    deleteItem(itemId);
    }
    });
    }
    function deleteItem(itemId) {
    document.getElementById('delete-form-' + itemId).submit();
    }


</script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@stack('scripts')