use App\Models\Member;

public function run(): void
{
    Member::create([
        'nama' => 'John Doe',
        'alamat' => 'Jl. Contoh No.1',
        'telepon' => '08123456789'
    ]);
}
