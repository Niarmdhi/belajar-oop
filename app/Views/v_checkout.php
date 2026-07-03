<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Checkout</h4>
<div class="row">
    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="text-primary mb-3">Detail Pesanan</h6>
            <?= form_open('buy', 'class="row g-3"') ?>

            <?= form_hidden('username', session()->get('username')) ?>
            <?= form_input(['type' => 'hidden', 'name' => 'total_harga', 'id' => 'total_harga']) ?>

            <div class="col-12">
                <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
                <?= form_input(['name' => 'nama', 'id' => 'nama', 'class' => 'form-control',
                    'value' => session()->get('username'), 'readonly' => true]) ?>
            </div>
            <div class="col-12">
                <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
                <?= form_input(['name' => 'alamat', 'id' => 'alamat', 'class' => 'form-control']) ?>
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
                <?= form_input(['name' => 'ongkir', 'id' => 'ongkir', 'class' => 'form-control', 'readonly' => true]) ?>
            </div>
            <div class="col-12">
                <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
                <?= form_input(['name' => 'kupon_code', 'id' => 'kupon_code', 'class' => 'form-control',
                    'placeholder' => 'Contoh: HEMAT20']) ?>
                <small class="text-muted">Tersedia: HEMAT20, HEMAT30, MEMBER25</small>
            </div>
            <div class="col-12 mt-2">
                <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary w-100']) ?>
            </div>

            <?= form_close() ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="text-primary mb-3">Ringkasan Pesanan</h6>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)) : foreach ($items as $item) : ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>

                    <tr>
                        <td colspan="2"></td>
                        <td>Subtotal</td>
                        <td><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td class="text-danger">Diskon Kupon</td>
                        <td class="text-danger"><span id="diskon_kupon">-IDR 0</span> <span id="persen_kupon"></span></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td>PPN (12%)</td>
                        <td><span id="ppn">IDR 0</span></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td>Biaya Admin</td>
                        <td><span id="biaya_admin">IDR 0</span></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td class="text-success">Subtotal (+PPN+Admin-Kupon)</td>
                        <td class="text-success"><strong><span id="subtotal_bersih">IDR 0</span></strong></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td><strong>Grand Total (incl. Ongkir)</strong></td>
                        <td><strong><span id="total"><?= number_to_currency($total, 'IDR') ?></span></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

    
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {

let ongkir = 0;
let subtotal = <?= $total ?>;
hitungTotal();

function formatRupiah(angka) {
    return 'IDR ' + angka.toLocaleString('id-ID');
}

function hitungTotal() {
    let kupon_code  = $("#kupon_code").val().toUpperCase().trim();
    let kupon = { 'HEMAT20': 0.20, 'HEMAT30': 0.30, 'MEMBER25': 0.25 };

    let persen       = kupon[kupon_code] || 0;
    let diskon_kupon = subtotal * persen;
    let ppn          = subtotal * 0.12;
    let biaya_admin  = subtotal <= 15000000 ? subtotal * 0.005
                     : subtotal <= 35000000 ? subtotal * 0.007
                     : subtotal * 0.009;

    let subtotal_bersih = subtotal - diskon_kupon + ppn + biaya_admin;
    let grand_total     = subtotal_bersih + ongkir;

    $("#ongkir").val(ongkir);
    $("#diskon_kupon").text('-' + formatRupiah(diskon_kupon));
    $("#persen_kupon").text(persen > 0 ? `(${persen * 100}%)` : '');
    $("#ppn").text(formatRupiah(ppn));
    $("#biaya_admin").text(formatRupiah(biaya_admin));
    $("#subtotal_bersih").text(formatRupiah(subtotal_bersih));
    $("#total").text(formatRupiah(grand_total));
    $("#total_harga").val(grand_total);
}

$("#kupon_code").on('input', function() {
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
        $("#kelurahan").on('change', function () {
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
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });
    $("#layanan").on('change', function () {
        ongkir = parseInt($(this).val());
        hitungTotal();
        console.log(ongkir);
    });
});
</script>
<?= $this->endSection() ?>