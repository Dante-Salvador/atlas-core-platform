import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const atlasAlert = Swal.mixin({
    background: '#141414',
    color: '#f5f5f4',
    confirmButtonColor: '#d6ad4f',
    cancelButtonColor: '#404040',
    focusConfirm: false,
    heightAuto: false,
    reverseButtons: true,
    customClass: {
        popup: 'rounded-2xl border border-amber-300/25 shadow-2xl shadow-black/60',
        title: 'text-2xl font-semibold',
        htmlContainer: 'text-base leading-6 text-neutral-300',
        confirmButton: 'min-h-12 min-w-28 touch-manipulation rounded-xl px-5 text-base font-semibold',
        cancelButton: 'min-h-12 min-w-28 touch-manipulation rounded-xl px-5 text-base font-semibold',
    },
});

const alertDefaults = {
    success: 'Operación completada',
    error: 'No fue posible completar la operación',
    warning: 'Revisión necesaria',
    info: 'Información',
};

const showAlert = (icon, message, title = alertDefaults[icon]) => atlasAlert.fire({
    icon,
    title,
    text: message,
    confirmButtonText: 'Entendido',
});

export const showSuccess = (message, title) => showAlert('success', message, title);

export const showError = (message, title) => showAlert('error', message, title);

export const showWarning = (message, title) => showAlert('warning', message, title);

export const showInfo = (message, title) => showAlert('info', message, title);

export const showToast = (message, type = 'info') => {
    const supportedTypes = ['success', 'error', 'warning', 'info'];
    const icon = supportedTypes.includes(type) ? type : 'info';

    return atlasAlert.fire({
        icon,
        text: message,
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        customClass: {
            popup: 'mb-3 mr-3 rounded-xl border border-amber-300/20 shadow-xl shadow-black/50',
            htmlContainer: 'text-sm text-neutral-200',
        },
    });
};

export const confirmAction = ({
    title = 'Confirmar acción',
    message = 'Esta acción requiere confirmación.',
    confirmButtonText = 'Confirmar',
    cancelButtonText = 'Cancelar',
    icon = 'warning',
    danger = false,
} = {}) => atlasAlert.fire({
    icon,
    title,
    text: message,
    showCancelButton: true,
    confirmButtonText,
    cancelButtonText,
    confirmButtonColor: danger ? '#b91c1c' : '#d6ad4f',
});
