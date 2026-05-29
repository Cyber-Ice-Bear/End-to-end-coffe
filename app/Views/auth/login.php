<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Traceability</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-slate-800 rounded-3xl shadow-2xl p-10">

        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-stone-100">
                Traceability
            </h1>

            <p class="text-slate-400 mt-2">
                Supply Chain Monitoring System
            </p>
        </div>

        <form action="<?= base_url('/login/process') ?>" method="post">

            <?php if(session()->getFlashdata('error')) : ?>
                 <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-xl mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>


            <div class="mb-5">
                <label class="block text-stone-200 mb-2">
                    Username
                </label>

                <input type="text"
                       name="username"
                    class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-stone-100 focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>

            <div class="mb-6">
                <label class="block text-stone-200 mb-2">
                    Password
                </label>

                <input type="password"
                       name="password"
                    class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-stone-100 focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>

            <button
                class="w-full bg-blue-900 hover:bg-blue-800 transition-all duration-300 text-stone-100 py-3 rounded-xl font-semibold">

                Sign In

            </button>

        </form>

    </div>

</body>
</html>