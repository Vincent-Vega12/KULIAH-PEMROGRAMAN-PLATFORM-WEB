<?php
    class MahasiswaContoh {
        public string $nama = '';
        public float $nilai = 0;
        public function lulus(): bool {
            return $this->nilai >= 60;
        }
    }
    $budi = new MahasiswaContoh();
    $budi->nama = 'Budi';
    $budi->nilai = 80;
    echo $budi->nama . ': ' . ($budi->lulus() ? 'Lulus' : 'Tidak lulus');
?>

<?php
    echo "<h2>2. Class dan Object</h2>";

    class IdentitasContoh {
        public string $nama = '';
    }
    $pertama = new IdentitasContoh();
    $kedua =  new IdentitasContoh();
    $pertama->nama = 'Budi ';
    $kedua->nama = ' Siti';
    echo $pertama->nama . 'dan' . $kedua->nama;
?>

<?php
    echo "<h2>4. Assignment Object dan Clone</h2>";

    class NamaContoh { public string $nama = 'Budi';}
    $asli = new NamaContoh();
    $alias = $asli;
    $alias->nama = 'Andi';
    $salinan = clone $asli;
    $salinan->nama = 'Siti';
    echo $asli->nama . '/' . $salinan->nama;
?>