<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Step 2: Bandingkan Sub Kriteria (<?= $current['nama_kriteria'] ?>)</h1>
    <form action="<?= base_url('profil/proses_sub') ?>" method="post">
        <input type="hidden" name="kriteria_id" value="<?= $current['id_kriteria'] ?>">
        <input type="hidden" name="next_index" value="<?= $next_index ?>">
        
        <table class="w-full text-sm border">
            <tr class="bg-gray-800 text-white"><th class="p-2">Sub A</th><th class="p-2">Perbandingan</th><th class="p-2">Sub B</th></tr>
            <?php 
            $n=count($items);
            if($n<2) echo "<tr><td colspan='3' class='p-4 text-center'>Sub kriteria < 2, klik lanjut.</td></tr>";
            else for($i=0;$i<$n;$i++): for($j=$i+1;$j<$n;$j++): 
                $a=$items[$i]; $b=$items[$j]; 
            ?>
            <tr class="border-b">
                <td class="p-2 text-right font-bold"><?= $a['nama_sub'] ?></td>
                <td class="p-2">
                    <select name="nilai[<?= $a['id_sub_kriteria'] ?>][<?= $b['id_sub_kriteria'] ?>]" class="w-full border p-1 rounded">
                        <option value="1">1 - Sama</option>
                        <option value="3">3 - A Sedikit Lebih</option>
                        <option value="5">5 - A Lebih Penting</option>
                        <option value="7">7 - A Sangat Penting</option>
                        <option value="9">9 - A Mutlak</option>
                        <option value="0.3333">1/3 - B Sedikit Lebih</option>
                        <option value="0.2">1/5 - B Lebih Penting</option>
                        <option value="0.1428">1/7 - B Sangat Penting</option>
                        <option value="0.1111">1/9 - B Mutlak</option>
                    </select>
                </td>
                <td class="p-2 font-bold"><?= $b['nama_sub'] ?></td>
            </tr>
            <?php endfor; endfor; ?>
        </table>
        <button class="mt-4 bg-blue-600 text-white px-6 py-2 rounded w-full font-bold">Lanjut >></button>
    </form>
</div>
<?= $this->endSection() ?>