import Swal from 'sweetalert2'

// Toast
export const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    background: '#28a745',
    color: '#fff'   
})

// Confirmation dialog
export const confirmDialog = (text= "You won't be able to revert this!") => {
    return Swal.fire({
        title: 'Are you sure?',
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel',
    })
}