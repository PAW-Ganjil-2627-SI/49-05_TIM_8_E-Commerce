use App\Models\VoucherDiskon;

public function run(): void
{
    VoucherDiskon::updateOrCreate(['kode' => 'HEMAT10'], [
        'jenis' => 'persen', 'nilai_diskon' => 10,
        'minimum_spend' => 100000, 'berlaku' => '2027-12-31', 'status' => 'aktif',
    ]);
    VoucherDiskon::updateOrCreate(['kode' => 'POTONG20K'], [
        'jenis' => 'nominal', 'nilai_diskon' => 20000,
        'minimum_spend' => 150000, 'berlaku' => '2027-12-31', 'status' => 'aktif',
    ]);
}