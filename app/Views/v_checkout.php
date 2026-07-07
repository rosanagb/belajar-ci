<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>
        <input type="hidden" name="total_harga" id="total_harga">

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
            <?= form_dropdown('kelurahan', [], '', [
                'id' => 'kelurahan',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= form_dropdown('layanan', [], '', [
                'id' => 'layanan',
                'class' => 'form-control'
            ]) ?>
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
            <label class="form-label">Kode Voucher</label>
            <input
                type="text"
                name="voucher_code"
                id="voucher_code"
                class="form-control"
                placeholder="PROMO2025 / PROMO2026 / AKHIRTAHUN">

            <small class="text-muted">
                PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25%)
            </small>
        </div>

        <div class="col-12">
            <?= form_submit('submit', 'Buat Pesanan', [
                'class' => 'btn btn-primary'
            ]) ?>
        </div>

        <?= form_close() ?>
    </div>

    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Sub Total</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($items)) : ?>
                    <?php foreach ($items as $item) : ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><?= number_to_currency($total, 'IDR') ?></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td>Biaya Jasa</td>
                    <td><span id="biaya_jasa_text">IDR 0</span></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td>Diskon Voucher</td>
                    <td><span id="diskon_voucher_text">IDR 0</span></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td>Free Mouse</td>
                    <td><span id="free_mouse_text">IDR 0</span></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td>Ongkir</td>
                    <td><span id="ongkir_text">IDR 0</span></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td><b>Grand Total</b></td>
                    <td><b><span id="total"><?= number_to_currency($total, 'IDR') ?></span></b></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;

    hitungTotal();

    function hitungTotal() {
        let biayaJasa = 0;
        let diskonVoucher = 0;
        let diskonPersen = 0;
        let freeMouse = 0;

        if (subtotal <= 10000000) {
            biayaJasa = subtotal * 0.01;
        } else {
            biayaJasa = subtotal * 0.02;
        }

        let voucher = $("#voucher_code").val().toUpperCase();

        if (voucher == "PROMO2025") {
            diskonVoucher = subtotal * 0.10;
        } else if (voucher == "PROMO2026") {
            diskonVoucher = subtotal * 0.15;
        } else if (voucher == "AKHIRTAHUN") {
            diskonVoucher = subtotal * 0.25;
        } else {
            diskonVoucher = 0;
            diskonPersen = 0;
        }

        if (subtotal > 15000000) {
            freeMouse = 150000;
        } else {
            freeMouse = 0;
        }

        let total = subtotal + biayaJasa - diskonVoucher - freeMouse + ongkir;

        $("#ongkir").val(ongkir);
        $("#total_harga").val(total);

        $("#biaya_jasa_text").text(`IDR ${biayaJasa.toLocaleString('id-ID')}`);
        $("#diskon_voucher_text").text(`- IDR ${diskonVoucher.toLocaleString('id-ID')}`);
        $("#free_mouse_text").text(`- IDR ${freeMouse.toLocaleString('id-ID')}`);
        $("#ongkir_text").text(`IDR ${ongkir.toLocaleString('id-ID')}`);
        $("#total").text(`IDR ${total.toLocaleString('id-ID')}`);
    }

    $("#voucher_code").on("keyup change", function() {
        hitungTotal();
    });

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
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
                data.forEach(function(item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });

                ongkir = parseInt($("#layanan").val())||0;
                hitungTotal();
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val())||0;
        hitungTotal();
    });
});
</script>

<?= $this->endSection() ?>