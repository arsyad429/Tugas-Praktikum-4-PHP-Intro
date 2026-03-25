<?php
class Mahasiswa {
    private $nama;
    private $nim;
    private $prodi;

    public function __construct($nama, $nim, $prodi) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->prodi = $prodi;
    }
    public function getNama() {
        return $this->nama;
    }

    public function getNim() {
        return $this->nim;
    }

    public function getProdi() {
        return $this->prodi;
    }

    public function setProdi($prodi) {
        $this->prodi = $prodi;
    }

    public function setNama( $nama) {
        return $this->nama = $nama;
    }

    public function setNim($nim) {
        return $this->nim = $nim;
    }

    public function kuliah(){
        echo "===Data Kuliah Mahawiswa===";
        echo"Nama: ".$this->nama."<br>"."NIM: ".$this->nim."<br>"."Prodi: ".$this->prodi."<br>";
    }

    public function ujian(){
        echo "===List jadwal Ujian==="."<br>";
        echo "Senin 10.20: Pengembanhan Aplikasi dan Website"."<br>";
        echo "Selasa 10.20: Pancasila"."<br>";
        echo "Rabu 10.20: Desain dan Analisis Algoritma"."<br>";
    }

    public function praktikum(){
        echo "===List jadwal Praktikum==="."<br>";
        echo "Selasa 10.20: Keamanan Informasi"."<br>";
        echo "Rabu 10.20: Kecerdasan Artificial lanjut"."<br>";
        echo "Rabu 10.20: Pengembanhan Aplikasi dan Website"."<br>";
    }
}

$mahasiswa1 = new Mahasiswa("Arsyad", "245150207111052", "Teknik Informatika");
$mahasiswa1->kuliah();
$mahasiswa1->ujian();
$mahasiswa1->praktikum();
