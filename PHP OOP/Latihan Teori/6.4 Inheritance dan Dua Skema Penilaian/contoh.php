<?php
    class PenilaianIndukContoh {
        public function nama(): string { return 'Reguler';}
        public function hitung(float $tugas, float $ujian): float {
            return $tugas * 0.4 + $ujian * 0.6;
        }
    }
    class PenilaianPraktikContoh extends PenilaianIndukContoh {
        public function nama(): string { return 'Praktikum';}
        public function hitung(float $tugas, float $ujian): float {
            return $tugas * 0.6 + $ujian * 0.4;
        }
    }
    foreach ([new PenilaianIndukContoh(), new PenilaianPraktikContoh()] as $p) {
        echo $p->nama() . ': ' . $p->hitung(100, 80) . '<br>';
    }
?>


<?php
echo "<h2>3. Polymorphism: Satu Tipe, Beberapa Perilaku</h2>";

// Class induk
class StrategiDasarContoh {
    public function hitung(float $nilai): float {
        return $nilai;
    }
}

// Class turunan
class StrategiBonusContoh extends StrategiDasarContoh {
    public function hitung(float $nilai): float {
        return min(100, $nilai + 5);
    }
}

// Fungsi yang menerima objek dari class induk
function hasilContoh(StrategiDasarContoh $strategi): float {
    return $strategi->hitung(80);
}

// Menampilkan hasil
echo hasilContoh(new StrategiDasarContoh())
    . ' / '
    . hasilContoh(new StrategiBonusContoh());
?>
