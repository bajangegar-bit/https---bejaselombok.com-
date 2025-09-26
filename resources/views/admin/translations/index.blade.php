@extends('layouts.admin')

@section('title', 'Pengaturan Bahasa & Terjemahan')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengaturan Bahasa & Terjemahan</h1>
            <p class="mt-1 text-sm text-gray-600">Kelola bahasa yang tersedia di website</p>
        </div>
        <div class="mt-4 sm:mt-0 flex gap-3">
            <button type="button" onclick="openResetModal()"
                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out">
                <i class="fas fa-undo mr-2"></i>
                Reset Default
            </button>
        </div>
    </div>
</div>

<!-- Current Settings Display -->
@if($translations->count() > 0)
<div class="bg-white shadow-sm border border-gray-200 rounded-lg mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Bahasa Aktif Saat Ini</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($translations->where('is_enabled', true) as $translation)
                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg {{ $translation->is_default ? 'bg-blue-50 border-blue-200' : 'bg-gray-50' }}">
                    <img src="{{ $translation->flag_url }}" alt="{{ $translation->language_name }}" class="w-6 h-4 object-cover rounded">
                    <span class="font-medium text-gray-900">{{ $translation->language_name }}</span>
                    @if($translation->is_default)
                        <span class="ml-auto text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Default</span>
                    @endif
                </div>
            @endforeach
        </div>
        @if($translations->where('is_enabled', true)->count() == 0)
            <p class="text-gray-500 text-center py-4">Belum ada bahasa yang diaktifkan</p>
        @endif
    </div>
</div>
@endif

<!-- Configuration Form -->
<div class="bg-white shadow-sm border border-gray-200 rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Konfigurasi Bahasa</h3>
        <p class="mt-1 text-sm text-gray-600">Pilih bahasa yang ingin ditampilkan di dropdown terjemahan</p>
    </div>
    
    <form action="{{ route('admin.translations.update') }}" method="POST" class="p-6">
        @csrf
        
        <!-- Language Selection -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Bahasa yang Tersedia</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($availableLanguages as $code => $data)
                    @php $existing = $translations->where('language_code', $code)->first(); @endphp
                    <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors {{ $code === 'id' ? 'bg-blue-50 border-blue-200' : '' }}">
                        <input type="checkbox" 
                               name="enabled_languages[]" 
                               value="{{ $code }}"
                               {{ $existing && $existing->is_enabled ? 'checked' : '' }}
                               {{ $code === 'id' ? 'checked disabled' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <img src="{{ $data['flag'] }}" alt="{{ $data['name'] }}" class="w-6 h-4 object-cover rounded">
                        <span class="text-sm font-medium text-gray-900">{{ $data['name'] }}</span>
                        <span class="text-xs text-gray-500 ml-auto">{{ strtoupper($code) }}</span>
                        @if($code === 'id')
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full ml-1">Wajib</span>
                        @endif
                    </label>
                    @if($code === 'id')
                        <!-- Hidden input untuk memastikan Bahasa Indonesia selalu terkirim -->
                        <input type="hidden" name="enabled_languages[]" value="id">
                    @endif
                @endforeach
            </div>
            <p class="mt-2 text-sm text-gray-500">
                Pilih bahasa yang akan ditampilkan di dropdown terjemahan website. 
                <strong>Bahasa Indonesia wajib aktif dan tidak dapat dinonaktifkan.</strong>
            </p>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
            <button type="submit" 
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <i class="fas fa-save mr-2"></i>
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>

<!-- Information Section -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-blue-400 text-xl"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">Informasi Fitur Terjemahan</h3>
            <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc list-inside space-y-1">
                    <li>Fitur terjemahan menggunakan Google Translate untuk menerjemahkan konten website secara otomatis</li>
                    <li>Bahasa default adalah bahasa asli konten website Anda</li>
                    <li>Pengunjung dapat memilih bahasa dari dropdown yang akan muncul di navbar</li>
                    <li>Terjemahan bersifat otomatis dan mungkin tidak 100% akurat untuk istilah teknis</li>
                    <li>Dropdown hanya akan muncul jika ada lebih dari 1 bahasa yang diaktifkan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Reset Modal -->
<div id="resetModal" class="fixed inset-0 z-50 hidden" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-gray-900">Reset ke Pengaturan Default</h3>
                    </div>
                </div>
                <div class="mb-6">
                    <p class="text-sm text-gray-500">
                        Tindakan ini akan mengembalikan pengaturan bahasa ke kondisi awal (hanya Bahasa Indonesia dan English yang aktif). 
                        Semua konfigurasi saat ini akan dihapus.
                    </p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeResetModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        Batal
                    </button>
                    <form action="{{ route('admin.translations.reset') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-orange-600 border border-transparent rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                            Ya, Reset
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openResetModal() {
    const modal = document.getElementById('resetModal');
    modal.classList.remove('hidden');
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeResetModal() {
    const modal = document.getElementById('resetModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Prevent unchecking Indonesian language
document.addEventListener('change', function(e) {
    if (e.target.matches('input[name="enabled_languages[]"]')) {
        const indonesianCheckbox = document.querySelector('input[name="enabled_languages[]"][value="id"]:not([type="hidden"])');
        
        if (e.target === indonesianCheckbox && !e.target.checked) {
            e.target.checked = true;
            alert('Bahasa Indonesia wajib aktif dan tidak dapat dinonaktifkan.');
        }
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeResetModal();
    }
});

// Close modal when clicking outside
document.getElementById('resetModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeResetModal();
    }
});
</script>
@endpush
@endsection
