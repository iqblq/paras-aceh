<div class="border rounded-lg p-4 bg-gray-50">


    <h4 class="font-semibold text-gray-700 mb-4">
        Update Progress
    </h4>



    <form wire:submit.prevent="save">


        {{-- PROGRESS --}}
        <div class="mb-3">

            <label class="text-sm font-medium">
                Progress (%)
            </label>


            <input 
                type="number"
                wire:model="progress"
                min="0"
                max="100"
                class="w-full border rounded-lg p-2 mt-1"
            >


            @error('progress')
                <span class="text-red-500 text-xs">
                    {{ $message }}
                </span>
            @enderror

        </div>





        {{-- AKTIVITAS --}}
        <div class="mb-3">


            <label class="text-sm font-medium">
                Aktivitas
            </label>


            <input 
                type="text"
                wire:model="aktivitas"
                class="w-full border rounded-lg p-2 mt-1"
                placeholder="Contoh: Review dokumen"
            >


            @error('aktivitas')
                <span class="text-red-500 text-xs">
                    {{ $message }}
                </span>
            @enderror


        </div>







        {{-- CATATAN --}}
        <div class="mb-3">


            <label class="text-sm font-medium">
                Catatan
            </label>


            <textarea

                wire:model="catatan"

                rows="3"

                class="w-full border rounded-lg p-2 mt-1"

                placeholder="Catatan tambahan">

            </textarea>


            @error('catatan')
                <span class="text-red-500 text-xs">
                    {{ $message }}
                </span>
            @enderror


        </div>







        {{-- OUTPUT PDF --}}
        <div class="mb-4">


            <label class="text-sm font-medium">
                Upload Output (PDF)
            </label>


            <input

                type="file"

                wire:model="file_outputs"

                multiple

                accept=".pdf"

                class="w-full border rounded-lg p-2 mt-1"

            >



            {{-- Loading upload --}}
            <div 
                wire:loading 
                wire:target="file_outputs"
                class="text-blue-600 text-sm mt-2"
            >

                Mengupload file...

            </div>





            {{-- Error upload --}}
            @error('file_outputs.*')

                <span class="text-red-500 text-xs">

                    {{ $message }}

                </span>

            @enderror







            {{-- List file terpilih --}}
            @if($file_outputs)


                <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">


                    <p class="text-sm font-semibold text-green-700">

                        File dipilih:

                    </p>



                    <ul class="list-disc ml-5 mt-1 text-sm text-green-700">


                        @foreach($file_outputs as $file)


                            <li>

                                {{ $file->getClientOriginalName() }}

                            </li>


                        @endforeach


                    </ul>


                </div>


            @endif



        </div>







        {{-- BUTTON --}}
        <button

            type="submit"

            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"

        >

            Simpan Progress


        </button>



    </form>



</div>