@extends('layouts.app')

@section('title', 'Profil Koperasi')
@section('page-title', 'Profil Koperasi')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 350px;
        border-radius: 1rem;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main Profile and Map Settings (Left 2 cols) --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4">Identitas & Parameter Koperasi</h3>
            
            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Koperasi</label>
                        <input type="text" name="koperasiName" value="{{ old('koperasiName', $setting->koperasiName) }}" required
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nomor Telepon</label>
                        <input type="text" name="koperasiPhone" value="{{ old('koperasiPhone', $setting->koperasiPhone) }}"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Alamat Lengkap</label>
                        <input type="text" name="koperasiAddress" value="{{ old('koperasiAddress', $setting->koperasiAddress) }}"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-6">
                    <h4 class="text-sm font-bold text-gray-900 mb-3">Parameter Transaksi</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Pajak (%)</label>
                            <input type="number" step="0.01" name="taxPercent" value="{{ old('taxPercent', $setting->taxPercent) }}" required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Diskon Global (%)</label>
                            <input type="number" step="0.01" name="discountPercent" value="{{ old('discountPercent', $setting->discountPercent) }}" required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Parameter SHU (Rp)</label>
                            <input type="number" name="shuParameter" value="{{ old('shuParameter', $setting->shuParameter) }}" required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h4 class="text-sm font-bold text-gray-900">Lokasi Koperasi (GPS)</h4>
                        <div class="flex items-center gap-2">
                            <button type="button" id="btn-current-location" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 shadow-sm hover:bg-gray-50 active:scale-95 transition">
                                <svg class="h-3.5 w-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Gunakan Lokasi Terkini
                            </button>
                            <span class="text-xs text-gray-400">Klik pada peta untuk memindahkan marker</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Latitude</label>
                            <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $setting->latitude) }}" required readonly
                                   class="w-full rounded-xl border border-gray-100 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Longitude</label>
                            <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $setting->longitude) }}" required readonly
                                   class="w-full rounded-xl border border-gray-100 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 focus:outline-none">
                        </div>
                    </div>

                    <div id="map"></div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-red-200 transition hover:bg-red-700 hover:shadow active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- QRIS Payment Settings (Right 1 col) --}}
    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4">Gambar Pembayaran QRIS</h3>
            
            @if($qrisExists)
                <div class="space-y-4 text-center">
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50 p-3 flex justify-center">
                        <img src="{{ asset('storage/qris_payment.jpg') }}?v={{ time() }}" alt="QRIS Koperasi" class="max-h-72 object-contain rounded-lg">
                    </div>
                    <p class="text-xs text-gray-400">QRIS aktif di sistem</p>

                    <form method="POST" action="{{ route('admin.profile.qris.delete') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Gambar QRIS
                        </button>
                    </form>
                </div>
            @else
                <div class="text-center py-6 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50/50 flex flex-col items-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m5-14H7a3 3 0 00-3 3v14a3 3 0 003 3h10a3 3 0 003-3V6a3 3 0 00-3-3zM8 11h8m-8 4h6"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 font-semibold">QRIS Belum Tersedia</p>
                    <p class="text-xs text-gray-400 mt-1 max-w-[200px]">Silakan upload kode QRIS statis koperasi Anda.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profile.qris') }}" enctype="multipart/form-data" class="mt-6 pt-6 border-t border-gray-100 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Pilih File QRIS Baru</label>
                    <input type="file" name="qris_image" required accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 file:cursor-pointer cursor-pointer border border-gray-200 rounded-xl p-1 bg-white">
                    <span class="block text-[10px] text-gray-400 mt-1.5">Mendukung format JPG, JPEG, PNG. Max 2MB.</span>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                    Upload & Simpan
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const addressInput = document.querySelector('input[name="koperasiAddress"]');

        const initialLat = parseFloat(latInput.value) || -7.2575;
        const initialLng = parseFloat(lngInput.value) || 110.4262;

        const map = L.map('map').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        // Function to fetch address via reverse geocoding (Nominatim OpenStreetMap)
        async function updateAddressFromLatLng(lat, lng) {
            if (!addressInput) return;
            
            // Show loading state/placeholder
            const originalPlaceholder = addressInput.placeholder;
            addressInput.placeholder = "Mengambil alamat dari peta...";
            
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`, {
                    headers: {
                        'Accept-Language': 'id-ID,id;q=0.9,en;q=0.8'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data && data.display_name) {
                        addressInput.value = data.display_name;
                    }
                }
            } catch (error) {
                console.error('Error fetching address:', error);
            } finally {
                addressInput.placeholder = originalPlaceholder;
            }
        }

        // Marker drag event
        marker.on('dragend', function(e) {
            const position = marker.getLatLng();
            const lat = position.lat.toFixed(6);
            const lng = position.lng.toFixed(6);
            latInput.value = lat;
            lngInput.value = lng;
            updateAddressFromLatLng(lat, lng);
        });

        // Map click event
        map.on('click', function(e) {
            const position = e.latlng;
            marker.setLatLng(position);
            const lat = position.lat.toFixed(6);
            const lng = position.lng.toFixed(6);
            latInput.value = lat;
            lngInput.value = lng;
            updateAddressFromLatLng(lat, lng);
        });

        // Current Location button click event
        const btnCurrentLoc = document.getElementById('btn-current-location');
        if (btnCurrentLoc) {
            btnCurrentLoc.addEventListener('click', function() {
                if (navigator.geolocation) {
                    btnCurrentLoc.disabled = true;
                    const originalText = btnCurrentLoc.innerHTML;
                    btnCurrentLoc.innerHTML = `
                        <svg class="animate-spin h-3.5 w-3.5 text-red-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Mencari lokasi...
                    `;
                    
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        latInput.value = lat.toFixed(6);
                        lngInput.value = lng.toFixed(6);
                        
                        const newLatLng = L.latLng(lat, lng);
                        marker.setLatLng(newLatLng);
                        map.setView(newLatLng, 16); // zoom closer
                        
                        updateAddressFromLatLng(lat, lng);
                        
                        // Restore button
                        btnCurrentLoc.disabled = false;
                        btnCurrentLoc.innerHTML = originalText;
                    }, function(error) {
                        console.error('Error getting geolocation:', error);
                        alert('Gagal mendapatkan lokasi Anda. Pastikan izin lokasi telah diaktifkan di browser.');
                        btnCurrentLoc.disabled = false;
                        btnCurrentLoc.innerHTML = originalText;
                    }, {
                        enableHighAccuracy: true,
                        timeout: 8000,
                        maximumAge: 0
                    });
                } else {
                    alert('Browser Anda tidak mendukung fitur Geolocation.');
                }
            });
        }
    });
</script>
@endpush
