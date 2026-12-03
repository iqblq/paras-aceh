<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\TlProgressLog;
use App\Models\TlAssignment;
use App\Models\TlDocument;
use Illuminate\Support\Facades\Auth;


class UpdateProgress extends Component
{

    use WithFileUploads;



    public $assignmentId;


    public $progress = 0;


    public $aktivitas;


    public $catatan;


    public $file_outputs = [];





    protected $rules = [

        'progress' => [
            'required',
            'integer',
            'min:0',
            'max:100'
        ],


        'aktivitas' => [
            'required',
            'string'
        ],


        'catatan' => [
            'nullable',
            'string'
        ],


        'file_outputs.*' => [
            'nullable',
            'file',
            'mimes:pdf',
            'max:10240'
        ],

    ];






    public function mount($assignmentId)
    {

        $this->assignmentId = $assignmentId;



        // ambil progress terakhir

        $lastProgress = TlProgressLog::where(
            'tl_assignment_id',
            $this->assignmentId
        )
        ->latest()
        ->first();



        if($lastProgress){

            $this->progress = $lastProgress->progress;

        }


    }








    public function save()
    {


        $this->validate();




        /*
        |--------------------------------------------------------------------------
        | Ambil Assignment
        |--------------------------------------------------------------------------
        */


        $assignment = TlAssignment::findOrFail(
            $this->assignmentId
        );







        /*
        |--------------------------------------------------------------------------
        | Cek Status
        |--------------------------------------------------------------------------
        */


        if($assignment->status === 'submitted'){


            session()->flash(
                'error',
                'Progress sudah dikirim dan menunggu persetujuan.'
            );


            return;


        }




        if($assignment->status === 'approved'){


            session()->flash(
                'error',
                'Progress sudah disetujui dan tidak dapat diubah.'
            );


            return;


        }







        /*
        |--------------------------------------------------------------------------
        | Permission
        |--------------------------------------------------------------------------
        */


        $this->authorize(
            'updateProgress',
            $assignment
        );







        /*
        |--------------------------------------------------------------------------
        | Cegah submit 100% lebih dari sekali
        |--------------------------------------------------------------------------
        */


        if($this->progress == 100){



            $alreadySubmitted = TlProgressLog::where(
                'tl_assignment_id',
                $assignment->id
            )
            ->where(
                'progress',
                100
            )
            ->exists();




            if($alreadySubmitted){


                session()->flash(
                    'error',
                    'Progress penyelesaian sudah pernah dikirim.'
                );


                return;


            }





            if(empty($this->file_outputs)){


                session()->flash(
                    'error',
                    'Output PDF wajib diunggah ketika progress 100%.'
                );


                return;


            }


        }








        /*
        |--------------------------------------------------------------------------
        | Simpan Progress Log
        |--------------------------------------------------------------------------
        */


        $progressLog = TlProgressLog::create([


            'tl_assignment_id' => $assignment->id,


            'user_id' => Auth::id(),


            'progress' => $this->progress,


            'aktivitas' => $this->aktivitas,


            'catatan' => $this->catatan,


        ]);









        /*
        |--------------------------------------------------------------------------
        | Upload Multiple Dokumen
        |--------------------------------------------------------------------------
        */


        if(!empty($this->file_outputs)){



            foreach($this->file_outputs as $file){



                $path = $file->store(
                    'tl_documents',
                    'public'
                );





                TlDocument::create([


                    'tl_assignment_id' => $assignment->id,


                    'tl_progress_log_id' => $progressLog->id,


                    'uploaded_by' => Auth::id(),


                    'jenis' => 'final',


                    'nama_file' => $file->getClientOriginalName(),


                    'path_file' => $path,


                    'status' => 'uploaded',



                ]);



            }



        }









        /*
        |--------------------------------------------------------------------------
        | Update Status Assignment
        |--------------------------------------------------------------------------
        */


        if($this->progress >= 100){


            $assignment->status = 'submitted';


            $assignment->submitted_at = now();



        }
        elseif($this->progress > 0){


            $assignment->status = 'working';


        }







        $assignment->save();









        /*
        |--------------------------------------------------------------------------
        | Reset Form
        |--------------------------------------------------------------------------
        */


        $this->reset([

            'aktivitas',

            'catatan',

            'file_outputs'

        ]);








        session()->flash(

            'success',

            'Progress berhasil diperbarui'

        );







        $this->dispatch(
            'progress-updated'
        );



    }









    public function render()
    {

        return view(
            'components.mtl.update-progress'
        );

    }


}