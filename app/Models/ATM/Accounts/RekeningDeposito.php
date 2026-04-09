<?php

namespace App\Models\ATM\Accounts;

class RekeningDeposito extends RekeningDasar {
    private string $tanggalJatuhTempo;
    private float $bungaPerTahun;
    public function __construct(int $nomorRekening, string $namaNasabah, float $saldoAwal, int $bulan = 12, float $bunga = 5.5) {
        $this->tanggalJatuhTempo = date('Y-m-d', strtotime("+{$bulan} months"));
        $this->bungaPerTahun = $bunga;
        parent::__construct($nomorRekening, $namaNasabah, $saldoAwal);
    }
    // OVERRIDE — deposito tidak bisa ditarik sebelum jatuh tempo
    public function tarik(float $jumlah): bool {
        $today = date('Y-m-d');
        if ($today < $this->tanggalJatuhTempo) {
            $this->tambahLog("GAGAL tarik: deposito belum jatuh tempo ({$this->tanggalJatuhTempo})");
            return false;
        }
        if ($jumlah > $this->saldo) {
            $this->tambahLog("GAGAL tarik: saldo tidak mencukupi");
            return false;
        }

        $this->saldo -= $jumlah;
        $this->tambahLog("TARIK Rp " . number_format($jumlah, 0, ',', '.') . " | Saldo: Rp " . number_format($this->saldo, 0, ',', '.'));
        return true;    
    }
    public function getJenisRekening(): string {
        return 'Deposito';
    }
    public function hitungBunga(): float {
        return $this->saldo * ($this->bungaPerTahun / 100);
    }
}

?>