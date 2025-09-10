@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 space-y-8">
    
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-blue-700 mb-3">
            Dinas Pemberdayaan Perempuan & Perlindungan Anak (DP3A)
        </h1>
        <p class="text-gray-600 max-w-3xl mx-auto leading-relaxed">
            Bertujuan mewujudkan kesetaraan gender, melindungi perempuan dan anak, serta meningkatkan kesejahteraan keluarga. 
            Visi utama: <span class="font-semibold text-blue-600">Terwujudnya masyarakat yang menghargai dan melindungi hak perempuan dan anak</span>.
        </p>
    </div>

    <!-- Tujuan Utama -->
    <div class="bg-white shadow-xl rounded-2xl p-6">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4 flex items-center gap-2">
            🎯 Tujuan Utama
        </h2>
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Card 1 -->
            <div class="p-5 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-700 mb-2">Meningkatkan kualitas hidup & pemberdayaan perempuan</h3>
                <p class="text-gray-600 text-sm">Memastikan perempuan memiliki kesempatan & peran yang sama dalam pembangunan.</p>
            </div>
            <!-- Card 2 -->
            <div class="p-5 bg-gradient-to-r from-pink-50 to-pink-100 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-pink-700 mb-2">Melindungi dari kekerasan & diskriminasi</h3>
                <p class="text-gray-600 text-sm">Mencegah & menangani segala bentuk kekerasan, serta memberikan perlindungan memadai.</p>
            </div>
            <!-- Card 3 -->
            <div class="p-5 bg-gradient-to-r from-green-50 to-green-100 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-green-700 mb-2">Meningkatkan kualitas data gender & anak</h3>
                <p class="text-gray-600 text-sm">Menyediakan data akurat untuk kebijakan yang lebih tepat sasaran.</p>
            </div>
            <!-- Card 4 -->
            <div class="p-5 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-yellow-700 mb-2">Meningkatkan kesadaran masyarakat</h3>
                <p class="text-gray-600 text-sm">Mengajak masyarakat peduli & aktif dalam mendukung kesetaraan gender serta perlindungan anak.</p>
            </div>
        </div>
    </div>

    <!-- Visi & Misi -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Visi -->
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <h2 class="text-xl font-bold text-green-600 mb-3">🌟 Visi</h2>
            <p class="text-gray-700 leading-relaxed">
                Terwujudnya kesetaraan dan keadilan gender, pemberdayaan perempuan, perlindungan anak, serta keluarga sejahtera dan berkualitas.
            </p>
        </div>

        <!-- Misi -->
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <h2 class="text-xl font-bold text-purple-600 mb-3">🚀 Misi</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Meningkatkan peran perempuan dalam pembangunan & politik.</li>
                <li>Menghapus segala bentuk kekerasan & diskriminasi.</li>
                <li>Meningkatkan kesejahteraan & perlindungan anak.</li>
                <li>Memperkuat kelembagaan & partisipasi masyarakat.</li>
                <li>Meningkatkan pelayanan & informasi terkait perempuan, anak & keluarga.</li>
            </ul>
        </div>
    </div>

</div>
@endsection
