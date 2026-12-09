<script>
    document.addEventListener('livewire:init', () => {

Livewire.on('success', (event) => {
Swal.fire({
toast: true,
position: 'top-end',
icon: 'success',
title: event.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true
});
});

Livewire.on('error', (event) => {
Swal.fire({
toast: true,
position: 'top-end',
icon: 'error',
title: event.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true
});
});

});

</script>


@if (session()->has('success'))
<script>
    document.addEventListener('livewire:navigated', () => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: "{{ session('success') }}", 
                        showConfirmButton: false,
                        timer: 1000,
                        timerProgressBar: true
                    });
                }, { once: true }); 
</script>
@endif

@if (session()->has('error'))
<script>
    document.addEventListener('livewire:navigated', () => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: "{{ session('error') }}", 
                        showConfirmButton: false,
                        timer: 1000,
                        timerProgressBar: true
                    });
                }, { once: true }); 
</script>
@endif