<!DOCTYPE html>
<html>
<head>
    <title>Product Tracking</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-slate-900 text-stone-100 min-h-screen flex justify-center items-center p-10">

<div class="bg-slate-800 p-10 rounded-3xl w-full max-w-2xl">

    <h1 class="text-4xl font-bold mb-8">
        Product Traceability
    </h1>

    <div class="space-y-5">

        <div class="bg-slate-700 p-5 rounded-2xl">

            <p class="text-slate-400 mb-1">
                Distribution Batch
            </p>

            <h2 class="text-2xl font-bold">
                <?= $product['batch_code'] ?>
            </h2>

        </div>

        <div class="bg-slate-700 p-5 rounded-2xl">

            <p class="text-slate-400 mb-1">
                Farmer
            </p>

            <h2 class="text-2xl font-bold">
                <?= $product['farmer_name'] ?>
            </h2>

        </div>

        <div class="bg-slate-700 p-5 rounded-2xl">

            <p class="text-slate-400 mb-1">
                Origin
            </p>

            <h2 class="text-2xl font-bold">
                <?= $product['origin'] ?>
            </h2>

        </div>

        <div class="bg-slate-700 p-5 rounded-2xl">

            <p class="text-slate-400 mb-1">
                Roast Level
            </p>

            <h2 class="text-2xl font-bold">
                <?= $product['roast_level'] ?>
            </h2>

        </div>

        <div class="bg-slate-700 p-5 rounded-2xl">

            <p class="text-slate-400 mb-1">
                Store
            </p>

            <h2 class="text-2xl font-bold">
                <?= $product['store_name'] ?>
            </h2>

        </div>

    </div>

</div>

</body>
</html>