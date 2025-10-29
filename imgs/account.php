<?php include 'include/Header.php'; ?>
<?php include 'include/floatIcon.php'; ?>


<main class="bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">My Account</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex justify-between items-center mb-4"><h2 class="text-xl font-semibold">Personal Information</h2><a href="personal-information.php" class="text-sm font-medium text-blue-600">Edit</a></div>
                <div class="space-y-3 text-gray-700">
                    <p class="flex items-center gap-3"><i data-lucide="user" class="w-5 h-5 text-gray-400"></i>Amelia Carter</p>
                    <p class="flex items-center gap-3"><i data-lucide="mail" class="w-5 h-5 text-gray-400"></i>amelia.carter@gmail.com</p>
                    <p class="flex items-center gap-3"><i data-lucide="phone" class="w-5 h-5 text-gray-400"></i>+91 1236547895</p>
                </div>
            </div>

            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex justify-between items-center mb-4"><h2 class="text-xl font-semibold">My Addresses</h2><a href="addresses.php" class="text-sm font-medium text-blue-600">All</a></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border rounded-lg p-4"><p class="font-medium">Home</p><p class="text-gray-600 text-sm">123 Maplewood Avenue, Apt 4B, Springfield, Il 3278438, USA</p></div>
                    <a href="addresses.php" class="border-2 border-dashed rounded-lg flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50"><i data-lucide="plus" class="w-8 h-8 mb-1"></i><span class="text-sm">Add New Address</span></a>
                </div>
            </div>

            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                 <div class="flex justify-between items-center mb-4"><h2 class="text-xl font-semibold">Credit Cards</h2><a href="cards.php" class="text-sm font-medium text-blue-600">All</a></div>
                 <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="aspect-[1.58/1] bg-gray-200 rounded-lg"></div>
                    <a href="cards.php" class="aspect-[1.58/1] border-2 border-dashed rounded-lg flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50"><i data-lucide="plus" class="w-8 h-8 mb-1"></i><span class="text-sm">Add</span></a>
                 </div>
            </div>

            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex justify-between items-center mb-4"><h2 class="text-xl font-semibold">Last Order</h2><a href="orders.php" class="text-sm font-medium text-blue-600">All</a></div>
                <div class="flex items-center justify-between text-xs text-center mb-6">
                    <div class="flex flex-col items-center text-green-600"><div class="w-8 h-8 flex items-center justify-center rounded-full bg-green-100 mb-1"><i data-lucide="check" class="w-5 h-5"></i></div>Confirmed</div>
                    <div class="flex-1 h-px bg-gray-200 mx-2"></div>
                    <div class="flex flex-col items-center text-green-600"><div class="w-8 h-8 flex items-center justify-center rounded-full bg-green-100 mb-1"><i data-lucide="ship" class="w-5 h-5"></i></div>Shipped</div>
                    <div class="flex-1 h-px bg-gray-200 mx-2"></div>
                    <div class="flex flex-col items-center text-orange-500"><div class="w-8 h-8 flex items-center justify-center rounded-full bg-orange-100 mb-1 animate-pulse"><i data-lucide="truck" class="w-5 h-5"></i></div>Expected Delivered</div>
                </div>
                <div class="flex items-start gap-4 mb-4"><div class="w-16 h-16 bg-gray-200 rounded-md"></div><div><p class="font-medium">Flames Wood Art Driftwood</p><p class="text-sm text-gray-500">Color: White</p><p class="text-sm">Rs. 5900</p></div></div>
                <div class="text-sm border-t pt-4">
                    <div class="flex justify-between"><span>Subtotal:</span><span>Rs. 238.45</span></div>
                    <div class="flex justify-between"><span>Shipping:</span><span>Rs. 0</span></div>
                    <div class="flex justify-between font-bold mt-2"><span>Total:</span><span>Rs. 238.45</span></div>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex justify-between items-center mb-4"><h2 class="text-xl font-semibold">Wishlist</h2><a href="wishlist.php" class="text-sm font-medium text-blue-600">All</a></div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="border rounded-lg p-2"><div class="aspect-square bg-gray-200 mb-2"></div><p class="text-sm font-medium truncate">Flames Wood Art Driftwood</p><p class="text-sm mb-2">Rs. 238.45</p><button class="w-full bg-gray-800 text-white text-xs py-2 rounded">Add to cart</button></div>
                    <div class="border rounded-lg p-2"><div class="aspect-square bg-gray-200 mb-2"></div><p class="text-sm font-medium truncate">Flames Wood Art Driftwood</p><p class="text-sm mb-2">Rs. 238.45</p><button class="w-full bg-gray-800 text-white text-xs py-2 rounded">Add to cart</button></div>
                    <div class="border rounded-lg p-2"><div class="aspect-square bg-gray-200 mb-2"></div><p class="text-sm font-medium truncate">Flames Wood Art Driftwood</p><p class="text-sm mb-2">Rs. 238.45</p><button class="w-full bg-gray-800 text-white text-xs py-2 rounded">Add to cart</button></div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include 'include/footer.php'; ?>