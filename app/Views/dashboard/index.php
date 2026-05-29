<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-10">

    <h1 class="text-4xl font-bold">
        Dashboard Analytics
    </h1>

    <p class="text-slate-400 mt-2">
        Coffee traceability monitoring overview
    </p>

</div>

<!-- ANALYTICS CARDS -->

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    <!-- FARMER -->

    <div class="bg-[#0B1E46] p-6 rounded-3xl border border-slate-800 hover:-translate-y-1 hover:scale-105 transition duration-300">

        <p class="text-slate-400 mb-3">
            Farmer Batch
        </p>

        <h2 class="text-5xl font-bold">
            <?= $total_farmer ?>
        </h2>

    </div>

    <!-- ROASTING -->

    <div class="bg-[#0B1E46] p-6 rounded-3xl border border-slate-800 hover:-translate-y-1 hover:scale-105 transition duration-300">

        <p class="text-slate-400 mb-3">
            Roasting Batch
        </p>

        <h2 class="text-5xl font-bold">
            <?= $total_roasting ?>
        </h2>

    </div>

    <!-- DISTRIBUTION -->

    <div class="bg-[#0B1E46] p-6 rounded-3xl border border-slate-800 hover:-translate-y-1 hover:scale-105 transition duration-300">

        <p class="text-slate-400 mb-3">
            Distribution Batch
        </p>

        <h2 class="text-5xl font-bold">
            <?= $total_distribution ?>
        </h2>

    </div>

    <!-- QR -->

    <div class="bg-[#0B1E46] p-6 rounded-3xl border border-slate-800 hover:-translate-y-1 hover:scale-105 transition duration-300">

        <p class="text-slate-400 mb-3">
            QR Generated
        </p>

        <h2 class="text-5xl font-bold">
            <?= $total_qr ?>
        </h2>

    </div>

</div>

<!-- SYSTEM STATUS -->

<div class="bg-[#0B1E46] rounded-3xl p-8 border border-slate-800">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h2 class="text-2xl font-bold">
                System Status
            </h2>

            <p class="text-slate-400 mt-1">
                Real-time traceability monitoring
            </p>

        </div>

        <div class="flex items-center gap-2">

            <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>

            <span class="text-green-400">
                System Active
            </span>

        </div>

    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <div class="bg-slate-800 p-5 rounded-2xl">

            <p class="text-slate-400 mb-2">
                Traceability Coverage
            </p>

            <h3 class="text-3xl font-bold">
                100%
            </h3>

        </div>

        <div class="bg-slate-800 p-5 rounded-2xl">

            <p class="text-slate-400 mb-2">
                QR Tracking
            </p>

            <h3 class="text-3xl font-bold">
                Active
            </h3>

        </div>

        <div class="bg-slate-800 p-5 rounded-2xl">

            <p class="text-slate-400 mb-2">
                Supply Chain
            </p>

            <h3 class="text-3xl font-bold">
                Connected
            </h3>

        </div>

    </div>

</div>

<?= $this->endSection() ?>