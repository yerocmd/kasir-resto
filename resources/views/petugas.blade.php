@extends('layouts.app')

@section('title', 'Data Petugas')

@section('content')
<div class="px-10 py-8">
    
    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Card 1: Total Petugas -->
        <div class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 relative overflow-hidden flex items-center">
            <div class="absolute left-0 top-0 bottom-0 w-1bg-indigo-500 rounded-l-2xl border-l-[6px] border-indigo-400"></div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5">Total Petugas</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight" id="countTotal">7</h3>
            </div>
        </div>

        <!-- Card 2: Petugas Aktif -->
        <div class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 relative overflow-hidden flex items-center">
            <div class="absolute left-0 top-0 bottom-0 border-l-[6px] border-emerald-400 rounded-l-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-500 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5">Petugas Aktif</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight" id="countAktif">7</h3>
            </div>
        </div>

        <!-- Card 3: Kasir -->
        <div class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 relative overflow-hidden flex items-center">
            <div class="absolute left-0 top-0 bottom-0 border-l-[6px] border-blue-400 rounded-l-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5">Kasir & Waiter</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">4</h3>
            </div>
        </div>

        <!-- Card 4: Manager -->
        <div class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 relative overflow-hidden flex items-center">
            <div class="absolute left-0 top-0 bottom-0 border-l-[6px] border-teal-400 rounded-l-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-teal-500 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.83-5.83M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5">Manager</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">1</h3>
            </div>
        </div>

    </div>

    <!-- Filter Section (Search) -->
    <div class="bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 mb-8 p-3">
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <input type="text" id="searchInput" onkeyup="filterPetugas()" placeholder="Cari petugas berdasarkan nama, posisi, atau divisi..." 
                   class="w-full pl-11 pr-4 py-3 bg-white focus:outline-none focus:ring-0 text-sm text-gray-900 placeholder-gray-400 border-0">
        </div>
    </div>

    <!-- Employee Cards Grid -->
    <div id="employeeCards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        
        <!-- Employee 1 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <!-- Top Color Block -->
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <!-- Body -->
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <!-- Avatar Floating -->
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Fajar" class="w-full h-full object-cover bg-indigo-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Fajar Nugraha</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-600 text-[11px] font-bold employee-position">Manager</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Manajemen</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">fajar@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0812-3456-7890</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-600 font-bold text-xs employee-shift">Pagi</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 mr-1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 mr-1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 2 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Rina" class="w-full h-full object-cover bg-pink-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Rina Purnamasari</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 text-[11px] font-bold employee-position">Kasir</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Keuangan</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">rina@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0813-4567-8901</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-600 font-bold text-xs employee-shift">Siang</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 3 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Agus" class="w-full h-full object-cover bg-blue-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Agus Setiawan</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 text-[11px] font-bold employee-position">Kasir</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Keuangan</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">agus@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0814-5678-9012</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-600 font-bold text-xs employee-shift">Siang</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 4 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Maya" class="w-full h-full object-cover bg-emerald-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Maya Indah</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 text-[11px] font-bold employee-position">Kasir</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Keuangan</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">maya@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0815-6789-0123</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-700 font-bold text-xs employee-shift">Malam</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 5 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Andi" class="w-full h-full object-cover bg-amber-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Andi Wijaya</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-600 text-[11px] font-bold employee-position">Chef Dapur</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Dapur</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">andi@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0816-7890-1234</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-600 font-bold text-xs employee-shift">Pagi</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 6 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Budi" class="w-full h-full object-cover bg-orange-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Budi Santoso</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-600 text-[11px] font-bold employee-position">Waiter</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Pelayanan</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">budi@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0817-8901-2345</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-600 font-bold text-xs employee-shift">Pagi</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Employee 7 -->
        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
            <div class="h-28 bg-[#4F46E5] w-full"></div>
            <div class="px-6 pb-6 pt-0 relative flex-1 flex flex-col">
                <div class="w-20 h-20 bg-white rounded-full p-1.5 absolute -top-10 left-5 shadow-sm">
                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Siti" class="w-full h-full object-cover bg-teal-50" alt="Avatar">
                    </div>
                </div>
                
                <div class="mt-12 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight employee-name">Siti Aminah</h3>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-600 text-[11px] font-bold employee-position">Cleaning Service</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold">Aktif</span>
                    </div>
                </div>

                <div class="space-y-2.5 mb-5 flex-1">
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        Divisi: <span class="ml-1 font-medium text-gray-700 employee-division">Kebersihan</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span class="employee-email">siti@restoran.com</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px]">
                        <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.959l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span class="employee-phone">0818-9012-3456</span>
                    </div>
                    <div class="flex items-center text-gray-500 text-[13px] pt-1 mt-3 border-t border-gray-100">
                        Shift: <span class="ml-2 px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-700 font-bold text-xs employee-shift">Malam</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <button class="flex-1 py-1.5 px-3 border border-blue-100 rounded-lg text-blue-600 text-xs font-semibold hover:bg-blue-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                        Edit
                    </button>
                    <button class="flex-1 py-1.5 px-3 border border-red-100 rounded-lg text-red-600 text-xs font-semibold hover:bg-red-50 transition-colors flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        Hapus
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- EDIT PETUGAS MODAL -->
<div id="editPetugasModal" class="fixed inset-0 z-[100] flex items-center justify-center hidden">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closePetugasModal()"></div>
    
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="editPetugasPanel">
        <div class="flex justify-between items-center p-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Edit Data Petugas</h3>
            <button type="button" onclick="closePetugasModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="editPetugasForm" onsubmit="savePetugasEdit(event)">
            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="ep_name" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Posisi</label>
                        <select id="ep_position" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                            <option value="Manager">Manager</option>
                            <option value="Kasir">Kasir</option>
                            <option value="Chef Dapur">Chef Dapur</option>
                            <option value="Waiter">Waiter</option>
                            <option value="Cleaning Service">Cleaning Service</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                        <select id="ep_division" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                            <option value="Manajemen">Manajemen</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Dapur">Dapur</option>
                            <option value="Pelayanan">Pelayanan</option>
                            <option value="Kebersihan">Kebersihan</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Shift</label>
                        <select id="ep_shift" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                            <option value="Pagi">Pagi</option>
                            <option value="Siang">Siang</option>
                            <option value="Malam">Malam</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                        <input type="text" id="ep_phone" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="ep_email" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
            </div>
            <div class="p-5 border-t border-gray-100 flex gap-3 bg-gray-50 rounded-b-2xl">
                <button type="button" onclick="closePetugasModal()" class="flex-1 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">Batal</button>
                <button type="submit" class="flex-1 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-colors shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterPetugas() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('#employeeCards > div');
        
        cards.forEach(card => {
            const cardText = card.innerText.toLowerCase();
            if (cardText.includes(input)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Edit Petugas Logic (Frontend Only)
    let currentEditingCard = null;

    // Attach click events to Edit buttons
    document.querySelectorAll('#employeeCards button').forEach(btn => {
        if (btn.innerText.includes('Edit')) {
            btn.onclick = function() { openEditPetugas(this.closest('.flex-col')); };
        }
    });

    function openEditPetugas(cardNode) {
        currentEditingCard = cardNode;
        if (typeof playBeep === 'function') playBeep('click');

        // Extract current data from card using specific classes
        const name = cardNode.querySelector('.employee-name').innerText;
        const position = cardNode.querySelector('.employee-position').innerText;
        const division = cardNode.querySelector('.employee-division').innerText;
        const email = cardNode.querySelector('.employee-email').innerText;
        const phone = cardNode.querySelector('.employee-phone').innerText;
        const shift = cardNode.querySelector('.employee-shift').innerText;

        // Populate form
        document.getElementById('ep_name').value = name;
        document.getElementById('ep_position').value = position;
        document.getElementById('ep_division').value = division;
        document.getElementById('ep_shift').value = shift;
        document.getElementById('ep_phone').value = phone;
        document.getElementById('ep_email').value = email;

        // Show Modal
        const modal = document.getElementById('editPetugasModal');
        const panel = document.getElementById('editPetugasPanel');
        modal.classList.remove('hidden');
        setTimeout(() => {
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closePetugasModal() {
        const modal = document.getElementById('editPetugasModal');
        const panel = document.getElementById('editPetugasPanel');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    function savePetugasEdit(e) {
        e.preventDefault();
        if (!currentEditingCard) return;

        // Get new values
        const newName = document.getElementById('ep_name').value;
        const newPosition = document.getElementById('ep_position').value;
        const newDivision = document.getElementById('ep_division').value;
        const newShift = document.getElementById('ep_shift').value;
        const newPhone = document.getElementById('ep_phone').value;
        const newEmail = document.getElementById('ep_email').value;

        // Update DOM
        currentEditingCard.querySelector('.employee-name').innerText = newName;
        currentEditingCard.querySelector('.employee-position').innerText = newPosition;
        currentEditingCard.querySelector('.employee-division').innerText = newDivision;
        currentEditingCard.querySelector('.employee-email').innerText = newEmail;
        currentEditingCard.querySelector('.employee-phone').innerText = newPhone;
        currentEditingCard.querySelector('.employee-shift').innerText = newShift;
        
        // Update styling logic for position based on role if desired (omitted for simplicity, but can be added)
        
        // Update Avatar Seed
        const img = currentEditingCard.querySelector('img');
        if (img) img.src = `https://api.dicebear.com/7.x/avataaars/svg?seed=${newName.split(' ')[0]}`;

        if (typeof playBeep === 'function') playBeep('success');
        if (typeof Toast !== 'undefined') {
            Toast.fire({ icon: 'success', title: 'Data petugas berhasil diperbarui' });
        }
        
        closePetugasModal();
    }
</script>
@endsection
