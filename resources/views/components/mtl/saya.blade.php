<div class="space-y-5">

<h1 class="text-2xl font-bold">
    MTL Saya
</h1>


<div class="bg-white rounded-xl shadow p-5">


@forelse($assignments as $assignment)


<div class="border rounded-lg p-4 mb-4">


<h3 class="font-bold">

{{ $assignment->matrix->nomor_mtl }}

</h3>


<p>
{{ $assignment->matrix->perihal }}
</p>


<p class="mt-3">
<b>Tindak Lanjut:</b>

{{ $assignment->tindak_lanjut ?? '-' }}

</p>


<p>
<b>Output:</b>

{{ $assignment->output_target ?? '-' }}

</p>


<span class="px-3 py-1 bg-blue-100 text-blue-700 rounded">

{{ $assignment->status }}

</span>


</div>


@empty

<p>
Belum ada tugas MTL.
</p>

@endforelse


</div>

</div>