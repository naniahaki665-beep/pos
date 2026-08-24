<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            👤 Profil Administrator
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <!-- CARD PROFIL -->
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-2xl shadow-xl p-8 text-white mb-8">

                <div class="flex items-center">

                    <!-- Avatar -->
                    <div class="w-24 h-24 rounded-full bg-white text-blue-700 flex items-center justify-center text-4xl font-bold shadow-lg">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                    <!-- Info -->
                    <div class="ml-6">

                        <h2 class="text-3xl font-bold">
                            {{ Auth::user()->name }}
                        </h2>

                        <p class="mt-2">
                            📧 {{ Auth::user()->email }}
                        </p>

                        <p class="mt-1">
                            🛡️ Role :
                            <span class="font-bold uppercase">
                                {{ Auth::user()->role->name }}
                            </span>
                        </p>

                        <p class="mt-1 text-green-300 font-semibold">
                            🟢 Online
                        </p>

                        <p class="mt-1 text-blue-100">
                            📅 Bergabung :
                            {{ Auth::user()->created_at->format('d F Y') }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- INFORMASI AKUN -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    📝 Informasi Akun
                </h3>

                @include('profile.partials.update-profile-information-form')

            </div>

            <!-- PASSWORD -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    🔒 Ubah Password
                </h3>

                @include('profile.partials.update-password-form')

            </div>

            <!-- HAPUS AKUN -->
            <div class="bg-white rounded-2xl shadow-lg p-6">

                <h3 class="text-xl font-bold text-red-600 mb-5">
                    ⚠️ Hapus Akun
                </h3>

                @include('profile.partials.delete-user-form')

            </div>

        </div>
    </div>
</x-app-layout>