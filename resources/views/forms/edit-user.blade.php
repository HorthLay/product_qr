<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit User - Dashboard</title>
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- Header -->
    @include('layouts.header')

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="{{ url('/') }}"
                    class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    ទំព័រដើម
                </a>
                <a href="{{ url('/products') }}"
                    class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('users') }}" class="flex items-center text-gray-600 hover:text-gray-800 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Users
                </a>
                <h2 class="text-3xl font-bold text-gray-800">Add User / បន្ថែមអ្នកប្រើ</h2>
            </div>

            <div class="bg-white rounded-xl shadow-md p-8">
                <form action="{{ route('users.update', $encryptedId) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name / ឈ្មោះ</label>
                        <input type="text" name="name" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter name" value="{{ old('name', $user->name) }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email / អ៊ីមែល</label>
                        <input type="email" name="email" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="user@example.com" value="{{ old('email', $user->email) }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password / លេខសម្ងាត់</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter new password (leave blank to keep current)">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password /
                            បញ្ជាក់លេខសម្ងាត់</label>
                        <input type="password" name="password_confirmation"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Confirm new password">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role / តួនាទី</label>
                        <select name="user_type" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="Admin"
                                {{ old('user_type', $user->user_type) == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="User" {{ old('user_type', $user->user_type) == 'User' ? 'selected' : '' }}>
                                User</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Profile Image / រូបភាព</label>

                        <input type="file" name="profile_image" accept="image/*" id="profile_image"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer mb-3" />

                        <div class="w-32 h-32 relative">
                            <img id="previewImg" src="{{ $user->profile_image ? asset($user->profile_image) : '' }}"
                                class="{{ $user->profile_image ? '' : 'hidden' }} w-full h-full object-cover rounded-lg border-2 border-gray-200">
                            <div id="placeholder"
                                class="{{ $user->profile_image ? 'hidden' : 'w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300' }}">
                                Preview
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status / ស្ថានភាព</label>
                        <select name="active" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="1" {{ old('active', $user->active) == 1 ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('active', $user->active) == 0 ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Update User
                        </button>
                        <a href="{{ route('users') }}"
                            class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </main>


    <script>
        const profileInput = document.getElementById('profile_image');
        const previewImg = document.getElementById('previewImg');
        const placeholder = document.getElementById('placeholder');

        profileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
