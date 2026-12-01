<?php
    echo "<h2>1. Abstraction dan Abstract Class</h2>";

    abstract class BobotDasarContoh {
        abstract protected function bobotTugas(): float;
        public function kontribusi(float $tugas): float {
            return $tugas * $this->bobotTugas();
        }
    }
    class BobotRegulerContoh extends BobotDasarContoh {
        protected function bobotTugas(): float { return 0.4; }
    }
    echo (new BobotRegulerContoh())->kontribusi(80);
?>

<?php
    echo "<h2>2. Interface: Kontrak Kemampuan</h2>";

    interface PenghitungContoh {
        public function hitung(float $nilai): float;
    }
    class NilaiAsliContoh implements PenghitungContoh {
        public function hitung(float $nilai): float {
            return $nilai;
        }
    }
    function cetakContoh(PenghitungContoh $p): void {
        echo $p->hitung(80);
    }
    cetakContoh(new NilaiAsliContoh());
?>

<?php
    echo "<h2>3. Trait: Menggunakan Ulang Implementasi</h2>";

    trait PemeriksaNilaiContoh {
    protected function periksa(float $nilai): void {
        if (!is_finite($nilai) || $nilai < 0 || $nilai > 100) {
            throw new InvalidArgumentException('Nilai harus 0–100.');
        }
    }
}
class NilaiTervalidasiContoh {
    use PemeriksaNilaiContoh;
    public function proses(float $nilai): float {
        $this->periksa($nilai);
        return $nilai;
    }
}
echo (new NilaiTervalidasiContoh())->proses(80);
?>