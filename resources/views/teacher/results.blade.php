<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 uppercase tracking-tighter">
            Rekap Nilai Siswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mata Ujian</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Benar/Salah</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Skor Akhir</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($results as $result)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <span class="font-bold text-gray-800">{{ $result->user->name }}</span>
                            </td>
                            <td class="px-8 py-6 text-sm font-medium text-gray-500 uppercase tracking-tighter">
                                {{ $result->exam->title }}
                            </td>
                            <td class="px-8 py-6 text-center text-sm font-bold">
                                <span class="text-green-600">{{ $result->correct_answers }}</span> / 
                                <span class="text-red-600">{{ $result->wrong_answers }}</span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <div class="inline-block px-4 py-2 rounded-2xl {{ $result->score >= 75 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }} font-black text-lg">
                                    {{ $result->score }}
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right text-xs text-gray-400 font-medium">
                                {{ $result->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-10 text-center text-gray-400 italic">Belum ada data nilai masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>