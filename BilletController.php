<?php
require_once __DIR__ . '/../model/Billet.php';
require_once __DIR__ . '/../model/Commentaire.php';

class BilletController {
    
    public function afficherBillet($id) {
        
        $modelBillet = new Billet();
        $modelCommentaire = new Commentaire();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ajouterCommentaire') {
            
            $auteur = $_POST['auteur'];
            $contenu = $_POST['contenu'];
            $billetId = $_POST['billet_id']; 
            
            $modelCommentaire->ajouterCommentaire($auteur, $contenu, $billetId);
            
            header("Location: /billet/" . $billetId);
            exit();
        }

        $billet = $modelBillet->getBillet($id);
        
        if (!$billet) {
            echo "Ce billet n'existe pas.";
            return; 
        }

        $commentaires = $modelCommentaire->getCommentaires($id);

        ob_start();
        
        require_once __DIR__ . '/../view/vueBillet.php';
        
        $content = ob_get_clean();

        require_once __DIR__ . '/../view/layout.php';
    }
}
?>