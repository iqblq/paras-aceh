@extends('pantau.layouts.app')

@section('title', 'Sinkronisasi Dataset SINTESA - SIPANTAS Kanwil DJPb Provinsi Aceh')

@section('content')
<div class="space-y-6">

  <!-- 1. EXECUTIVE BACKOFFICE BANNER -->
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091326] via-[#0e1e3a] to-[#0a162b] border border-slate-800 p-5 sm:p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3m-16 0h16m-10 5h4m-4 4h4"/>
        </svg>
      </div>
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="text-[11px] font-mono font-bold px-2 py-0.5 rounded bg-blue-500/20 text-blue-200 border border-blue-400/30">BACKOFFICE SINTESA</span>
          <span class="text-[11px] text-slate-400 font-mono uppercase">{{ config('database.default') }} DB</span>
        </div>
        <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">Pusat Sinkronisasi Dataset SINTESA</h1>
        <p class="text-xs text-slate-300 mt-0.5">Manajemen berkas CSV resmi SINTESA Kementerian Keuangan lingkup Kanwil DJPb Provinsi Aceh.</p>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 sm:self-center">
      <a href="{{ route('dashboard') }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-slate-100 font-semibold text-xs border border-white/15 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Ruang Kerja SKKI</span>
      </a>
      <button type="button"
              onclick="triggerSyncProcess()"
              id="btnTriggerSync"
              class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition-all">
        <svg id="syncIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span id="syncText">Sinkronkan Dataset Sekarang</span>
      </button>
    </div>
  </section>

  <!-- Realtime Alert Banner -->
  <div id="syncAlertBox" class="hidden p-4 rounded-xl border text-xs font-semibold"></div>

  <!-- 2. STATUS DATA RIIL SINTESA TERAKHIR -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="fintech-card p-4 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-1.5">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Pagu DIPA</span>
        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
      </div>
      <div class="text-lg font-extrabold text-slate-900 font-mono tabular-nums tracking-tight">
        {{ $kpi['total_pagu_formatted'] ?? 'Rp 0' }}
      </div>
      <div class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
        <span>Inquiry Resmi SINTESA</span>
        <span class="font-semibold text-blue-700">Terverifikasi</span>
      </div>
    </div>

    <div class="fintech-card p-4 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-1.5">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Realisasi Belanja</span>
        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
      </div>
      <div class="text-lg font-extrabold text-emerald-700 font-mono tabular-nums tracking-tight">
        {{ $kpi['total_realisasi_formatted'] ?? 'Rp 0' }}
      </div>
      <div class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
        <span>Serapan Regional</span>
        <span class="font-bold text-emerald-700 font-mono tabular-nums">{{ $kpi['persen_realisasi'] ?? '0' }}%</span>
      </div>
    </div>

    <div class="fintech-card p-4 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-1.5">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pagu Terblokir</span>
        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
      </div>
      <div class="text-lg font-extrabold text-rose-600 font-mono tabular-nums tracking-tight">
        {{ $kpi['total_blokir_formatted'] ?? 'Rp 0' }}
      </div>
      <div class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
        <span>Blokir DIPA</span>
        <span class="font-bold text-rose-600 font-mono tabular-nums">{{ $kpi['persen_blokir'] ?? '0' }}%</span>
      </div>
    </div>

    <div class="fintech-card p-4 flex flex-col justify-between">
      <div class="flex items-center justify-between mb-1.5">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Sinkronisasi Terakhir</span>
        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
      </div>
      <div class="text-xs font-bold text-slate-900 font-mono tracking-tight">
        {{ $kpi['cutoff_time'] ?? date('d F Y H:i WIB') }}
      </div>
      <div class="text-[11px] text-slate-500 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
        <span>Admin: {{ auth()->user()->nama ?? 'Administrator' }}</span>
        <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
        </span>
      </div>
    </div>
  </div>

  <!-- 3. FORM UPLOAD DATASET CSV BARU -->
  <section class="fintech-card p-5 space-y-4">
    <div class="border-b border-slate-100 pb-3">
      <h2 class="text-sm font-bold text-slate-900 tracking-tight">Upload Berkas CSV SINTESA Baru</h2>
      <p class="text-xs text-slate-500 mt-0.5">Unggah berkas CSV hasil unduhan dari portal SINTESA Kemenkeu untuk memperbarui angka dashboard secara otomatis.</p>
    </div>

    <form id="uploadCsvForm" onsubmit="handleCsvUpload(event)" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
      <div>
        <label for="fileCategory" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Dataset</label>
        <select id="fileCategory" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          <option value="pagu">Inquiry Pagu dan Blokir DIPA (CSV)</option>
          <option value="belanja">Belanja Kewilayahan Bulanan Real1-12 (CSV)</option>
          <option value="tematik">Tematik Prioritas Presiden (CSV)</option>
          <option value="dana_desa">Transfer Daerah: Dana Desa 2026 (CSV)</option>
          <option value="dak_fisik">Transfer Daerah: DAK Fisik (CSV)</option>
        </select>
      </div>

      <div>
        <label for="csvFileInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Berkas CSV (.csv)</label>
        <input type="file" id="csvFileInput" accept=".csv" required
               class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
      </div>

      <div>
        <button type="submit" id="btnUploadSubmit"
                class="w-full py-2.5 px-4 bg-slate-900 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          <span>Unggah &amp; Sinkronkan</span>
        </button>
      </div>
    </form>
  </section>

  <!-- 4. BERKAS DATASET & RIWAYAT SINKRONISASI -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Left: Berkas Dataset -->
    <section class="fintech-card p-5 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
          <h3 class="text-sm font-bold text-slate-900">Berkas CSV SINTESA Tersedia</h3>
          <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">{{ count($files) }} Berkas</span>
        </div>

        <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto no-scrollbar">
          @forelse ($files as $f)
            <div class="py-2.5 flex items-center justify-between text-xs">
              <div class="flex items-center gap-2.5 min-w-0 pr-2">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="font-mono font-medium text-slate-800 truncate" title="{{ $f['name'] }}">{{ $f['name'] }}</span>
              </div>
              <div class="flex items-center gap-2.5 shrink-0">
                <span class="text-[11px] text-slate-500 font-mono tabular-nums">{{ $f['size'] }}</span>
                <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Tersedia</span>
              </div>
            </div>
          @empty
            <div class="text-center py-8 text-xs text-slate-400 font-mono">Belum ada berkas CSV di folder dataset.</div>
          @endforelse
        </div>
      </div>

      <div class="pt-3 mt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between font-mono">
        <span>Folder Dataset SINTESA</span>
        <span>Format: CSV UTF-8</span>
      </div>
    </section>

    <!-- Right: Log Sinkronisasi -->
    <section class="fintech-card p-5 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
          <h3 class="text-sm font-bold text-slate-900">Riwayat Sinkronisasi (Audit Log)</h3>
          <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">Audit Trail</span>
        </div>

        <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto no-scrollbar">
          @forelse ($logs as $log)
            <div class="py-2.5 flex items-center justify-between text-xs gap-2">
              <div class="min-w-0">
                <div class="flex items-center gap-2">
                  <span class="font-mono font-bold text-slate-900 text-[11px]">{{ $log->file_type }}</span>
                  <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">SUKSES</span>
                </div>
                <div class="text-[11px] text-slate-500 font-mono truncate max-w-xs mt-0.5">{{ $log->filename }} ({{ number_format($log->total_rows) }} baris)</div>
              </div>
              <div class="text-right shrink-0">
                <span class="text-[11px] text-slate-500 font-mono tabular-nums">{{ date('d M H:i', strtotime($log->created_at)) }}</span>
                <div class="text-[10px] text-slate-400">{{ $log->synced_by }}</div>
              </div>
            </div>
          @empty
            <div class="text-center py-8 text-xs text-slate-400 font-mono">Belum ada riwayat sinkronisasi.</div>
          @endforelse
        </div>
      </div>

      <div class="pt-3 mt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between font-mono">
        <span>Database: {{ strtoupper(config('database.default')) }} Normal</span>
        <span class="text-blue-700 font-semibold">InTress Aceh</span>
      </div>
    </section>
  </div>

</div>

<script>
  function triggerSyncProcess() {
    const btn = document.getElementById('btnTriggerSync');
    const icon = document.getElementById('syncIcon');
    const text = document.getElementById('syncText');
    const alertBox = document.getElementById('syncAlertBox');

    btn.disabled = true;
    icon.classList.add('animate-spin');
    text.textContent = 'Memproses Sinkronisasi Data...';

    fetch('{{ route('admin.sync.process') }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(r => r.json())
    .then(data => {
      btn.disabled = false;
      icon.classList.remove('animate-spin');
      text.textContent = 'Sinkronkan Dataset Sekarang';

      alertBox.className = 'p-4 rounded-xl border text-xs font-semibold bg-emerald-50 text-emerald-800 border-emerald-200 block';
      alertBox.innerHTML = `<strong>Sukses:</strong> ${data.message} Halaman akan diperbarui otomatis dalam 2 detik...`;
      setTimeout(() => location.reload(), 2000);
    })
    .catch(() => {
      btn.disabled = false;
      icon.classList.remove('animate-spin');
      text.textContent = 'Sinkronkan Dataset Sekarang';

      alertBox.className = 'p-4 rounded-xl border text-xs font-semibold bg-rose-50 text-rose-800 border-rose-200 block';
      alertBox.innerHTML = `<strong>Gagal:</strong> Terjadi kesalahan saat memproses data.`;
    });
  }

  function handleCsvUpload(e) {
    e.preventDefault();
    const fileInput = document.getElementById('csvFileInput');
    const category = document.getElementById('fileCategory').value;
    const btn = document.getElementById('btnUploadSubmit');
    const alertBox = document.getElementById('syncAlertBox');

    if (!fileInput.files || fileInput.files.length === 0) {
      alert('Pilih berkas CSV terlebih dahulu!');
      return;
    }

    const formData = new FormData();
    formData.append('csv_file', fileInput.files[0]);
    formData.append('file_category', category);
    formData.append('_token', '{{ csrf_token() }}');

    btn.disabled = true;
    btn.innerHTML = `<span>Mengunggah &amp; Memproses...</span>`;

    fetch('{{ route('admin.sync.upload') }}', {
      method: 'POST',
      body: formData
    })
    .then(r => r.json())
    .then(data => {
      btn.disabled = false;
      btn.innerHTML = `<span>Unggah &amp; Sinkronkan</span>`;

      if (data.status === 'success') {
        alertBox.className = 'p-4 rounded-xl border text-xs font-semibold bg-emerald-50 text-emerald-800 border-emerald-200 block';
        alertBox.innerHTML = `<strong>Sukses:</strong> ${data.message} Halaman akan diperbarui dalam 2 detik...`;
        setTimeout(() => location.reload(), 2000);
      } else {
        alertBox.className = 'p-4 rounded-xl border text-xs font-semibold bg-rose-50 text-rose-800 border-rose-200 block';
        alertBox.innerHTML = `<strong>Gagal:</strong> ${data.message}`;
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.innerHTML = `<span>Unggah &amp; Sinkronkan</span>`;
      alertBox.className = 'p-4 rounded-xl border text-xs font-semibold bg-rose-50 text-rose-800 border-rose-200 block';
      alertBox.innerHTML = `<strong>Error:</strong> Gagal mengunggah berkas.`;
    });
  }
</script>
@endsection
