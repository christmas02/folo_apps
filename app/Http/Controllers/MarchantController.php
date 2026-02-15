<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Evenement;
use App\Models\Participant;
use Illuminate\Support\Str;
use PDF;
use App\Http\Controllers\App;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MarchantController extends Controller
{
    //
    public function listparticipant($matricule){
        $listParticipant = Participant::where('matricule_event',$matricule)->first();
        return $listParticipant;
    }

    public function listevenement($id){
        $listEvent = Evenement::where('id_user',$id)->get();
        return $listEvent;
    }
    public function index(){
        //return "hello";
        $id_user = Auth::user()->id;
        $listEvent = $this->listevenement($id_user);
        $nbreEvent = count($listEvent);

        $totalparticipant = Participant::leftjoin('evenements','evenements.matricule','=','participants.matricule_event')
        ->where('evenements.id_user',$id_user)
        ->count();
        return view('marchant.index',compact('listEvent','nbreEvent','totalparticipant'));
    }

    public function createListe(){
        return view('marchant.createListe');
    }

    public function saveEvent(Request $request){

        try {
            //code...
            $id_user = Auth::user()->id;
            //dd($id_user);
            //dd($request->all());
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'lieu' => 'required',
                'date' => 'required',
                'heure' => ['required'],
                'description' => ['required']
            ]);

            if ($validator->fails()) {
                //dd($validator);
                return back()->withErrors($validator)->withInput();
            }

            $evenement = New Evenement;

            $evenement->id_user = $id_user;
            $evenement->nom = $request->get('name');
            $evenement->matricule = "EVENT".time();
            $evenement->lieu = $request->get('lieu');
            $evenement->date = $request->get('date');
            $evenement->heure = $request->get('heure');
            $evenement->description = $request->get('description');
            $evenement->token_lien =  Str::random(20);

            $evenement->save();

            return redirect()->route('marchant')->with('success', 'Opération éffectué avec succès.');


        } catch (\Throwable $th) {
            //throw $th;
            //dd($th->getMessage());
            /*getMessage()
            getCode()
            getFile()
            getLine()
            getTrace()*/
            dd($th);
            return redirect()->route('marchant')->with('error', 'Vous avez une erreur veillée respectée conditions.');
        }

    }

    public function deletLink(Request $request){

        try {
            //code...
            //dd($request->all());

            $matricule = $request->get('matricule');
            $id = $request->get('id');

            $evenement = Evenement::where('id',$id)->where('matricule', $matricule)->first();
            //dd($id);
            if($evenement){
                // fiche pdf
                $name_file_pdf = $this->listparticipantPdf($matricule);
                // fiche excel
                $name_file_excel = $this->listparticipantExcel($matricule);

                $evenement->token_lien = null ;
                $evenement->link_pdf = $name_file_pdf ;
                $evenement->link_excel = $name_file_excel;
                $evenement->save();

                return redirect()->route('marchant')->with('success', 'Opération éffectué avec succès.');
            }
        } catch (\Throwable $th) {
            //throw $th;
            //dd($th);
        }

    }

    public function profil(){
        return view('marchant.profil');
    }

    public function passeword(){
        return view('marchant.passeword');
    }

    public function listparticipantPdf($matricule){

        $Listparticipant = Participant::where('matricule_event',$matricule)->get();
        $evenement = Evenement::where('matricule',$matricule)->first();

        set_time_limit(120);

        // Créer le dossier s'il n'existe pas
        $directory = public_path('pdf');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // ✅ Désactiver les ressources externes
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        $html = view('marchant/listpdf', compact('Listparticipant', 'evenement',))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfContent = $dompdf->output();
        $name_file = $evenement['matricule'] . '.pdf';
        $filePath = "{$directory}/{$name_file}";

        file_put_contents($filePath, $pdfContent);
        logger()->info('finish generate invoice', ['file' => $name_file]);

        return $name_file;

    }

    public function listparticipantExcel($matricule){

        try {
            $Listparticipant = Participant::where('matricule_event',$matricule)->get();
            $evenement = Evenement::where('matricule',$matricule)->first();

            if (!$evenement) {
                return redirect()->route('marchant')->with('error', 'Événement non trouvé.');
            }

            if ($Listparticipant->isEmpty()) {
                return redirect()->route('marchant')->with('warning', 'Aucun participant trouvé pour cet événement.');
            }

            set_time_limit(120);

            // Créer le dossier s'il n'existe pas
            $directory = public_path('excel');
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            // Créer un nouveau classeur
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Participants');

            // Définir les en-têtes
            $sheet->setCellValue('A1', 'Nom Événement');
            $sheet->setCellValue('B1', 'Lieu');
            $sheet->setCellValue('C1', 'Date');
            $sheet->setCellValue('D1', 'Nom Participant');
            $sheet->setCellValue('E1', 'Sexe');
            $sheet->setCellValue('F1', 'Adresse Email');
            $sheet->setCellValue('G1', 'Téléphone');
            $sheet->setCellValue('H1', 'Whatsapp');

            // Styliser les en-têtes
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            ];
            $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);

            // Ajouter les données des participants
            $row = 2;
            foreach ($Listparticipant as $participant) {
                $sheet->setCellValue('A' . $row, $evenement->nom ?? 'N/A');
                $sheet->setCellValue('B' . $row, $evenement->lieu ?? 'N/A');
                $sheet->setCellValue('C' . $row, $evenement->date ?? 'N/A');
                $sheet->setCellValue('D' . $row, $participant->nomprenom ?? 'N/A');
                $sheet->setCellValue('E' . $row, $participant->sexe ?? 'N/A');
                $sheet->setCellValue('F' . $row, $participant->email ?? 'N/A');
                $sheet->setCellValue('G' . $row, $participant->phone ?? 'N/A');
                $sheet->setCellValue('H' . $row, $participant->whatsapp ?? 'N/A');
                $row++;
            }

            // Ajuster la largeur des colonnes
            foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'] as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            // Créer le fichier Excel
            $writer = new Xlsx($spreadsheet);
            $name_file = $evenement['matricule'] . '_participants.xlsx';
            $filePath = "{$directory}/{$name_file}";

            $writer->save($filePath);
            logger()->info('Fichier Excel généré avec succès', ['file' => $name_file]);

            // Retourner le fichier en téléchargement
//            return response()->download($filePath, $name_file, [
//                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
//            ]);

            return $name_file;

        } catch (\Throwable $th) {
            logger()->error('Erreur lors de la génération du fichier Excel', [
                'error' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine()
            ]);
            return redirect()->route('marchant')->with('error', 'Erreur lors de la génération du fichier Excel.');
        }

    }


}
