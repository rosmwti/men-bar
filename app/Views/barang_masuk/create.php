<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6">
    <a href="/barang-masuk" class="text-primary hover:underline text-sm">&larr; Kembali</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Input Barang Masuk</h2>
    <p class="text-gray-500 text-sm mt-1">Isi data barang dan barang masuk dalam satu form</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form id="bmForm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Bahan *</label>
                <input type="text" id="nama_bahan" required list="barangList"
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"
                    placeholder="Contoh: Gula, Kopi, Susu">
                <datalist id="barangList"></datalist>
                <p class="text-[10px] text-gray-400 mt-1">Ketik nama bahan. Jika belum ada, akan dibuat otomatis.</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Kategori *</label>
                <select id="id_kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
                    <option value="">Pilih Kategori</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Supplier *</label>
                <select id="id_supplier" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
                    <option value="">Pilih Supplier</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Satuan *</label>
                <select id="id_satuan" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
                    <option value="">Pilih Satuan</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jumlah *</label>
                <input type="number" id="jumlah_masuk" required min="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Harga Beli per Unit *</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                    <input type="number" id="harga_beli" required min="0" step="100"
                        class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Masuk *</label>
                <input type="date" id="tanggal_masuk" required value="<?= date('Y-m-d') ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Expired *</label>
                <input type="date" id="tanggal_expired" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Catatan</label>
                <input type="text" id="keterangan"
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"
                    placeholder="Opsional">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-2.5 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl font-medium text-sm hover:shadow-lg hover:shadow-primary/25 transition-all active:scale-[0.98]">
                Simpan
            </button>
        </div>
    </form>
</div>

<div id="autoCreatedBadge" class="hidden fixed bottom-6 right-6 bg-green-500 text-white px-4 py-2 rounded-xl shadow-lg text-sm font-medium z-50 fade-in">
    Barang baru akan dibuat otomatis
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let existingBarang = [];

async function init() {
    const [sup, kat, sat, br] = await Promise.all([
        apiFetch('/api/v1/supplier'),
        apiFetch('/api/v1/kategori'),
        apiFetch('/api/v1/satuan'),
        apiFetch('/api/v1/barang?per_page=1000')
    ]);

    existingBarang = br.data;

    const ss = document.getElementById('id_supplier');
    ss.innerHTML = '<option value="">Pilih Supplier</option>';
    sup.data.forEach(s => { ss.innerHTML += `<option value="${s.id_supplier}">${s.nama_supplier}</option>`; });

    const ks = document.getElementById('id_kategori');
    ks.innerHTML = '<option value="">Pilih Kategori</option>';
    kat.data.forEach(k => { ks.innerHTML += `<option value="${k.id_kategori}">${k.nama_kategori}</option>`; });

    const st = document.getElementById('id_satuan');
    st.innerHTML = '<option value="">Pilih Satuan</option>';
    sat.data.forEach(s => { st.innerHTML += `<option value="${s.id_satuan}">${s.nama_satuan}</option>`; });

    const dl = document.getElementById('barangList');
    dl.innerHTML = '';
    existingBarang.forEach(b => { dl.innerHTML += `<option value="${b.nama_barang}">`; });
}

function findBarang(nama) {
    return existingBarang.find(b => b.nama_barang.toLowerCase() === nama.toLowerCase());
}

document.getElementById('bmForm').onsubmit = async (e) => {
    e.preventDefault();

    const namaBahan = document.getElementById('nama_bahan').value.trim();
    if (!namaBahan) { Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama bahan wajib diisi!' }); return; }

    const existing = findBarang(namaBahan);
    const idBarang = existing ? existing.id_barang : null;

    if (!idBarang) {
        if (!document.getElementById('id_kategori').value || !document.getElementById('id_satuan').value) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Kategori dan Satuan wajib diisi untuk barang baru!' });
            return;
        }
    }

    const result = await Swal.fire({
        title: 'Simpan Barang Masuk?',
        html: idBarang
            ? `Barang: <b>${namaBahan}</b> (sudah ada)`
            : `Barang baru akan dibuat: <b>${namaBahan}</b>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007979',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    });

    if (!result.isConfirmed) return;

    const payload = {
        nama_bahan: namaBahan,
        id_kategori: document.getElementById('id_kategori').value || null,
        id_supplier: document.getElementById('id_supplier').value,
        id_satuan: document.getElementById('id_satuan').value || null,
        jumlah_masuk: document.getElementById('jumlah_masuk').value,
        harga_beli: document.getElementById('harga_beli').value,
        tanggal_masuk: document.getElementById('tanggal_masuk').value,
        tanggal_expired: document.getElementById('tanggal_expired').value,
        keterangan: document.getElementById('keterangan').value || null
    };

    try {
        const res = await apiFetch('/api/v1/barang_masuk', { method: 'POST', body: JSON.stringify(payload) });
        let msg = 'Barang masuk berhasil ditambahkan.';
        if (res.data && res.data.barang_baru) msg += ' Barang baru telah dibuat.';
        showSuccess(msg);
        setTimeout(() => window.location.href = '/barang-masuk', 1000);
    } catch (e) {
        showError(e.message);
    }
};

init();
</script>
<?= $this->endSection() ?>
