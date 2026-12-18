<?php

namespace App\Livewire\Dokter;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\Kunjungan;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\WithPagination;

#[Lazy(bundle: true)]
class ModalCppt extends Component
{
    use WithPagination;
    public  $pasien;
    public function mount(Antrian $antrian)
    {
        $this->pasien = $antrian->pasien;
    }
    public function render()
    {
        $kunjungans = null;
        if ($this->pasien) {
            $kunjungans = Kunjungan::where('norm', $this->pasien->norm)
                ->with('antrian', 'units', 'dokters')
                ->orderBy('tgl_masuk', 'desc')
                ->paginate(2);

            $kunjunganIds = $kunjungans->getCollection()
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            if (!empty($kunjunganIds)) {
                $asesmens = AsesmenRajal::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item) => (string) $item->kunjungan_id);
                $resepObats = ResepObat::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item) => (string) $item->kunjungan_id);
                $resepObatDetails = ResepObatDetail::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->groupBy(fn ($item) => (string) $item->kunjungan_id);
                $resepFarmasis = ResepFarmasi::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item) => (string) $item->kunjungan_id);
                $resepFarmasiDetails = ResepFarmasiDetail::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->groupBy(fn ($item) => (string) $item->kunjungan_id);

                foreach ($kunjungans->getCollection() as $kunjungan) {
                    $key = (string) $kunjungan->id;
                    $kunjungan->setRelation('asesmenrajal', $asesmens->get($key));
                    $kunjungan->setRelation('resepobat', $resepObats->get($key));
                    $kunjungan->setRelation('resepobatdetails', $resepObatDetails->get($key, collect()));
                    $kunjungan->setRelation('resepfarmasi', $resepFarmasis->get($key));
                    $kunjungan->setRelation('resepfarmasidetails', $resepFarmasiDetails->get($key, collect()));
                }
            }
        }
        return view('livewire.dokter.modal-cppt', compact('kunjungans'));
    }
}
