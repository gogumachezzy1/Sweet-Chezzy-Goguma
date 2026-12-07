/**
 * Sweet Chezzy Goguma - Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-dismiss Bootstrap Alerts setelah 4 detik
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 4000);
    });

    // 2. Quantity Counter di Detail Produk
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    const inputQty = document.getElementById('inputQty');
    const maxStock = parseInt(inputQty?.getAttribute('max') || '999');

    if (btnMinus && btnPlus && inputQty) {
        btnMinus.addEventListener('click', function () {
            let current = parseInt(inputQty.value) || 1;
            if (current > 1) {
                inputQty.value = current - 1;
                updateWhatsAppLink();
            }
        });

        btnPlus.addEventListener('click', function () {
            let current = parseInt(inputQty.value) || 1;
            if (current < maxStock) {
                inputQty.value = current + 1;
                updateWhatsAppLink();
            }
        });

        inputQty.addEventListener('change', function () {
            let val = parseInt(this.value) || 1;
            if (val < 1) val = 1;
            if (val > maxStock) val = maxStock;
            this.value = val;
            updateWhatsAppLink();
        });
    }

    // 3. Update WhatsApp Dynamic Link pada Halaman Detail
    function updateWhatsAppLink() {
        const btnWA = document.getElementById('btnDirectWA');
        if (!btnWA) return;

        const basePhone = btnWA.getAttribute('data-phone') || '6283173742103';
        const productName = btnWA.getAttribute('data-name') || 'Produk Ubi Ungu';
        const productPrice = btnWA.getAttribute('data-price') || '0';
        const qty = parseInt(inputQty?.value || 1);

        const totalEst = qty * parseInt(productPrice);
        const formatRupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(totalEst);

        const text = `Halo Admin Sweet Chezzy Goguma, saya ingin memesan:\n` +
                     `📦 Produk: *${productName}*\n` +
                     `🔢 Jumlah: *${qty} item*\n` +
                     `💰 Total Estimasi: *${formatRupiah}*\n\n` +
                     `Apakah stok masih tersedia? Mohon info kelanjutannya. Terima kasih!`;

        btnWA.href = `https://api.whatsapp.com/send?phone=${encodeURIComponent(basePhone)}&text=${encodeURIComponent(text)}`;
    }

    // 4. Image Preview saat Upload di Admin Panel
    const imageInput = document.getElementById('gambarInput');
    const imagePreview = document.getElementById('imagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 5. Tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
