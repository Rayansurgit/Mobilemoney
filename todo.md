# ETU004073 RAHOLISON Rayan
# Mobile Money 

## V1 :

### Initialiser CI4 (ok)

### Créer la base de donnée(ok)

    -base.sql:
        -Operateur:
            -id
            -nom
            -num
            -date_creation

        -type:
            -id
            -libelle
            -description

        -configuration:
            -id
            -id_Type
            -id_Operateur
            -min
            -max
            -type_frais
            -frais

        -client:
            -id
            -nom
            -prenom
            -numero
            -solde
            -date_creation

        -transaction:
            -id
            -id_Operateur
            -id_Type
            -id_Client
            -montant
            -frais_applique
            -montant_final
            -date

### Créer les models(ok)
    -Operateur.php
    -Client.php
    -Transaction.php
    -Type.php
    -Configuration.php
    -Admin.php

### Routage(ok)
    -/, AuthController::login
    -admin/login, AdminController::attemptLogin
    -admin/logout, AdminController::logout

    -dashboard, AdminController::index
    -clients, AdminController::clients
    -config, ConfigController::index
    -configuration, AdminController::config
    -configuration/ajouter-operateur, AdminController::creerOperateur

    -client/login, ClientAuthController::index
    -client/login, ClientAuthController::attemptLogin
    -client/logout, ClientAuthController::logout

    -dashboard, ClientController::index
    -operation/(:segment), ClientController::nouvelleOperation/$1

    -transaction/executer, TransactionController::executer

### Creer Controllers(ok)

    -ClientAutheController(login,inscription)
    -AdminAutheController(login,inscription)
    -AdminController(dashboard,situationClient)
    -ClientController(dashboard)
    -TransactionController(logique metier)


    epargne:chaque client choisit un pourcentage à epargner, oh 20% epargner, s'il y a des transferts qui viennent 