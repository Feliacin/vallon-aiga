import os

# --- CONFIGURATION ---
# Extensions à récupérer
EXTENSIONS_CIBLES = ['.css', '.js', '.php', '.html']

# Dossiers à ignorer (pour ne pas scanner node_modules, etc.)
DOSSIERS_A_IGNORER = {'node_modules', '.git', '.vscode', 'dist', 'build', 'coverage', '__pycache__'}

# Nom du fichier de sortie
FICHIER_SORTIE = 'site.txt'

def est_fichier_cible(fichier):
    return any(fichier.endswith(ext) for ext in EXTENSIONS_CIBLES)

def generer_arborescence(racine, padding=""):
    resultat = ""
    fichiers = []
    dossiers = []

    try:
        items = sorted(os.listdir(racine))
    except PermissionError:
        return ""

    for item in items:
        if item in DOSSIERS_A_IGNORER:
            continue
        chemin_complet = os.path.join(racine, item)
        if os.path.isdir(chemin_complet):
            dossiers.append(item)
        else:
            if est_fichier_cible(item):
                fichiers.append(item)

    # Afficher les dossiers
    for i, dossier in enumerate(dossiers):
        chemin_dossier = os.path.join(racine, dossier)
        est_dernier = (i == len(dossiers) - 1) and (len(fichiers) == 0)
        prefixe = "└── " if est_dernier else "├── "
        resultat += f"{padding}{prefixe}{dossier}/\n"
        
        # Récursion pour les sous-dossiers
        nouveau_padding = padding + ("    " if est_dernier else "│   ")
        resultat += generer_arborescence(chemin_dossier, nouveau_padding)

    # Afficher les fichiers
    for i, fichier in enumerate(fichiers):
        est_dernier = (i == len(fichiers) - 1)
        prefixe = "└── " if est_dernier else "├── "
        resultat += f"{padding}{prefixe}{fichier}\n"

    return resultat

def compiler_code(racine):
    contenu_total = f"=== ARBORESCENCE DU PROJET ===\n"
    contenu_total += f". (Racine)\n"
    contenu_total += generer_arborescence(racine)
    contenu_total += "\n\n=== CONTENU DES FICHIERS ===\n"

    for dossier_racine, dossiers, fichiers in os.walk(racine):
        # Filtrer les dossiers à ignorer pour ne pas y entrer
        dossiers[:] = [d for d in dossiers if d not in DOSSIERS_A_IGNORER]

        for fichier in fichiers:
            if est_fichier_cible(fichier):
                chemin_complet = os.path.join(dossier_racine, fichier)
                chemin_relatif = os.path.relpath(chemin_complet, racine)
                
                # Exclure le script lui-même et le fichier de sortie
                if fichier in ['preparer_code.py', FICHIER_SORTIE]:
                    continue

                try:
                    with open(chemin_complet, 'r', encoding='utf-8') as f:
                        code = f.read()
                    
                    contenu_total += f"\n{'='*50}\n"
                    contenu_total += f"CHEMIN : {chemin_relatif}\n"
                    contenu_total += f"{'='*50}\n"
                    contenu_total += f"{code}\n"
                    
                except Exception as e:
                    print(f"Erreur de lecture sur {chemin_relatif}: {e}")

    return contenu_total

if __name__ == "__main__":
    repertoire_courant = os.getcwd()
    print(f"Analyse du dossier : {repertoire_courant}...")
    
    resultat_final = compiler_code(repertoire_courant)
    
    with open(FICHIER_SORTIE, 'w', encoding='utf-8') as f:
        f.write(resultat_final)
        
    print(f"✅ Terminé ! Le fichier '{FICHIER_SORTIE}' a été créé.")
    print("Tu peux maintenant envoyer ce fichier unique à l'IA.")