<?php
include "db.php";

//requete pour recuperer les niveaux
function listerNiveau(){
    global $pdo;
    $r=$pdo->query("select * from niveau");
    return $r->fetchAll();
}

function ajoutniveau($nom_niveau){
    global $pdo;
    $r=$pdo->prepare("insert into niveau (nom_niveau) values (?)");
    $exe=$r->execute([$nom_niveau]);
    return $exe;
}

//j'essaie de recuperer les classes par niveau
function listerClasseParNiveau($nom) {
    global $pdo;
    // On sélectionne tout de la table classe là où le niveau correspond
    $sql = "SELECT * FROM classe WHERE nomNiveau = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom]);
    return $stmt->fetchAll();
}
function ajouterClasse($code_classe,$nomNiveau){
    global $pdo;
    $r=$pdo->prepare("insert into classe (code_classe, nomNiveau) values (?,?)");
    $exe=$r->execute([$code_classe,$nomNiveau]);
    return $exe;
}

function deleteClasse($code_classe){
    global $pdo;
    $stmt=$pdo->prepare("delete from classe where code_classe=?");
    return $stmt->execute([$code_classe]);
}


function modifClasse($nouveau_code, $ancien_code) {
    global $pdo;
    try {
        // on met à jour les étudiants pour qu'ils ne bloquent plus la modif
        $stmtEtu = $pdo->prepare("UPDATE etudiant SET codeClasse = ? WHERE codeClasse = ?");
        $stmtEtu->execute([$nouveau_code, $ancien_code]);

        // maintenant je peut modifier la classe parente
        $stmtCla = $pdo->prepare("UPDATE classe SET code_classe = ? WHERE code_classe = ?");
        return $stmtCla->execute([$nouveau_code, $ancien_code]);
        
    } catch (PDOException $e) {
        // affiche l'erreur précise si ça échoue encore
        die("Erreur SQL : " . $e->getMessage());
    }
}
function getClasseByCode($code) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM classe WHERE code_classe = ?");
    $stmt->execute([$code]);
    return $stmt->fetch(); // je recupere une seule ligne (code_classe)
}

function genererMatricule($prenom, $nom, $nomClasse, $nomNiveau) {
    global $pdo;

    // abréviation du niveau (ex: LICENCE 1 -> L1)
    // je prend la 1ère lettre et le dernier caractère (souvent le chiffre)
    $abrNiveau = substr($nomNiveau, 0, 1) . substr($nomNiveau, -1);

    // j'initiales en minuscule (ex: Jean Drame -> jd)
    $initiales = strtolower(substr($prenom, 0, 1) . substr($nom, 0, 1));

    // année actuelle
    $annee = date("Y");

    // je écupére le prochain numéro 
    // On compte combien d'étudiants sont déjà inscrits cette année
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE matricule LIKE ?");
    $stmt->execute(["%_$annee" . "_%"]);
    $nbInscrits = $stmt->fetchColumn();
    $compteur = $nbInscrits + 1;

    // je concatene : L1 + GL + jd + _ + 2026 + _ + 1
    return $abrNiveau . $nomClasse . $initiales . "_" . $annee . "_" . $compteur;
}

function ajouterEtudiant($prenom, $nom, $adresse,$tel,$codeClasse,$nomNiveau){
    global $pdo;
    $stmt=$pdo->prepare("insert into etudiant(prenom,nom,adresse,tel,codeClasse,nomNiveau) VALUES (?,?,?,?,?,?)");
    return $stmt->execute([$prenom,$nom,$adresse,$tel,$codeClasse,$nomNiveau]);
    
}
function listerEtudiantParClasse($codeClasse,$nomNiveau) {
    global $pdo;
    
    // On sélectionne tout de la table etudiant là où la classe correspond
    $sql = "SELECT * FROM etudiant WHERE codeClasse= ? and nomNiveau = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse,$nomNiveau]);
    return $stmt->fetchAll();
}
function deleteEtudiant($matricule){
    global $pdo;
    $stmt=$pdo->prepare("delete from etudiant where matricule=?");
    return $stmt->execute([$matricule]);
}

function modifEtudiant($matricule, $prenom, $nom, $adresse, $tel, $codeClasse, $nomNiveau) {
    global $pdo;
    //  j'ajoute le WHERE matricule = ? pour cibler le bon étudiant
    $sql = "UPDATE etudiant SET prenom=?, nom=?, adresse=?, tel=?, codeClasse=?, nomNiveau=? WHERE matricule=?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$prenom, $nom, $adresse, $tel, $codeClasse, $nomNiveau, $matricule]);
}
function getEtuByMatricule($matricule){
    global $pdo;
    $stmt=$pdo->prepare("select * from etudiant where matricule=?");
    $stmt->execute([$matricule]);
    return $stmt->fetch();
}

function listerModuleParClasse($codeClasse) {
    global $pdo;
    // On cherche les modules qui ont le codeClasse correspondant
    $sql = "SELECT * FROM module WHERE codeClasse = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codeClasse]);
    return $stmt->fetchAll();
}
function addModule($nom,$codeClasse){
    global $pdo;
    $stmt=$pdo->prepare("insert into module(nom,codeClasse) VALUES (?,?)");
    return $stmt->execute([$nom,$codeClasse]);
    
}

function modifModule($id_module, $nom) {
    global $pdo;
    // L'ordre des "?" doit correspondre à l'ordre dans [ ]
    $sql = "UPDATE module SET nom = ? WHERE id_module = ?";
    $stmt = $pdo->prepare($sql);
    // On met d'abord le NOM (1er ?) puis l'ID (2ème ?)
    return $stmt->execute([$nom, $id_module]);
}
function getModById($id_module){
    global $pdo;
    $stmt=$pdo->prepare("select * from module where id_module=?");
    $stmt->execute([$id_module]);
    return $stmt->fetch();
}
function deleteModule($id_module) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM module WHERE id_module = ?");
    return $stmt->execute([$id_module]);
}














?>