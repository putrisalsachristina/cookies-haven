@extends('layouts.app')


@section('content')
<!-- Arrow Back Button -->
<div class="max-w-6xl mx-auto px-6 lg:px-8 pt-8">
    <div class="flex items-center gap-4 mb-4">
        <a href="javascript:history.back()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-coffee-brown/30 bg-golden-cream/20 text-coffee-brown transition hover:bg-golden-cream/30" title="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                <path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
        </a>
        <span class="text-xl font-bold text-dark-cocoa tracking-wide select-none">About Us</span>
    </div>
</div>

<section class="relative pt-8 pb-24 bg-cream-soft/95">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1fr_0.9fr] items-start">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Sejarah Cookies Shop</p>
                <h2 class="text-4xl font-bold text-dark-cocoa leading-tight">Dari dapur kecil ke haven cookies modern</h2>
                <p class="text-lg leading-8 text-coffee-brown/80">Dari ide sederhana hingga menjadi tempat favorit para cookies lovers, Cookies Haven dibangun atas kecintaan pada rasa manis, suasana hangat, dan momen kecil yang berharga. Kami percaya bahwa setiap cookies bukan hanya sekadar camilan, tetapi juga bagian dari cerita dan kebahagiaan yang bisa dibagikan bersama.</p>
                <p class="text-lg leading-8 text-coffee-brown/80">Dengan konsep modern dan cozy, Cookies Haven hadir untuk menghadirkan pengalaman menikmati cookies yang terasa spesial di setiap gigitan. Kami mengutamakan kualitas, tampilan yang menarik, serta sentuhan hangat yang membuat setiap produk terasa lebih berkesan.</p>
                <!-- Boxes moved below the image for a full-width horizontal layout on large screens -->
            </div>
           <div class="relative flex justify-center">
                <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-br from-golden-cream/30 to-coffee-brown/20 blur-2xl"></div>
                <img src="{{ asset('image/pict.png') }}" alt="Cookie Shop Story" class="relative rounded-[2.5rem] shadow-2xl shadow-dark-cocoa/20 border-4 border-white w-full max-w-md object-cover" />
            </div>
        </div>

        <div class="mt-8 grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <div class="accent-panel">
                <p class="font-bold text-dark-cocoa">Resep Autentik</p>
                <p class="mt-2 text-sm text-coffee-brown/80">Setiap cookies dibuat dengan perpaduan bahan berkualitas dan rasa yang dirancang untuk menghadirkan pengalaman manis yang sulit dilupakan.</p>
            </div>
            <div class="accent-panel">
                <p class="font-bold text-dark-cocoa">Sentuhan Handmade</p>
                <p class="mt-2 text-sm text-coffee-brown/80">Dibuat dengan perhatian pada setiap detail untuk menjaga tekstur, tampilan, dan kualitas tetap konsisten.</p>
            </div>
            <div class="accent-panel">
                <p class="font-bold text-dark-cocoa">Kehangatan</p>
                <p class="mt-2 text-sm text-coffee-brown/80">Menciptakan pengalaman yang nyaman dan menyenangkan dalam setiap momen.</p>
            </div>
            <div class="accent-panel">
                <p class="font-bold text-dark-cocoa">Kualitas</p>
                <p class="mt-2 text-sm text-coffee-brown/80">Menghadirkan cookies dengan perhatian pada rasa, tampilan, dan detail terbaik.</p>
            </div>
        </div>
    </div>
</section>

<section class="relative py-24 bg-cream-soft/95">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1fr_0.9fr] items-start">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Our Journey</p>
                <h2 class="text-4xl font-bold text-dark-cocoa leading-tight">Dari dapur kecil ke haven cookies modern</h2>
                <p class="text-lg leading-8 text-coffee-brown/80">Berawal dari impian sederhana untuk menciptakan cookies yang layak dinikmati di setiap momen, Cookies Haven tumbuh menjadi brand dengan konsep modern, aesthetic, dan penuh kehangatan. Kami ingin menghadirkan produk yang tidak hanya enak, tetapi juga memberikan kesan manis sejak pertama kali dilihat hingga dinikmati.</p>
                <p class="text-lg leading-8 text-coffee-brown/80">Dari inspirasi resep klasik hingga tampilan yang elegan, setiap detail di Cookies Haven dibuat dengan perhatian dan kreativitas. Kami percaya bahwa kualitas terbaik datang dari proses yang dilakukan dengan hati, sehingga setiap produk dapat menghadirkan pengalaman yang lebih personal dan berkesan.</p>
                <p class="text-lg leading-8 text-coffee-brown/80">Seiring berkembangnya perjalanan kami, Cookies Haven terus menghadirkan berbagai pilihan cookies dengan kualitas yang dijaga baik dari rasa maupun tampilannya. Semua dilakukan agar setiap pelanggan dapat menemukan kebahagiaan kecil dalam setiap gigitan.</p>
                <!-- Button 'Lihat Visi Kami' dihapus sesuai permintaan -->
            </div>
            <div class="rounded-[2rem] border border-golden-cream/40 bg-white p-8 shadow-lg">
                <div class="space-y-6">
                    <div>
                        <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-semibold">Tahun Berawal</p>
                        <p class="mt-3 text-lg text-coffee-brown/80">Cookies Haven dimulai dari ide sederhana untuk menghadirkan brand cookies dengan nuansa hangat, modern, dan mudah diingat.</p>
                    </div>
                    <div>
                        <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-semibold">Pendekatan</p>
                        <p class="mt-3 text-lg text-coffee-brown/80">Kualitas produk, tampilan yang aesthetic, serta perhatian pada detail menjadi fokus utama dalam setiap hal yang kami hadirkan.</p>
                    </div>
                    <div>
                        <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-semibold">Tujuan</p>
                        <p class="mt-3 text-lg text-coffee-brown/80">Menjadi cookies haven bagi semua orang yang mencari rasa manis dengan sentuhan hangat dan pengalaman yang menyenangkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- <section id="vision" class="relative py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2 items-start">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Visi & Misi</p>
                <h2 class="text-4xl font-bold text-dark-cocoa leading-tight">Menjadi Cookies Haven Premium</h2>
                <ul class="list-disc pl-6 text-lg text-coffee-brown/80 space-y-2">
                    <li><span class="font-semibold text-dark-cocoa">Visi:</span> Menjadi cookies haven bagi semua orang yang mencari rasa premium dengan sentuhan hangat.</li>
                    <li><span class="font-semibold text-dark-cocoa">Misi:</span>
                        <ul class="list-decimal pl-6 mt-2 space-y-1">
                            <li>Menghadirkan cookies berkualitas dengan bahan terbaik dan proses handmade.</li>
                            <li>Menciptakan pengalaman belanja yang hangat dan personal.</li>
                            <li>Menjadi komunitas bagi pencinta cookies untuk berbagi cerita dan inspirasi.</li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="grid gap-6">
                <div class="rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-8 shadow-sm">
                    <p class="font-semibold text-dark-cocoa">Kehangatan</p>
                    <p class="text-sm text-coffee-brown/80">Menciptakan pengalaman yang nyaman dan menyenangkan dalam setiap momen.</p>
                </div>
                <div class="rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-8 shadow-sm">
                    <p class="font-semibold text-dark-cocoa">Kualitas</p>
                    <p class="text-sm text-coffee-brown/80">Menghadirkan cookies dengan perhatian pada rasa, tampilan, dan detail terbaik.</p>
                </div>
                <div class="rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-8 shadow-sm">
                    <p class="font-semibold text-dark-cocoa">Kreativitas</p>
                    <p class="text-sm text-coffee-brown/80">Mengembangkan konsep dan produk yang modern, aesthetic, dan mudah diingat.</p>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- End optional vision section --}}
@endsection
