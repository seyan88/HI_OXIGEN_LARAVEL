// Form Validation Functions

function validateMahasiswaForm() {
    const nim = document.getElementById('nim').value.trim();
    const nama = document.getElementById('nama').value.trim();
    const email = document.getElementById('email').value.trim();
    const noTelp = document.getElementById('no_telp').value.trim();
    const noWa = document.getElementById('no_wa').value.trim();
    
    // Validate NIM
    if (nim.length < 5) {
        alert('NIM minimal 5 karakter!');
        return false;
    }
    
    // Validate nama
    if (nama.length < 3) {
        alert('Nama minimal 3 karakter!');
        return false;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Format email tidak valid!');
        return false;
    }
    
    // Validate phone numbers
    const phoneRegex = /^[0-9]{10,15}$/;
    if (!phoneRegex.test(noTelp.replace(/[\s-]/g, ''))) {
        alert('No. Telepon harus 10-15 digit!');
        return false;
    }
    
    if (!phoneRegex.test(noWa.replace(/[\s-]/g, ''))) {
        alert('No. WhatsApp harus 10-15 digit!');
        return false;
    }
    
    return true;
}

function validatePeriodeForm() {
    const periodName = document.getElementById('period_name').value.trim();
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (periodName.length < 3) {
        alert('Nama periode minimal 3 karakter!');
        return false;
    }
    
    if (new Date(endDate) <= new Date(startDate)) {
        alert('Tanggal selesai harus lebih besar dari tanggal mulai!');
        return false;
    }
    
    return true;
}

function validateMeetingCount() {
    const totalMeetings = document.getElementById('total_meetings').value;
    
    if (totalMeetings < 1 || totalMeetings > 20) {
        alert('Jumlah pertemuan harus antara 1-20!');
        return false;
    }
    
    return true;
}

// Auto-format phone numbers
document.addEventListener('DOMContentLoaded', function() {
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            // Remove non-numeric characters
            let value = e.target.value.replace(/\D/g, '');
            
            // Limit to 15 digits
            if (value.length > 15) {
                value = value.substring(0, 15);
            }
            
            e.target.value = value;
        });
    });
    
    // Email validation on blur
    const emailInputs = document.querySelectorAll('input[type="email"]');
    
    emailInputs.forEach(input => {
        input.addEventListener('blur', function(e) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (e.target.value && !emailRegex.test(e.target.value)) {
                e.target.style.borderColor = '#e74c3c';
            } else {
                e.target.style.borderColor = '#e0e0e0';
            }
        });
    });
});

// Confirmation dialogs
function confirmDelete(itemName) {
    return confirm(`Apakah Anda yakin ingin menghapus ${itemName}? Tindakan ini tidak dapat dibatalkan.`);
}

function confirmAction(message) {
    return confirm(message);
}