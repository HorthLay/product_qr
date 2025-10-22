<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <title>Product Details - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .product-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 1rem;
        }

        @media (min-width: 768px) {
            .product-image {
                height: 400px;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- Header -->
    @include('layouts.header')

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center sm:justify-start space-x-4 sm:space-x-8 text-sm sm:text-base">
                <a href="/"
                    class="py-3 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300">ទំព័រដើម</a>
                <a href="/products" class="py-3 font-semibold text-blue-600 border-b-2 border-blue-600">មុខទំនិញ</a>
                @if (Auth::check() && Auth::user()->user_type === 'Admin')
                    <a href="/users"
                        class="py-3 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300">គ្រប់គ្រងអ្នកប្រើ</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        <!-- Back Button -->
        <div class="mb-4 sm:mb-6">
            <a href="{{ url('/products') }}"
                class="inline-flex items-center space-x-2 text-gray-600 hover:text-gray-800 transition text-sm sm:text-base">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="font-semibold">ត្រឡប់ក្រោយ / Back</span>
            </a>
        </div>

        <!-- Product Detail Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden fade-in p-4 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <!-- Left Column - Image -->
                <div>
                    <img src="{{ $products->image ? asset($products->image) : asset('images/default-product.png') }}"
                        alt="{{ $products->name }}"
                        class="product-image mb-4 w-full h-64 sm:h-80 object-cover rounded-lg cursor-pointer"
                        onerror="this.src='https://via.placeholder.com/800x600?text=No+Image'"
                        onclick="openImageModal(this.src)" />

                    <!-- Thumbnail Gallery -->
                    <div class="grid grid-cols-4 gap-2">
                        <img src="{{ $products->image ? asset($products->image) : 'https://via.placeholder.com/200x200?text=No+Image' }}"
                            class="w-full h-16 sm:h-20 object-cover rounded-lg cursor-pointer border-2 border-blue-500"
                            onclick="changeMainImage(this.src)" />
                    </div>

                    <!-- View Image Button -->
                    <div class="mt-4 text-center">
                        <button
                            onclick="openImageModal('{{ $products->image ? asset($products->image) : asset('images/default-product.png') }}')"
                            class="bg-indigo-600 text-white py-2 px-5 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md">
                            មើលរូបភាព
                        </button>
                    </div>
                </div>

                <!-- Right Column - Details -->
                <div class="space-y-5 sm:space-y-6">
                    <div>
                        <h1 class="text-2xl sm:text-4xl font-bold text-gray-800 mb-2 leading-snug">
                            {{ $products->name }}
                        </h1>
                    </div>

                    <div class="border-t border-b border-gray-200 py-4 space-y-3 sm:space-y-4 text-sm sm:text-base">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">លេខកូដ / Barcode:</span>
                            <span class="font-semibold text-gray-800">{{ $products->barcode }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">កាលបរិច្ឆេទ / Date Added:</span>
                            <span class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($products->producted_at)->format('d/m/Y') }}
                            </span>
                        </div>


                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-2 sm:pt-4">
                        <a href="{{ url('view-qr/' . Crypt::encryptString($products->id)) }}"
                            class="w-full sm:flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition text-center shadow-md">
                            មើល QR Code
                        </a>

                        <a href="{{ url('/edit/products/' . Crypt::encryptString($products->id)) }}"
                            class="w-full sm:flex-1 bg-gray-700 text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition text-center shadow-md">
                            កែប្រែ
                        </a>

                        <button onclick="confirmDelete({{ $products->id }}, '{{ $products->name }}')"
                            class="flex-1 bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                            លុប
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal -->
        <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 hidden">
            <div class="relative max-w-3xl w-full p-4">
                <img id="modalImage" src="" alt="Full Image"
                    class="w-full rounded-xl shadow-2xl object-contain max-h-[90vh]">
                <button onclick="closeImageModal()"
                    class="absolute top-4 right-4 bg-white text-gray-800 rounded-full p-2 hover:bg-gray-200 transition">
                    ✕
                </button>
            </div>
        </div>
    </main>


    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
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


        function changeMainImage(src) {
            const mainImage = document.querySelector('.product-image');
            mainImage.src = src.replace('w=200&h=200', 'w=800&h=600');
            document.querySelectorAll('.grid.grid-cols-4 img').forEach(img => {
                img.classList.remove('border-blue-500');
                img.classList.add('border-transparent');
            });
            event.target.classList.add('border-blue-500');
        }

        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }
    </script>

</body>

</html>
