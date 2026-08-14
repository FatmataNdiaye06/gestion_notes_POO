<?php
    // require_once PATHBASE."/app/core/database.php";
    // require_once PATHBASE."/app/models/NotesModel.php";
    // require_once PATHBASE."/app/models/AnneeModel.php";


function dashboardNotes(){
    require_once PATHBASE."/app/views/notes.html.php";

        // $classes=getAllTables('classe');
        // $matieres=getAllTables('matiere');
        // $periodes=getAllTables('periode');

        // $ansactif=getAnnee();
        
        // $ansid=(int)$ansactif['idanneescolaire'];  


      
        // if ($_SERVER['REQUEST_METHOD']=='POST') {
        //     $selectclasse=$_POST["classe"];
        //              var_dump($selectclasse);die;

        //     $selectmatiere=$_POST["matiere"];
        //     $selectperiode=$_POST["periode"];
        //     $notes=getAllNotes($selectclasse, $selectmatiere,$selectperiode );
        //     $moyclassefloat=calculMoyenneClasse($ansid,$selectclasse, $selectmatiere,$selectperiode);

        // }

       
        // renderView('notes.html.php',['classes'=>$classes,
        //                              'matieres'=>$matieres,
        //                              'periodes'=>$periodes,
        //                              'moyclassefloat'=>$moyclassefloat,
        //                              'ansactif'=>$ansactif,
        //                              'notes'=>$notes
                                     
        //                             ]);

  
}

