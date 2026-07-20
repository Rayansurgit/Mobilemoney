# Mobile Money

## V1 :

### Initialiser CI4 (ok)

### Créer la base de donnée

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

### Créer les models
    -Operateur.php
    -Client.php
    -Transaction.php
    -Type.php
    -Configuration.php

### Routage
    -/ : AuthController: index() 
    -/Admin/dashboard
