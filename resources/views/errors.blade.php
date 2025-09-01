<script>
    @if (session('error'))
        Toastify({
            text: "{{ session('error') }}",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "red",
            close: true
        }).showToast();
    @endif

    @if (session('success'))
        Toastify({
            text: "{{ session('success') }}",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "green",
            close: true
        }).showToast();
    @endif

    @if (session('warning'))
        Toastify({
            text: "{{ session('warning') }}",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "gold",
            close: true
        }).showToast();
    @endif
</script>
