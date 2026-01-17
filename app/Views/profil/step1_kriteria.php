<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Step 1: Bandingkan Kriteria</h1>
    <form action="<?= base_url('profil/proses_kriteria') ?>" method="post">
        <table class="w-full text-sm border">
            <tr class="bg-gray-800 text-white"><th class="p-2">Kriteria A</th><th class="p-2">Perbandingan</th><th class="p-2">Kriteria B</th></tr>
            <?php 
            $n=count($items);
            for($i=0;$i<$n;$i++): for($j=$i+1;$j<$n;$j++): 
                $a=$items[$i]; $b=$items[$j]; 
            ?>
            <tr class="border-b">
                <td class="p-2 text-right font-bold"><?= $a['nama_kriteria'] ?></td>
                <td class="p-2">
                    <select name="nilai[<?= $a['id_kriteria'] ?>][<?= $b['id_kriteria'] ?>]" class="w-full border p-1 rounded">
                        <option value="1">1 - Sama Penting</option>
                        <option value="3">3 - <?= $a['nama_kriteria'] ?> Sedikit Lebih</option>
                        <option value="5">5 - <?= $a['nama_kriteria'] ?> Lebih Penting</option>
                        <option value="7">7 - <?= $a['nama_kriteria'] ?> Sangat Penting</option>
                        <option value="9">9 - <?= $a['nama_kriteria'] ?> Mutlak</option>
                        <option value="0.3333">1/3 - <?= $b['nama_kriteria'] ?> Sedikit Lebih</option>
                        <option value="0.2">1/5 - <?= $b['nama_kriteria'] ?> Lebih Penting</option>
                        <option value="0.1428">1/7 - <?= $b['nama_kriteria'] ?> Sangat Penting</option>
                        <option value="0.1111">1/9 - <?= $b['nama_kriteria'] ?> Mutlak</option>
                    </select>
                </td>
                <td class="p-2 font-bold"><?= $b['nama_kriteria'] ?></td>
            </tr>
            <?php endfor; endfor; ?>
        </table>
        <button class="mt-4 bg-blue-600 text-white px-6 py-2 rounded w-full font-bold">Lanjut >></button>
    </form>
</div>
<?= $this->endSection() ?>