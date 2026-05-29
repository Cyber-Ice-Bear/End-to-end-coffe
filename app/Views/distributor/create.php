<!DOCTYPE html>
<html>
<head>
    <title>Create Distribution Batch</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-slate-900 text-stone-100 min-h-screen flex justify-center items-center">

<div class="bg-slate-800 p-10 rounded-3xl w-full max-w-xl">

    <h1 class="text-3xl font-bold mb-8">
        Create Distribution Batch
    </h1>

    <form action="<?= base_url('/distributor/store') ?>" method="post">

        <div class="mb-5">

            <label class="block mb-2">
                Select Roasting Batch
            </label>

            <select
                name="roasting_batch_id"
                class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

                <?php foreach($roastings as $roast) : ?>

                    <option value="<?= $roast['id'] ?>">

                        <?= $roast['batch_code'] ?>
                        -
                        <?= $roast['farmer_name'] ?>
                        -
                        <?= $roast['roast_level'] ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-5">

            <label class="block mb-2">
                Store Name
            </label>

            <input type="text"
                   name="store_name"
                   placeholder="Coffee Store Bandung"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <div class="mb-6">

            <label class="block mb-2">
                Distribution Date
            </label>

            <input type="date"
                   name="distribution_date"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <button
            class="w-full bg-blue-900 hover:bg-blue-800 py-3 rounded-xl">

            Save Distribution Batch

        </button>

    </form>

</div>

</body>
</html>