# 🚀 GUIDE RAPIDE - Génération Excel Participants

## ✅ Installation (Une seule fois)

```bash
cd /Applications/XAMPP/folio_app
composer require phpoffice/phpspreadsheet
chmod +x generate_excel.php test_excel_generation.sh
```

---

## 📌 Utilisation Rapide

### Option 1: Route Web (Interface Navigateur)
```
http://localhost/listexcel/participant/EVENT{matricule}
```
Exemple:
```
http://localhost/listexcel/participant/EVENT1707900000
```

### Option 2: Commande Artisan (Terminal)
```bash
php artisan excel:generate
```

Ou avec un matricule:
```bash
php artisan excel:generate EVENT1707900000
```

### Option 3: Script PHP Standalone
```bash
php generate_excel.php
```

Ou avec un matricule:
```bash
php generate_excel.php EVENT1707900000
```

---

## 🎯 Cas d'Usage Courants

### Générer Excel pour l'événement "Conférence Laravel"
```bash
php artisan excel:generate EVENT1707900000
```

### Lister tous les événements
```bash
php artisan excel:generate
# OU
php generate_excel.php
```

### Télécharger directement depuis le navigateur
```
Cliquer sur le lien dans l'application web
```

### Programmer une génération quotidienne (Cron)
```bash
crontab -e
# Ajouter:
0 2 * * * cd /Applications/XAMPP/folio_app && php artisan excel:generate > /tmp/excel.log 2>&1
```

---

## 📁 Fichiers Créés

| Fichier | Description |
|---------|-------------|
| `app/Console/Commands/GenerateParticipantExcel.php` | Commande Artisan |
| `generate_excel.php` | Script standalone |
| `EXCEL_GENERATION.md` | Documentation complète |
| `test_excel_generation.sh` | Script de test |
| `QUICK_START.md` | Ce fichier |

---

## 📊 Sortie Excel

✓ Fichiers générés dans: `/public/excel/`
✓ Nom: `{MATRICULE}_participants.xlsx`
✓ Colonnes: Événement, Lieu, Date, Heure, Participant, Email, Téléphone, Statut, Date Inscription
✓ Format: En-têtes bleus, bordures, colonnes auto-ajustées

---

## ⚙️ Modification du Dossier de Sortie

Si vous voulez changer le dossier de sortie de `/public/excel/` vers un autre:

**Fichier:** `app/Http/Controllers/MarchantController.php`
```php
// Ligne environ 175
$directory = public_path('excel'); // Changer 'excel' par votre dossier
```

**Fichier:** `app/Console/Commands/GenerateParticipantExcel.php`
```php
// Ligne environ 73
$directory = public_path('excel'); // Changer 'excel' par votre dossier
```

**Fichier:** `generate_excel.php`
```php
// Dans le constructeur
$this->directory = public_path('excel'); // Changer 'excel' par votre dossier
```

---

## 🐛 Dépannage Rapide

**Erreur: "Class not found PhpSpreadsheet"**
```bash
composer require phpoffice/phpspreadsheet
```

**Erreur: "Permission denied" sur /public/excel**
```bash
chmod 755 /Applications/XAMPP/folio_app/public/excel
```

**Erreur: "Événement non trouvé"**
```bash
php artisan excel:generate  # Lister les événements disponibles
```

---

## 📞 Besoin d'Aide?

1. Consulter: `EXCEL_GENERATION.md` (documentation complète)
2. Vérifier les logs: `storage/logs/laravel.log`
3. Tester l'installation: `bash test_excel_generation.sh`

---

## 💡 Astuces

- Les fichiers Excel sont générés à la demande
- Chaque génération remplace le fichier précédent
- Aucune authentification requise pour les commandes CLI
- Les fichiers sont compatibles avec Excel, Google Sheets, LibreOffice
- Taille typique: 10-100 KB selon le nombre de participants

---

**Dernière mise à jour:** 14 Février 2026
