<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[#F3F3F3]">

    <section class="flex items-center justify-center min-h-screen px-6 py-12">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8">

            <h1 class="text-3xl font-semibold text-center text-[#6477DB]">Buat Akun</h1>
            <p class="text-center text-gray-500 mt-2">Masukkan data Anda untuk melanjutkan</p>

            <form class="mt-8 space-y-4" action="/register" method="POST">
                @csrf

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Nama</label>
                    <input type="text" name="name"
                        class="w-full p-3 border rounded-xl text-sm focus:border-[#6477DB] focus:ring-[#6477DB]"
                        placeholder="Masukkan nama Anda" required />
                </div>

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Email</label>
                    <input type="email" name="email"
                        class="w-full p-3 border rounded-xl text-sm focus:border-[#6477DB] focus:ring-[#6477DB]"
                        placeholder="email@domain.com" required />
                </div>

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Password</label>
                    <input type="password" name="password"
                        class="w-full p-3 border rounded-xl text-sm focus:border-[#6477DB] focus:ring-[#6477DB]"
                        placeholder="••••••••" required />
                </div>

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                    <input type="password" name="confirm-password"
                        class="w-full p-3 border rounded-xl text-sm focus:border-[#6477DB] focus:ring-[#6477DB]"
                        placeholder="••••••••" required />
                </div>

                <button type="submit"
                    class="w-full py-3 mt-2 text-white bg-[#6477DB] font-medium rounded-xl hover:bg-[#5062bb] transition">
                    Buat Akun
                </button>

                <p class="text-sm text-center text-gray-600 mt-4">
                    Sudah punya akun?
                    <a href="/login" class="text-[#6477DB] font-semibold hover:underline">Login</a>
                </p>
            </form>
        </div>
    </section>

</body>

</html>