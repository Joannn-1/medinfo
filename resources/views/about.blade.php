@extends('layouts.app')

@section('title', 'Tentang Kami - MedInfo')

@section('content')
<div class="gradient-header pt-4 pb-4 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-2" style="color: #000000eb;">Tentang Kami</h1>
        </div>
    </div>  
</div>

<div class="pt-4 pb-4 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Tim Pengembangan Web</h2>
            <div class="h-1.5 w-24 gradient-blue mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 justify-items-center">
            
            <div onclick="openModal('Aisma Haidy Putri Berry', 'Web Developer')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/ais.jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

            <div onclick="openModal('Nayla Rabia Gustari.', 'Frontend Developer & UI/UX Designer')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/nay.jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

            <div onclick="openModal('Muhammad Abdul Azis', 'Staff Admin')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/bedul.jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

            <div onclick="openModal('Muhammad Dzikri Sagara', 'Frontend & Backend Developer')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/Dzikri.jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

            <div onclick="openModal('Jopan Maurizt Latue', 'Super Admin & About Us')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/Jo.Jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

            <div onclick="openModal('Muhammad Alamsyah', 'Super Admin')" 
                 class="w-full max-w-[320px] bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group ring-1 ring-gray-100 cursor-pointer select-none relative">
                <div class="h-80 overflow-hidden relative">
                    <img src="/images/profiles/Alam.jpeg" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-0 left-0 right-0 bg-black/60 backdrop-blur-sm py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-center items-center">
                        <span class="text-white font-semibold text-sm">Lihat Detail →</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection