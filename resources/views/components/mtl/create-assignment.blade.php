<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold">
            Tambah Penugasan MTL
        </h1>

        <p class="text-gray-500">
            Tambahkan unit/jabatan yang menerima tindak lanjut
        </p>
    </div>


    <div class="bg-white rounded-xl shadow p-6">

        <form wire:submit="save" class="space-y-5">


            <div>
                <label class="block text-sm font-medium">
                    Penanggung Jawab
                </label>


                <select
                    wire:model="target_jabatan_id"
                    class="w-full border rounded-lg p-2"
                >

                    <option value="">
                        -- Pilih Jabatan --
                    </option>


                    @foreach($jabatans as $jabatan)

                        <option value="{{ $jabatan->id }}">
                            {{ $jabatan->nama }}
                        </option>

                    @endforeach


                </select>


                @error('target_jabatan_id')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror

            </div>



            <div>

                <label class="block text-sm font-medium">
                    Tindak Lanjut
                </label>

                <textarea
                    wire:model="tindak_lanjut"
                    rows="4"
                    class="w-full border rounded-lg p-2"
                ></textarea>


                @error('tindak_lanjut')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror

            </div>



            <div>

                <label class="block text-sm font-medium">
                    Output Target
                </label>

                <textarea
                    wire:model="output_target"
                    rows="4"
                    class="w-full border rounded-lg p-2"
                ></textarea>

            </div>



            <div class="flex gap-3">

                <button
                    type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg"
                >
                    Simpan
                </button>


                <a
                    href="{{ route('mtl.detail',$matrix_id) }}"
                    class="px-5 py-2 bg-gray-200 rounded-lg"
                >
                    Kembali
                </a>

            </div>


        </form>

    </div>

</div>