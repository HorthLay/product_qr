<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Users - Dashboard</title>
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }

        .fade-in {
            animation: fadeIn 0.25s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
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
            <div class="flex flex-wrap space-x-4 sm:space-x-8">
                <a href="{{ url('/') }}"
                    class="py-3 text-sm sm:text-base font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    ទំព័រដើម
                </a>
                <a href="{{ url('/products') }}"
                    class="py-3 text-sm sm:text-base font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    មុខទំនិញ
                </a>
                @if (Auth::check() && Auth::user()->user_type === 'Admin')
                    <a href="{{ url('/users') }}"
                        class="py-3 text-sm sm:text-base font-semibold text-blue-600 border-b-2 border-blue-600">
                        គ្រប់គ្រងអ្នកប្រើ
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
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
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1">គ្រប់គ្រងអ្នកប្រើ</h2>
                <p class="text-gray-600 text-sm sm:text-base">គ្រប់គ្រងអ្នកប្រើ និងសិទ្ធិ</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
                <!-- Search Input -->
                <form method="GET" action="{{ route('search.users') }}" class="relative flex-1 sm:flex-none">
                    <input type="text" name="query" value="{{ $query ?? '' }}" id="searchUser"
                        placeholder="ស្វែងរកអ្នកប្រើ..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-full sm:w-64 text-sm sm:text-base" />
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </form>


                <!-- Add Button -->
                <a href="{{ url('/user-form') }}"
                    class="flex items-center justify-center space-x-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 sm:px-6 sm:py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg text-sm sm:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>បន្ថែមអ្នកប្រើ</span>
                </a>
            </div>
        </div>

        <!-- User Table -->
        <div class="bg-white rounded-xl shadow-md overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs sm:text-sm">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">ល.រ</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">ឈ្មោះអ្នកប្រើ</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">រូបភាព</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">អ៊ីមែល</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">តួនាទី</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">ស្ថានភាព</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-semibold text-gray-700">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs sm:text-sm">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-800 user-name">{{ $user->name }}</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full overflow-hidden border">
                                    <img src="{{ $user->profile_image ?? 'images/default-avatar.png' }}"
                                        class="w-full h-full object-cover" alt="User">
                                </div>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-600 truncate max-w-[120px] sm:max-w-none">
                                {{ $user->email }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                @if ($user->user_type === 'Admin')
                                    <span
                                        class="px-2 py-1 rounded-full text-[10px] sm:text-xs font-semibold bg-blue-100 text-blue-700">
                                        {{ $user->user_type }}
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-1 rounded-full text-[10px] sm:text-xs font-semibold bg-purple-100 text-purple-700">
                                        {{ $user->user_type }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                @if ($user->active == '0')
                                    <span
                                        class="px-2 py-1 rounded-full text-[10px] sm:text-xs font-semibold bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-1 rounded-full text-[10px] sm:text-xs font-semibold bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('users.edit', Crypt::encryptString($user->id)) }}"
                                        class="px-2 sm:px-3 py-1 bg-blue-50 text-blue-600 rounded font-medium hover:bg-blue-100 transition text-[10px] sm:text-sm">
                                        Edit
                                    </a>
                                    <button
                                        class="deleteBtn px-2 sm:px-3 py-1 bg-red-50 text-red-600 rounded font-medium hover:bg-red-100 transition text-[10px] sm:text-sm"
                                        data-user-id="{{ encrypt($user->id) }}">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 sm:px-6 py-6 text-center text-gray-500">
                                មិនមានអ្នកប្រើដែលត្រូវនឹងស្វែងរក "{{ $query }}" ទេ។
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-8 flex justify-center">
                {{ $users->links('vendor.pagination.tailwind') }}
            </div>
        </div>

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
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 text-center mb-2">លុបអ្នកប្រើ</h3>
                    <p class="text-gray-600 text-center mb-6 text-sm" id="deleteMessage"></p>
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
    </main>

    <script>
        const deleteButtons = document.querySelectorAll(".deleteBtn");
        const modal = document.getElementById("deleteModal");
        const deleteMessage = document.getElementById("deleteMessage");
        const cancelBtn = document.getElementById("cancelDeleteBtn");
        const confirmBtn = document.getElementById("confirmDeleteBtn");
        let targetRow = null;
        let targetUserId = null;

        deleteButtons.forEach(btn => {
            btn.addEventListener("click", (e) => {
                const row = e.target.closest("tr");
                const userName = row.querySelector(".user-name").textContent.trim();
                targetRow = row;
                targetUserId = btn.dataset.userId;
                deleteMessage.textContent = `តើអ្នកប្រាកដជាចង់លុប "${userName}" មែនទេ?`;
                modal.classList.remove("hidden");
            });
        });

        cancelBtn.addEventListener("click", () => {
            modal.classList.add("hidden");
            targetRow = null;
            targetUserId = null;
        });

        confirmBtn.addEventListener("click", async () => {
            if (targetUserId) {
                try {
                    const response = await fetch(`/users/delete/${targetUserId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        }
                    });

                    if (response.ok) {
                        // Option 1: Remove the row from table (existing behavior)
                        targetRow.remove();

                        // Option 2: OR redirect back to users page
                        window.location.href = "/users"; // redirect to users page

                        // Optionally, you can also show a toast message after redirect
                    } else {
                        alert('មានបញ្ហាក្នុងការលុបអ្នកប្រើ។');
                    }
                } catch (error) {
                    console.error(error);
                    alert('មានកំហុសក្នុងការទំនាក់ទំនងទៅម៉ាស៊ីនមេ។');
                } finally {
                    modal.classList.add("hidden");
                    targetRow = null;
                    targetUserId = null;
                }
            }
        });


        modal.addEventListener("click", (e) => {
            if (e.target === modal) modal.classList.add("hidden");
        });
    </script>
</body>

</html>
