<form action="<?php echo base_url('input_hotel/tambah_aksi'); ?>" method="post">
    <div class="form-group">
        <label>Kode Hotel</label>
        <input type="text" name="kode_hotel" class="form-control">
        <?php echo form_error('kode_hotel', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Nama Hotel</label>
        <input type="text" name="nama_hotel" class="form-control">
        <?php echo form_error('nama_hotel', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Alamat Hotel</label>
        <input type="text" name="alamat_hotel" class="form-control">
        <?php echo form_error('alamat_hotel', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
