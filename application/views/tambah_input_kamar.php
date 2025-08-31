<form action="<?php echo base_url('input_kamar/tambah_aksi'); ?>" method="post">
    <div class="form-group">
        <label>Kode Kamar</label>
        <input type="text" name="kode_kamar" class="form-control">
        <?php echo form_error('kode_kamar', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Jenis Kamar</label>
        <input type="text" name="jenis_kamar" class="form-control">
        <?php echo form_error('jenis_kamar', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Harga Kamar</label>
        <input type="text" name="harga_kamar" class="form-control">
        <?php echo form_error('harga_kamar', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <div class="form-group">
        <label>Kode Hotel</label>
        <input type="text" name="kode_hotel" class="form-control">
        <?php echo form_error('kode_hotel', '<div class="text-small text-danger">', '</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
