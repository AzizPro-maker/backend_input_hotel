<form action="<?php echo base_url('input_fasilitas/tambah_aksi'); ?>" method="post">
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" class="form-control">
        <?php echo form_error('kode_barang', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control">
        <?php echo form_error('nama_barang', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Jumlah</label>
        <input type="text" name="jumlah" class="form-control">
        <?php echo form_error('jumlah', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Kondisi Barang</label>
        <input type="text" name="kondisi_barang" class="form-control">
        <?php echo form_error('kondisi_barang', '<div class="text-small text-danger">', '</div>'); ?>
    </div>
    <div class="form-group">
        <label>Kode Kamar</label>
        <input type="text" name="kode_kamar" class="form-control">
        <?php echo form_error('kode_kamar', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
