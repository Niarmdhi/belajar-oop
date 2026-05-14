<?php 
class Calculator
{
    private $data = [];

    public function __set($nama, $value)
    {
        echo "Mengisi property <em>$nama</em> dengan nilai <strong>$value</strong> <br>";
        $this->data[$nama] =$value;
    }

    public function __get($nama)
    {
        echo"Mengambil property <em>$nama</em> : ";
        return "<strong>" . $this->data[$nama] . "</strong>";
    }

    public function __call($nama, $arguments)
    {
        if($nama == "tambah")
    {
        $jumlah = count($arguments);

        if($jumlah == 2)
        {
            echo "Penjumlahan 2 angka: " . ($arguments[0] + $arguments[1]);
        }

        elseif($jumlah == 3)
        {
            echo "Penjualan 3 angka: " .($arguments[0] + $arguments[1] + $arguments[2]);
        }

        else 
        {
            echo"jumlah parameter tidak didukung";
        }
     }
  }
}

$hitung = new Calculator();

echo "<h3>Overloading Property</h3>";
$hitung->nama ="Kalkulator Sederhana";
$hitung->merk ="Seiko";
echo $hitung->nama;
echo"<br>";
echo $hitung->merk;
echo"<hr>";

echo " <h3>Overloading Method</h3>";
$hitung->tambah(5,3);
echo"<br>";
$hitung->tambah(5,3,2);
?>