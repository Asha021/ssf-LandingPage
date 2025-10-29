<?php include 'include/header.php'; ?>

<main class="bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-8">
        <?php include 'include/account-sidebar.php'; ?>

        <div class="w-full lg:w-3/4">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">My Addresses</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 border border-gray-200 rounded-lg">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-lg font-semibold">Home</h2>
                        <button class="text-sm font-medium text-blue-600">Edit</button>
                    </div>
                    <p class="text-gray-600">119 MacDougal St, New York, NY 10012</p>
                </div>
                <a href="#" class="border-2 border-dashed rounded-lg flex flex-col items-center justify-center text-gray-500 hover:bg-white min-h-[150px]">
                    <i data-lucide="plus" class="w-10 h-10 mb-2"></i>
                    <span class="font-medium">Add New Address</span>
                </a>
            </div>
        </div>
    </div>
</main>

<?php include 'include/footer.php'; ?>