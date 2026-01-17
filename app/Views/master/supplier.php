<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-end mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Master Supplier</h1>
            <p class="text-gray-500 text-sm">Kelola data toko benang yang akan dinilai.</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
        <form action="<?= base_url('supplier/store') ?>" method="post" class="flex gap-3">
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="ph ph-storefront"></i>
                </div>
                <input type="text" name="nama" placeholder="Nama Toko Baru..." class="w-full pl-10 border-gray-300 border p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" required>
            </div>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                <i class="ph ph-plus-circle"></i> Tambah
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-