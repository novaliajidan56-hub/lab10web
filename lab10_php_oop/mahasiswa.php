<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><hr>";
    }
}

$mhs1 = new Mahasiswa("312510177", "Nauvali Ajidan Pratama Putra", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510178", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510179", "Siti Aminah", "Teknik Industri");

$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");
echo "<h3>Setelah Budi pindah prodi:</h3>";
$mhs2->tampilkanData();
