<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">

    <div class="col-lg-6">

        <?= form_open('buy', ['class' => 'row g-3']) ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <input type="hidden" name="total_harga" id="total_harga">
        <input type="hidden" id="ppn_hidden" name="ppn">
        <input type="hidden" id="admin_hidden" name="biaya_admin">
        <input type="hidden" id="diskon_hidden" name="diskon_voucher">

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>

            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>

            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>

            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>

            <?= form_input([
                'name' => 'voucher_code',
                'id'   => 'voucher_code',
                'class' => 'form-control',
                'placeholder' => 'Masukkan kode voucher'
            ]) ?>

            <small class="text-muted">
                Tersedia : FLASH10, FLASH15, MEMBER20
            </small>
        </div>

        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']
            ) ?>
        </div>

        <?= form_close() ?>

    </div>

    <div class="col-lg-6">

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                ?>

                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                        </tr>

                <?php
                    endforeach;
                endif;
                ?>

                <tr>
                    <td colspan="3">Subtotal</td>
                    <td>
                        <span id="subtotal">
                            <?= number_to_currency($total, 'IDR') ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <td colspan="3" class="text-danger">
                        Diskon Voucher
                    </td>
                    <td class="text-danger">
                        <span id="diskon">
                            IDR 0
                        </span>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        PPN (11%)
                    </td>
                    <td>
                        <span id="ppn">
                            IDR 0
                        </span>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        Biaya Admin
                    </td>
                    <td>
                        <span id="admin">
                            IDR 0
                        </span>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        Subtotal (+PPN+Admin-Voucher)
                    </td>
                    <td>
                        <strong id="subtotal_akhir">
                            IDR 0
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        Grand Total (Incl. Ongkir)
                    </td>
                    <td>
                        <strong id="grandtotal">
                            IDR 0
                        </strong>
                    </td>
                </tr>

            </tbody>
        </table>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {

        let subtotal = <?= $total ?>;
        let ongkir = 0;
        let ppn = 0;
        let admin = 0;
        let diskon = 0;

        function hitungTotal() {

            // Hitung PPN
            ppn = subtotal * 0.11;

            // Hitung biaya admin
            if (subtotal <= 20000000) {
                admin = subtotal * 0.006;
            } else if (subtotal <= 40000000) {
                admin = subtotal * 0.008;
            } else {
                admin = subtotal * 0.01;
            }

            // Hitung voucher
            let voucher = $("#voucher_code").val().trim().toUpperCase();

            diskon = 0;

            switch (voucher) {
                case "FLASH10":
                    diskon = subtotal * 0.10;
                    break;

                case "FLASH15":
                    diskon = subtotal * 0.15;
                    break;

                case "MEMBER20":
                    diskon = subtotal * 0.20;
                    break;
            }

            let subtotalAkhir = subtotal - diskon + ppn + admin;
            let grandTotal = subtotalAkhir + ongkir;

            // tampilkan ongkir
            $("#ongkir").val(ongkir);

            // tampilkan rincian
            $("#diskon").text("IDR " + diskon.toLocaleString("id-ID"));
            $("#ppn").text("IDR " + ppn.toLocaleString("id-ID"));
            $("#admin").text("IDR " + admin.toLocaleString("id-ID"));
            $("#subtotal_akhir").text("IDR " + subtotalAkhir.toLocaleString("id-ID"));
            $("#grandtotal").text("IDR " + grandTotal.toLocaleString("id-ID"));

            // hidden input
            $("#ppn_hidden").val(ppn);
            $("#admin_hidden").val(admin);
            $("#diskon_hidden").val(diskon);
            $("#total_harga").val(grandTotal);
        }

        hitungTotal();

        $("#kelurahan").select2({
            placeholder: "Cari daerah tujuan",
            minimumInputLength: 3,
            ajax: {
                url: "<?= site_url('ajax/destinations') ?>",
                dataType: "json",
                delay: 300,

                data: function(params) {
                    return {
                        q: params.term
                    };
                },

                processResults: function(data) {

                    console.log(data);

                    return data;
                },

                cache: true
            }
        });

        $("#kelurahan").on('change', function() {
            let id_kelurahan = $(this).val();

            $("#layanan").empty();
            ongkir = 0;
            hitungTotal();

            $.ajax({
                url: "<?= site_url('ajax/costs') ?>",
                dataType: "json",
                data: {
                    destination: id_kelurahan
                },
                success: function(data) {

                    $("#layanan").empty();

                    data.forEach(function(item) {

                        $("#layanan").append(
                            $('<option>', {
                                value: item.cost,
                                text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                            })
                        );

                    });

                    // otomatis pilih layanan pertama
                    $("#layanan").trigger("change");
                }
            });
        });

        $("#layanan").on("change", function() {

            ongkir = parseInt($(this).val()) || 0;

            hitungTotal();

        });

        $("#voucher_code").on("keyup", function() {
            hitungTotal();
        });
        
    });
</script>
<?= $this->endSection() ?>