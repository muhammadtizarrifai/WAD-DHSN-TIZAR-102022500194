// Konfigurasi Tema Kustom Tailwind CSS via JS
if (window.tailwind) {
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                colors: {
                    telkom: {
                        50: '#fdf2f3',
                        100: '#fbe5e7',
                        200: '#f7ced2',
                        300: '#f0a8ae',
                        500: '#d3434f',
                        700: '#8f1d24', // Burgundy Telkom Primary
                        800: '#781c22',
                        900: '#671c21',
                    },
                    neutralbg: {
                        50: '#f8fafc',
                        100: '#f1f5f9',
                        200: '#e2e8f0',
                    }
                }
            }
        }
    };
}

// Inisialisasi Event Listener saat halaman dimuat
document.addEventListener('DOMContentLoaded', () => {
    const participantForm = document.getElementById('participantForm');
    if (participantForm) {
        participantForm.addEventListener('submit', handleFormSubmit);
    }
});

// Handler Submit Form
function handleFormSubmit(e) {
    e.preventDefault();

    const name = document.getElementById('inputName').value.trim();
    const institution = document.getElementById('inputInstitution').value.trim();
    const email = document.getElementById('inputEmail').value.trim();
    const phone = document.getElementById('inputPhone').value.trim();
    const eventVal = document.getElementById('inputEvent').value;

    if (!name || !institution || !email || !phone || !eventVal) return;

    // Update Statistik
    let total = parseInt(document.getElementById('statTotal').innerText) + 1;
    document.getElementById('statTotal').innerText = total;

    if (institution.toLowerCase().includes('telkom')) {
        let telkom = parseInt(document.getElementById('statTelkom').innerText) + 1;
        document.getElementById('statTelkom').innerText = telkom;
    } else {
        let external = parseInt(document.getElementById('statExternal').innerText) + 1;
        document.getElementById('statExternal').innerText = external;
    }

    // Tampilkan pesan Toast
    showToast(`Data peserta '${name}' berhasil disimpan!`);

    // Reset Form
    document.getElementById('participantForm').reset();
}

// Fungsi Menampilkan Notifikasi Toast
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = "fixed bottom-5 right-5 bg-slate-900 text-white px-4 py-3 rounded-xl text-xs font-bold shadow-2xl z-50 flex items-center gap-2 border border-slate-700 animate-bounce";
    toast.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i> ${message}`;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}