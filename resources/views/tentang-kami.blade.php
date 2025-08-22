@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-gradient-to-br from-pink-300/20 to-purple-300/20 rounded-full blur-3xl -translate-x-48 -translate-y-48"></div>
    <div class="absolute top-20 right-0 w-80 h-80 bg-gradient-to-br from-indigo-300/20 to-blue-300/20 rounded-full blur-3xl translate-x-40 -translate-y-20"></div>
    <div class="absolute bottom-0 left-1/3 w-72 h-72 bg-gradient-to-br from-purple-300/20 to-pink-300/20 rounded-full blur-3xl translate-y-36"></div>

    <!-- Navigation Spacer -->
    <div class="h-20"></div>

    <div class="relative z-10 px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <div class="inline-block p-2 bg-gradient-to-r from-pink-500/10 to-purple-500/10 rounded-2xl mb-6">
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-black bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent px-4 py-2">
                        Tentang Kami
                    </h1>
                </div>
                <p class="text-lg md:text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed font-medium">
                    Selamat datang di <span class="text-pink-600 font-semibold">Ilmaa Collection</span> - tempat dimana fashion bertemu dengan kepercayaan diri ✨
                </p>
            </div>

            <!-- Main Content Grid -->
            <div class="grid lg:grid-cols-2 gap-8 xl:gap-12 mb-16">
                <!-- Story Card -->
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-purple-600 rounded-3xl blur-xl opacity-20 group-hover:opacity-30 transition-opacity duration-500"></div>
                    <div class="relative bg-white/90 backdrop-blur-xl rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 border border-white/50">
                        <div class="flex items-center mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-bold text-slate-800">Cerita Kami</h2>
                        </div>
                        <div class="space-y-4">
                            <p class="text-slate-600 leading-relaxed text-base">
                                <span class="font-semibold text-pink-600">Ilmaa Collection</span> adalah brand fashion lokal yang menghadirkan gaya elegan, feminin, dan trendi untuk perempuan Indonesia. 
                                Kami percaya bahwa setiap wanita berhak tampil percaya diri dengan busana yang tidak hanya cantik, tapi juga nyaman dan berkualitas.
                            </p>
                            <p class="text-slate-600 leading-relaxed text-base">
                                Berdiri sejak <span class="font-semibold text-purple-600">2020</span>, Ilmaa Collection berkomitmen untuk menjadi pilihan utama dalam dunia fashion muslimah maupun kasual modern. 
                                Dengan sentuhan warna-warna lembut seperti pink, ungu, dan indigo, setiap koleksi kami dirancang untuk memancarkan keanggunan dan keunikanmu.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl"></div>
                    <div class="relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 text-white overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl transform translate-x-16 -translate-y-16"></div>
                        <div class="relative">
                            <div class="flex items-center mb-6">
                                <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </div>
                                <h2 class="text-2xl md:text-3xl font-bold">Visi Kami</h2>
                            </div>
                            <p class="leading-relaxed text-white/90 text-lg font-medium">
                                Menjadi brand fashion terdepan yang menginspirasi perempuan Indonesia untuk tampil anggun dan percaya diri di setiap kesempatan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mission Section -->
            <div class="relative mb-16">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-3xl blur-xl"></div>
                <div class="relative bg-white/90 backdrop-blur-xl rounded-3xl p-8 md:p-12 shadow-xl border border-white/50">
                    <div class="flex items-center justify-center mb-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-800">Misi Kami</h2>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach ([
                            ['1', 'pink', 'Menyediakan busana berkualitas tinggi dengan desain yang elegan dan modern untuk setiap kesempatan.'],
                            ['2', 'indigo', 'Mengutamakan kenyamanan dan kepuasan pelanggan dalam setiap produk yang kami luncurkan.'],
                            ['3', 'purple', 'Memberdayakan perempuan Indonesia melalui fashion yang mendukung kepercayaan diri mereka.']
                        ] as [$num, $color, $text])
                            <div class="group relative">
                                <div class="absolute inset-0 bg-{{ $color }}-500/5 rounded-2xl group-hover:bg-{{ $color }}-500/10 transition-colors duration-300"></div>
                                <div class="relative flex flex-col items-center text-center p-6 rounded-2xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="w-12 h-12 bg-gradient-to-br from-{{ $color }}-500 to-{{ $color }}-600 rounded-xl flex items-center justify-center mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <span class="text-white font-bold text-lg">{{ $num }}</span>
                                    </div>
                                    <p class="text-slate-700 leading-relaxed font-medium">
                                        {{ $text }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Why Choose Us & Contact Section -->
            <div class="grid lg:grid-cols-2 gap-8 xl:gap-12">
                <!-- Why Choose Us -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl"></div>
                    <div class="relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 text-white overflow-hidden">
                        <div class="absolute bottom-0 left-0 w-40 h-40 bg-white/10 rounded-full blur-3xl transform -translate-x-20 translate-y-20"></div>
                        <div class="relative">
                            <div class="flex items-center mb-6">
                                <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                </div>
                                <h2 class="text-2xl md:text-3xl font-bold">Mengapa Memilih Kami?</h2>
                            </div>
                            <p class="leading-relaxed text-white/90 font-medium text-base">
                                Kami mengutamakan kualitas, desain yang unik, dan pelayanan terbaik untuk memastikan pengalaman berbelanja yang menyenangkan. 
                                Setiap produk kami dirancang dengan penuh cinta dan perhatian terhadap detail, sehingga kamu bisa tampil menawan di setiap kesempatan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Contact -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-500/10 to-purple-500/10 rounded-3xl blur-xl"></div>
                    <div class="relative bg-white/90 backdrop-blur-xl rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 border border-white/50">
                        <div class="flex items-center mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-bold text-slate-800">Hubungi Kami</h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed mb-6 font-medium">
                            Punya pertanyaan atau ingin berkolaborasi? Jangan ragu untuk menghubungi kami!
                        </p>
                        <div class="space-y-4">
                            <!-- WhatsApp -->
                            <a href="https://wa.me/6285840339180"
                               class="group/contact flex items-center space-x-4 p-4 rounded-2xl bg-gradient-to-r from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center group-hover/contact:scale-110 transition-transform duration-300 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">WhatsApp</p>
                                    <p class="text-green-600 font-semibold">+62 858-4033-9180</p>
                                </div>
                                <div class="ml-auto opacity-0 group-hover/contact:opacity-100 transition-opacity duration-300">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </div>
                            </a>

                            <!-- Email -->
                            <a href="mailto:ilmaacollection@gmail.com"
                               class="group/contact flex items-center space-x-4 p-4 rounded-2xl bg-gradient-to-r from-pink-50 to-pink-100 hover:from-pink-100 hover:to-pink-200 transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                                <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center group-hover/contact:scale-110 transition-transform duration-300 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">Email</p>
                                    <p class="text-pink-600 font-semibold">ilmaacollection@gmail.com</p>
                                </div>
                                <div class="ml-auto opacity-0 group-hover/contact:opacity-100 transition-opacity duration-300">
                                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Spacing -->
    <div class="h-16"></div>
</div>
@endsection