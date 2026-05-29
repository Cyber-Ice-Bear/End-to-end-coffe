<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Traceability System' ?></title>

    <link rel="stylesheet"
          href="<?= base_url('assets/css/style.css') ?>">

</head>

<body class="bg-[#071739] text-stone-100 min-h-screen overflow-x-hidden">

<!-- MOBILE OVERLAY -->
<div
    id="sidebarOverlay"
    class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden">
</div>

<!-- SIDEBAR -->
<aside
    id="sidebar"

    class="fixed top-0 left-0 z-50

    w-64 md:w-72
    h-screen overflow-y-auto

    bg-[#0B1E46]

    p-6 border-r border-slate-800

    transform -translate-x-full
    lg:translate-x-0

    transition duration-300">

    <!-- LOGO -->
    <div class="mb-10">

        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-2xl bg-blue-900 flex items-center justify-center font-bold text-xl">

                T

            </div>

            <div>

                <h1 class="text-2xl font-bold">
                    Traceability
                </h1>

                <p class="text-slate-400 text-sm">
                    Enterprise System
                </p>

            </div>

        </div>

        <p class="text-slate-400 text-sm mt-2">
            Supply Chain Monitoring
        </p>

    </div>

    <!-- NAVIGATION -->
    <nav class="space-y-3">

        <!-- ADMIN -->
        <?php if(hasRole('admin')) : ?>

            <a
                href="<?= base_url('/dashboard') ?>"

                class="block px-4 py-3 rounded-2xl transition duration-300

                <?= uri_string() == 'dashboard'
                    ? 'bg-blue-900 text-white shadow-lg'
                    : 'hover:bg-blue-900 text-slate-300'
                ?>">

                Dashboard

            </a>

        <?php endif; ?>

        <!-- FARMER -->
        <?php if(hasRole('admin') || hasRole('farmer')) : ?>

            <a
                href="<?= base_url('/farmer') ?>"

                class="block px-4 py-3 rounded-2xl transition duration-300

                <?= uri_string() == 'farmer'
                    ? 'bg-blue-900 text-white shadow-lg'
                    : 'hover:bg-blue-900 text-slate-300'
                ?>">

                Farmer Batch

            </a>

        <?php endif; ?>

        <!-- ROASTER -->
        <?php if(hasRole('admin') || hasRole('roaster')) : ?>

            <a
                href="<?= base_url('/roaster') ?>"

                class="block px-4 py-3 rounded-2xl transition duration-300

                <?= uri_string() == 'roaster'
                    ? 'bg-blue-900 text-white shadow-lg'
                    : 'hover:bg-blue-900 text-slate-300'
                ?>">

                Roasting Batch

            </a>

        <?php endif; ?>

        <!-- DISTRIBUTOR -->
        <?php if(hasRole('admin') || hasRole('distributor')) : ?>

            <a
                href="<?= base_url('/distributor') ?>"

                class="block px-4 py-3 rounded-2xl transition duration-300

                <?= uri_string() == 'distributor'
                    ? 'bg-blue-900 text-white shadow-lg'
                    : 'hover:bg-blue-900 text-slate-300'
                ?>">

                Distribution

            </a>

        <?php endif; ?>

        <!-- LOGOUT -->
        <a
            href="<?= base_url('/logout') ?>"

            class="block px-4 py-3 rounded-2xl

            bg-red-500 hover:bg-red-600

            transition duration-300 mt-10">

            Logout

        </a>

    </nav>

</aside>

<!-- MAIN WRAPPER -->
<div class="lg:ml-72">

    <main class="p-8">

        <!-- TOPBAR -->
        <div class="flex justify-between items-center mb-10">

            <!-- LEFT -->
            <div class="flex items-center gap-4">

                <!-- HAMBURGER -->
                <button
                    id="menuButton"

                    class="lg:hidden bg-[#0B1E46] p-3 rounded-2xl">

                    ☰

                </button>

                <div>

                    <h2 class="text-3xl font-bold">
                        Traceability Dashboard
                    </h2>

                    <p class="text-slate-400 mt-1">
                        Supply chain monitoring system
                    </p>

                </div>

            </div>

            <!-- USER -->
            <div class="flex items-center gap-4">

                <div class="text-right">

                    <h3 class="font-semibold">
                        <?= username() ?>
                    </h3>

                    <p class="text-slate-400 text-sm capitalize">
                        <?= userRole() ?>
                    </p>

                </div>

                <div class="w-12 h-12 rounded-full bg-blue-900 flex items-center justify-center text-lg font-bold">

                    <?= strtoupper(substr(username(), 0, 1)) ?>

                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <?= $this->renderSection('content') ?>

    </main>

</div>

<!-- TOAST -->
<?php if(session()->getFlashdata('success')) : ?>

<div

    id="toast"

    class="fixed top-5 right-5 z-[9999]

    bg-green-500 text-white

    px-6 py-4 rounded-2xl shadow-2xl

    flex items-center gap-4

    transition duration-500">

    <div class="text-2xl">
        ✅
    </div>

    <div>

        <h2 class="font-bold">
            Success
        </h2>

        <p class="text-sm">

            <?= session()->getFlashdata('success') ?>

        </p>

    </div>

</div>

<?php endif; ?>

<!-- DELETE MODAL -->
<div

    id="deleteModal"

    class="fixed inset-0 z-[99999]

    hidden items-center justify-center

    bg-black/60 backdrop-blur-sm">

    <div

        class="bg-[#0B1E46]

        w-full max-w-md

        rounded-3xl p-8

        border border-slate-700">

        <div class="text-center">

            <div class="text-6xl mb-4">
                ⚠️
            </div>

            <h2 class="text-3xl font-bold mb-3">
                Confirm Delete
            </h2>

            <p class="text-slate-400 mb-8">
                This data will be permanently deleted.
            </p>

            <div class="flex gap-4">

                <button

                    onclick="closeDeleteModal()"

                    class="flex-1 bg-slate-700 hover:bg-slate-600 transition py-3 rounded-2xl">

                    Cancel

                </button>

                <a

                    id="deleteConfirmBtn"

                    href="#"

                    class="flex-1 bg-red-500 hover:bg-red-600 transition py-3 rounded-2xl text-center">

                    Delete

                </a>

            </div>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>

const menuButton = document.getElementById('menuButton');

const sidebar = document.getElementById('sidebar');

const overlay = document.getElementById('sidebarOverlay');

menuButton.addEventListener('click', () => {

    sidebar.classList.remove('-translate-x-full');

    overlay.classList.remove('hidden');

});

overlay.addEventListener('click', () => {

    sidebar.classList.add('-translate-x-full');

    overlay.classList.add('hidden');

});

</script>

<!-- TOAST AUTO HIDE -->
<script>

const toast = document.getElementById('toast');

if(toast){

    setTimeout(() => {

        toast.style.opacity = '0';

        toast.style.transform = 'translateY(-20px)';

    }, 2500);

}

</script>

<!-- DELETE MODAL SCRIPT -->
<script>

function openDeleteModal(url)
{
    const modal = document.getElementById('deleteModal');

    const deleteBtn = document.getElementById('deleteConfirmBtn');

    modal.classList.remove('hidden');

    modal.classList.add('flex');

    deleteBtn.href = url;
}

function closeDeleteModal()
{
    const modal = document.getElementById('deleteModal');

    modal.classList.add('hidden');

    modal.classList.remove('flex');
}

</script>

</body>
</html>