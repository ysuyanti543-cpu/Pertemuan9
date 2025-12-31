<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2>Dashboard Penjualan Tas</h2>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Tas</h5>
                    <h3 id="totalTas">0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan</h5>
                    <h3 id="totalPenjualan">0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Pendapatan</h5>
                    <h3 id="totalPendapatan">Rp 0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Stok Rendah</h5>
                    <h3 id="stokRendah">0</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Tas</h3>
        <a href="create_tas.php" class="btn btn-primary">+ Tambah Tas</a>
    </div>

    <div id="alertBox"></div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Tas</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTable"></tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        <h3>Data Penjualan</h3>
        <div class="mb-3">
            <button class="btn btn-success" onclick="exportPDF()">Export PDF</button>
            <button class="btn btn-info" onclick="exportExcel()">Export Excel</button>
        </div>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Tas</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody id="penjualanTable"></tbody>
        </table>
    </div>
</div>

<script>
    const API_TAS = 'tas.php';
    const API_PENJUALAN = 'penjualan.php';

    // ================= LOAD DATA =================
    async function loadData() {
        try {
            const response = await fetch(API_TAS);
            const result = await response.json();
            if (result.success) {
                displayTas(result.data);
                updateStats(result.data);
            }
        } catch (error) {
            console.error('Error loading tas:', error);
        }

        try {
            const response = await fetch(API_PENJUALAN);
            const result = await response.json();
            if (result.success) {
                displayPenjualan(result.data);
            }
        } catch (error) {
            console.error('Error loading penjualan:', error);
        }
    }

    function displayTas(tas) {
        const tbody = document.getElementById('dataTable');
        tbody.innerHTML = '';
        tas.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.nama_tas}</td>
                    <td>${item.nama_kategori || '-'}</td>
                    <td>Rp ${parseInt(item.harga).toLocaleString()}</td>
                    <td>${item.stok}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editTas(${item.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteTas(${item.id})">Delete</button>
                    </td>
                </tr>
            `;
        });
    }

    function displayPenjualan(penjualan) {
        const tbody = document.getElementById('penjualanTable');
        tbody.innerHTML = '';
        penjualan.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td>${item.id}</td>
                    <td>${new Date(item.tanggal_penjualan).toLocaleDateString()}</td>
                    <td>${item.nama_depan} ${item.nama_belakang}</td>
                    <td>${item.nama_tas}</td>
                    <td>${item.jumlah}</td>
                    <td>Rp ${parseInt(item.total_harga).toLocaleString()}</td>
                </tr>
            `;
        });
    }

    function updateStats(tas, penjualan) {
        document.getElementById('totalTas').textContent = tas.length;
        const stokRendah = tas.filter(t => t.stok < 10).length;
        document.getElementById('stokRendah').textContent = stokRendah;
        document.getElementById('totalPenjualan').textContent = penjualan.length;
        const totalPendapatan = penjualan.reduce((sum, p) => sum + parseInt(p.total_harga), 0);
        document.getElementById('totalPendapatan').textContent = 'Rp ' + totalPendapatan.toLocaleString();
    }

    // ================= EDIT TAS =================
    function editTas(id) {
        localStorage.setItem('editTasId', id);
        window.location.href = 'edit_tas.php';
    }

    // ================= DELETE TAS =================
    async function deleteTas(id) {
        if (confirm('Apakah Anda yakin ingin menghapus tas ini?')) {
            try {
                const response = await fetch(`${API_TAS}?id=${id}`, { method: 'DELETE' });
                const result = await response.json();
                showAlert(result.message, result.success ? 'success' : 'danger');
                loadData();
            } catch (error) {
                showAlert('Error deleting tas', 'danger');
            }
        }
    }

    // ================= EXPORT FUNCTIONS =================
    function exportPDF() {
        window.open('export_penjualan.php?type=pdf', '_blank');
    }

    function exportExcel() {
        window.open('export_penjualan.php?type=excel', '_blank');
    }

    // ================= ALERT BOOTSTRAP =================
    function showAlert(msg, type) {
        document.getElementById("alertBox").innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${msg}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        setTimeout(() => {
            document.getElementById("alertBox").innerHTML = '';
        }, 3000);
    }

    // ================= FIRST LOAD =================
    loadData();
</script>

<?php include 'footer.php'; ?>
