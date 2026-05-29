<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-8">

    <div>

        <h1 class="text-4xl font-bold">
            Roasting Batch
        </h1>

        <p class="text-slate-400 mt-2">
            Manage roasting traceability data
        </p>

    </div>

    <a href="<?= base_url('/roaster/create') ?>"
       class="bg-blue-900 hover:bg-blue-800 transition px-5 py-3 rounded-2xl">

        + Add Roasting

    </a>

</div>

<div class="bg-[#0B1E46] p-5 rounded-3xl border border-slate-800 mb-6">

    <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

        <div>

            <h2 class="text-xl font-bold">
                Roasting Batch Data
            </h2>

            <p class="text-slate-400 text-sm mt-1">
                Monitor roasting supply chain data
            </p>

        </div>

        <div class="w-full md:w-80">

            <input
                type="text"
                id="searchInput"
                placeholder="Search roasting..."
                class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-5 py-3 outline-none focus:border-blue-500">

        </div>

    </div>

</div>

<div class="bg-[#0B1E46] rounded-3xl border border-slate-800 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-700">

                <tr>

                    <th class="p-4 text-left">Roast Batch</th>
                    <th class="p-4 text-left">Farmer Batch</th>
                    <th class="p-4 text-left">Farmer</th>
                    <th class="p-4 text-left">Roast Level</th>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Action</th>

                </tr>

            </thead>

            <tbody>

                <?php if(empty($roastings)) : ?>

                    <tr>

                        <td colspan="6" class="p-10 text-center">

                            <div class="text-6xl mb-4">
                                🔥
                            </div>

                            <h2 class="text-2xl font-bold mb-2">
                                No Roasting Batch
                            </h2>

                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach($roastings as $roast) : ?>

                        <tr class="border-b border-slate-700 hover:bg-slate-800/50 transition">

                            <td class="p-4">
                                <?= $roast['batch_code'] ?>
                            </td>

                            <td class="p-4">
                                <?= $roast['farmer_batch'] ?>
                            </td>

                            <td class="p-4">
                                <?= $roast['farmer_name'] ?>
                            </td>

                            <td class="p-4">

                                <span class="bg-orange-900/40 text-orange-300 px-3 py-1 rounded-full text-xs">

                                    <?= $roast['roast_level'] ?>

                                </span>

                            </td>

                            <td class="p-4">
                                <?= $roast['production_date'] ?>
                            </td>

                            <td class="p-4">

                                <a href="<?= base_url('/roaster/delete/' . $roast['id']) ?>"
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

<?= $this->endSection() ?>