import Swal from 'sweetalert2'

export const MAX_IMAGE_SIZE = 1 * 1024 * 1024

export const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png']

/**
 * Validasi file gambar: hanya JPG/PNG dan maksimal 1 MB.
 * Menampilkan alert bila tidak valid.
 */
export function validateImageFile(file) {
    if (!file) return false

    if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
        Swal.fire({
            title: 'Format tidak didukung',
            text: 'Gunakan file JPG atau PNG.',
            icon: 'warning',
            confirmButtonText: 'OK',
        })

        return false
    }

    if (file.size > MAX_IMAGE_SIZE) {
        Swal.fire({
            title: 'Ukuran terlalu besar',
            text: 'Ukuran maksimal 1 MB.',
            icon: 'warning',
            confirmButtonText: 'OK',
        })

        return false
    }

    return true
}
