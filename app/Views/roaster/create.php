<!DOCTYPE html>
<html>
<head>
    <title>Create Roasting Batch</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-slate-900 text-stone-100 min-h-screen flex justify-center items-center">

<div class="bg-slate-800 p-10 rounded-3xl w-full max-w-xl">

    <h1 class="text-3xl font-bold mb-8">
        Create Roasting Batch
    </h1>

    <form action="<?= base_url('/roaster/store') ?>" method="post">

        <div class="mb-5">

            <label class="block mb-2">
                Select Farmer Batch
            </label>

            <select
                name="farmer_batch_id"
                class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

                <?php foreach($farmers as $farmer) : ?>

                    <option value="<?= $farmer['id'] ?>">

                        <?= $farmer['batch_code'] ?>
                        -
                        <?= $farmer['farmer_name'] ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-5">

            <label class="block mb-2">
                Roast Level
            </label>

            <input type="text"
                   name="roast_level"
                   placeholder="Medium Roast"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <div class="mb-6">

            <label class="block mb-2">
                Production Date
            </label>

            <input type="date"
                   name="production_date"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <button
            class="w-full bg-blue-900 hover:bg-blue-800 py-3 rounded-xl">

            Save Roasting Batch

        </button>

    </form>

</div>

</body>
</html>