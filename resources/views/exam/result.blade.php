<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 text-center">
                
                <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-1">
                    Hasil: {{ $exam->title }}
                </h2>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-10">
                    Laporan Kelulusan Siswa SMKN 4 Bandung
                </p>

                <div class="inline-block bg-indigo-50 border-2 border-indigo-100 rounded-[40px] px-12 py-8 mb-10">
                    <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">Skor Akhir</p>
                    <h1 class="text-8xl font-black text-indigo-600 tracking-tighter">
                        {{ session('score', 0) }}
                    </h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-2xl mx-auto">
                    <div class="p-6 bg-gray-50 rounded-2xl border-b-4 border-green-500">
                        <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Benar</p>
                        <p class="text-2xl font-black text-gray-900">{{ session('correct', 0) }}</p>
                    </div>
                    <div class="p-6 bg-gray-50 rounded-2xl border-b-4 border-red-500">
                        <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Salah</p>
                        <p class="text-2xl font-black text-gray-900">{{ session('wrong', 0) }}</p>
                    </div>
                    <div class="p-6 bg-gray-50 rounded-2xl border-b-4 border-indigo-500">
                        <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Total Soal</p>
                        <p class="text-2xl font-black text-gray-900">{{ session('total', 0) }}</p>
                    </div>
                </div>

                <div class="mt-12 flex flex-col md:flex-row gap-4 justify-center">
                    <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-gray-900 text-white text-[10px] font-black rounded-2xl uppercase tracking-widest hover:bg-indigo-600 transition-all">
                        Kembali ke Beranda
                    </a>
                    <button onclick="window.print()" class="px-8 py-4 bg-white text-gray-900 border-2 border-gray-100 text-[10px] font-black rounded-2xl uppercase tracking-widest hover:border-indigo-600 transition-all">
                        Cetak Sertifikat
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>