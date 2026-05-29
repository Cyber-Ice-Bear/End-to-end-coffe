<!DOCTYPE html>
<html>
<head>
    <title>Create Farmer Batch</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-slate-900 text-stone-100 min-h-screen flex justify-center items-center">

<div class="bg-slate-800 p-10 rounded-3xl w-full max-w-xl">

    <h1 class="text-3xl font-bold mb-8">
        Create Farmer Batch
    </h1>

    <form action="<?= base_url('/farmer/store') ?>" method="post">

        <div class="mb-5">

            <label class="block mb-2">
                Farmer Name
            </label>

            <input type="text"
                   name="farmer_name"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <div class="mb-5">

            <label class="block mb-2">
                Origin
            </label>

            <input type="text"
                   name="origin"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <div class="mb-6">

            <label class="block mb-2">
                Harvest Date
            </label>

            <input type="date"
                   name="harvest_date"
                   class="w-full bg-slate-700 rounded-xl p-3 border border-slate-600">

        </div>

        <button
            class="w-full bg-blue-900 hover:bg-blue-800 py-3 rounded-xl">

            Save Batch

        </button>

    </form>

</div>

</body>
</html>