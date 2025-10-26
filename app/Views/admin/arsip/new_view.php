<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content'); ?>

<div class="row fade-in">
    <div class="col-lg-8"> <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white"><?= esc($title); ?></h6>
            </div>
            <div class="card-body">

                <form action="<?= base_url('admin/arsip'); ?>" method="POST" enctype="multipart/form-data">

                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label for="nama_dokumen" class="form-label">Nama Dokumen</label>
                        <input type="text" 
                               class="form-control <?= (isset($validation['nama_dokumen'])) ? 'is-invalid' : ''; ?>" 
                               id="nama_dokumen" 
                               name="nama_dokumen" 
                               value="<?= old('nama_dokumen'); ?>"> <?php if (isset($validation['nama_dokumen'])) : ?>
                            <div class="invalid-feedback">
                                <?= esc($validation['nama_dokumen']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="bagian_id" class="form-label">Bagian</label>
                            <select class="form-select <?= (isset($validation['bagian_id'])) ? 'is-invalid' : ''; ?>" 
                                    id="bagian_id" 
                                    name="bagian_id">
                                <option value="">--- Pilih Bagian ---</option>

                                <?php foreach ($bagian as $b) : ?>
                                    <option value="<?= $b->id; ?>" <?= (old('bagian_id') == $b->id) ? 'selected' : ''; ?>>
                                        <?= esc($b->nama_bagian); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                            <?php if (isset($validation['bagian_id'])) : ?>
                                <div class="invalid-feedback">
                                    <?= esc($validation['bagian_id']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="asal_dokumen" class="form-label">Asal Dokumen</label>
                            <input type="text" 
                                   class="form-control <?= (isset($validation['asal_dokumen'])) ? 'is-invalid' : ''; ?>" 
                                   id="asal_dokumen" 
                                   name="asal_dokumen" 
                                   value="<?= old('asal_dokumen'); ?>">
                            <?php if (isset($validation['asal_dokumen'])) : ?>
                                <div class="invalid-feedback">
                                    <?= esc($validation['asal_dokumen']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_upload" class="form-label">Tanggal (Surat/Upload)</label>
                        <input type="date" 
                               class="form-control <?= (isset($validation['tanggal_upload'])) ? 'is-invalid' : ''; ?>" 
                               id="tanggal_upload" 
                               name="tanggal_upload" 
                               value="<?= old('tanggal_upload'); ?>">
                        <?php if (isset($validation['tanggal_upload'])) : ?>
                            <div class="invalid-feedback">
                                <?= esc($validation['tanggal_upload']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= old('deskripsi'); ?></textarea>
                        </div>

                    <div class="mb-3">
                        <label for="path_file" class="form-label">Upload File Dokumen (PDF, DOCX, XLSX, JPG)</label>
                        <input class="form-control <?= (isset($validation['path_file'])) ? 'is-invalid' : ''; ?>" 
                               type="file" 
                               id="path_file" 
                               name="path_file">
                        <?php if (isset($validation['path_file'])) : ?>
                            <div class="invalid-feedback">
                                <?= esc($validation['path_file']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?= base_url('admin/arsip'); ?>" class="btn btn-outline-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class_bi="bi bi-save me-1"></i> Simpan Arsip
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>