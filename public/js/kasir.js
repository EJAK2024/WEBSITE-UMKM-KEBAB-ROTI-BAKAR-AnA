/**
 * Kasir — Keranjang, filter menu, validasi form
 */

const ONGKIR_TARIF = Number(document.body.dataset.ongkirTarif || 5000);
const ONGKIR_MIN = Number(document.body.dataset.ongkirMinItem || 4);

const rupiah = (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID');

const keranjang = new Map();

function tambahMenu(id, nama, harga) {
    const ada = keranjang.get(id);
    if (ada) ada.jumlah += 1;
    else keranjang.set(id, { id, nama, harga, jumlah: 1 });
    renderKeranjang();
}

function ubahJumlah(id, delta) {
    const item = keranjang.get(id);
    if (!item) return;
    item.jumlah += delta;
    if (item.jumlah <= 0) keranjang.delete(id);
    renderKeranjang();
}

function hitungTotal() {
    let subtotal = 0, item = 0;
    keranjang.forEach((v) => { subtotal += v.harga * v.jumlah; item += v.jumlah; });
    const isDelivery = document.querySelector('input[name="jenis_pesanan"]:checked')?.value === 'Delivery';
    const ongkir = (isDelivery && item < ONGKIR_MIN) ? ONGKIR_TARIF : 0;
    return { subtotal, ongkir, total: subtotal + ongkir, item };
}

function renderKeranjang() {
    const tbody = document.getElementById('isiKeranjang');
    const kosong = document.getElementById('keranjangKosong');
    kosong.style.display = keranjang.size ? 'none' : '';

    document.querySelectorAll('tr[data-keranjang]').forEach((tr) => tr.remove());
    keranjang.forEach((v) => {
        const tr = document.createElement('tr');
        tr.dataset.keranjang = v.id;
        tr.innerHTML = `
            <td class="small">${v.nama}</td>
            <td>
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary" onclick="ubahJumlah(${v.id}, -1)">−</button>
                    <input type="number" class="form-control text-center" value="${v.jumlah}" min="1" style="width:52px;" readonly>
                    <button type="button" class="btn btn-outline-secondary" onclick="ubahJumlah(${v.id}, 1)">+</button>
                </div>
            </td>
            <td class="text-end small">${rupiah(v.harga * v.jumlah)}</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm text-danger" onclick="ubahJumlah(${v.id}, -${v.jumlah})"><i class="bi bi-x-lg"></i></button>
            </td>`;
        tbody.appendChild(tr);
    });

    const { subtotal, ongkir, total } = hitungTotal();
    document.getElementById('lblSubtotal').textContent = rupiah(subtotal);
    document.getElementById('lblOngkir').textContent = rupiah(ongkir);
    document.getElementById('lblTotal').textContent = rupiah(total);
    if (document.getElementById('metodeBayar').value === 'Tunai') {
        document.getElementById('uangDibayar').min = Math.ceil(total / 500) * 500;
    }
}

function validasiForm() {
    const { item, total } = hitungTotal();
    if (!item) { alert('Keranjang masih kosong.'); return false; }
    const jenis = document.querySelector('input[name="jenis_pesanan"]:checked').value;
    const metode = document.getElementById('metodeBayar').value;
    const idPelanggan = document.getElementById('pilihPelanggan').value;

    if (jenis === 'Delivery') {
        const jarak = document.getElementById('jarakKm').value;
        if (jarak === '' || Number(jarak) <= 0) { alert('Jarak (km) wajib diisi untuk Delivery.'); return false; }
    }
    if (!idPelanggan) {
        const nama = document.querySelector('input[name="pelanggan_baru[nama_pelanggan]"]').value.trim();
        if (!nama) { alert('Nama pelanggan wajib diisi untuk pelanggan baru.'); return false; }
        if (jenis === 'Delivery') {
            const alamat = document.querySelector('textarea[name="pelanggan_baru[alamat]"]').value.trim();
            if (!alamat) { alert('Alamat wajib diisi untuk Delivery.'); return false; }
        }
    }
    if (metode === 'Tunai') {
        const uang = Number(document.getElementById('uangDibayar').value || 0);
        if (uang < total) { alert('Uang dibayar kurang dari total tagihan.'); return false; }
    }
    return true;
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.menu-card').forEach((el) => {
        el.addEventListener('click', () => {
            tambahMenu(Number(el.dataset.id), el.dataset.nama, Number(el.dataset.harga));
            el.classList.add('active');
            setTimeout(() => el.classList.remove('active'), 200);
        });
    });

    document.getElementById('cariMenu').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('.menu-item').forEach((el) => {
            el.style.display = el.dataset.nama.includes(q) ? '' : 'none';
        });
    });

    document.querySelectorAll('#filterKategori input').forEach((radio) => {
        radio.addEventListener('change', () => {
            const v = radio.value;
            document.querySelectorAll('.menu-item').forEach((el) => {
                el.style.display = (!v || el.dataset.kategori === v) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('#pilihJenis input').forEach((radio) => {
        radio.addEventListener('change', () => {
            const delivery = radio.value === 'Delivery';
            document.getElementById('jarakNote').style.display = delivery ? 'inline' : 'none';
            document.getElementById('jarakKm').required = delivery;
            renderKeranjang();
        });
    });

    document.getElementById('metodeBayar').addEventListener('change', (e) => {
        document.getElementById('blokUang').style.display = e.target.value === 'Tunai' ? '' : 'none';
        renderKeranjang();
    });

    document.getElementById('pilihPelanggan').addEventListener('change', (e) => {
        document.getElementById('blokPelangganBaru').style.display = e.target.value ? 'none' : '';
    });

    renderKeranjang();
});
