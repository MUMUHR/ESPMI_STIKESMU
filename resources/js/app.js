import './bootstrap';
import 'boxicons/css/boxicons.min.css';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Chart = Chart;
window.Swal = Swal;

window.Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3200,
    timerProgressBar: true,
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (! (form instanceof HTMLFormElement) || ! form.dataset.confirm) {
        return;
    }

    if (form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    const isDanger = form.dataset.confirmType !== 'primary';
    Swal.fire({
        title: form.dataset.confirmTitle || 'Konfirmasi Aksi',
        text: form.dataset.confirm,
        icon: isDanger ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: isDanger ? '#DC2626' : '#008B3D',
        cancelButtonColor: '#64748B',
        confirmButtonText: form.dataset.confirmBtn || 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.submit();
        }
    });
});

Alpine.start();
