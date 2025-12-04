<header class="bg-linear-to-b from-[#6578DF] to-[#5A6CCE] drop-shadow-[0_8px_20px_rgba(0,0,0,0.25)]">

    <div class="flex justify-between items-center  p-4 text-white px-12">
        <div class="feks flex items-center gap-4">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <div class="w-1 h-8 bg-white"></div>
            <div class="text-[20px] font-bold">Library Information System</div>
        </div>
        <a href="/profil" class="flex items-center gap-4">
            <img src="{{ asset('photo_profil/' . (Auth::user()->foto_profil ?? 'default.jpg')) }}" alt="pp"
                class="w-[50px] h-[50px] object-cover rounded-full">
        </a>
    </div>
</header>