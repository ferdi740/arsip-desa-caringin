<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content'); ?>

<div class="card shadow mb-4 fade-in">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-white">Manajemen Data Arsip</h6>
        <a href="<?= base_url('admin/arsip/new'); ?>" class="btn btn-sm btn-light">
            <i class="bi bi-plus-circle me-1"></i>Tambah Arsip
        </a>
    </div>
    <div class="card-body">
<table class="table table-hover" id="tabel-arsip" width="100%">

<table class="table table-hover dt-responsive nowrap" id="tabel-arsip" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dokumen</th>
                        <th>Bagian</th>
                        <th>Pengupload</th>
                        <th>Tgl. Upload</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php $i = 1; ?>
                    <?php foreach ($dokumen as $d) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= esc($d->nama_dokumen); ?></td>
                            <td><span class="badge bg-info"><?= esc($d->nama_bagian); ?></span></td>
                            <td><?= esc($d->username); ?></td>
                            <td><?= date('d M Y', strtotime($d->tanggal_upload)); ?></td>
                            <td class="text-center">
    
    <button class="btn btn-sm btn-outline-primary btn-detail" 
            title="Detail" 
            data-bs-toggle="modal" 
            data-bs-target="#detailModal"
            data-id="<?= $d->id; ?>">
        <i class="bi bi-eye"></i>
    </button>
    
    <a href="<?= base_url('admin/arsip/' . $d->id . '/edit'); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
        <i class="bi bi-pencil"></i>
    </a>

    <form action="<?= base_url('admin/arsip/' . $d->id); ?>" method="POST" class="d-inline form-hapus">
        <?= csrf_field(); ?>
        <input type="hidden" name="_method" value="DELETE">
        <button type="submit" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus">
            <i class="bi bi-trash"></i>
        </button>
    </form>
    
</td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailModalBody">
    <div class="text-center" id="modal-loader">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Memuat data...</p>
    </div>

    <div id="modal-content-detail" style="display: none;">
        <table class="table table-borderless table-sm">
            <tr>
                <td style="width: 150px;"><strong>Nama Dokumen</strong></td>
                <td style="width: 20px;">:</td>
                <td id="detail-nama_dokumen"></td>
            </tr>
            <tr>
                <td><strong>Bagian</strong></td>
                <td>:</td>
                <td id="detail-nama_bagian"></td>
            </tr>
            <tr>
                <td><strong>Diupload Oleh</strong></td>
                <td>:</td>
                <td id="detail-username"></td>
            </tr>
            <tr>
                <td><strong>Asal Dokumen</strong></td>
                <td>:</td>
                <td id="detail-asal_dokumen"></td>
            </tr>
            <tr>
                <td><strong>Tgl. Surat/Upload</strong></td>
                <td>:</td>
                <td id="detail-tanggal_upload"></td>
            </tr>
            <tr>
                <td><strong>Dibuat Pada</strong></td>
                <td>:</td>
                <td id="detail-created_at"></td>
            </tr>
            <tr>
                <td><strong>Deskripsi</strong></td>
                <td>:</td>
                <td id="detail-deskripsi"></td>
            </tr>
        </table>

        <hr>
        <a href="#" id="detail-link_file" class="btn btn-primary" target="_blank">
    <i class="bi bi-printer me-1"></i> Cetak / Download File
</a>
    </div>
</div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>


<?= $this->section('page_scripts'); ?>
<script>
    $(document).ready(function() {
        // Tangkap event klik pada tombol dengan class .btn-hapus
        $('.btn-hapus').on('click', function(e) {
            // Hentikan aksi default form (submit)
            e.preventDefault(); 

            // Ambil form terdekat dari tombol yang diklik
            const form = $(this).closest('form');

            // Tampilkan pop-up SweetAlert
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Saja!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                // Jika user menekan tombol "Ya, Hapus Saja!"
                if (result.isConfirmed) {
                    // Submit form secara manual
                    form.submit();
                }
            });
        });
    });

    $('.btn-detail').on('click', function() {
            // Ambil ID dari atribut data-id
            const id = $(this).data('id');

            // Dapatkan elemen-elemen di modal
            const modalLoader = $('#modal-loader');
            const modalContent = $('#modal-content-detail');

            // 1. Tampilkan loader, sembunyikan konten
            modalLoader.show();
            modalContent.hide();

            // 2. Buat URL untuk file download
            const baseUrl = "<?= base_url(); ?>";

            // 3. Lakukan AJAX request (Fetch data)
            $.ajax({
                url: baseUrl + "admin/arsip/" + id, // Ini akan memanggil Arsip::show(id)
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const data = response.data;

                        // 4. Format Tanggal (agar lebih cantik)
                        const tgl_upload = new Date(data.tanggal_upload).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                        const tgl_dibuat = new Date(data.created_at).toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });

                        // 5. Isi data ke elemen modal
                        $('#detail-nama_dokumen').text(data.nama_dokumen);
                        $('#detail-nama_bagian').text(data.nama_bagian);
                        $('#detail-username').text(data.username);
                        $('#detail-asal_dokumen').text(data.asal_dokumen);
                        $('#detail-tanggal_upload').text(tgl_upload);
                        $('#detail-created_at').text(tgl_dibuat + ' WIB');
                        $('#detail-deskripsi').text(data.deskripsi || '-'); // Tampilkan '-' jika deskripsi kosong

                        // 6. Set link download/lihat file
                        $('#detail-link_file').attr('href', baseUrl + 'uploads/dokumen/' + data.path_file);

                        // 7. Sembunyikan loader, tampilkan konten
                        modalLoader.hide();
                        modalContent.show();
                    } else {
                        // Tampilkan pesan error di modal
                        modalLoader.html('<p class="text-danger">' + response.message + '</p>');
                    }
                },
                error: function() {
                    // Tampilkan pesan error jika AJAX gagal
                    modalLoader.html('<p class="text-danger">Gagal mengambil data. Coba lagi nanti.</p>');
                }
            });
        });
</script>
<?= $this->endSection(); ?>