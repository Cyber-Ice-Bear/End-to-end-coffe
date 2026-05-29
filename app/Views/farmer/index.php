<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HEADER -->

<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-8">

    <div>

        <h1 class="text-4xl font-bold">
            Farmer Batch
        </h1>

        <p class="text-slate-400 mt-2">
            Manage farmer traceability data
        </p>

    </div>

    <a href="<?= base_url('/farmer/create') ?>"
       class="bg-blue-900 hover:bg-blue-800 transition px-5 py-3 rounded-2xl">

        + Add Batch

    </a>

</div>

<!-- SEARCH -->

<div class="bg-[#0B1E46] p-5 rounded-3xl border border-slate-800 mb-6">

    <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

        <div>

            <h2 class="text-xl font-bold">
                Farmer Batch Data
            </h2>

            <p class="text-slate-400 text-sm mt-1">
                Manage and monitor farmer traceability batches
            </p>

        </div>

        <div class="w-full md:w-80">

            <input
                type="text"
                id="searchInput"
                placeholder="Search farmer..."
                class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-5 py-3 outline-none focus:border-blue-500">

        </div>

    </div>

</div>

<!-- TABLE -->

<div class="bg-[#0B1E46] rounded-3xl border border-slate-800 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-700">

                <tr>

                    <th class="p-4 text-left">Batch</th>
                    <th class="p-4 text-left">Farmer</th>
                    <th class="p-4 text-left">Origin</th>
                    <th class="p-4 text-left">Harvest</th>
                    <th class="p-4 text-left">Action</th>

                </tr>

            </thead>

            <tbody>

                <?php if(empty($farmers)) : ?>

                    <tr>

                        <td colspan="5" class="p-10 text-center">

                            <div class="flex flex-col items-center">

                                <div class="text-6xl mb-4">
                                    📦
                                </div>

                                <h2 class="text-2xl font-bold mb-2">
                                    No Farmer Batch
                                </h2>

                                <p class="text-slate-400">
                                    Start by creating your first farmer batch
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach($farmers as $farmer) : ?>

                        <tr class="border-b border-slate-700 hover:bg-slate-800/50 transition">

                            <td class="p-4">
                                <?= $farmer['batch_code'] ?>
                            </td>

                            <td class="p-4">
                                <?= $farmer['farmer_name'] ?>
                            </td>

                            <td class="p-4">

                                <span class="bg-blue-900/40 text-blue-300 px-3 py-1 rounded-full text-xs">

                                    <?= $farmer['origin'] ?>

                                </span>

                            </td>

                            <td class="p-4">
                                <?= $farmer['harvest_date'] ?>
                            </td>

                            <td class="p-4">

                                <a href="<?= base_url('/farmer/delete/' . $farmer['id']) ?>"
                                   class="bg-red-500 hover:bg-red-600 transition px-4 py-2 rounded-xl text-sm">

                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- SEARCH SCRIPT -->

<script>

const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('keyup', function() {

    const filter = searchInput.value.toLowerCase();

    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();

        row.style.display = text.includes(filter)
            ? ''
            : 'none';

    });

});

</script>

<?= $this->endSection() ?>