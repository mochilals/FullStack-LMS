<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="font-black text-3xl text-gray-800 leading-tight uppercase tracking-tighter">
                    {{ __('Jadwal Ujian Mendatang') }}
                </h2>
                <p class="text-sm text-gray-500 font-bold uppercase tracking-widest mt-1">
                    SMKN 4 Bandung • Tahun Ajaran 2025/2026
                </p>
            </div>
            <div class="text-right hidden md:block">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Navigation</span>
                <p class="text-indigo-600 font-black text-xs uppercase italic">Dashboard / Jadwal</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 bg-indigo-600 rounded-2xl p-6 shadow-lg shadow-indigo-100 flex items-center gap-4 border-b-4 border-indigo-800">
                <div class="bg-indigo-500 p-3 rounded-xl shadow-inner">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-white font-bold text-sm leading-relaxed">
                    Siswa diharapkan sudah berada di dalam ruang ujian atau bersiap di sistem 15 menit sebelum waktu dimulai. 
                    <span class="block text-indigo-200 text-xs font-medium uppercase tracking-wider mt-1 italic">*Pastikan koneksi internet stabil.</span>
                </p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="bg-amber-100 p-3 rounded-2xl border border-amber-200 shadow-sm">
                            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Agenda Pelaksanaan Ujian</h3>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-0.5">Daftar mata pelajaran yang akan diujikan minggu ini</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-gray-100">
                                    <th class="px-6 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Mata Pelajaran</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Tanggal Pelaksanaan</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Waktu / Durasi</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $upcomingExams = [
                                        ['mapel' => 'Ujian Matematika Dasar', 'tgl' => 'Senin, 13 April 2026', 'jam' => '07:30 - 09:30', 'status' => 'Segera'],
                                        ['mapel' => 'Ujian Bahasa Indonesia', 'tgl' => 'Selasa, 14 April 2026', 'jam' => '08:00 - 10:00', 'status' => 'Segera'],
                                        ['mapel' => 'Ujian Produktif RPL', 'tgl' => 'Rabu, 15 April 2026', 'jam' => '07:30 - 11:30', 'status' => 'Persiapan'],
                                        ['mapel' => 'Ujian Bahasa Inggris', 'tgl' => 'Kamis, 16 April 2026', 'jam' => '10:00 - 12:00', 'status' => 'Persiapan'],
                                    ];
                                @endphp

                                @foreach($upcomingExams as $item)
                                <tr class="hover:bg-indigo-50/30 transition-colors group">
                                    <td class="px-6 py-6">
                                        <div class="flex flex-col">
                                            <span class="font-black text-gray-900 uppercase italic tracking-tighter text-lg group-hover:text-indigo-600 transition-colors">
                                                {{ $item['mapel'] }}
                                            </span>
                                            <span class="flex items-center gap-1.5 mt-1">
                                                <span class="w-2 h-2 bg-amber-400 rounded-full"></span>
                                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sistem LMS Aktif</span>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm font-black text-gray-700 uppercase tracking-tighter">{{ $item['tgl'] }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-indigo-600 uppercase tracking-tighter">{{ $item['jam'] }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">120 Menit</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <button disabled class="px-6 py-3 bg-gray-100 text-gray-400 text-[10px] font-black rounded-xl uppercase tracking-widest border border-gray-200 cursor-not-allowed">
                                            Belum Dimulai
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Kurikulum SMKN 4 Bandung • 2026</p>
            </div>
        </div>
    </div>
</x-app-layout>