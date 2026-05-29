<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-8">

    <div>

        <h1 class="text-4xl font-bold">
            Distribution Batch
        </h1>

        <p class="text-slate-400 mt-2">
            Manage distribution traceability data
        </p>

    </div>

    <a href="<?= base_url('/distributor/create') ?>"
       class="bg-blue-900 hover:bg-blue-800 transition px-5 py-3 rounded-2xl">

        + Add Distribution

    </a>

</div>

<div class="bg-[#0B1E46] p-5 rounded-3xl border border-slate-800 mb-6">

    <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

        <div>

            <h2 class="text-xl font-bold">
                Distribution Data
            </h2>

            <p class="text-slate-400 text-sm mt-1">
                Monitor product distribution batches
            </p>

        </div>

        <div class="w-full md:w-80">

            <input
                type="text"
                id="searchInput"
                placeholder="Search distribution..."
                class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-5 py-3 outline-none focus:border-blue-500">

        </div>

    </div>

</div>

<div class="bg-[#0B1E46] rounded-3xl border border-slate-800 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-700">

                <tr>

                    <th class="p-4 text-left">Distribution</th>
                    <th class="p-4 text-left">Roast Batch</th>
                    <th class="p-4 text-left">Farmer</th>
                    <th class="p-4 text-left">Store</th>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">QR</th>
                    <th class="p-4 text-left">Action</th>

                </tr>

            </thead>

            <tbody>

                <?php if(empty($distributions)) : ?>

                    <tr>

                        <td colspan="7" class="p-10 text-center">

                            <div class="text-6xl mb-4">
                                🚚
                            </div>

                            <h2 class="text-2xl font-bold mb-2">
                                No Distribution Data
                            </h2>

                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach($distributions as $dist) : ?>

                        <tr class="border-b border-slate-700 hover:bg-slate-800/50 transition">

                            <td class="p-4">
                                <?= $dist['batch_code'] ?>
                            </td>

                            <td class="p-4">
                                <?= $dist['roasting_batch'] ?>
                            </td>

                            <td class="p-4">
                                <?= $dist['farmer_name'] ?>
                            </td>

                            <td class="p-4">

                                <span class="bg-green-900/40 text-green-300 px-3 py-1 rounded-full text-xs">

                                    <?= $dist['store_name'] ?>

                                </span>

                            </td>

                            <td class="p-4">
                                <?= $dist['distribution_date'] ?>
                            </td>

                            <td class="p-4">

                                <img
                                    src="<?= base_url('qrcodes/' . $dist['qr_code']) ?>"
                                    class="w-16 h-16 bg-white p-1 rounded-xl">

                            </td>

                            <td class="p-4">

                                <a href="<?= base_url('/distributor/delete/' . $dist['id']) ?>"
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