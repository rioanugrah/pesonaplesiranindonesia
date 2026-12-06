<!-- Footer -->
<footer id="kontak" class="bg-slate-950 text-slate-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            <!-- Brand Info -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="font-heading font-extrabold text-lg text-white">Pesona Plesiran Indonesia</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Mitra perjalanan wisata terpercaya di Indonesia. Menghadirkan pengalaman liburan modern, aman, dan
                    inspiratif ke destinasi terbaik Nusantara.
                </p>
                <div class="flex items-center space-x-3 pt-2">
                    <a href="#"
                        class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i
                            data-lucide="instagram" class="w-4 h-4"></i></a>
                    <a href="#"
                        class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i
                            data-lucide="facebook" class="w-4 h-4"></i></a>
                    <a href="#"
                        class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i
                            data-lucide="youtube" class="w-4 h-4"></i></a>
                </div>
            </div>

            <!-- Kontak Kami -->
            <div class="space-y-4">
                <h3 class="font-heading font-bold text-white text-base">Kontak Kami</h3>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                        <span>Office: Jl. Raya Tlogowaru No.3, Kedungkandang, Kota Malang</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                        <div>
                            <p>Whatsapp Office:</p>
                            <a href="https://wa.me/6285867224494"
                                class="text-white hover:text-brand-400 block">0858-6722-4494</a>
                            <a href="https://wa.me/628551333072"
                                class="text-white hover:text-brand-400 block">0855-1333-072</a>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-4 h-4 text-brand-500 shrink-0"></i>
                        <a href="mailto:marketing@plesiranindonesia.com"
                            class="hover:text-white">marketing@plesiranindonesia.com</a>
                    </li>
                </ul>
            </div>

            <!-- Perusahaan -->
            <div class="space-y-4">
                <h3 class="font-heading font-bold text-white text-base">Perusahaan</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('frontend.index') }}" class="hover:text-brand-400 transition">Beranda</a></li>
                    <li><a href="{{ route('frontend.tentangKami') }}" class="hover:text-brand-400 transition">Tentang Kami</a></li>
                    <li><a href="{{ route('frontend.kontak') }}" class="hover:text-brand-400 transition">Hubungi Kami</a></li>
                    <li><a href="#" onclick="showToast('Halaman Kebijakan Privasi Pesona Plesiran Indonesia')"
                            class="hover:text-brand-400 transition">Kebijakan Privasi</a></li>
                </ul>
            </div>

        </div>

        <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
            <p>Copyright © 2026 Pesona Plesiran Indonesia. Powered By IT.</p>
        </div>
    </div>
</footer>
