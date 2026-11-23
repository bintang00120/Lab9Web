<section class="content">
    <h2>Demo Helper Functions (helpers/functions.php)</h2>
    <p>Pengujian dan peragaan fungsi-fungsi yang telah diisolasi ke dalam file helper modular.</p>

    <div class="scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th style="width: 25%;">Nama Fungsi</th>
                    <th style="width: 45%;">Contoh Pemanggilan</th>
                    <th style="width: 30%;">Output Nilai / Hasil</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>formatRupiah()</code></td>
                    <td><code>formatRupiah(150000)</code></td>
                    <td><strong><?= e(formatRupiah(150000)) ?></strong></td>
                </tr>
                <tr>
                    <td><code>hitungDiskon()</code></td>
                    <td>
                        <code>hitungDiskon(200000)</code> (default 10%)<br>
                        <code>hitungDiskon(200000, 15)</code> (diskon 15%)
                    </td>
                    <td>
                        <?= e(formatRupiah(hitungDiskon(200000))) ?><br>
                        <?= e(formatRupiah(hitungDiskon(200000, 15))) ?>
                    </td>
                </tr>
                <tr>
                    <td><code>validasiEmail()</code></td>
                    <td>
                        <code>validasiEmail('a@b.com')</code><br>
                        <code>validasiEmail('alamat-salah')</code>
                    </td>
                    <td>
                        <?= validasiEmail('a@b.com') ? '<span style="color:green;">valid</span>' : 'tidak valid' ?><br>
                        <?= validasiEmail('alamat-salah') ? 'valid' : '<span style="color:red;">tidak valid</span>' ?>
                    </td>
                </tr>
                <tr>
                    <td><code>ringkasTeks()</code></td>
                    <td><code>ringkasTeks('Pemrograman Web PHP Modular', 15)</code></td>
                    <td><?= e(ringkasTeks('Pemrograman Web PHP Modular', 15)) ?></td>
                </tr>
                <tr>
                    <td><code>konversiCelciusKeFahrenheit()</code></td>
                    <td><code>konversiCelciusKeFahrenheit(30)</code></td>
                    <td><?= konversiCelciusKeFahrenheit(30) ?> &deg;F</td>
                </tr>
                <tr>
                    <td><code>tentukanStatusNilai()</code></td>
                    <td><code>tentukanStatusNilai(78)</code></td>
                    <td><strong><?= e(tentukanStatusNilai(78)) ?></strong></td>
                </tr>
                <tr>
                    <td><code>hitungTotal()</code></td>
                    <td><code>hitungTotal(25000, 4)</code></td>
                    <td><strong><?= e(formatRupiah(hitungTotal(25000, 4))) ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
