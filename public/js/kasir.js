/**
 * Kasir — Keranjang, filter menu, validasi form
 */

const ONGKIR_TARIF = Number(document.body.dataset.ongkirTarif || 3000);
const ONGKIR_TARIF_DASAR = Number(document.body.dataset.ongkirTarifDasar || 5000);
const ONGKIR_MIN = Number(document.body.dataset.ongkirMinItem || 4);
const ONGKIR_MAX_JARAK = Number(document.body.dataset.ongkirMaxJarak || 800);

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
    let ongkir = 0;
    if (isDelivery) {
        const jarak = Number(document.getElementById('jarakKm').value || 0);
        // Gratis ongkir jika qty >= 4 DAN jarak <= 800m
        if (item >= ONGKIR_MIN && jarak <= ONGKIR_MAX_JARAK) {
            ongkir = 0;
        } else if (jarak > ONGKIR_MAX_JARAK) {
            // Jarak > 800m: Rp3000 per 500m
            const lebihDari = jarak - ONGKIR_MAX_JARAK;
            const blok = Math.ceil(lebihDari / 500);
            ongkir = blok * ONGKIR_TARIF;
        } else if (item < ONGKIR_MIN) {
            // Qty < 4 & jarak <= 800m: tetap bayar ongkir dasar
            ongkir = ONGKIR_TARIF_DASAR;
        }
    }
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

document.addEventListener('DOMContentLoaded', () => {
    const formPesanan = document.getElementById('formPesanan');
    let sedangProses = false;

    formPesanan.addEventListener('submit', function (e) {
        if (sedangProses) { e.preventDefault(); return; }

        const { item, total } = hitungTotal();
        if (!item) { alert('Keranjang masih kosong.'); e.preventDefault(); return; }
        const jenis = document.querySelector('input[name="jenis_pesanan"]:checked').value;
        const metode = document.getElementById('metodeBayar').value;
        const idPelanggan = document.getElementById('pilihPelanggan').value;

        if (jenis === 'Delivery') {
            const jarak = document.getElementById('jarakKm').value;
            if (jarak === '' || Number(jarak) <= 0) { alert('Jarak (meter) wajib diisi untuk Delivery.'); e.preventDefault(); return; }
        }
        if (!idPelanggan) {
            const nama = document.querySelector('input[name="pelanggan_baru[nama_pelanggan]"]').value.trim();
            if (!nama) { alert('Nama pelanggan wajib diisi untuk pelanggan baru.'); e.preventDefault(); return; }
            if (jenis === 'Delivery') {
                const alamat = document.querySelector('textarea[name="pelanggan_baru[alamat]"]').value.trim();
                if (!alamat) { alert('Alamat wajib diisi untuk Delivery.'); e.preventDefault(); return; }
            }
        }
        if (metode === 'Tunai') {
            const uang = Number(document.getElementById('uangDibayar').value || 0);
            if (uang < total) { alert('Uang dibayar kurang dari total tagihan.'); e.preventDefault(); return; }
        }

        formPesanan.querySelectorAll('input[name^="items"]').forEach((el) => el.remove());
        let idx = 0;
        keranjang.forEach((v) => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `items[${idx}][id_menu]`;
            idInput.value = v.id;
            formPesanan.appendChild(idInput);

            const jumlahInput = document.createElement('input');
            jumlahInput.type = 'hidden';
            jumlahInput.name = `items[${idx}][jumlah]`;
            jumlahInput.value = v.jumlah;
            formPesanan.appendChild(jumlahInput);
            idx++;
        });

        sedangProses = true;
        const btn = formPesanan.querySelector('button.btn-brand');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
        }
    });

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
            document.getElementById('blokJarak').style.display = delivery ? '' : 'none';
            document.getElementById('jarakKm').required = delivery;
            renderKeranjang();
        });
    });

    document.getElementById('jarakKm').addEventListener('input', renderKeranjang);

    document.getElementById('metodeBayar').addEventListener('change', (e) => {
        document.getElementById('blokUang').style.display = e.target.value === 'Tunai' ? '' : 'none';
        renderKeranjang();
    });

    document.getElementById('pilihPelanggan').addEventListener('change', (e) => {
        const sel = e.target.options[e.target.selectedIndex];
        const jarak = sel && Number(sel.dataset.jarak) > 0 ? Number(sel.dataset.jarak) : '';
        document.getElementById('jarakKm').value = jarak;
        document.getElementById('blokPelangganBaru').style.display = e.target.value ? 'none' : '';
        renderKeranjang();
    });

    renderKeranjang();
});
