<h1><?= $headline ?></h1>
<div class="card">
    <div class="card-heading">
        Konfirmasi
    </div>
    <div class="card-body">
        <p>Apakah Anda yakin?</p>
        <p>Anda akan menghapus data. Tindakan ini tidak dapat dibatalkan. Apakah Anda yakin ingin melanjutkan?</p>
        
        <?php
        echo form_open($form_location);
        echo '<div class="text-center">';
        echo anchor($cancel_url, 'Cancel', array('class' => 'button alt'));
        echo form_submit('submit', 'Yes - Delete Now', array('class' => 'danger'));
        echo form_close();
        echo '</div>';
        ?>
    </div>
</div>