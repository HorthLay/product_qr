<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Products - Dashboard</title>
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }

        .slide-up {
            animation: slideUp 0.5s ease-out;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- Header -->
    @include('layouts.header')








    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center sm:justify-start gap-4 sm:gap-8 text-center">
                <a href="/"
                    class="py-3 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    ទំព័រដើម
                </a>
                <a href="/products"
                    class="py-3 font-semibold text-blue-600 border-b-2 border-blue-600 whitespace-nowrap">
                    មុខទំនិញ
                </a>
                @if (Auth::check() && Auth::user()->user_type === 'Admin')
                    <a href="{{ url('/users') }}"
                        class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                        គ្រប់គ្រងអ្នកប្រើ
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">

        @if (session('success'))
            <div id="successAlert"
                class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-md slide-down">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-green-800">
                            {{ session('success') }}
                        </p>
                    </div>
                    <button onclick="closeSuccessAlert()"
                        class="flex-shrink-0 ml-4 text-green-500 hover:text-green-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 sm:mb-8 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1">មុខទំនិញ</h2>
                <p class="text-gray-600 text-sm sm:text-base">គ្រប់គ្រង និងមើលមុខទំនិញទាំងអស់របស់អ្នក</p>
            </div>

            <!-- Tools (Search + Buttons) -->
            <div class="flex flex-col sm:flex-row flex-wrap gap-3 w-full md:w-auto">
                <!-- Search Input -->
                <form method="GET" action="{{ route('search.products') }}" class="relative flex-1 sm:flex-none">
                    <input type="text" name="query" value="{{ $query ?? '' }}" id="searchProduct"
                        placeholder="ស្វែងរកទំនិញ..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-full sm:w-64 text-sm sm:text-base" />
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </form>


                <!-- Scan QR Button -->
                <a href="/scan-qr"
                    class="flex items-center justify-center space-x-2 bg-gradient-to-r from-green-600 to-green-700 text-white px-5 py-2.5 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition shadow-md hover:shadow-lg text-sm sm:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0-1-1h-2a1 1 0-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0-1-1H5a1 1 0-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <span>ស្កេន QR</span>
                </a>

                <!-- Add Product Button -->
                <a href="/add-product"
                    class="flex items-center justify-center space-x-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg text-sm sm:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>បញ្ចូលទំនិញ</span>
                </a>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse ($products as $product)
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-5 sm:p-6 slide-up">
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/400x200?text=No+Image' }}"
                        alt="{{ $product->name }}" class="product-image mb-4"
                        onerror="this.src='https://via.placeholder.com/400x200?text=No+Image'" />


                    <div class="mb-4">
                        <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-1">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-500">Barcode: {{ $product->barcode }}</p>
                        <p class="text-sm text-gray-500">Date:
                            {{ \Carbon\Carbon::parse($product->producted_at)->format('d/m/Y') }}</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ url('product-details/' . Crypt::encryptString($product->id)) }}"
                            class="flex-1 bg-blue-50 text-blue-600 py-2 rounded-lg font-semibold hover:bg-blue-100 transition text-sm text-center leading-6">
                            View
                        </a>
                        <a href="{{ url('/edit/products/' . Crypt::encryptString($product->id)) }}"
                            class="flex-1 bg-gray-50 text-gray-600 py-2 rounded-lg font-semibold hover:bg-gray-100 transition text-sm text-center leading-6">
                            Edit
                        </a>
                        <button onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')"
                            class="flex-1 bg-red-50 text-red-600 py-2 rounded-lg font-semibold hover:bg-red-100 transition text-sm text-center leading-6">
                            Delete
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-10">
                    មិនមានទំនិញស្វែងរក "{{ $query }}" ទេ។
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $products->links('vendor.pagination.tailwind') }}
        </div>
    </main>



    <!-- Delete Confirmation Modal -->
    <div id="deleteModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md fade-in">
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 text-center mb-2">លុបទំនិញ</h3>
                <p class="text-gray-600 text-center mb-6" id="deleteMessage"></p>
                <div class="flex space-x-3">
                    <button id="confirmDeleteBtn"
                        class="flex-1 bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                        លុប
                    </button>
                    <button id="cancelDeleteBtn"
                        class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        បោះបង់
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteCallback = null;



        function confirmDelete(id, name) {
            document.getElementById('deleteMessage').textContent =
                `តើអ្នកប្រាកដថាចង់លុប "${name}" មែនទេ? សកម្មភាពនេះមិនអាចត្រឡប់វិញបានទេ។`;
            document.getElementById('deleteModal').classList.remove('hidden');

            // Save callback
            deleteCallback = () => {
                fetch(`/products/delete/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ទំនិញត្រូវបានលុបដោយជោគជ័យ!');
                            window.location.href = "/products"; // ✅ redirect to product page
                        } else {
                            alert('❌ ការលុបបានបរាជ័យ!');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ ការលុបបានបរាជ័យ!');
                    });
            };
        }



        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', (e) => {
            if (e.target.id === 'deleteModal') {
                document.getElementById('deleteModal').classList.add('hidden');
                deleteCallback = null;
            }
        });

        // Cancel button
        document.getElementById('cancelDeleteBtn').addEventListener('click', () => {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteCallback = null;
        });

        // Confirm delete button
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            if (deleteCallback) {
                deleteCallback();
            }
        });
    </script>

</body>

</html>
