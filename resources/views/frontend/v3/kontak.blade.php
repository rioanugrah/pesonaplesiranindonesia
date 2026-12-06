@extends('layouts.frontend.v3.app')
@section('title')
Kontak Kami
@endsection
@section('description')
    Pesona Plesiran Indonesia adalah Platform Digital Marketing milenial yang menyediakan kemudahan dalam mendapat informasi
    dan pemesanan Akomodasi, Destinasi, Restoran, Transportasi, Travel dan MICE se-Indonesia.
@endsection
@section('keywords')
    tour, trip, travel, agency, life, vacation, climbing, wisata, pesona, plesiran, indonesia, pesona plesiran indonesia,
    pesona indonesia
@endsection
@section('canonical')
    {{ route('frontend.kontak') }}
@endsection
@section('url')
    {{ route('frontend.kontak') }}
@endsection
@section('content')
    <section class="relative overflow-hidden bg-slate-900 py-16 sm:py-24">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80"
                 onerror="this.src='https://placehold.co/1920x650/064e3b/ffffff?text=Hubungi+Pesona+Plesiran+Indonesia'"
                 alt="Hubungi Kami Pesona Plesiran Indonesia"
                 class="w-full h-full object-cover object-center opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-900/95 via-slate-900/85 to-slate-900/60"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-brand-200 mb-4">
                <a href="#" class="hover:text-white transition">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-brand-400"></i>
                <span class="font-semibold text-accent-400">Kontak Kami</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-brand-100 text-xs font-semibold mb-4">
                    <i data-lucide="headphones" class="w-3.5 h-3.5 text-accent-400"></i>
                    Layanan Pelanggan 24/7 • Respon Cepat
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-white leading-tight">
                    Hubungi <span class="text-accent-500">Pesona Plesiran</span>
                </h1>
                <p class="text-slate-200 text-sm sm:text-lg leading-relaxed mt-3">
                    Ada pertanyaan seputar paket Open Trip, Private Trip, Study Tour, atau kerja sama mitra MICE? Tim kami siap membantu merencanakan perjalanan terbaik Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section id="info-kontak" class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 mb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Card 1: Alamat Kantor -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg shadow-slate-900/5 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-4">
                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading font-bold text-base text-slate-900">Alamat Kantor</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Jl. Raya Tlogowaru No.3, Kedungkandang, Kota Malang, Jawa Timur
                </p>
                <a href="https://maps.google.com/?q=Jl.+Raya+Tlogowaru+No.3,+Malang" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline mt-3">
                    <span>Buka Google Maps</span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Card 2: WhatsApp Office -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg shadow-slate-900/5 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <i data-lucide="phone-call" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading font-bold text-base text-slate-900">WhatsApp Office</h2>
                <div class="mt-2 space-y-1 text-xs sm:text-sm">
                    <a href="https://wa.me/6285867224494" target="_blank" class="block font-semibold text-slate-700 hover:text-brand-600">0858-6722-4494 (Admin 1)</a>
                    <a href="https://wa.me/628551333072" target="_blank" class="block font-semibold text-slate-700 hover:text-brand-600">0855-1333-072 (Admin 2)</a>
                </div>
                <button onclick="copyText('0858-6722-4494')" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline mt-3">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Salin Nomor</span>
                </button>
            </div>

            <!-- Card 3: Email Resmi -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg shadow-slate-900/5 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                    <i data-lucide="mail" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading font-bold text-base text-slate-900">Email & Kemitraan</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 break-all">
                    marketing@plesiranindonesia.com
                </p>
                <a href="mailto:marketing@plesiranindonesia.com" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline mt-3">
                    <span>Kirim Email Sekarang</span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Card 4: Jam Operasional -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg shadow-slate-900/5 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center mb-4">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading font-bold text-base text-slate-900">Jam Operasional</h2>
                <div class="mt-2 space-y-1 text-xs sm:text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-800">Kantor:</span> Senin – Sabtu (08.00 – 17.00 WIB)</p>
                    <p><span class="font-semibold text-brand-600">Reservasi WA:</span> Aktif 24 Jam</p>
                </div>
            </div>
        </div>
    </section>

    <section id="kirim-pesan" class="pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

            <!-- Left Column: Interactive Inquiry Form (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-sm">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Formulir Pesan</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 mt-3">Kirim Pertanyaan Anda</h2>
                <p class="text-sm text-slate-500 mt-1.5">
                    Isi formulir di bawah ini untuk terhubung langsung dengan tim reservasi atau divisi pemasaran kami.
                </p>

                <form onsubmit="handleContactSubmit(event)" class="mt-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                            <input type="text" id="contact-name" required placeholder="Nama Anda" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp *</label>
                            <input type="tel" id="contact-phone" required placeholder="0812-xxxx-xxxx" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                            <input type="email" id="contact-email" placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Topik Layanan *</label>
                            <select id="contact-topic" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                                <option value="Informasi Open Trip">Informasi Open Trip (Bromo / Ijen)</option>
                                <option value="Reservasi Private Trip">Reservasi Private Trip</option>
                                <option value="Custom Trip / Gathering">Custom Trip / Study Tour / MICE</option>
                                <option value="Kemitraan & Digital Marketing">Kemitraan Akomodasi / Restoran</option>
                                <option value="Lainnya">Pertanyaan Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Detail Pesan / Rencana Perjalanan *</label>
                        <textarea id="contact-message" rows="4" required placeholder="Tuliskan rencana tanggal keberangkatan, jumlah peserta, atau pertanyaan Anda..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 py-3.5 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Langsung via WhatsApp</span>
                        </button>
                        <button type="button" onclick="sendViaEmail()" class="py-3.5 px-5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm transition flex items-center justify-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4 text-brand-600"></i>
                            <span>Kirim via Email</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Map & Social Channels (5 cols) -->
            <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                <!-- Interactive Map Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm flex-1 flex flex-col">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="font-heading font-bold text-base text-slate-900">Lokasi Kantor Malang</h3>
                            <p class="text-xs text-slate-500">Jl. Raya Tlogowaru No.3, Kedungkandang</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-[11px] font-bold">Jawa Timur</span>
                    </div>
                    <div class="relative flex-1 min-h-[260px] bg-slate-100">
                        <iframe
                            title="Lokasi Kantor Pesona Plesiran Indonesia"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=112.6400%2C-8.0250%2C112.6750%2C-7.9950&layer=mapnik&marker=-8.0100%2C112.6575"
                            class="w-full h-full border-0 min-h-[260px]"
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <!-- Social Media Connect Box -->
                <div class="bg-brand-900 text-white rounded-3xl p-6 shadow-xl">
                    <h3 class="font-heading font-bold text-base">Ikuti Sosial Media Kami</h3>
                    <p class="text-xs text-brand-100 mt-1">
                        Dapatkan info jadwal Open Trip terbaru, promo diskon, dan dokumentasi perjalanan setiap minggunya.
                    </p>
                    <div class="grid grid-cols-3 gap-3 mt-4">
                        <a href="#" class="py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold flex items-center justify-center gap-2 transition">
                            <i data-lucide="instagram" class="w-4 h-4 text-accent-400"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="#" class="py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold flex items-center justify-center gap-2 transition">
                            <i data-lucide="facebook" class="w-4 h-4 text-accent-400"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold flex items-center justify-center gap-2 transition">
                            <i data-lucide="youtube" class="w-4 h-4 text-accent-400"></i>
                            <span>YouTube</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="py-16 bg-white border-t border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Bantuan</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 mt-3">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-3" id="faq-list">
                <!-- FAQ 1 -->
                <div class="border border-slate-200/80 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(0)" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 bg-slate-50/70 hover:bg-slate-50 transition">
                        <span class="font-heading font-bold text-sm sm:text-base text-slate-900">Bagaimana cara melakukan pemesanan paket wisata?</span>
                        <i data-lucide="chevron-down" id="faq-icon-0" class="w-5 h-5 text-brand-600 transition-transform duration-200"></i>
                    </button>
                    <div id="faq-content-0" class="px-6 py-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                        Anda dapat memilih paket wisata yang diinginkan lalu klik tombol Booking atau menghubungi WhatsApp Admin kami di <strong>0858-6722-4494</strong>. Pemesanan dikonfirmasi setelah melakukan pembayaran DP minimal 50%.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border border-slate-200/80 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(1)" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 bg-slate-50/70 hover:bg-slate-50 transition">
                        <span class="font-heading font-bold text-sm sm:text-base text-slate-900">Di mana saja lokasi Meeting Point untuk keberangkatan Malang?</span>
                        <i data-lucide="chevron-down" id="faq-icon-1" class="w-5 h-5 text-brand-600 transition-transform duration-200"></i>
                    </button>
                    <div id="faq-content-1" class="hidden px-6 py-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                        Kami melayani penjemputan gratis di seluruh area Kota Malang, termasuk Stasiun Malang Kota Baru, Terminal Arjosari, serta Hotel/Homestay tempat Anda menginap di pusat Kota Malang.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border border-slate-200/80 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(2)" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 bg-slate-50/70 hover:bg-slate-50 transition">
                        <span class="font-heading font-bold text-sm sm:text-base text-slate-900">Apakah bisa memesan paket wisata khusus rombongan kantor atau keluarga?</span>
                        <i data-lucide="chevron-down" id="faq-icon-2" class="w-5 h-5 text-brand-600 transition-transform duration-200"></i>
                    </button>
                    <div id="faq-content-2" class="hidden px-6 py-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                        Tentu saja! Kami menyediakan layanan <strong>Private Trip, Family Gathering, Study Tour, dan MICE</strong> yang jadwal, destinasi, serta fasilitasnya dapat disesuaikan penuh dengan kebutuhan rombongan Anda.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        // Kirim Pesan via WhatsApp
        function handleContactSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('contact-name').value;
            const phone = document.getElementById('contact-phone').value;
            const email = document.getElementById('contact-email').value || '-';
            const topic = document.getElementById('contact-topic').value;
            const message = document.getElementById('contact-message').value;

            const waText = `Halo Pesona Plesiran Indonesia,%0A%0ASaya ingin menghubungi tim Anda:%0A• *Nama:* ${name}%0A• *No. WA:* ${phone}%0A• *Email:* ${email}%0A• *Topik:* ${topic}%0A• *Pesan:* ${message}%0A%0ATerima kasih!`;

            window.open(`https://wa.me/6285867224494?text=${waText}`, '_blank');
        }

        // Kirim Pesan via Email
        function sendViaEmail() {
            const name = document.getElementById('contact-name').value || 'Calon Pelanggan';
            const topic = document.getElementById('contact-topic').value;
            const message = document.getElementById('contact-message').value || 'Halo, saya ingin bertanya seputar paket wisata.';

            const subject = encodeURIComponent(`[Website Inquiry] ${topic} - ${name}`);
            const body = encodeURIComponent(`Halo Tim Pesona Plesiran Indonesia,\n\nNama: ${name}\nTopik: ${topic}\n\nPesan:\n${message}`);
            window.location.href = `mailto:marketing@plesiranindonesia.com?subject=${subject}&body=${body}`;
        }

        // FAQ Accordion Toggle
        function toggleFaq(index) {
            const content = document.getElementById(`faq-content-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        // Copy Text Helper
        function copyText(text) {
            const dummy = document.createElement('input');
            dummy.value = text;
            document.body.appendChild(dummy);
            dummy.select();
            document.execCommand('copy');
            document.body.removeChild(dummy);
            showToast(`Nomor ${text} berhasil disalin!`);
        }

        function openAuthModal() {
            document.getElementById('auth-modal').classList.remove('hidden');
        }

        function closeAuthModal() {
            document.getElementById('auth-modal').classList.add('hidden');
        }

        function handleAuthSubmit(e) {
            e.preventDefault();
            closeAuthModal();
            showToast('Login berhasil! Selamat datang di Pesona Plesiran Indonesia.');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
@endsection