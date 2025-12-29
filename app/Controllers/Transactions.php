<?php namespace App\Controllers;

use App\Models\UserModel;


class Transactions extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
        $this->transactions = model("Transactions");
        $this->userModel = model("User");
        $this->validation = service('validation');
    }

    public function index()
    {
        // recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //initialisation des valeur par defaut
        $default = [
            "startDate"=> date("Y-m-d",strtotime("yesterday")),
            "endDate"=>date("Y-m-d"),
            "status_paiement"=>"0",
        ];
        // initialisation des valeurs en session
        $session->set($default);
        // recuperer les infos du marchands connecté
        
        // recuperer les transactions du marchands connecté(via l'id de global compte)
        //

        return view('pages/transactions',["page"=>"transactions"]);
    }

    public function search()
    {
        // recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //initialisation des valeur par defaut
        $data = [
            "startDate"=> $request->getPost('startDate'),
            "endDate"=> $request->getPost('endDate'),
            "status_paiement"=> $request->getPost('status_paiement'),
        ];
        // initialisation des valeurs en session
        $session->set($data);
        // recuperer les infos du marchands connecté
        // recuperer les transactions du marchands connecté(via l'id de global compte)
        //

        // var_dump($_SESSION);exit;

        return view('pages/transactions',["page"=>"transactions"]);
    }

    public function ajax_list(){
        // recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //recuperer le modele transactions
        $transactions = model("Transactions");
        // si elles existent
        // recuperer les informations en post 
        $startDate = $request->getPost('startDate') ?? $session->get('startDate');
        $endDate = $request->getPost('endDate') ?? $session->get('endDate');
        $status_paiement = $request->getPost('status_paiement') ?? $session->get('status_paiement');
        // $status_traitement = $request->getPost('status_traitement') ?? $session->get('status_traitement');
        $code_programme = $request->getPost('code_programme') ?? $session->get('code_programme');
        $operateur = $request->getPost('operateur') ?? $session->get('operateur');
        //effectuer la requete 
        $response = $transactions->searchTransactions(date("Y-m-d 00:00:00",strtotime($startDate)),date("Y-m-d 23:59:59",strtotime($endDate)),0,0,0,0); 

        $class="badge-info";
        // var_dump($response);exit();
        $data = [];
        //effectuer le traitement de la reponse
        foreach ($response as $t) {
            
            if ($t->status_paiement == "PENDING") {
                $class = "badge-warning";
            } elseif ($t->status_paiement == "FAILED") {
                $class = "badge-danger";
            } elseif ($t->status_paiement == "SUCCESS") {
                $class = "badge-success";
            }
            
            // $no++;
            $row = [];
            $row[] = $t->transaction_reference;
            $row[] = $t->description_paiement;
            $row[] = $t->nom_complet;
            $row[] = $t->telephone;
            $row[] = $t->montant;
            $row[] = $t->operateur;
            $row[] = "<span class='badge $class'>".$t->status_paiement."</span>";
            $row[] = $t->created_at;


            $data[] = $row;
        }
        // puis afficher la reponse finale
        $output = [
            "draw" => (int) html_entity_decode(0),
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => $data,
        ];

        echo json_encode($output);
    }

    public function download_csv()
    {
		// recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //recuperer le modele transactions
        $transactions = model("Transactions");
        // si elles existent
        // recuperer les informations en post 
        $min_date = $session->get('startDate');
        $max_date = $session->get('endDate');
        $status_paiement = $session->get('status_paiement');
        // $status_traitement = $request->getPost('status_traitement') ?? $session->get('status_traitement');
        $code_programme = $session->get('code_programme');
        $operateur = $session->get('operateur');
        //effectuer la requete 
        $response = $transactions->searchTransactions(date("Y-m-d 00:00:00",strtotime($min_date)),date("Y-m-d 23:59:59",strtotime($max_date)),0,0,0,0); 

        
        $excel = service('Excel');
        // create file name
        $fileName = 'TRANS-SYC-'.time();
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        $spreadsheet->setActiveSheetIndex(0);

        $sheet = $spreadsheet->getActiveSheet();
        // set Row
        $rowCount = 2;
        
        $sheet->SetCellValue('A1', 'ID');
        $sheet->SetCellValue('B1', "Description");
        $sheet->SetCellValue('C1', 'Lib Souscription');
        $sheet->SetCellValue('D1', "Telephone");
        $sheet->SetCellValue('E1', 'Montant');
        $sheet->SetCellValue('F1', 'Operateur'); 
        $sheet->SetCellValue('G1', 'Statut');
        $sheet->SetCellValue('H1', 'Date');
     

        foreach ($response as $t) {
            
            $sheet->SetCellValue('A' . $rowCount, $t->transaction_reference);
            $sheet->SetCellValue('B' . $rowCount, $t->description_paiement);
            $sheet->SetCellValue('C' . $rowCount, $t->nom_complet);
            $sheet->SetCellValue('D' . $rowCount, $t->telephone);
            $sheet->SetCellValue('E' . $rowCount, $t->montant);
            $sheet->SetCellValue('F' . $rowCount, $t->operateur);
            $sheet->SetCellValue('G' . $rowCount, $t->status_paiement);
            $sheet->SetCellValue('H' . $rowCount, $t->created_at);
            
            $rowCount++;
        }
        // $filename = 'CSV_Report_payments';

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');

        if (ob_get_contents()) ob_end_clean();
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $fileName .'.xls"'); 
		header('Cache-Control: max-age=0');
		//$writer->save($path.".xlsx");  
		$writer->save('php://output');

    }

    public function download_exemple()
    {
		// recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        
        $excel = service('Excel');
        // create file name
        $fileName = 'Exemple-import-sicap';
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        $spreadsheet->setActiveSheetIndex(0);

        $sheet = $spreadsheet->getActiveSheet();
        // set Row
        $rowCount = 2;
        
        $sheet->SetCellValue('A1', 'ID');
        $sheet->SetCellValue('B1', "ID Demandeur Unique");
        $sheet->SetCellValue('C1', 'Code Locataire');
        $sheet->SetCellValue('D1', "Type Locataire Code Type Locat");
        $sheet->SetCellValue('E1', 'Nom');
        $sheet->SetCellValue('F1', 'Prenom'); 
        $sheet->SetCellValue('G1', 'Date de Naissance');
        $sheet->SetCellValue('H1', 'Lieu de Naissance');
        $sheet->SetCellValue('I1', 'Nationalite');
        $sheet->SetCellValue('J1', 'Adresse');
        $sheet->SetCellValue('K1', 'Code Pays');
        $sheet->SetCellValue('L1', 'Ville Code Ville');
        $sheet->SetCellValue('M1', 'Telephone Residence');
        $sheet->SetCellValue('N1', 'Telephone Portable');
        $sheet->SetCellValue('O1', 'Telephone Portable 2');
        $sheet->SetCellValue('P1', 'Email');
        $sheet->SetCellValue('Q1', 'Boite Postale');
        $sheet->SetCellValue('R1', 'Revenu Annuel');
        $sheet->SetCellValue('S1', 'Famille Code Famille Locataire');
        $sheet->SetCellValue('T1', 'Sexe');
        $sheet->SetCellValue('U1', 'Type Piece Code Type Piece');
        $sheet->SetCellValue('V1', "Numero Piece d'Identite");
        $sheet->SetCellValue('W1', 'Code Categorie');
        $sheet->SetCellValue('X1', 'Code Classe Categorie ');
        $sheet->SetCellValue('Y1', 'Profession');
        $sheet->SetCellValue('Z1', 'SCRP Code');
        $sheet->SetCellValue('AA1', 'Projet Demande');
        $sheet->SetCellValue('AB1', 'Type Logement Demande');
        $sheet->SetCellValue('AC1', 'Type Propriete Demande');
        $sheet->SetCellValue('AD1', 'Date Demande');
        $sheet->SetCellValue('AE1', 'Statut Demande');
        $sheet->SetCellValue('AF1', 'Priorite');
        $sheet->SetCellValue('AG1', 'Numero de compte');
     

        // $filename = 'CSV_Report_payments';

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');

        if (ob_get_contents()) ob_end_clean();
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $fileName .'.xls"'); 
		header('Cache-Control: max-age=0');
		//$writer->save($path.".xlsx");  
		$writer->save('php://output');

    }


    public function import_form()
    {
        return view("pages/import_demandes",["page"=>"demandes"]);
    }

    /**
     * Importer un fichier Excel et envoyer les données à l'API
     */
    public function importExcel()
    {   
        // $db      = \Config\Database::connect();
        // $builder = $db->table('projet');

        $file = $this->request->getFile('file');

        $listeDestinataires = [];

        if ($file && $file->isValid()) {

            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();
            // array_shift($rows);

            $search = $this->demande->where("code_locataire",$rows[1][2])->first();

            // var_dump($rows[0],count($rows),count($rows[1]),$search);exit;

            // rechercher chaque element dans la bd
            $erreur    = [];
            $update_ok = [];
            $update_total = [];
            
            for ($i=0; $i < count($rows); $i++) { 
                // if ($i === 0) continue; // ignorer l'entête
                
                $current = $rows[$i];
                // var_dump($rows[0]);
                // echo "<br>";
                // var_dump(count($current));exit;
                // rechercher l'element courant en base
                $search = $this->demande->where("code_locataire",$current[2])->first();

                // var_dump($search);
                // si celui-ci n'existe pas passer ce tour de boucle
                if(!$search){
                    // log le cas
                    log_message("info","ligne demande logement introuvable, code locataire: $current[2]");
                    // notifier
                    $erreur[] = "ligne demande logement introuvable, code locataire: $current[2]";
                    // skiper ce tour
                    continue;
                }

                // 'id_demande'=> $current[0],
                $update_data = [
                    'id_demandeur_unique'=> $current[1],
                    'code_locataire'=> $current[2],
                    'nom'=> $current[4],
                    'prenom'=> $current[5],
                    'date_naissance'=> $current[6],
                    'lieu_naissance'=> $current[7],
                    'nationalite'=> $current[8],
                    'adresse'=> $current[9],
                    // 'code_pays'=> $current[10],
                    // 'ville_code_ville'=> $current[11],
                    'telephone_residence'=> $current[12],
                    'telephone_portable'=> $current[13],
                    'tel_portable_2'=> $current[14],
                    'email'=> $current[15],
                    'revenu_annuel'=> $current[17],
                    'sexe'=> $current[19],
                    'famille_code_famille_locataire'=> $current[18],
                    'type_piece_code_type_piece'=> $current[20],
                    'numero_piece_identite'=> $current[21],
                    'code_categ'=> $current[22],
                    // 'code_classe_categ'=> $current[22],
                    'profession'=> $current[24],
                    // 'scrp_code'=> $current[25],
                    // 'projet_demande'=> $current[26],
                    // 'type_logement_demande'=> $current[27],
                    // 'type_propriete_demande'=> $current[28],
                    'date_demande'=> $current[29],
                    'statut_demande'=> $current[30],
                    'priorite'=> $current[31],
                    'numero_compte'=> $current[32],
                ];

                $update_import =  $this->demande->update($current[0],$update_data);

                $update_total[] = $update_data;

                // var_dump($update_import);

                if($update_import){
                    log_message("info","ligne locataire mise a jour code locataire: $current[2]");
                    $update_ok[]="ligne locataire mise a jour code locataire: $current[2]";
                }else{
                    log_message("info","echec mise a jour code locataire: $current[2]");
                    $erreur[] = "echec mise a jour code locataire: $current[2]";
                }

                //effectuer un l'ajout du nom des projets
                $projet = $builder->where("code_projet",$current[26])->get()->getRow();
                // var_dump($projet->getRow(),$current[26]);exit;
                // ajout du nom du projet
                $rows[$i][26] = $projet->nom_complet;
            }
        }
        // exit;
        // var_dump("nombre total de ligne :".count($update_data) ."<br>");
        // var_dump("nombre de ligne mise a jour :".count($update_ok) ."<br>");
        // var_dump("nombre de ligne echouee :".count($erreur) ."<br>");
        // var_dump($erreur,$update_ok);
        // echo "<br>";
        // echo "<br>";
        // var_dump($update_total);exit;

        session()->setFlashdata("msg","Donnees importees avec succès");
        // Toujours retourner la même vue, avec ou sans données
        return view("pages/import_demandes",["page"=>"demandes","update_total" => $update_total,"ligne_excel"=>$rows]);
    }


}
