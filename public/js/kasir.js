let cart = [];

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.produk-item').forEach(function (el) {
        el.addEventListener('click', function () {
            const idProduk   = parseInt(this.dataset.id);
            const namaProduk = this.dataset.nama;
            const harga      = parseFloat(this.dataset.harga);
            tambahKeCart(idProduk, namaProduk, harga);
        });
    });
});

function tambahKeCart(idProduk, namaProduk, harga) {
    let item = cart.find(c => c.id_produk === idProduk);
    if (item) {
        item.jumlah++;
        item.subtotal = item.jumlah * item.harga_satuan;
    } else {
        cart.push({
            id_produk:    idProduk,
            nama_produk:  namaProduk,
            harga_satuan: harga,
            jumlah:       1,
            subtotal:     harga
        });
    }
    renderCart();
}

function kurangiItem(idProduk) {
    let index = cart.findIndex(c => c.id_produk === idProduk);
    if (index > -1) {
        cart[index].jumlah--;
        cart[index].subtotal = cart[index].jumlah * cart[index].harga_satuan;
        if (cart[index].jumlah <= 0) cart.splice(index, 1);
    }
    renderCart();
}

function hapusItem(idProduk) {
    cart = cart.filter(c => c.id_produk !== idProduk);
    renderCart();
}

function renderCart() {
    const tbody = document.getElementById('cart-body');
    tbody.innerHTML = '';

    if (cart.length === 0) {
        tbody.innerHTML = `<tr>
            <td colspan="4" style="text-align:center;color:#aaa;padding:24px 0;font-size:12px;">
                Keranjang kosong
            </td>
        </tr>`;
        document.getElementById('total-harga').innerText = '0';
        document.getElementById('kembalian').innerText   = '0';
        return;
    }

    let total = 0;
    cart.forEach(item => {
        total += item.subtotal;
        tbody.innerHTML += `
            <tr>
                <td style="font-size:12px;">${item.nama_produk}</td>
                <td>
                    <div class="ms-qty-wrap">
                        <div class="ms-qty-btn" onclick="kurangiItem(${item.id_produk})">−</div>
                        <span style="font-size:12px; min-width:18px; text-align:center;">
                            ${item.jumlah}
                        </span>
                        <div class="ms-qty-btn" onclick="tambahKeCart(${item.id_produk}, '${item.nama_produk}', ${item.harga_satuan})">+</div>
                    </div>
                </td>
                <td style="color:#c9a84c; font-size:12px; font-weight:500;">
                    Rp ${formatRupiah(item.subtotal)}
                </td>
                <td>
                    <i class="ti ti-trash" onclick="hapusItem(${item.id_produk})"
                       style="font-size:14px; color:#c0392b; cursor:pointer;"
                       aria-hidden="true"></i>
                </td>
            </tr>`;
    });

    document.getElementById('total-harga').innerText = formatRupiah(total);
    hitungKembalian();
}

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

function hitungKembalian() {
    const total     = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const bayar     = parseFloat(document.getElementById('uang-bayar').value) || 0;
    const kembalian = bayar - total;
    document.getElementById('kembalian').innerText = formatRupiah(kembalian >= 0 ? kembalian : 0);
}

function uangPas() {
    const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
    document.getElementById('uang-bayar').value = total;
    hitungKembalian();
}

function prosesTransaksi() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }

    const uangBayar = parseFloat(document.getElementById('uang-bayar').value) || 0;
    const total     = cart.reduce((sum, item) => sum + item.subtotal, 0);

    if (uangBayar < total) {
        alert('Uang bayar kurang dari total belanja!');
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/kasir/simpan', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ cart: cart, uang_bayar: uangBayar })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            tampilkanNota(data);
        } else {
            alert(data.error || 'Terjadi kesalahan.');
        }
    })
    .catch(() => alert('Gagal menyimpan transaksi.'));
}

function tampilkanNota(data) {
    document.getElementById('nota-kode').innerText      = data.kode;
    document.getElementById('nota-tanggal').innerText   = new Date().toLocaleString('id-ID');
    document.getElementById('nota-total').innerText     = formatRupiah(data.total);
    document.getElementById('nota-bayar').innerText     = formatRupiah(data.bayar);
    document.getElementById('nota-kembalian').innerText = formatRupiah(data.kembalian);

    let html = '';
    cart.forEach(item => {
        html += `<div class="ms-nota-item">
            <span>${item.nama_produk} ×${item.jumlah}</span>
            <span>Rp ${formatRupiah(item.subtotal)}</span>
        </div>`;
    });

    document.getElementById('nota-items').innerHTML = html;
    document.getElementById('modal-nota').classList.add('show');
}

function selesaiTransaksi() {
    cart = [];
    renderCart();
    document.getElementById('uang-bayar').value         = '';
    document.getElementById('kembalian').innerText      = '0';
    document.getElementById('modal-nota').classList.remove('show');
}